<?php
session_start();
require_once "config.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"] ?? "";
    $mobile = $_POST["mobile"] ?? "";
    $address = $_POST["address"] ?? "";
    $delivery_zone = $_POST["delivery_zone"] ?? "";
    $payment_method = $_POST["payment_method"] ?? "";

    if (empty($name)) {
        $errors[] = "Full Name is required.";
    }

    if (empty($mobile)) {
        $errors[] = "Mobile Number is required.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $mobile)) {
        $errors[] = "Please enter a valid Bangladesh mobile number.";
    }

    if (empty($address)) {
        $errors[] = "Full Address is required.";
    }

    if (empty($delivery_zone)) {
        $errors[] = "Please select your delivery zone.";
    } elseif (!in_array($delivery_zone, ["Inside Dhaka", "Outside Dhaka"])) {
        $errors[] = "Invalid delivery zone selected.";
    }

    if (empty($payment_method)) {
        $errors[] = "Please select a payment method.";
    } elseif (!in_array($payment_method, ["Cash COD", "bKash", "Nagad"])) {
        $errors[] = "Invalid payment method selected.";
    }

    if (count($errors) == 0) {

        $deliveryCharge = 0.00;
        if ($delivery_zone === "Outside Dhaka") {
            $deliveryCharge = 130.00;
        }

        // Save cart items into customer_order first
        if (isset($_SESSION["checkout"]) && !empty($_SESSION["checkout"]["items"])) {
            $orderStmt = $conn->prepare(
                "INSERT INTO customer_order (cust_name, address, phone, kit_name, size, name_print, price, delivery_charge)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            foreach ($_SESSION["checkout"]["items"] as $item) {
                $kitName = $item["title"];
                $size = $item["size"];
                $itemPrice = (float) $item["price"] * (int) $item["qty"];
                $namePrint = "";
                if (!empty($item["print_name"]) || !empty($item["print_number"])) {
                    $namePrint = trim(($item["print_name"] ?? "") . " #" . ($item["print_number"] ?? ""));
                }

                $orderStmt->bind_param("ssssssdd", $name, $address, $mobile, $kitName, $size, $namePrint, $itemPrice, $deliveryCharge);
                $orderStmt->execute();
            }

            $orderStmt->close();
        }

        // Get the latest existing order_id from customer_order
        $result = $conn->query("SELECT order_id FROM customer_order ORDER BY order_id DESC LIMIT 1");
        if ($result && $row = $result->fetch_assoc()) {
            $order_id = $row["order_id"];
        } else {
            die("Error: No orders exist in customer_order table yet.");
        }

        $merchTotal = 0.00;
        if (isset($_SESSION["checkout"])) {
            $merchTotal = (float) $_SESSION["checkout"]["subtotal"] + (float) $_SESSION["checkout"]["print_total"];
        }
        $amount = $merchTotal + $deliveryCharge;

        $stmt = $conn->prepare(
            "INSERT INTO payment (cust_name, order_id, method, number, amount, address)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sissds", $name, $order_id, $payment_method, $mobile, $amount, $address);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();

            header(
                "Location: success.php?name=" .
                urlencode($name) .
                "&mobile=" .
                urlencode($mobile) .
                "&zone=" .
                urlencode($delivery_zone) .
                "&payment=" .
                urlencode($payment_method)
            );
            exit();
        } else {
            $errors[] = "Order could not be saved. Please try again.";
            $stmt->close();
        }
    }

    $conn->close();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Validation Result</title>
</head>
<body>

<h2>Payment Validation Result</h2>

<?php

if (count($errors) > 0) {

    echo "<h3>Order Failed</h3>";

    foreach ($errors as $error) {

        echo "<p>" . htmlspecialchars($error) . "</p>";

    }

    echo '<a href="index.php">Go Back</a>';

} else {

    echo "<p>Order submitted successfully.</p>";

}

?>

</body>
</html>
