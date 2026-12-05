<?php
require "db.php";
header("Content-Type: application/json");

$id = (int)($_POST["id"] ?? 0);

// Remove saved image file if it exists
$getStmt = mysqli_prepare($conn, "SELECT image_path FROM added_jerseys WHERE id = ?");
mysqli_stmt_bind_param($getStmt, "i", $id);
mysqli_stmt_execute($getStmt);
$res = mysqli_stmt_get_result($getStmt);

if ($row = mysqli_fetch_assoc($res)) {
    if (file_exists($row["image_path"])) {
        unlink($row["image_path"]);
    }
}

$delStmt = mysqli_prepare($conn, "DELETE FROM added_jerseys WHERE id = ?");
mysqli_stmt_bind_param($delStmt, "i", $id);
mysqli_stmt_execute($delStmt);

echo json_encode(["ok" => true]);
?>