<?php

$name = $_GET["name"] ?? "";
$mobile = $_GET["mobile"] ?? "";
$delivery_zone = $_GET["zone"] ?? "";
$payment_method = $_GET["payment"] ?? "";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Successful</title>
</head>

<body>

<h2>Order Successful</h2>

<p>
    <strong>Customer Name:</strong>
    <?php echo htmlspecialchars($name); ?>
</p>

<p>
    <strong>Mobile Number:</strong>
    <?php echo htmlspecialchars($mobile); ?>
</p>

<p>
    <strong>Delivery Zone:</strong>
    <?php echo htmlspecialchars($delivery_zone); ?>
</p>

<p>
    <strong>Payment Method:</strong>
    <?php echo htmlspecialchars($payment_method); ?>
</p>

<a href="index.php">Place Another Order</a>
<a href="../../Rafi/index.php">Back to Store</a>

</body>
</html>
