<?php
require "db.php";
header("Content-Type: application/json");

$result = mysqli_query($conn, "SELECT * FROM added_jerseys ORDER BY id DESC");
$jerseys = [];

while ($row = mysqli_fetch_assoc($result)) {
    $jerseys[] = [
        "id"      => (int)$row["id"],
        "name"    => $row["team_name"],
        "kit"     => $row["kit_type"],
        "price"   => (int)$row["price"],
        "caption" => $row["caption"],
        "tag"     => $row["tag"],
        "image"   => "../" . $row["image_path"],
        "sizes"   => [
            "S"   => (int)$row["quantity_s"],
            "M"   => (int)$row["quantity_m"],
            "L"   => (int)$row["quantity_l"],
            "XL"  => (int)$row["quantity_xl"],
            "XXL" => (int)$row["quantity_xxl"]
        ]
    ];
}

echo json_encode($jerseys);
?>