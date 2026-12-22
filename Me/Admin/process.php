<?php
require_once "config.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$action = trim($_POST["action"] ?? "");
$module = "module1";
$message = "";
$success = true;

// 1. Update order status
if ($action === "cycle_status") {
    $module = "module2";
    $order_id = (int) ($_POST["order_id"] ?? 0);
    $current = trim($_POST["current_status"] ?? "");

    if ($current === "Preparing") {
        $next = "On its way";
    } elseif ($current === "On its way") {
        $next = "Delivered";
    } else {
        $next = "Preparing";
    }

    $delivered_at = ($next === "Delivered") ? date("Y-m-d H:i:s") : null;

    $stmt = $conn->prepare("INSERT INTO order_track (order_id, status, delivered_at) VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE status = VALUES(status), delivered_at = VALUES(delivered_at)");
    $stmt->bind_param("iss", $order_id, $next, $delivered_at);
    $stmt->execute();
    $stmt->close();
    $message = "Order status changed to: " . $next;

// 2. Assign delivery man
} elseif ($action === "assign_rider") {
    $module = "module2";
    $order_id = (int) ($_POST["order_id"] ?? 0);
    $rider_id = (int) ($_POST["rider_id"] ?? 0);

    $check = $conn->prepare("SELECT status FROM order_track WHERE order_id = ?");
    $check->bind_param("i", $order_id);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();
    $check->close();

    if ($res && $res["status"] === "Delivered") {
        $message = "Order is already delivered.";
        $success = false;
    } elseif ($rider_id === 0) {
        $message = "Please select a delivery man.";
        $success = false;
    } else {
        $status = "On its way";
        $stmt = $conn->prepare("INSERT INTO order_track (order_id, status, dm_id) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE dm_id = VALUES(dm_id), status = VALUES(status)");
        $stmt->bind_param("isi", $order_id, $status, $rider_id);
        $stmt->execute();
        $stmt->close();
        $message = "Delivery man assigned successfully!";
    }

// 3. Add new jersey
} elseif ($action === "add_jersey") {
    $module = "module3";
    $kit_name = trim($_POST["kit_name"] ?? "");
    $kit_type = trim($_POST["kit_type"] ?? "");
    $caption = trim($_POST["caption"] ?? "");
    $collection = trim($_POST["collection"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $qtys = (int) ($_POST["qtys"] ?? 0);
    $qtym = (int) ($_POST["qtym"] ?? 0);
    $qtyl = (int) ($_POST["qtyl"] ?? 0);
    $qtyxl = (int) ($_POST["qtyxl"] ?? 0);
    $qtyxxl = (int) ($_POST["qtyxxl"] ?? 0);
    $total_units = $qtys + $qtym + $qtyl + $qtyxl + $qtyxxl;

    $image_path = "";
    if (isset($_FILES["jersey_image"]) && $_FILES["jersey_image"]["error"] === 0) {
        $file_name = time() . "_" . basename($_FILES["jersey_image"]["name"]);
        if (move_uploaded_file($_FILES["jersey_image"]["tmp_name"], "uploads/" . $file_name)) {
            $image_path = "Admin/uploads/" . $file_name;
        }
    }

    if ($kit_name === "" || $total_units < 1 || $price === "" || $image_path === "") {
        $message = "Team name, quantity, price, and image are all required.";
        $success = false;
    } else {
        $stmt = $conn->prepare("INSERT INTO jersey_catalogue (kit_name, kit_type, caption, collection, price, qtys, qtym, qtyl, qtyxl, qtyxxl, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssdiiiiis", $kit_name, $kit_type, $caption, $collection, $price, $qtys, $qtym, $qtyl, $qtyxl, $qtyxxl, $image_path);
        $stmt->execute();
        $stmt->close();
        $message = "Jersey added to stock!";
    }

// 4. Restock low sizes (+10)
} elseif ($action === "restock_jersey") {
    $module = "module3";
    $jersey_id = (int) ($_POST["jersey_id"] ?? 0);

    $stmt = $conn->prepare("UPDATE jersey_catalogue SET
        qtys = IF(qtys <= 4, qtys + 10, qtys),
        qtym = IF(qtym <= 4, qtym + 10, qtym),
        qtyl = IF(qtyl <= 4, qtyl + 10, qtyl),
        qtyxl = IF(qtyxl <= 4, qtyxl + 10, qtyxl),
        qtyxxl = IF(qtyxxl <= 4, qtyxxl + 10, qtyxxl)
        WHERE jersey_id = ?");
    $stmt->bind_param("i", $jersey_id);
    $stmt->execute();
    $stmt->close();
    $message = "Low sizes restocked (+10).";

// 5. Delete jersey
} elseif ($action === "delete_jersey") {
    $module = "module3";
    $jersey_id = (int) ($_POST["jersey_id"] ?? 0);

    $stmt = $conn->prepare("DELETE FROM jersey_catalogue WHERE jersey_id = ?");
    $stmt->bind_param("i", $jersey_id);
    $stmt->execute();
    $stmt->close();
    $message = "Jersey deleted.";

} else {
    header("Location: index.php");
    exit();
}

$conn->close();

$_SESSION["message"] = $message;
$_SESSION["module"] = $module;

if ($success) {
    header("Location: success.php");
} else {
    header("Location: index.php?module=" . $module);
}
exit();
