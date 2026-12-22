<?php
session_start();

// Only accept form submissions using POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// Store validation errors here
$errors = [];

// Receive form data (a leading # is allowed, e.g. #TS-261102-084)
$orderId = strtoupper(trim($_POST["orderId"] ?? ""));
$orderId = ltrim($orderId, "#");
$trackingId = trim($_POST["trackingId"] ?? "");

// 1. Order ID validation
if ($orderId == "") {
    $errors[] = "Order ID is required.";
} elseif (!preg_match("/^TS-[0-9]{6}-[0-9]{3}$/", $orderId)) {
    $errors[] = "Order ID must look like TS-261102-084.";
}

// 2. Tracking ID validation
if ($trackingId == "") {
    $errors[] = "Tracking ID is required.";
} elseif (!preg_match("/^[0-9]{8}$/", $trackingId)) {
    $errors[] = "Tracking ID must be exactly 8 digits.";
}

// 3. Sample orders (stage = number of completed steps, from 1 to 4)
$orders = [
    "TS-261102-084" => [
        "tracking" => "23458039",
        "item" => "Argentina 2026 Home Jersey",
        "payment" => "Cash on delivery",
        "area" => "Banani, Dhaka",
        "arrival" => "05/11/2026",
        "stage" => 3
    ],
    "TS-261102-089" => [
        "tracking" => "23458040",
        "item" => "Brazil 2026 Home Jersey",
        "payment" => "bKash",
        "area" => "Banani, Dhaka",
        "arrival" => "06/11/2026",
        "stage" => 2
    ],
    "TS-261102-093" => [
        "tracking" => "23458041",
        "item" => "Portugal 2026 Home Jersey",
        "payment" => "Cash on delivery",
        "area" => "Gulshan 1, Dhaka",
        "arrival" => "02/11/2026",
        "stage" => 4
    ],
    "TS-261103-001" => [
        "tracking" => "23458042",
        "item" => "Custom Jersey Set (8 pieces)",
        "payment" => "bKash",
        "area" => "Mohakhali DOHS, Dhaka",
        "arrival" => "12/11/2026",
        "stage" => 1
    ]
];

// 4. Check that the order exists and the tracking ID matches it
if (count($errors) == 0) {
    if (!isset($orders[$orderId]) || $orders[$orderId]["tracking"] !== $trackingId) {
        $errors[] = "No order found with this Order ID and Tracking ID.";
    }
}

// If any validation failed, return to the form
if (count($errors) > 0) {
    $_SESSION["form_errors"] = $errors;
    header("Location: index.php");
    exit();
}

// 5. Store order details for success.php
$order = $orders[$orderId];

$_SESSION["tracked_order"] = [
    "orderId" => $orderId,
    "trackingId" => $trackingId,
    "item" => $order["item"],
    "payment" => $order["payment"],
    "area" => $order["area"],
    "arrival" => $order["arrival"],
    "stage" => $order["stage"]
];

// Redirect to success page
header("Location: success.php");
exit();
?>
