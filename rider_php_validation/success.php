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
    <title>Request Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card success-box">
    <?php if ($result["type"] == "delivery"): ?>
        <h2>Delivery Confirmed!</h2>
        <p class="muted">Your form passed PHP validation successfully.</p>

        <p><strong>Order:</strong> <?php echo htmlspecialchars($result["id"]); ?></p>
        <p><strong>Customer:</strong> <?php echo htmlspecialchars($result["name"]); ?></p>
        <p><strong>Payment:</strong> <?php echo htmlspecialchars($result["pay"]); ?></p>
        <p><strong>Cash Collected:</strong> <?php echo $result["pay"] == "COD" ? "৳" . number_format($result["amount"]) : "No cash to collect"; ?></p>
        <p><strong>Delivered At:</strong> <?php echo htmlspecialchars($result["time"]); ?> BDT</p>
    <?php else: ?>
        <h2>Request Sent to Dispatch!</h2>
        <p class="muted">Your form passed PHP validation successfully.</p>

        <p><strong>Reason:</strong> <?php echo htmlspecialchars($result["reason"]); ?></p>
        <p><strong>Callback Number:</strong> <?php echo htmlspecialchars($result["phone"]); ?></p>
        <p><strong>Message:</strong> <?php echo htmlspecialchars($result["message"]); ?></p>
    <?php endif; ?>

    <a href="index.php?page=<?php echo htmlspecialchars($result["page"]); ?>" class="btn green-btn">Back to Rider Workspace</a>
</div>
</body>
</html>
<?php
// Remove the stored result after displaying it
unset($_SESSION["completed_action"]);
?>
