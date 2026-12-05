<?php
require "db.php";
header("Content-Type: application/json");

$name    = trim($_POST["name"] ?? "");
$kit     = $_POST["kit"] ?? "Home";
$price   = (int)($_POST["price"] ?? 0);
$caption = trim($_POST["caption"] ?? "");
$tag     = $_POST["tag"] ?? "TRENDING";
$s       = max(0, (int)($_POST["qtyS"] ?? 0));
$m       = max(0, (int)($_POST["qtyM"] ?? 0));
$l       = max(0, (int)($_POST["qtyL"] ?? 0));
$xl      = max(0, (int)($_POST["qtyXL"] ?? 0));
$xxl     = max(0, (int)($_POST["qtyXXL"] ?? 0));

$totalUnits = $s + $m + $l + $xl + $xxl;

if ($name === "" || $totalUnits < 1 || $price < 100 || !isset($_FILES["image"]) || $_FILES["image"]["error"] !== 0) {
    echo json_encode(["ok" => false, "error" => "Fill in team name, at least 1 size quantity, price (100+), and image."]);
    exit;
}

if (!is_dir("uploads")) {
    mkdir("uploads", 0777, true);
}

$ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
$fileName = "kit_" . time() . "." . $ext;
$imagePath = "uploads/" . $fileName;

if (!move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)) {
    echo json_encode(["ok" => false, "error" => "Failed to save image file."]);
    exit;
}

$sql = "INSERT INTO added_jerseys
        (team_name, kit_type, quantity_s, quantity_m, quantity_l, quantity_xl, quantity_xxl, price, caption, tag, image_path)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssiiiiiisss", $name, $kit, $s, $m, $l, $xl, $xxl, $price, $caption, $tag, $imagePath);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["ok" => true]);
} else {
    echo json_encode(["ok" => false, "error" => "Database insert failed."]);
}
?>