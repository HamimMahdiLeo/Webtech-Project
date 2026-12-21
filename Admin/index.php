<?php
require_once "config.php";
session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../../Rafi/signin.html");
    exit();
}

$message = "";
$active_module = "module1";

if (isset($_GET["module"]) && in_array($_GET["module"], ["module2", "module3"], true)) {
    $active_module = $_GET["module"];
}

if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

// Sales reports (delivered orders only)
$total_revenue = 0;
$completed_kits = 0;
$categories = [
    "WORLD CUP COLLECTION" => 0,
    "CLUB COLLECTION" => 0,
    "TRENDING" => 0,
    "RETRO" => 0
];
$result = $conn->query("SELECT jc.collection, co.price
    FROM customer_order co
    JOIN order_track ot ON ot.order_id = co.order_id AND ot.status = 'Delivered'
    LEFT JOIN (SELECT CONCAT(kit_name, ' (', kit_type, ')') AS full_name, MIN(collection) AS collection FROM jersey_catalogue GROUP BY kit_name, kit_type) jc ON jc.full_name = co.kit_name");
while ($row = $result->fetch_assoc()) {
    $total_revenue += $row["price"];
    $completed_kits++;
    if (isset($categories[$row["collection"]])) {
        $categories[$row["collection"]] += $row["price"];
    }
}
$category_names = [
    "WORLD CUP COLLECTION" => "National Team Kits (World Cup)",
    "CLUB COLLECTION" => "Football Club Kits (Club Kits)",
    "TRENDING" => "Special Edition (Trending)",
    "RETRO" => "Retro Classics"
];
$category_sum = array_sum($categories);

$payments = ["COD" => 0, "bKash" => 0, "Nagad" => 0];
$result = $conn->query("SELECT method, amount FROM payment");
while ($row = $result->fetch_assoc()) {
    if (isset($payments[$row["method"]])) {
        $payments[$row["method"]] += $row["amount"];
    }
}

// Orders, delivery men and stock
$orders = $conn->query("SELECT co.order_id, co.cust_name, co.address, co.kit_name, co.size, co.name_print, co.price,
        COALESCE(ot.status, 'Preparing') AS status, ot.dm_id, dm.deliman_name
    FROM customer_order co
    LEFT JOIN order_track ot ON ot.order_id = co.order_id
    LEFT JOIN delivery_man dm ON dm.dm_id = ot.dm_id
    ORDER BY co.order_id DESC")->fetch_all(MYSQLI_ASSOC);
$riders = $conn->query("SELECT dm_id, deliman_name FROM delivery_man ORDER BY deliman_name ASC")->fetch_all(MYSQLI_ASSOC);
$stock = $conn->query("SELECT * FROM jersey_catalogue ORDER BY jersey_id DESC")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Threaded Stories — Admin Console</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app">

    <aside class="sidebar">
        <div class="brand">
            <div class="logo">TS</div>
            <div>
                <h1>THREADED STORIES</h1>
                <small>ADMIN CONSOLE &bull; BDT &#2547;</small>
            </div>
        </div>

        <button type="button" id="btnModule1" class="nav-btn <?php if ($active_module === 'module1') { echo 'active'; } ?>" onclick="showModule('module1', 'btnModule1')">1. Sales Reports</button>
        <button type="button" id="btnModule2" class="nav-btn <?php if ($active_module === 'module2') { echo 'active'; } ?>" onclick="showModule('module2', 'btnModule2')">2. Orders (<span id="orderCount"><?php echo count($orders); ?></span>)</button>
        <button type="button" id="btnModule3" class="nav-btn <?php if ($active_module === 'module3') { echo 'active'; } ?>" onclick="showModule('module3', 'btnModule3')">3. Add Jerseys to Stock</button>

        <a href="../../Rafi/dashboard.php" class="exit-link">Home</a>
        <a href="../../Rafi/logout.php" class="exit-link" style="margin-top: 8px;">Logout</a>
    </aside>

    <main class="main">

        <!-- Module 1: Sales Reports -->
        <section id="module1" class="module <?php if ($active_module === 'module1') { echo 'show'; } ?>">
            <h2 class="title">Sales Reports &amp; Revenue (BDT &#2547;)</h2>

            <div class="stats">
                <div class="stat">
                    <span>TOTAL REVENUE (DELIVERED)</span>
                    <strong class="green">&#2547;<?php echo number_format($total_revenue); ?></strong>
                </div>
                <div class="stat">
                    <span>COMPLETED ORDERS</span>
                    <strong><?php echo $completed_kits; ?> Kits</strong>
                </div>
            </div>

            <div class="panels">
                <div class="panel">
                    <h3>Revenue by Jersey Category</h3>
                    <?php foreach ($categories as $tag => $amount): ?>
                        <div class="cat-row">
                            <span><?php echo $category_names[$tag]; ?></span>
                            <strong class="green">&#2547;<?php echo number_format($amount); ?> (<?php echo $category_sum > 0 ? round($amount / $category_sum * 100) : 0; ?>%)</strong>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="panel">
                    <h3>BD Payment Channels</h3>
                    <div class="pay">
                        <p>Cash on Delivery</p>
                        <strong class="green">&#2547;<?php echo number_format($payments["COD"]); ?></strong>
                    </div>
                    <div class="pay">
                        <p class="green">bKash Merchant</p>
                        <strong>&#2547;<?php echo number_format($payments["bKash"]); ?></strong>
                    </div>
                    <div class="pay">
                        <p class="yellow">Nagad Instant Pay</p>
                        <strong>&#2547;<?php echo number_format($payments["Nagad"]); ?></strong>
                    </div>
                </div>
            </div>
        </section>

        <!-- Module 2: Orders -->
        <section id="module2" class="module <?php if ($active_module === 'module2') { echo 'show'; } ?>">
            <h2 class="title">Customer Orders &amp; Custom Print Queue</h2>

            <div class="panel">
                <?php if ($message && $active_module === "module2"): ?>
                    <p id="formMsg"><?php echo htmlspecialchars($message); ?></p>
                <?php endif; ?>

                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer &amp; Area</th>
                            <th>Jersey &amp; Size</th>
                            <th>Name Print</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Delivery Man</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($orders) === 0): ?>
                            <tr><td colspan="7">No orders yet.</td></tr>
                        <?php endif; ?>

                        <?php foreach ($orders as $ord): ?>
                            <?php
                            $badgeClass = "preparing";
                            if ($ord["status"] === "On its way") {
                                $badgeClass = "onway";
                            } elseif ($ord["status"] === "Delivered") {
                                $badgeClass = "done";
                            }

                            $printText = $ord["name_print"] ? $ord["name_print"] : "-";
                            ?>
                            <tr>
                                <td class="ord-id">#<?php echo $ord["order_id"]; ?></td>
                                <td><?php echo htmlspecialchars($ord["cust_name"] . " (" . $ord["address"] . ")"); ?></td>
                                <td><?php echo htmlspecialchars($ord["kit_name"] . " (" . $ord["size"] . ")"); ?></td>
                                <td><?php echo htmlspecialchars($printText); ?></td>
                                <td>&#2547;<?php echo number_format($ord["price"]); ?></td>
                                <td>
                                    <form method="POST" action="process.php">
                                        <input type="hidden" name="action" value="cycle_status">
                                        <input type="hidden" name="order_id" value="<?php echo $ord["order_id"]; ?>">
                                        <input type="hidden" name="current_status" value="<?php echo htmlspecialchars($ord["status"]); ?>">
                                        <button type="submit" class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($ord["status"]); ?></button>
                                    </form>
                                </td>
                                <td>
                                    <?php if ($ord["status"] === "Delivered"): ?>
                                        <?php echo htmlspecialchars($ord["deliman_name"] ? $ord["deliman_name"] : "-"); ?>
                                    <?php else: ?>
                                        <form method="POST" action="process.php" class="assign-form">
                                            <input type="hidden" name="action" value="assign_rider">
                                            <input type="hidden" name="order_id" value="<?php echo $ord["order_id"]; ?>">
                                            <select name="rider_id" class="rider-select">
                                                <option value="0">Select</option>
                                                <?php foreach ($riders as $r): ?>
                                                    <option value="<?php echo $r["dm_id"]; ?>" <?php if ($ord["dm_id"] == $r["dm_id"]) { echo "selected"; } ?>><?php echo htmlspecialchars($r["deliman_name"]); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="badge done">Assign</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="hint">Click a status badge to change: Preparing &rarr; On its way &rarr; Delivered.</p>
            </div>
        </section>

        <!-- Module 3: Add Jerseys to Stock -->
        <section id="module3" class="module <?php if ($active_module === 'module3') { echo 'show'; } ?>">
            <h2 class="title">Add Jerseys to Stock</h2>

            <div class="panels">
                <div class="panel">
                    <h3>Add New Jersey</h3>

                    <form id="addJerseyForm" method="POST" action="process.php" enctype="multipart/form-data" autocomplete="off" novalidate>
                        <input type="hidden" name="action" value="add_jersey">

                        <div class="form-group">
                            <label for="kitName">Team Name</label>
                            <input type="text" id="kitName" name="kit_name" placeholder="e.g. Brazil 26/27">
                            <span class="error" id="kitNameError"></span>
                        </div>

                        <div class="form-group">
                            <label for="kitType">Kit Type</label>
                            <select id="kitType" name="kit_type">
                                <option value="Home">Home</option>
                                <option value="Away">Away</option>
                                <option value="3rd kit">3rd kit</option>
                                <option value="Special Edition">Special Edition</option>
                                <option value="Retro">Retro</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Quantity per Size</label>
                            <div class="size-grid">
                                <div><small>S</small><input type="number" id="qtyS" name="qtys" min="0" value="0"></div>
                                <div><small>M</small><input type="number" id="qtyM" name="qtym" min="0" value="0"></div>
                                <div><small>L</small><input type="number" id="qtyL" name="qtyl" min="0" value="0"></div>
                                <div><small>XL</small><input type="number" id="qtyXL" name="qtyxl" min="0" value="0"></div>
                                <div><small>XXL</small><input type="number" id="qtyXXL" name="qtyxxl" min="0" value="0"></div>
                            </div>
                            <span class="error" id="qtyError"></span>
                        </div>

                        <div class="form-group">
                            <label for="kitPrice">Price (BDT)</label>
                            <input type="number" id="kitPrice" name="price" min="100" placeholder="1250">
                            <span class="error" id="kitPriceError"></span>
                        </div>

                        <div class="form-group">
                            <label for="kitCaption">Caption</label>
                            <input type="text" id="kitCaption" name="caption" placeholder="e.g. Thai Player Edition">
                        </div>

                        <div class="form-group">
                            <label for="kitTag">Collection Tag</label>
                            <select id="kitTag" name="collection">
                                <option value="WORLD CUP COLLECTION">WORLD CUP</option>
                                <option value="CLUB COLLECTION">CLUB KITS</option>
                                <option value="RETRO">RETRO</option>
                                <option value="TRENDING">TRENDING</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="kitImg">Jersey Image</label>
                            <input type="file" id="kitImg" name="jersey_image" accept="image/*">
                            <span class="error" id="kitImgError"></span>
                        </div>

                        <?php if ($message && $active_module === "module3"): ?>
                            <p id="formMsg"><?php echo htmlspecialchars($message); ?></p>
                        <?php endif; ?>
                        <button type="submit" class="primary">+ Add Jersey</button>
                    </form>
                </div>

                <div class="panel">
                    <h3>Current Stock</h3>
                    <?php if (count($stock) === 0): ?>
                        <p class="hint">No jerseys in stock yet.</p>
                    <?php endif; ?>

                    <?php foreach ($stock as $item): ?>
                        <?php
                        $sizes = [$item["qtys"], $item["qtym"], $item["qtyl"], $item["qtyxl"], $item["qtyxxl"]];
                        $total = array_sum($sizes);
                        $isLow = min($sizes) <= 4;
                        ?>
                        <div class="stock-row">
                            <div class="name">
                                <?php echo htmlspecialchars($item["kit_name"] . " (" . $item["kit_type"] . ")"); ?> &mdash; &#2547;<?php echo number_format($item["price"]); ?>
                                <small class="<?php if ($isLow) { echo 'low'; } ?>">
                                    S:<?php echo $item["qtys"]; ?> | M:<?php echo $item["qtym"]; ?> | L:<?php echo $item["qtyl"]; ?> | XL:<?php echo $item["qtyxl"]; ?> | XXL:<?php echo $item["qtyxxl"]; ?> (Total: <?php echo $total; ?>)
                                </small>
                            </div>
                            <?php if ($isLow): ?>
                                <form method="POST" action="process.php">
                                    <input type="hidden" name="action" value="restock_jersey">
                                    <input type="hidden" name="jersey_id" value="<?php echo $item["jersey_id"]; ?>">
                                    <button type="submit">Restock +10</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" action="process.php">
                                <input type="hidden" name="action" value="delete_jersey">
                                <input type="hidden" name="jersey_id" value="<?php echo $item["jersey_id"]; ?>">
                                <button type="submit" class="del-btn">Delete</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    </main>
</div>

<script src="script.js"></script>
</body>
</html>
