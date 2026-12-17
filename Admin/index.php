<?php
require_once "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";
$active_module = "module1";

// Keep the same tab after refresh
if (isset($_GET["module"])) {
    if ($_GET["module"] === "module2" || $_GET["module"] === "module3") {
        $active_module = $_GET["module"];
    }
}

// Show the saved message only once
if (isset($_SESSION["message"])) {
    $message = $_SESSION["message"];
    unset($_SESSION["message"]);
}

// If a form was submitted, save it
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = trim($_POST["action"]);

    // 1. Update order status
    if ($action === "cycle_status") {
        $active_module = "module2";
        $order_id = trim($_POST["order_id"]);
        $current = trim($_POST["current_status"]);

        if ($current === "Preparing") {
            $next = "On its way";
        } elseif ($current === "On its way") {
            $next = "Delivered";
        } else {
            $next = "Preparing";
        }

        if ($next === "Delivered") {
            $stmt = $conn->prepare("UPDATE orders SET status = ?, delivered_at = NOW() WHERE id = ?");
        } else {
            $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        }
        $stmt->bind_param("si", $next, $order_id);
        $stmt->execute();
        $stmt->close();
    }

    // 2. Assign delivery man
    if ($action === "assign_rider") {
        $active_module = "module2";
        $order_id = trim($_POST["order_id"]);
        $rider_id = trim($_POST["rider_id"]);

        if ($rider_id === "0" || $rider_id === "") {
            $message = "Please select a delivery man.";
        } else {
            $status = "On its way";
            $stmt = $conn->prepare("UPDATE orders SET rider_id = ?, status = ? WHERE id = ?");
            $stmt->bind_param("isi", $rider_id, $status, $order_id);
            $stmt->execute();
            $stmt->close();
            $message = "Delivery man assigned successfully!";
        }
    }

    // 3. Add new jersey
    if ($action === "add_jersey") {
        $active_module = "module3";
        $team_name = trim($_POST["team_name"]);
        $kit_type = trim($_POST["kit_type"]);
        $caption = trim($_POST["caption"]);
        $collection_tag = trim($_POST["collection_tag"]);
        $price = trim($_POST["price"]);
        $qty_s = (int) $_POST["qty_s"];
        $qty_m = (int) $_POST["qty_m"];
        $qty_l = (int) $_POST["qty_l"];
        $qty_xl = (int) $_POST["qty_xl"];
        $qty_xxl = (int) $_POST["qty_xxl"];
        $total_units = $qty_s + $qty_m + $qty_l + $qty_xl + $qty_xxl;

        $image_path = "";
        if ($_FILES["jersey_image"]["error"] === 0) {
            $file_name = time() . "_" . basename($_FILES["jersey_image"]["name"]);
            if (move_uploaded_file($_FILES["jersey_image"]["tmp_name"], "uploads/" . $file_name)) {
                $image_path = "Admin/uploads/" . $file_name;
            }
        }

        if ($team_name === "" || $total_units < 1 || $price === "" || $image_path === "") {
            $message = "Team name, quantity, price, and image are all required.";
        } else {
            $stmt = $conn->prepare("INSERT INTO jerseys (team_name, kit_type, caption, collection_tag, price, qty_s, qty_m, qty_l, qty_xl, qty_xxl, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssdiiiiis", $team_name, $kit_type, $caption, $collection_tag, $price, $qty_s, $qty_m, $qty_l, $qty_xl, $qty_xxl, $image_path);
            $stmt->execute();
            $stmt->close();
            $message = "Jersey added to stock!";
        }
    }

    // 4. Restock low sizes (+10)
    if ($action === "restock_jersey") {
        $active_module = "module3";
        $jersey_id = trim($_POST["jersey_id"]);

        $stmt = $conn->prepare("UPDATE jerseys SET
            qty_s = IF(qty_s <= 4, qty_s + 10, qty_s),
            qty_m = IF(qty_m <= 4, qty_m + 10, qty_m),
            qty_l = IF(qty_l <= 4, qty_l + 10, qty_l),
            qty_xl = IF(qty_xl <= 4, qty_xl + 10, qty_xl),
            qty_xxl = IF(qty_xxl <= 4, qty_xxl + 10, qty_xxl)
            WHERE id = ?");
        $stmt->bind_param("i", $jersey_id);
        $stmt->execute();
        $stmt->close();
    }

    // 5. Delete jersey
    if ($action === "delete_jersey") {
        $active_module = "module3";
        $jersey_id = trim($_POST["jersey_id"]);

        $stmt = $conn->prepare("DELETE FROM jerseys WHERE id = ?");
        $stmt->bind_param("i", $jersey_id);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect so refresh does not submit the form again
    $_SESSION["message"] = $message;
    header("Location: " . $_SERVER["PHP_SELF"] . "?module=" . $active_module);
    exit;
}

// Sales reports
$total_revenue = 0;
$result = $conn->query("SELECT total FROM orders WHERE status = 'Delivered'");
while ($row = $result->fetch_assoc()) {
    $total_revenue += $row["total"];
}

$completed_kits = 0;
$categories = [
    "WORLD CUP COLLECTION" => 0,
    "CLUB COLLECTION" => 0,
    "TRENDING" => 0,
    "RETRO" => 0
];
$result = $conn->query("SELECT oi.category, oi.unit_price, oi.quantity FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.status = 'Delivered'");
while ($row = $result->fetch_assoc()) {
    $completed_kits += $row["quantity"];
    if (isset($categories[$row["category"]])) {
        $categories[$row["category"]] += $row["unit_price"] * $row["quantity"];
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
$result = $conn->query("SELECT payment_method, total FROM orders");
while ($row = $result->fetch_assoc()) {
    if (isset($payments[$row["payment_method"]])) {
        $payments[$row["payment_method"]] += $row["total"];
    }
}

// Orders, delivery men and stock
$orders = $conn->query("SELECT o.id, o.order_code, o.customer_name, o.address, o.total, o.status, o.rider_id, oi.jersey_title, oi.size, oi.print_name, oi.print_number FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id ORDER BY o.id DESC")->fetch_all(MYSQLI_ASSOC);
$riders = $conn->query("SELECT id, full_name FROM delivery_man ORDER BY full_name ASC")->fetch_all(MYSQLI_ASSOC);
$stock = $conn->query("SELECT * FROM jerseys ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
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

        <a href="../Dashboard/index.html" class="exit-link">&larr; Exit Admin</a>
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

                            $printText = "-";
                            if ($ord["print_name"]) {
                                $printText = $ord["print_name"];
                                if ($ord["print_number"] !== null && $ord["print_number"] !== "") {
                                    $printText .= " #" . $ord["print_number"];
                                }
                            }
                            ?>
                            <tr>
                                <td class="ord-id"><?php echo htmlspecialchars($ord["order_code"]); ?></td>
                                <td><?php echo htmlspecialchars($ord["customer_name"] . " (" . $ord["address"] . ")"); ?></td>
                                <td><?php echo htmlspecialchars($ord["jersey_title"] . " (" . $ord["size"] . ")"); ?></td>
                                <td><?php echo htmlspecialchars($printText); ?></td>
                                <td>&#2547;<?php echo number_format($ord["total"]); ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="cycle_status">
                                        <input type="hidden" name="order_id" value="<?php echo $ord["id"]; ?>">
                                        <input type="hidden" name="current_status" value="<?php echo htmlspecialchars($ord["status"]); ?>">
                                        <button type="submit" class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($ord["status"]); ?></button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" class="assign-form">
                                        <input type="hidden" name="action" value="assign_rider">
                                        <input type="hidden" name="order_id" value="<?php echo $ord["id"]; ?>">
                                        <select name="rider_id" class="rider-select">
                                            <option value="0">Select</option>
                                            <?php foreach ($riders as $r): ?>
                                                <option value="<?php echo $r["id"]; ?>" <?php if ($ord["rider_id"] == $r["id"]) { echo "selected"; } ?>><?php echo htmlspecialchars($r["full_name"]); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="badge done">Assign</button>
                                    </form>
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

                    <form id="addJerseyForm" method="POST" enctype="multipart/form-data" autocomplete="off" novalidate>
                        <input type="hidden" name="action" value="add_jersey">

                        <div class="form-group">
                            <label for="kitName">Team Name</label>
                            <input type="text" id="kitName" name="team_name" placeholder="e.g. Brazil 26/27">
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
                                <div><small>S</small><input type="number" id="qtyS" name="qty_s" min="0" value="0"></div>
                                <div><small>M</small><input type="number" id="qtyM" name="qty_m" min="0" value="0"></div>
                                <div><small>L</small><input type="number" id="qtyL" name="qty_l" min="0" value="0"></div>
                                <div><small>XL</small><input type="number" id="qtyXL" name="qty_xl" min="0" value="0"></div>
                                <div><small>XXL</small><input type="number" id="qtyXXL" name="qty_xxl" min="0" value="0"></div>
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
                            <select id="kitTag" name="collection_tag">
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
                        $sizes = [$item["qty_s"], $item["qty_m"], $item["qty_l"], $item["qty_xl"], $item["qty_xxl"]];
                        $total = array_sum($sizes);
                        $isLow = min($sizes) <= 4;
                        ?>
                        <div class="stock-row">
                            <div class="name">
                                <?php echo htmlspecialchars($item["team_name"] . " (" . $item["kit_type"] . ")"); ?> &mdash; &#2547;<?php echo number_format($item["price"]); ?>
                                <small class="<?php if ($isLow) { echo 'low'; } ?>">
                                    S:<?php echo $item["qty_s"]; ?> | M:<?php echo $item["qty_m"]; ?> | L:<?php echo $item["qty_l"]; ?> | XL:<?php echo $item["qty_xl"]; ?> | XXL:<?php echo $item["qty_xxl"]; ?> (Total: <?php echo $total; ?>)
                                </small>
                            </div>
                            <?php if ($isLow): ?>
                                <form method="POST">
                                    <input type="hidden" name="action" value="restock_jersey">
                                    <input type="hidden" name="jersey_id" value="<?php echo $item["id"]; ?>">
                                    <button type="submit">Restock +10</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST">
                                <input type="hidden" name="action" value="delete_jersey">
                                <input type="hidden" name="jersey_id" value="<?php echo $item["id"]; ?>">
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