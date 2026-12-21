<?php
require_once "config.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$printFee = 100;
$errors = [];

$zone = $_POST["zone"] ?? "";
$bag = json_decode($_POST["bagData"] ?? "", true);

if (!in_array($zone, ["dhaka", "outside"], true)) {
    $errors[] = "Invalid delivery zone.";
}
if (!is_array($bag) || count($bag) === 0) {
    $errors[] = "Your bag is empty.";
}

$sizeColumns = ["S" => "qtys", "M" => "qtym", "L" => "qtyl", "XL" => "qtyxl", "XXL" => "qtyxxl"];
$items = [];
$subtotal = 0;
$printTotal = 0;
$needed = [];

if (count($errors) == 0) {

    $stmt = $conn->prepare("SELECT kit_name, kit_type, price, image_path, qtys, qtym, qtyl, qtyxl, qtyxxl
                            FROM jersey_catalogue WHERE jersey_id = ?");

    foreach ($bag as $n => $item) {
        $label = "Item " . ($n + 1);
        $qty = (int) ($item["qty"] ?? 0);
        $size = strtoupper(trim($item["size"] ?? ""));

        // Custom studio orders: no 20-piece cap, verify price from DB if id exists
        if (!empty($item["isCustomOrder"])) {
            if ($qty < 1) {
                $errors[] = "$label: quantity must be at least 1.";
                continue;
            }
            $customId = (int) ($item["id"] ?? 0);
            if ($customId > 0) {
                $cStmt = $conn->prepare("SELECT price FROM custom_jersey WHERE id = ?");
                $cStmt->bind_param("i", $customId);
                $cStmt->execute();
                $customRow = $cStmt->get_result()->fetch_assoc();
                $cStmt->close();
                if (!$customRow) {
                    $errors[] = "$label: invalid custom order.";
                    continue;
                }
                $price = (float) $customRow["price"];
            } else {
                $price = (float) ($item["price"] ?? 0);
            }
            if ($price <= 0 || $size === "") {
                $errors[] = "$label: invalid custom order.";
                continue;
            }
            $items[] = [
                "title" => trim($item["title"] ?? "Custom Jersey"),
                "size" => $size,
                "qty" => $qty,
                "price" => $price,
                "custom" => true,
                "print_name" => null,
                "print_number" => null
            ];
            $subtotal += $price * $qty;
            continue;
        }

        if ($qty < 1 || $qty > 20) {
            $errors[] = "$label: quantity must be between 1 and 20.";
            continue;
        }

        $id = (int) ($item["id"] ?? 0);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $jersey = $stmt->get_result()->fetch_assoc();

        if (!$jersey) {
            $errors[] = "$label: this jersey is no longer available. Please remove it.";
            continue;
        }
        if (!isset($sizeColumns[$size])) {
            $errors[] = "$label: invalid size.";
            continue;
        }

        // Stock check (adds up the same jersey and size if it appears twice)
        $key = $id . "|" . $size;
        $needed[$key] = ($needed[$key] ?? 0) + $qty;
        $inStock = (int) $jersey[$sizeColumns[$size]];
        if ($needed[$key] > $inStock) {
            $errors[] = $jersey["kit_name"] . " (" . $size . "): only " . $inStock . " left in stock.";
            continue;
        }

        // Name and number print
        $printName = null;
        $printNumber = null;
        $unitPrice = (float) $jersey["price"];
        if (!empty($item["hasPrint"])) {
            $printName = strtoupper(trim($item["printName"] ?? ""));
            $printNumber = trim($item["printNumber"] ?? "");

            if (!preg_match("/^[A-Z .\-]{1,14}$/", $printName)) {
                $errors[] = $jersey["kit_name"] . ": player name must be 1-14 letters.";
                continue;
            }
            if (!preg_match("/^[0-9]{1,2}$/", $printNumber)) {
                $errors[] = $jersey["kit_name"] . ": player number must be 1-2 digits.";
                continue;
            }
            $printTotal += $printFee * $qty;
            $unitPrice += $printFee;
        }

        // Price always comes from the database
        $price = (float) $jersey["price"];
        $subtotal += $price * $qty;
        $items[] = [
            "jersey_id" => $id,
            "title" => $jersey["kit_name"] . " (" . $jersey["kit_type"] . ")",
            "size" => $size,
            "qty" => $qty,
            "price" => $unitPrice,
            "custom" => false,
            "print_name" => $printName,
            "print_number" => $printNumber
        ];
    }

    $stmt->close();
}

$conn->close();

if (count($errors) > 0) {
    $_SESSION["errors"] = $errors;
    header("Location: index.php");
    exit();
}

$merch = $subtotal + $printTotal;
if ($zone === "outside") {
    $delivery = 130;
} else {
    $delivery = 0;
}

$_SESSION["checkout"] = [
    "items" => $items,
    "zone" => $zone,
    "subtotal" => $subtotal,
    "print_total" => $printTotal,
    "delivery" => $delivery,
    "grand_total" => $merch + $delivery
];

// Require login before proceeding to payment
if (!isset($_SESSION["role"])) {
    $_SESSION["redirect_after_login"] = "../Me/Cart/success.php";
    header("Location: ../../Rafi/signin.html");
    exit();
}

header("Location: success.php");
exit();
