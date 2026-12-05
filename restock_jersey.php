<?php
require "db.php";
header("Content-Type: application/json");

$id = (int)($_POST["id"] ?? 0);

$sql = "UPDATE added_jerseys
        SET quantity_s   = IF(quantity_s <= 4, quantity_s + 10, quantity_s),
            quantity_m   = IF(quantity_m <= 4, quantity_m + 10, quantity_m),
            quantity_l   = IF(quantity_l <= 4, quantity_l + 10, quantity_l),
            quantity_xl  = IF(quantity_xl <= 4, quantity_xl + 10, quantity_xl),
            quantity_xxl = IF(quantity_xxl <= 4, quantity_xxl + 10, quantity_xxl)
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

echo json_encode(["ok" => true]);
?>