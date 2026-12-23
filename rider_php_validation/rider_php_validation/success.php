<?php
session_start();

if (!isset($_SESSION["completed_action"])) {
    header("Location: index.php");
    exit();
}

$result = $_SESSION["completed_action"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Confirmed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card success-box">
    <h2>Delivery Confirmed!</h2>
    <p class="muted">The order has been marked as Delivered in the database.</p>

    <p><strong>Order:</strong> <?php echo htmlspecialchars($result["id"]); ?></p>
    <p><strong>Customer:</strong> <?php echo htmlspecialchars($result["name"]); ?></p>
    <p><strong>Payment:</strong> <?php echo htmlspecialchars($result["pay"]); ?></p>
    <p><strong>Cash Collected:</strong> <?php echo $result["pay"] == "COD" ? "৳" . number_format($result["amount"]) : "No cash to collect"; ?></p>
    <p><strong>Earning:</strong> ৳<?php echo number_format($result["earning"]); ?></p>

    <a href="index.php?page=queue" class="btn green-btn">Back to Delivery Man Workspace</a>
</div>
</body>
</html>
<?php
unset($_SESSION["completed_action"]);
?>
