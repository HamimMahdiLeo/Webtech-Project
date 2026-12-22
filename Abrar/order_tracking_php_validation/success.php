<?php
session_start();

if (!isset($_SESSION["tracked_order"])) {
    header("Location: index.php");
    exit();
}

$order = $_SESSION["tracked_order"];

// The four delivery steps
$steps = [
    ["name" => "Order Confirmed", "icon" => "📋"],
    ["name" => "Order Shipped", "icon" => "📦"],
    ["name" => "Out for Delivery", "icon" => "🚚"],
    ["name" => "Order Delivered", "icon" => "🏠"]
];

$lastStep = count($steps) - 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card tracker">
    <h2 class="brand">THREADED<span> STORIES</span></h2>

    <div class="info-row">
        <p class="order-id">🛒 Order ID : <strong>#<?php echo htmlspecialchars($order["orderId"]); ?></strong></p>
        <div class="info-right">
            <p>Expected Arrival <span class="pill blue"><?php echo htmlspecialchars($order["arrival"]); ?></span></p>
            <p>Tracking ID <span class="pill red"><?php echo htmlspecialchars($order["trackingId"]); ?></span></p>
        </div>
    </div>

    <div class="track">
        <?php foreach ($steps as $i => $step): ?>
            <div class="step<?php echo $i < $order["stage"] ? " done" : ""; ?>">
                <div class="dot-row">
                    <span class="dot">✓</span>
                    <?php if ($i < $lastStep): ?>
                        <span class="line<?php echo $i + 1 < $order["stage"] ? " done" : ""; ?>"></span>
                    <?php endif; ?>
                </div>
                <div class="step-label">
                    <span class="icon"><?php echo $step["icon"]; ?></span>
                    <span class="name"><?php echo htmlspecialchars($step["name"]); ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <p class="status-text">Current status: <strong><?php echo htmlspecialchars($steps[$order["stage"] - 1]["name"]); ?></strong></p>

    <h3>Order Details</h3>
    <table class="chart">
        <tr><th>Item</th><td><?php echo htmlspecialchars($order["item"]); ?></td></tr>
        <tr><th>Payment</th><td><?php echo htmlspecialchars($order["payment"]); ?></td></tr>
        <tr><th>Delivery area</th><td><?php echo htmlspecialchars($order["area"]); ?></td></tr>
    </table>

    <a href="index.php" class="signin-link">Track Another Order</a>
</div>
</body>
</html>
<?php
// Remove the stored order after displaying it
unset($_SESSION["tracked_order"]);
?>
