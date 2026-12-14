<?php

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
    }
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
