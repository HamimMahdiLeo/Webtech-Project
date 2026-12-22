<?php
session_start();
require_once __DIR__ . "/config.php";
/** @var mysqli $conn */

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "delivery_man" || !isset($_SESSION["dm_id"])) {
    header("Location: ../../Rafi/signin.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$action = $_POST["action"] ?? "";

if ($action == "deliver") {
    $orderId = (int)($_POST["orderId"] ?? 0);

    if ($orderId > 0) {
        $dmId = (int)$_SESSION["dm_id"];

        $infoStmt = mysqli_prepare($conn, "
            SELECT
                co.order_id,
                co.cust_name,
                co.price,
                co.delivery_charge,
                p.method AS pay_method
            FROM customer_order co
            LEFT JOIN payment p ON p.payment_id = (
                SELECT MAX(p2.payment_id) FROM payment p2 WHERE p2.order_id = co.order_id
            )
            WHERE co.order_id = ?
            LIMIT 1
        ");
        mysqli_stmt_bind_param($infoStmt, "i", $orderId);
        mysqli_stmt_execute($infoStmt);
        $infoRes = mysqli_stmt_get_result($infoStmt);
        $order = mysqli_fetch_assoc($infoRes);
        mysqli_stmt_close($infoStmt);

        if ($order) {
            $stmt = mysqli_prepare($conn, "
                INSERT INTO order_track (order_id, status, dm_id)
                VALUES (?, 'Delivered', ?)
                ON DUPLICATE KEY UPDATE status = 'Delivered', dm_id = VALUES(dm_id)
            ");
            mysqli_stmt_bind_param($stmt, "ii", $orderId, $dmId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            $method = trim($order["pay_method"] ?? "");
            $isCod = ($method === "" || stripos($method, "cod") !== false);
            $payLabel = $isCod ? "COD" : $method;
            $deliveryCharge = (float)$order["delivery_charge"];
            $amount = $isCod ? ((float)$order["price"] + $deliveryCharge) : 0;

            $_SESSION["completed_action"] = [
                "id" => "#TS-" . $orderId,
                "name" => $order["cust_name"],
                "pay" => $payLabel,
                "amount" => $amount,
                "earning" => $deliveryCharge
            ];

            header("Location: success.php");
            exit();
        }
    }
}

header("Location: index.php?page=queue");
exit();
?>
