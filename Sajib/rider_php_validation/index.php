<?php
session_start();
require_once __DIR__ . "/config.php";
/** @var mysqli $conn */

// Require Delivery Man login
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "delivery_man" || !isset($_SESSION["dm_id"])) {
    header("Location: ../../Rafi/signin.html");
    exit();
}

$dmId = (int)$_SESSION["dm_id"];

// Load logged-in Delivery Man profile from database
$dm = null;
$stmt = mysqli_prepare($conn, "SELECT * FROM delivery_man WHERE dm_id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $dmId);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$dm = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$dm) {
    header("Location: ../../Rafi/signin.html");
    exit();
}

$dmName = $dm["deliman_name"];
$dmCode = "TS-DM-" . str_pad((string)$dm["dm_id"], 4, "0", STR_PAD_LEFT);
$dmPhone = $dm["phone"];
$dmGender = $dm["gender"];
$dmEmail = $dm["email"];
$dmAddress = $dm["address"] ?? "N/A";
$dmNid = $dm["nid"];
$dmBlood = !empty($dm["blood_group"]) ? $dm["blood_group"] : "N/A";
$dmArea = !empty($dm["operating_area"]) ? trim(explode(",", $dm["operating_area"])[0]) : "Dhaka";
$dmVehicle = ucfirst($dm["vehicle"]);
$dmBikeName = !empty($dm["bike_name"]) ? $dm["bike_name"] : "N/A";
$dmBike = !empty($dm["bike"]) ? $dm["bike"] : "N/A";

// Build initials for avatar
$nameParts = explode(" ", trim($dmName));
$dmInitials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ""));

// Fetch orders from customer_order joined with order_track, delivery_man, and payment
$pending = [];
$completed = [];

$sql = "
    SELECT
        co.order_id,
        co.cust_name,
        co.address,
        co.phone,
        co.kit_name,
        co.size,
        co.name_print,
        co.price,
        co.delivery_charge,
        ot.status,
        ot.dm_id,
        dm.deliman_name AS assigned_dm,
        p.method AS pay_method
    FROM customer_order co
    LEFT JOIN order_track ot ON co.order_id = ot.order_id
    LEFT JOIN delivery_man dm ON ot.dm_id = dm.dm_id
    LEFT JOIN payment p ON p.payment_id = (
        SELECT MAX(p2.payment_id) FROM payment p2 WHERE p2.order_id = co.order_id
    )
    ORDER BY co.order_id ASC
";

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $orderId = (int)$row["order_id"];
        $method = trim($row["pay_method"] ?? "");
        $isCod = (stripos($method, "cod") !== false || stripos($method, "cash") !== false);
        $payLabel = $isCod ? "COD" : ($method !== "" ? $method : "Paid");

        $deliveryCharge = (float)$row["delivery_charge"];
        $totalOrderAmount = (float)$row["price"] + $deliveryCharge;
        $cashToCollect = $isCod ? $totalOrderAmount : 0;

        $detailParts = ["1 kit", "Size " . $row["size"]];
        if (!empty($row["name_print"])) {
            $detailParts[] = "Print \"" . $row["name_print"] . "\"";
        }

        $status = $row["status"] ?? "Preparing";

        if ($status === "Delivered") {
            if ((int)$row["dm_id"] === $dmId) {
                $completed[] = [
                    "order_id" => $orderId,
                    "id" => "#TS-" . $orderId,
                    "name" => $row["cust_name"],
                    "area" => $row["address"],
                    "pay" => $payLabel,
                    "amount" => $cashToCollect,
                    "earning" => $deliveryCharge
                ];
            }
        } else {
            $pending[] = [
                "order_id" => $orderId,
                "dm_id" => (int)($row["dm_id"] ?? 0),
                "id" => "#TS-" . $orderId,
                "name" => $row["cust_name"],
                "addr" => $row["address"],
                "item" => $row["kit_name"],
                "detail" => implode(" / ", $detailParts),
                "pay" => $payLabel,
                "amount" => $cashToCollect,
                "assigned" => !empty($row["assigned_dm"]) ? $row["assigned_dm"] : "Unassigned"
            ];
        }
    }
}

// Latest completed first
$completed = array_reverse($completed);

// Choose which page of the workspace is open
$pageNames = [
    "queue" => "Delivery Queue",
    "earnings" => "Earnings & History Log",
    "profile" => "Delivery Man Profile"
];

$currentPage = $_GET["page"] ?? "queue";
if (!isset($pageNames[$currentPage])) {
    $currentPage = "queue";
}

// Earnings numbers
$kits = count($completed);
$totalEarning = 0;
$codCount = 0;
$codTotal = 0;

foreach ($completed as $o) {
    $totalEarning += $o["earning"];
    if ($o["pay"] == "COD") {
        $codCount++;
        $codTotal += $o["amount"];
    }
}

$tagText = ["NEXT DROP", "UP NEXT"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Threaded Stories - Delivery Man Workspace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app">

    <aside class="sidebar">
        <div class="brand">
            <div class="logo">▤</div>
            <h1>THREADED<br>STORIES</h1>
        </div>
        <p class="label">DELIVERY MAN WORKSPACE</p>
        <button type="button" class="nav-btn<?php echo $currentPage == "queue" ? " active" : ""; ?>" data-page="queue">📦 Delivery Queue <span class="count"><?php echo count($pending); ?></span></button>
        <button type="button" class="nav-btn<?php echo $currentPage == "earnings" ? " active" : ""; ?>" data-page="earnings">🧾 Earnings &amp; History Log</button>
        <button type="button" class="nav-btn<?php echo $currentPage == "profile" ? " active" : ""; ?>" data-page="profile">👤 Delivery Man Profile</button>

        <div class="side-bottom">
            <div class="dm-mini">
                <div class="avatar"><?php echo htmlspecialchars($dmInitials); ?></div>
                <div><strong><?php echo htmlspecialchars($dmName); ?></strong><br><small class="muted"><?php echo htmlspecialchars($dmCode); ?> • <?php echo htmlspecialchars($dmArea); ?></small></div>
            </div>
            <a href="../../Rafi/logout.php" class="btn" style="display:block; text-align:center; margin-top:12px;">Logout</a>
        </div>
    </aside>

    <div class="content">
        <header class="topbar">
            <div class="crumb">Delivery Man Portal &nbsp;›&nbsp; <span id="crumbPage"><?php echo htmlspecialchars($pageNames[$currentPage]); ?></span></div>
            <div class="top-right">
                <a href="../../Rafi/index.php" class="btn">Storefront</a>
                <div class="avatar"><?php echo htmlspecialchars($dmInitials); ?></div>
            </div>
        </header>

        <main class="page-area">

            <!-- Delivery Queue -->
            <section class="page<?php echo $currentPage == "queue" ? " show" : ""; ?>" id="queue">
                <div class="head">
                    <div>
                        <h2>Delivery Queue</h2>
                        <?php if (count($pending) == 0): ?>
                            <p class="muted">No pending stops. Check your history log.</p>
                        <?php else: ?>
                            <p class="muted"><?php echo count($pending); ?> stop<?php echo count($pending) > 1 ? "s" : ""; ?> ahead.</p>
                        <?php endif; ?>
                    </div>
                    <span class="pill">LIVE OPERATIONS</span>
                </div>

                <div class="tabs">
                    <button type="button" class="tab active" data-tab="pendingList">Pending drops <b><?php echo count($pending); ?></b></button>
                    <button type="button" class="tab" data-tab="doneList">Completed <b><?php echo count($completed); ?></b></button>
                </div>

                <div class="list show" id="pendingList">
                    <?php if (count($pending) == 0): ?>
                        <div class="card muted">🎉 All drops are completed. Great work!</div>
                    <?php endif; ?>

                    <?php $myIndex = 0; ?>
                    <?php foreach ($pending as $o): ?>
                        <?php
                            $isMine = ($o["dm_id"] === $dmId);
                            $isNext = ($isMine && $myIndex === 0);
                            $label = $isMine ? ($myIndex < 2 ? $tagText[$myIndex] : "SCHEDULED") : "QUEUED";
                            if ($isMine) {
                                $myIndex++;
                            }
                        ?>
                        <div class="order<?php echo $isNext ? " first" : ""; ?>">
                            <div class="o-top">
                                <div>
                                    <span class="o-id"><?php echo htmlspecialchars($o["id"]); ?></span>
                                    <span class="tag<?php echo $isNext ? " next" : ""; ?>"><?php echo $label; ?></span>
                                </div>
                                <span class="tag">Assigned: <?php echo htmlspecialchars($o["assigned"]); ?></span>
                            </div>
                            <div class="o-mid">
                                <div>
                                    <h3><?php echo htmlspecialchars($o["name"]); ?></h3>
                                    <span class="muted small">📍 <?php echo htmlspecialchars($o["addr"]); ?></span>
                                </div>
                                <div class="o-item"><?php echo htmlspecialchars($o["item"]); ?><small><?php echo htmlspecialchars($o["detail"]); ?></small></div>
                            </div>
                            <div class="o-bot">
                                <?php if ($o["pay"] == "COD"): ?>
                                    <span class="pay cod-bg">COD: ৳<?php echo number_format($o["amount"]); ?></span>
                                <?php else: ?>
                                    <span class="pay bk-bg"><?php echo htmlspecialchars($o["pay"]); ?> Paid</span>
                                <?php endif; ?>

                                <?php if ($isMine): ?>
                                    <form action="process.php" method="POST">
                                        <input type="hidden" name="action" value="deliver">
                                        <input type="hidden" name="orderId" value="<?php echo $o["order_id"]; ?>">
                                        <button type="submit" class="btn green-btn">✓ Mark Delivered</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted small">Not assigned to you</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="list" id="doneList">
                    <?php if (count($completed) == 0): ?>
                        <div class="card muted">No completed deliveries yet.</div>
                    <?php endif; ?>

                    <?php foreach ($completed as $o): ?>
                        <div class="order done">
                            <div class="o-top">
                                <div>
                                    <span class="o-id"><?php echo htmlspecialchars($o["id"]); ?></span>
                                    <span class="tag">DELIVERED</span>
                                </div>
                            </div>
                            <div class="o-mid">
                                <div>
                                    <h3><?php echo htmlspecialchars($o["name"]); ?></h3>
                                    <span class="muted small">📍 <?php echo htmlspecialchars($o["area"]); ?></span>
                                </div>
                                <div class="o-item">
                                    <?php echo $o["pay"] == "COD" ? "COD · ৳" . number_format($o["amount"]) : htmlspecialchars($o["pay"]) . " Paid"; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Earnings & History Log -->
            <section class="page<?php echo $currentPage == "earnings" ? " show" : ""; ?>" id="earnings">
                <div class="head">
                    <div>
                        <h2>Earnings &amp; History Log</h2>
                        <p class="muted">Every completed delivery and earning from delivery charges. All amounts in BDT.</p>
                    </div>
                    <span class="pill">EARNINGS LEDGER</span>
                </div>

                <div class="stats">
                    <div class="card">
                        <p>Total Earning</p>
                        <strong class="big green">৳<?php echo number_format($totalEarning); ?></strong>
                        <small class="muted">From delivery charges (৳130 outside Dhaka)</small>
                    </div>
                    <div class="card">
                        <p>Completed Kits</p>
                        <strong class="big"><?php echo $kits; ?></strong>
                        <small class="muted">Delivered orders</small>
                    </div>
                    <div class="card">
                        <p>COD Collected</p>
                        <strong class="big">৳<?php echo number_format($codTotal); ?></strong>
                        <small class="muted"><?php echo $codCount; ?> cash orders · prepaid excluded</small>
                    </div>
                </div>

                <div class="toolbar">
                    <span class="chip muted"><?php echo $kits; ?> delivered orders</span>
                </div>

                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>ORDER / CUSTOMER</th>
                                <th>PAYMENT / CASH</th>
                                <th class="r">EARNING</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($completed) == 0): ?>
                                <tr><td colspan="3" class="muted">No completed deliveries recorded yet.</td></tr>
                            <?php endif; ?>

                            <?php foreach ($completed as $o): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($o["id"]); ?>
                                        <small class="cust"><?php echo htmlspecialchars($o["name"]); ?> · <?php echo htmlspecialchars($o["area"]); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($o["pay"] == "COD"): ?>
                                            <span class="cod">COD · ৳<?php echo number_format($o["amount"]); ?></span><small>Cash collected</small>
                                        <?php else: ?>
                                            <span class="bk"><?php echo htmlspecialchars($o["pay"]); ?> Paid</span><small>Prepaid · ৳0 cash collected</small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="r"><span class="earn">+৳<?php echo number_format($o["earning"]); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="table-foot">
                        <span class="muted small">Showing all deliveries · Latest drop first</span>
                        <span>Total earning <b class="green">৳<?php echo number_format($totalEarning); ?></b></span>
                    </div>
                </div>
            </section>

            <!-- Delivery Man Profile -->
            <section class="page<?php echo $currentPage == "profile" ? " show" : ""; ?>" id="profile">
                <div class="head">
                    <div>
                        <h2>Delivery Man Profile</h2>
                        <p class="muted">Your delivery man credentials, operating area, and vehicle details.</p>
                    </div>
                    <span class="pill">DELIVERY MAN ACCOUNT</span>
                </div>

                <div class="profile-grid">
                    <div>
                        <div class="card id-card">
                            <p class="label">OFFICIAL DELIVERY MAN ID</p>
                            <div class="avatar big-av"><?php echo htmlspecialchars($dmInitials); ?></div>
                            <h2><?php echo htmlspecialchars($dmName); ?></h2>
                            <p class="muted"><?php echo htmlspecialchars($dmCode); ?></p>
                            <span class="status green-bg">Verified Delivery Man</span>
                            <div class="split">
                                <div><strong class="big2"><?php echo $kits; ?></strong><small class="muted">Kits Delivered</small></div>
                                <div><strong class="big2 green">৳<?php echo number_format($totalEarning); ?></strong><small class="muted">Total Earning</small></div>
                            </div>
                            <div class="row small"><span class="muted">Blood group</span><span><?php echo htmlspecialchars($dmBlood); ?></span></div>
                            <div class="row small" style="margin-top: 8px;"><span class="muted">Gender</span><span><?php echo htmlspecialchars($dmGender); ?></span></div>
                        </div>
                    </div>

                    <div>
                        <div class="card">
                            <div class="row"><h3>Personal &amp; contact details</h3><span class="status green-bg">Verified</span></div>
                            <div class="info-grid">
                                <div><small class="muted">Full name</small><p><?php echo htmlspecialchars($dmName); ?></p></div>
                                <div><small class="muted">Mobile number</small><p><?php echo htmlspecialchars($dmPhone); ?></p></div>
                                <div><small class="muted">Email address</small><p><?php echo htmlspecialchars($dmEmail); ?></p></div>
                                <div><small class="muted">NID number</small><p><?php echo htmlspecialchars($dmNid); ?></p></div>
                                <div><small class="muted">Address</small><p><?php echo htmlspecialchars($dmAddress); ?></p></div>
                                <div><small class="muted">Blood group</small><p><?php echo htmlspecialchars($dmBlood); ?></p></div>
                            </div>
                        </div>

                        <div class="card">
                            <h3>🏍 Operating area &amp; vehicle</h3>
                            <small class="muted">Assigned operating area</small>
                            <div class="tags">
                                <span><?php echo htmlspecialchars($dmArea); ?></span>
                            </div>
                            <div class="info-grid">
                                <div><small class="muted">Vehicle type</small><p><?php echo htmlspecialchars($dmVehicle); ?></p></div>
                                <div><small class="muted">Bike name</small><p><?php echo htmlspecialchars($dmBikeName); ?></p></div>
                                <div><small class="muted">Registration number</small><p><?php echo htmlspecialchars($dmBike); ?></p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
