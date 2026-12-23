<?php
session_start();

$formErrors = $_SESSION["form_errors"] ?? [];
unset($_SESSION["form_errors"]);

// Create the sample data only once, then keep it in the session
if (!isset($_SESSION["pending"])) {
    $_SESSION["pending"] = [
        [
            "id" => "#TS-261102-084",
            "name" => "Hamza Rahman",
            "addr" => "House 18, Road 7, Block F, Banani, Dhaka 1213",
            "window" => "14:00-15:00",
            "item" => "Argentina 2026 Home Jersey",
            "detail" => "1 kit / Size M / Print \"HAMZA #8\"",
            "pay" => "COD",
            "amount" => 1240,
            "note" => "Call on arrival • Apartment 4B, 4th floor",
            "dist" => "1.2 km from previous stop • Collect cash before confirming",
            "code" => "1111"
        ],
        [
            "id" => "#TS-261102-089",
            "name" => "Nafisa Ahmed",
            "addr" => "House 42, Road 11, Banani, Dhaka 1213",
            "window" => "15:00-16:00",
            "item" => "Brazil 2026 Home Jersey",
            "detail" => "1 kit / Size M / Print \"NAFISA #10\"",
            "pay" => "bKash",
            "amount" => 0,
            "note" => "Hand over at reception • Do not leave unattended",
            "dist" => "2.1 km from previous stop • No cash to collect",
            "code" => "2222"
        ],
        [
            "id" => "#TS-261102-093",
            "name" => "Tanvir Islam",
            "addr" => "Flat 3A, House 9, Road 24, Gulshan 1, Dhaka 1212",
            "window" => "16:00-17:00",
            "item" => "Portugal 2026 Home Jersey",
            "detail" => "1 kit / Size L / Print \"TANVIR #7\"",
            "pay" => "COD",
            "amount" => 1240,
            "note" => "Customer available after 16:00 • Call before arrival",
            "dist" => "3.4 km from previous stop • Collect cash before confirming",
            "code" => "3333"
        ]
    ];

    $_SESSION["completed"] = [
        ["id" => "#TS-261102-078", "name" => "Sadia Chowdhury", "area" => "Gulshan 2", "time" => "13:18", "pay" => "COD", "amount" => 1240, "rating" => "5.0"],
        ["id" => "#TS-261102-072", "name" => "Rifat Hossain", "area" => "Banani", "time" => "12:36", "pay" => "bKash", "amount" => 0, "rating" => "5.0"],
        ["id" => "#TS-261102-065", "name" => "Mehedi Karim", "area" => "Mohakhali DOHS", "time" => "11:52", "pay" => "COD", "amount" => 1240, "rating" => "5.0"],
        ["id" => "#TS-261102-059", "name" => "Nusrat Jahan", "area" => "Banani", "time" => "10:47", "pay" => "bKash", "amount" => 0, "rating" => "5.0"],
        ["id" => "#TS-261102-051", "name" => "Fahim Ahmed", "area" => "Gulshan 1", "time" => "09:58", "pay" => "COD", "amount" => 1200, "rating" => "5.0"]
    ];

    $_SESSION["onDuty"] = true;
    $_SESSION["handedOver"] = false;
    $_SESSION["kitsTotal"] = 342;
}

$pending = $_SESSION["pending"];
$completed = $_SESSION["completed"];
$onDuty = $_SESSION["onDuty"];
$handedOver = $_SESSION["handedOver"];
$kitsTotal = $_SESSION["kitsTotal"];

$commission = 60;
$shiftTarget = 8;

// Choose which page of the workspace is open
$pageNames = [
    "queue" => "Delivery Queue",
    "earnings" => "Earnings & History Log",
    "profile" => "Rider Profile"
];

$currentPage = $_GET["page"] ?? "queue";
if (!isset($pageNames[$currentPage])) {
    $currentPage = "queue";
}

// Earnings numbers
$kits = count($completed);
$totalCommission = $kits * $commission;
$shiftPercent = $kits / $shiftTarget * 100;

$codCount = 0;
$codTotal = 0;
$cashFormula = "";
$csv = "Order,Customer,Area,Time,Payment,Cash,Rating,Commission\n";

foreach ($completed as $o) {
    if ($o["pay"] == "COD") {
        if ($codCount > 0) {
            $cashFormula .= " + ";
        }
        $cashFormula .= "৳" . number_format($o["amount"]);
        $codCount++;
        $codTotal += $o["amount"];
    }

    $csv .= $o["id"] . "," . $o["name"] . "," . $o["area"] . "," . $o["time"] . "," . $o["pay"] . "," . $o["amount"] . "," . $o["rating"] . "," . $commission . "\n";
}

$cashFormula .= " = ৳" . number_format($codTotal);

$tagText = ["NEXT DROP", "UP NEXT"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Threaded Stories - Rider Workspace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app" data-pending="<?php echo count($pending); ?>">

    <aside class="sidebar">
        <div class="brand">
            <div class="logo">▤</div>
            <h1>THREADED<br>STORIES</h1>
        </div>
        <p class="label">RIDER WORKSPACE</p>
        <button type="button" class="nav-btn<?php echo $currentPage == "queue" ? " active" : ""; ?>" data-page="queue">📦 Delivery Queue <span class="count"><?php echo count($pending); ?></span></button>
        <button type="button" class="nav-btn<?php echo $currentPage == "earnings" ? " active" : ""; ?>" data-page="earnings">🧾 Earnings &amp; History Log</button>
        <button type="button" class="nav-btn<?php echo $currentPage == "profile" ? " active" : ""; ?>" data-page="profile">👤 Rider Profile</button>

        <div class="shift">
            <p class="green small">● SHIFT IN PROGRESS</p>
            <h3>Dhaka North</h3>
            <p class="muted small">09:00–18:00 • BDT (UTC+6)</p>
            <div class="row small">
                <span class="muted">Delivered today</span>
                <strong><?php echo $kits; ?> / <?php echo $shiftTarget; ?> kits</strong>
            </div>
            <div class="track"><div class="fill" style="width: <?php echo $shiftPercent; ?>%"></div></div>
        </div>

        <div class="side-bottom">
            <p>🎧 Dispatch support</p>
            <p class="muted small">Sample operations • Bangladesh</p>
            <div class="rider-mini">
                <div class="avatar">AH</div>
                <div><strong>Arif Hasan</strong><br><small class="muted">TS-RD-0248 • Dhaka</small></div>
            </div>
        </div>
    </aside>

    <div class="content">
        <header class="topbar">
            <div class="crumb">Rider Portal &nbsp;›&nbsp; <span id="crumbPage"><?php echo htmlspecialchars($pageNames[$currentPage]); ?></span></div>
            <div class="top-right">
                <span>Mon, 02 Nov 2026</span>
                <span class="<?php echo $onDuty ? "green" : "muted"; ?>">● <?php echo $onDuty ? "On duty" : "Off duty"; ?></span>
                <span>🔔</span>
                <div class="avatar">AH</div>
            </div>
        </header>

        <main class="page-area">

            <?php if (!empty($formErrors)): ?>
                <div class="error">
                    <strong>Please fix these problems:</strong>
                    <ul>
                        <?php foreach ($formErrors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Delivery Queue -->
            <section class="page<?php echo $currentPage == "queue" ? " show" : ""; ?>" id="queue">
                <div class="head">
                    <div>
                        <h2>Delivery Queue</h2>
                        <?php if (count($pending) == 0): ?>
                            <p class="muted">No pending stops. Check your history log.</p>
                        <?php else: ?>
                            <p class="muted"><?php echo count($pending); ?> stop<?php echo count($pending) > 1 ? "s" : ""; ?> ahead. Check the kit, collect payment, then confirm the drop.</p>
                        <?php endif; ?>
                    </div>
                    <span class="pill">LIVE OPERATIONS</span>
                </div>

                <div class="tabs">
                    <button type="button" class="tab active" data-tab="pendingList">Pending drops <b><?php echo count($pending); ?></b></button>
                    <button type="button" class="tab" data-tab="doneList">Completed today <b><?php echo count($completed); ?></b></button>
                    <span class="muted small right">Delivery window · Earliest first</span>
                </div>

                <div class="list show" id="pendingList">
                    <?php if (count($pending) == 0): ?>
                        <div class="card muted">🎉 All drops are completed. Great work!</div>
                    <?php endif; ?>

                    <?php foreach ($pending as $i => $o): ?>
                        <div class="order<?php echo $i == 0 ? " first" : ""; ?>">
                            <div class="o-top">
                                <div>
                                    <span class="o-id"><?php echo htmlspecialchars($o["id"]); ?></span>
                                    <span class="tag<?php echo $i == 0 ? " next" : ""; ?>"><?php echo $i < 2 ? $tagText[$i] : "SCHEDULED"; ?></span>
                                </div>
                                <span class="muted">🕑 <?php echo htmlspecialchars($o["window"]); ?> BDT</span>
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
                                    <span class="pay bk-bg">bKash Paid</span>
                                <?php endif; ?>
                                <div class="note"><?php echo htmlspecialchars($o["note"]); ?><small><?php echo htmlspecialchars($o["dist"]); ?></small></div>
                                <button type="button" class="btn call-btn" data-name="<?php echo htmlspecialchars($o["name"]); ?>">📞 Call</button>
                                <button type="button" class="btn green-btn deliver-btn" data-id="<?php echo htmlspecialchars($o["id"]); ?>" data-name="<?php echo htmlspecialchars($o["name"]); ?>" data-pay="<?php echo htmlspecialchars($o["pay"]); ?>">✓ Mark Delivered</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="list" id="doneList">
                    <?php foreach ($completed as $o): ?>
                        <div class="order done">
                            <div class="o-top">
                                <div>
                                    <span class="o-id"><?php echo htmlspecialchars($o["id"]); ?></span>
                                    <span class="tag">DELIVERED</span>
                                </div>
                                <span class="muted">🕑 <?php echo htmlspecialchars($o["time"]); ?> BDT</span>
                            </div>
                            <div class="o-mid">
                                <div>
                                    <h3><?php echo htmlspecialchars($o["name"]); ?></h3>
                                    <span class="muted small">📍 <?php echo htmlspecialchars($o["area"]); ?></span>
                                </div>
                                <div class="o-item">
                                    <?php echo $o["pay"] == "COD" ? "COD · ৳" . number_format($o["amount"]) : "bKash Paid"; ?>
                                    <small>Rating <?php echo htmlspecialchars($o["rating"]); ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <p class="muted small foot">🛡 Confirm only after handover. Never collect cash for a bKash-paid order.</p>
            </section>

            <!-- Earnings & History Log -->
            <section class="page<?php echo $currentPage == "earnings" ? " show" : ""; ?>" id="earnings">
                <div class="head">
                    <div>
                        <h2>Earnings &amp; History Log</h2>
                        <p class="muted">Every completed handover, rated and reconciled. All amounts in BDT.</p>
                    </div>
                    <span class="pill">DAILY LEDGER</span>
                </div>

                <div class="stats">
                    <div class="card">
                        <p>Today's Rider Commission</p>
                        <strong class="big green">৳<?php echo number_format($totalCommission); ?></strong>
                        <small class="muted"><?php echo $kits; ?> completed kits × ৳<?php echo $commission; ?> per kit</small>
                    </div>
                    <div class="card">
                        <p>Completed Kits</p>
                        <strong class="big"><?php echo $kits; ?></strong>
                        <small class="muted"><?php echo $kits >= $shiftTarget ? "Shift target reached" : "Target today: " . $shiftTarget . " kits"; ?></small>
                    </div>
                    <div class="card">
                        <p>COD Collected</p>
                        <strong class="big">৳<?php echo number_format($codTotal); ?></strong>
                        <small class="muted"><?php echo $codCount; ?> cash orders · bKash excluded</small>
                    </div>
                </div>

                <div class="toolbar">
                    <span class="chip"><b>Today · 02 Nov 2026</b></span>
                    <span class="chip muted"><?php echo $kits; ?> delivered orders</span>
                    <button type="button" class="btn right" id="exportBtn" data-csv="<?php echo htmlspecialchars($csv); ?>">⬇ Export log</button>
                </div>

                <div class="table-box">
                    <table>
                        <thead>
                            <tr>
                                <th>ORDER / CUSTOMER</th>
                                <th>DROP-OFF TIME</th>
                                <th>PAYMENT / CASH</th>
                                <th>RATING</th>
                                <th class="r">COMMISSION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($completed as $o): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($o["id"]); ?>
                                        <small class="cust"><?php echo htmlspecialchars($o["name"]); ?> · <?php echo htmlspecialchars($o["area"]); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($o["time"]); ?> BDT<small>02 Nov 2026 · 1 kit</small></td>
                                    <td>
                                        <?php if ($o["pay"] == "COD"): ?>
                                            <span class="cod">COD · ৳<?php echo number_format($o["amount"]); ?></span><small>Cash collected</small>
                                        <?php else: ?>
                                            <span class="bk">bKash Paid</span><small>Prepaid · ৳0 cash collected</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><b><?php echo htmlspecialchars($o["rating"]); ?></b> <span class="gold"><?php echo $o["rating"] == "—" ? "" : "★"; ?></span></td>
                                    <td class="r"><span class="earn">+৳<?php echo $commission; ?> Earned</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="table-foot">
                        <span class="muted small">Showing all deliveries · Latest drop first</span>
                        <span>Total commission <b class="green">৳<?php echo number_format($totalCommission); ?></b></span>
                    </div>
                </div>

                <div class="two">
                    <div class="card">
                        <h3>🏛 Cash handover summary</h3>
                        <p class="muted small"><?php echo $cashFormula; ?></p>
                        <div class="row small">
                            <span class="muted">Return to dispatch at end of shift</span>
                            <?php if ($handedOver): ?>
                                <span class="status green-bg">Handed over ✓</span>
                            <?php else: ?>
                                <form id="handoverForm" action="process.php" method="POST">
                                    <input type="hidden" name="action" value="handover">
                                    <button type="submit" class="status amber">Handover pending</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card">
                        <h3 class="green">👛 Your commission, kept separate</h3>
                        <p class="muted small">৳<?php echo number_format($totalCommission); ?> earned · Payout to bKash 019•• ••4821</p>
                        <div class="row small">
                            <span class="muted">Daily settlement after cash verification</span>
                            <span class="status green-bg">Accrued today</span>
                        </div>
                    </div>
                </div>
                <p class="muted small foot">ⓘ bKash-paid orders are excluded from COD collected. Customer payments are not rider earnings.</p>
            </section>

            <!-- Rider Profile -->
            <section class="page<?php echo $currentPage == "profile" ? " show" : ""; ?>" id="profile">
                <div class="head">
                    <div>
                        <h2>Rider Profile</h2>
                        <p class="muted">Your rider credentials, delivery coverage and payout preferences.</p>
                    </div>
                    <span class="pill">RIDER ACCOUNT</span>
                </div>

                <div class="profile-grid">
                    <div>
                        <div class="card id-card">
                            <p class="label">OFFICIAL RIDER ID</p>
                            <div class="avatar big-av">AH</div>
                            <h2>Arif Hasan</h2>
                            <p class="muted">TS-RD-0248</p>
                            <span class="status green-bg">Verified delivery partner</span>
                            <div class="split">
                                <div><strong class="big2">4.9 <span class="gold">★</span></strong><small class="muted">Customer rating</small></div>
                                <div><strong class="big2"><?php echo $kitsTotal; ?></strong><small class="muted">Kits Delivered</small></div>
                            </div>
                            <div class="row small"><span class="muted">Delivery partner since</span><span>18 Jan 2025</span></div>
                        </div>

                        <div class="card">
                            <form id="dutyForm" action="process.php" method="POST">
                                <input type="hidden" name="action" value="duty">
                                <div class="row">
                                    <div>
                                        <h3>On-Duty</h3>
                                        <p class="<?php echo $onDuty ? "green" : "muted"; ?> small"><?php echo $onDuty ? "Accepting delivery assignments" : "Not accepting assignments"; ?></p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="dutyToggle" name="onDuty" value="yes"<?php echo $onDuty ? " checked" : ""; ?>>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </form>
                            <span class="error" id="dutyError"></span>
                            <p class="muted small">Current shift: 09:00–18:00 BDT. Finish all assigned drops before going off duty.</p>
                        </div>

                        <div class="card outline">
                            <h3>Need to update your details?</h3>
                            <p class="muted small">Contact dispatch to change your vehicle, coverage or payout account securely.</p>
                            <button type="button" class="btn" id="contactBtn">🎧 Contact dispatch</button>
                        </div>
                    </div>

                    <div>
                        <div class="card">
                            <div class="row"><h3>Personal &amp; contact details</h3><span class="status green-bg">Verified</span></div>
                            <div class="info-grid">
                                <div><small class="muted">Full name</small><p>Arif Hasan</p></div>
                                <div><small class="muted">Mobile number</small><p>01900-004821</p><small class="muted">Sample contact · Not a live rider</small></div>
                                <div><small class="muted">Operating city</small><p>Dhaka, Bangladesh</p></div>
                                <div><small class="muted">Dispatch hub</small><p>Banani · Dhaka North</p></div>
                            </div>
                        </div>

                        <div class="card">
                            <h3>🏍 Delivery zones &amp; vehicle</h3>
                            <small class="muted">Assigned Dhaka delivery zones</small>
                            <div class="tags"><span>Banani</span><span>Gulshan 1 &amp; 2</span><span>Mohakhali DOHS</span></div>
                            <div class="info-grid">
                                <div><small class="muted">Motorcycle</small><p>Bajaj Discover 125</p><small class="muted">Black · 2022</small></div>
                                <div><small class="muted">Registration plate</small><p>Dhaka Metro-LA 45-6721</p><small class="muted">Fictional sample registration</small></div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="row"><h3>bKash payout account</h3><span class="status green-bg">Linked &amp; verified</span></div>
                            <div class="info-grid">
                                <div><small class="muted">Payout number</small><p>019•• ••4821</p><small class="muted">Masked for your security</small></div>
                                <div><small class="muted">Account holder</small><p>Arif Hasan</p><small class="muted">Personal bKash account</small></div>
                            </div>
                            <div class="notice">🔒 Commission settles after daily cash verification. Dispatch will never ask for your bKash PIN or OTP.</div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>

<!-- Confirm delivery popup -->
<div class="overlay" id="deliverOverlay">
    <form class="dialog" id="deliverForm" action="process.php" method="POST" novalidate>
        <input type="hidden" name="action" value="deliver">
        <input type="hidden" name="orderId" id="orderId" value="">
        <button type="button" class="close" data-close="deliverOverlay">&times;</button>
        <h3>Confirm delivery</h3>
        <p class="muted small" id="deliverInfo"></p>

        <div id="cashBox">
            <label for="cashInput">Cash collected (৳)</label>
            <input type="number" id="cashInput" name="cash" placeholder="e.g. 1240">
            <span class="error" id="cashError"></span>
        </div>

        <label for="codeInput">Customer handover code (4 digits)</label>
        <input type="text" id="codeInput" name="code" maxlength="4" placeholder="1234">
        <span class="error" id="codeError"></span>

        <label class="check"><input type="checkbox" id="handedBox" name="handed" value="yes"> I handed the kit to the customer</label>
        <span class="error" id="handedError"></span>

        <button type="submit" class="btn green-btn full">Confirm &amp; Mark Delivered</button>
    </form>
</div>

<!-- Contact dispatch popup -->
<div class="overlay" id="contactOverlay">
    <form class="dialog" id="contactForm" action="process.php" method="POST" novalidate>
        <input type="hidden" name="action" value="contact">
        <button type="button" class="close" data-close="contactOverlay">&times;</button>
        <h3>Contact dispatch</h3>

        <label for="reason">What do you want to change?</label>
        <select id="reason" name="reason">
            <option value="">-- select --</option>
            <option value="Vehicle details">Vehicle details</option>
            <option value="Delivery zones">Delivery zones</option>
            <option value="Payout account">Payout account</option>
        </select>
        <span class="error" id="reasonError"></span>

        <label for="cbPhone">Callback number (BD, 11 digits)</label>
        <input type="text" id="cbPhone" name="phone" placeholder="01XXXXXXXXX">
        <span class="error" id="phoneError"></span>

        <label for="cbMsg">Message (min 10 characters)</label>
        <textarea id="cbMsg" name="message" rows="3"></textarea>
        <span class="error" id="messageError"></span>

        <button type="submit" class="btn green-btn full">Send request</button>
    </form>
</div>

<script src="script.js"></script>
</body>
</html>
