<?php
session_start();
date_default_timezone_set("Asia/Dhaka");

// Only accept form submissions using POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// The sample data is created by index.php
if (!isset($_SESSION["pending"])) {
    header("Location: index.php");
    exit();
}

// Store validation errors here
$errors = [];

$phone = "";           // notun
$message = "";         // notun
$wantDuty = false;     // notun

// Receive the form action and choose the page to return to
$action = $_POST["action"] ?? "";
$backPage = "queue";

if ($action == "deliver") {
    // 1. Confirm delivery validation
    $orderId = trim($_POST["orderId"] ?? "");
    $cash = trim($_POST["cash"] ?? "");
    $code = trim($_POST["code"] ?? "");
    $handed = $_POST["handed"] ?? "";

    // Find the order in the pending queue
    $orderIndex = -1;
    foreach ($_SESSION["pending"] as $index => $item) {
        if ($item["id"] == $orderId) {
            $orderIndex = $index;
        }
    }

    if ($orderIndex == -1) {
        $errors[] = "This order is not in the pending queue.";
    } else {
        $order = $_SESSION["pending"][$orderIndex];

        // Cash is checked only for COD orders
        if ($order["pay"] == "COD") {
            if ($cash == "") {
                $errors[] = "Enter the cash amount you collected.";
            } elseif (!preg_match("/^[0-9]+$/", $cash)) {
                $errors[] = "Cash collected must be a whole number.";
            } elseif ((int)$cash != $order["amount"]) {
                $errors[] = "Cash amount must be exactly ৳" . number_format($order["amount"]) . ".";
            }
        }

        if (!preg_match("/^[0-9]{4}$/", $code)) {
            $errors[] = "Handover code must be 4 digits.";
        } elseif ($code != $order["code"]) {
            $errors[] = "Wrong handover code (sample code: " . $order["code"] . ").";
        }

        if ($handed != "yes") {
            $errors[] = "Please confirm that you handed the kit to the customer.";
        }
    }
} elseif ($action == "contact") {
    // 2. Contact dispatch validation
    $backPage = "profile";
    $reason = $_POST["reason"] ?? "";
    $phone = trim($_POST["phone"] ?? "");
    $message = trim($_POST["message"] ?? "");

    $allowedReasons = ["Vehicle details", "Delivery zones", "Payout account"];

    if (!in_array($reason, $allowedReasons, true)) {
        $errors[] = "Please select a valid reason.";
    }

    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors[] = "Enter a valid 11-digit Bangladesh mobile number.";
    }

    if (strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters.";
    }
} elseif ($action == "handover") {
    // 3. Cash handover check
    $backPage = "earnings";

    if (count($_SESSION["pending"]) > 0) {
        $errors[] = "Finish all pending drops before handing over cash.";
    }
} elseif ($action == "duty") {
    // 4. On-duty switch check
    $backPage = "profile";
    $wantDuty = isset($_POST["onDuty"]);

    if (!$wantDuty && count($_SESSION["pending"]) > 0) {
        $errors[] = "You still have " . count($_SESSION["pending"]) . " pending drop(s). Finish them before going off duty.";
    }
} else {
    $errors[] = "Invalid request.";
}

// If any validation failed, return to the page
if (count($errors) > 0) {
    $_SESSION["form_errors"] = $errors;
    header("Location: index.php?page=" . $backPage);
    exit();
}

// 5. Save the changes after validation succeeds
if ($action == "deliver") {
    // Area is the second last part of the address
    $parts = explode(",", $order["addr"]);
    $area = trim($parts[count($parts) - 2]);

    // Move the order from pending to completed (latest first)
    array_unshift($_SESSION["completed"], [
        "id" => $order["id"],
        "name" => $order["name"],
        "area" => $area,
        "time" => date("H:i"),
        "pay" => $order["pay"],
        "amount" => $order["amount"],
        "rating" => "—"
    ]);
    array_splice($_SESSION["pending"], $orderIndex, 1);
    $_SESSION["kitsTotal"]++;

    // Store details for success.php
    $_SESSION["completed_action"] = [
        "type" => "delivery",
        "page" => "queue",
        "id" => $order["id"],
        "name" => $order["name"],
        "pay" => $order["pay"],
        "amount" => $order["amount"],
        "time" => date("H:i")
    ];

    header("Location: success.php");
    exit();
}

if ($action == "contact") {
    // Store details for success.php
    $_SESSION["completed_action"] = [
        "type" => "contact",
        "page" => "profile",
        "reason" => $reason,
        "phone" => $phone,
        "message" => $message
    ];

    header("Location: success.php");
    exit();
}

if ($action == "handover") {
    $_SESSION["handedOver"] = true;
}

if ($action == "duty") {
    $_SESSION["onDuty"] = $wantDuty;
}

// Handover and duty changes go straight back to the workspace
header("Location: index.php?page=" . $backPage);
exit();
?>
