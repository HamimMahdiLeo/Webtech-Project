<?php
session_start();

// Only accept form submissions using POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// Store validation errors here
$errors = [];

// Receive normal form data
$teamName = trim($_POST["teamName"] ?? "");
$jerseyAmount = trim($_POST["jerseyAmount"] ?? "");
$fabric = $_POST["fabric"] ?? "";
$players = $_POST["players"] ?? [];

// 1. Team name validation
if ($teamName == "") {
    $errors[] = "Team name is required.";
} elseif (strlen($teamName) < 3) {
    $errors[] = "Team name must be at least 3 characters.";
} elseif (!preg_match("/^[A-Za-z0-9 ]+$/", $teamName)) {
    $errors[] = "Team name can contain only letters, numbers and spaces.";
}

// 2. Jersey amount validation
if ($jerseyAmount == "" || !filter_var($jerseyAmount, FILTER_VALIDATE_INT)) {
    $errors[] = "Enter a valid number of jerseys.";
} elseif ((int)$jerseyAmount < 8) {
    $errors[] = "Minimum order is 8 jerseys.";
}

// 3. Fabric validation
$allowedFabrics = ["box_mesh", "pp_mesh", "leaf_jacquard", "cube_jacquard"];

if (!in_array($fabric, $allowedFabrics, true)) {
    $errors[] = "Please select a valid fabric.";
}

// 4. Squad list validation
if (!is_array($players)) {
    $players = [];
    $errors[] = "Invalid squad list.";
}

if (count($players) < 8) {
    $errors[] = "At least 8 player rows are required.";
}

if (filter_var($jerseyAmount, FILTER_VALIDATE_INT) !== false &&
    (int)$jerseyAmount !== count($players)) {
    $errors[] = "Number of jerseys must match the number of players in the squad list.";
}

$usedNumbers = [];
$cleanPlayers = [];

foreach ($players as $index => $player) {
    $rowNumber = $index + 1;
    $playerName = trim($player["name"] ?? "");
    $playerNumber = trim($player["number"] ?? "");
    $size = $player["size"] ?? "";
    $gk = isset($player["gk"]) && $player["gk"] === "yes" ? 1 : 0;
    $sleeve = $player["sleeve"] ?? "";

    if ($playerName == "") {
        $errors[] = "Row $rowNumber: player name is required.";
    } elseif (!preg_match("/^[A-Za-z .]+$/", $playerName)) {
        $errors[] = "Row $rowNumber: player name can contain only letters, spaces and dots.";
    }

    if ($playerNumber == "" || !preg_match("/^[0-9]{1,2}$/", $playerNumber)) {
        $errors[] = "Row $rowNumber: player number must be between 0 and 99.";
    } elseif (in_array($playerNumber, $usedNumbers, true)) {
        $errors[] = "Row $rowNumber: player number $playerNumber is already used.";
    } else {
        $usedNumbers[] = $playerNumber;
    }

    if (!in_array($size, ["S", "M", "L", "XL", "XXL"], true)) {
        $errors[] = "Row $rowNumber: select a valid size.";
    }

    if (!in_array($sleeve, ["half", "full"], true)) {
        $errors[] = "Row $rowNumber: select a valid sleeve type.";
    }

    $cleanPlayers[] = [
        "name" => $playerName,
        "number" => $playerNumber,
        "size" => $size,
        "gk" => $gk,
        "sleeve" => $sleeve
    ];
}

// 5. Check uploaded image files
$allowedMimeTypes = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];
$maxFileSize = 5 * 1024 * 1024; // 5 MB

function checkImageUpload($fieldName, $required, &$errors, $allowedMimeTypes, $maxFileSize) {
    if (!isset($_FILES[$fieldName])) {
        if ($required) {
            $errors[] = "Please upload the required player jersey design.";
        }
        return null;
    }

    $file = $_FILES[$fieldName];

    if ($file["error"] === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            $errors[] = "Please upload the required player jersey design.";
        }
        return null;
    }

    if ($file["error"] !== UPLOAD_ERR_OK) {
        $errors[] = "There was a problem uploading " . $fieldName . ".";
        return null;
    }

    if ($file["size"] > $maxFileSize) {
        $errors[] = $fieldName . " must be 5 MB or smaller.";
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file["tmp_name"]);

    if (!isset($allowedMimeTypes[$mimeType])) {
        $errors[] = $fieldName . " must be a JPG, PNG or WebP image.";
        return null;
    }

    return [
        "tmp_name" => $file["tmp_name"],
        "extension" => $allowedMimeTypes[$mimeType]
    ];
}

$playerImage = checkImageUpload("playerKit", true, $errors, $allowedMimeTypes, $maxFileSize);
$gkImage = checkImageUpload("gkKit", false, $errors, $allowedMimeTypes, $maxFileSize);
$detailImage = checkImageUpload("detailKit", false, $errors, $allowedMimeTypes, $maxFileSize);

// If any validation failed, return to the form
if (count($errors) > 0) {
    $_SESSION["form_errors"] = $errors;
    header("Location: index.php");
    exit();
}

// 6. Save uploaded files after validation succeeds
$uploadFolder = "uploads/";

if (!is_dir($uploadFolder)) {
    mkdir($uploadFolder, 0775, true);
}

function saveUploadedImage($imageInfo, $uploadFolder) {
    if ($imageInfo === null) {
        return "";
    }

    $newFileName = bin2hex(random_bytes(8)) . "." . $imageInfo["extension"];
    $filePath = $uploadFolder . $newFileName;

    if (move_uploaded_file($imageInfo["tmp_name"], $filePath)) {
        return $newFileName;
    }

    return false;
}

$playerFileName = saveUploadedImage($playerImage, $uploadFolder);
$gkFileName = saveUploadedImage($gkImage, $uploadFolder);
$detailFileName = saveUploadedImage($detailImage, $uploadFolder);

if ($playerFileName === false || $gkFileName === false || $detailFileName === false) {
    foreach ([$playerFileName, $gkFileName, $detailFileName] as $savedFile) {
        if (is_string($savedFile) && $savedFile !== "" && file_exists($uploadFolder . $savedFile)) {
            unlink($uploadFolder . $savedFile);
        }
    }

    $_SESSION["form_errors"] = ["Could not save the uploaded image. Please try again."];
    header("Location: index.php");
    exit();
}

// 7. Calculate each jersey price and the order total
$fabricPrices = [
    "box_mesh" => ["name" => "Box Mesh Fabric", "half" => 450, "full" => 500],
    "pp_mesh" => ["name" => "PP Mesh Fabric", "half" => 400, "full" => 450],
    "leaf_jacquard" => ["name" => "Leaf Jacquard Fabric", "half" => 550, "full" => 600],
    "cube_jacquard" => ["name" => "Cube Jacquard Fabric", "half" => 520, "full" => 570]
];

$total = 0;
foreach ($cleanPlayers as $index => $player) {
    $cleanPlayers[$index]["price"] = $fabricPrices[$fabric][$player["sleeve"]];
    $total += $cleanPlayers[$index]["price"];
}

// 8. Save each player as one row in the existing custom_jersey table (MySQLi)
require_once __DIR__ . "/config.php";
/** @var mysqli $conn */

$insertedIds = [];

try {
    $conn->begin_transaction();

    $insertSql = "INSERT INTO `custom_jersey`
        (`team_name`, `amount`, `fabric`, `player_name`, `kit_number`, `size`, `isGK`, `sleeve`, `price`, `main_img`, `gk_img`, `additional`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($insertSql);

    $amountInt = (int)$jerseyAmount;
    $gkFileVal = $gkFileName !== "" ? $gkFileName : null;
    $detailFileVal = $detailFileName !== "" ? $detailFileName : null;

    foreach ($cleanPlayers as $player) {
        $pName = $player["name"];
        $pNumber = $player["number"];
        $pSize = $player["size"];
        $pGk = (int)$player["gk"];
        $pSleeve = $player["sleeve"];
        $pPrice = (float)$player["price"];

        $stmt->bind_param(
            "sissssisdsss",
            $teamName,
            $amountInt,
            $fabric,
            $pName,
            $pNumber,
            $pSize,
            $pGk,
            $pSleeve,
            $pPrice,
            $playerFileName,
            $gkFileVal,
            $detailFileVal
        );
        $stmt->execute();
        $insertedIds[] = (int)$conn->insert_id;
    }

    $stmt->close();
    $conn->commit();
} catch (Throwable $e) {
    $conn->rollback();

    foreach ([$playerFileName, $gkFileName, $detailFileName] as $savedFile) {
        if (is_string($savedFile) && $savedFile !== "" && file_exists($uploadFolder . $savedFile)) {
            unlink($uploadFolder . $savedFile);
        }
    }

    error_log("Custom Jersey order save failed: " . $e->getMessage());
    $_SESSION["form_errors"] = ["Could not save your order to the database. Please check the database configuration and table columns."];
    header("Location: index.php");
    exit();
}

$conn->close();

// Keep the inserted row IDs so success.php can read the saved records.
$_SESSION["completed_order"] = [
    "rowIds" => $insertedIds,
    "teamName" => $teamName,
    "jerseyAmount" => (int)$jerseyAmount,
    "fabric" => $fabric,
    "fabricName" => $fabricPrices[$fabric]["name"],
    "players" => $cleanPlayers,
    "total" => $total,
    "playerFile" => $playerFileName,
    "gkFile" => $gkFileName,
    "detailFile" => $detailFileName
];

// Redirect to success page
header("Location: success.php");
exit();
?>