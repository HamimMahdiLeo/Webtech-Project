<?php
require "db.php";
header("Content-Type: application/json");

$roleInput = strtolower(trim($_POST["role"] ?? ""));
$fullName  = trim($_POST["fullName"] ?? "");
$phone     = trim($_POST["phone"] ?? "");
$gender    = trim($_POST["gender"] ?? "");
$email     = trim($_POST["email"] ?? "");
$password  = $_POST["password"] ?? "";

$address       = trim($_POST["address"] ?? "");
$nid           = trim($_POST["nid"] ?? "");
$bloodGroup    = trim($_POST["bloodGroup"] ?? "");
$vehicleType   = trim($_POST["vehicleType"] ?? "");
$bikeNumber    = trim($_POST["bikeNumber"] ?? "");
$operatingArea = trim($_POST["operatingArea"] ?? "");

// Pick target table based on role
if ($roleInput === "customer") {
    $table = "customer";
} elseif ($roleInput === "admin") {
    $table = "admin";
} elseif ($roleInput === "delivery" || $roleInput === "delivery man" || $roleInput === "rider") {
    $table = "rider";
} else {
    echo json_encode(["ok" => false, "error" => "Invalid role selected."]);
    exit;
}

if ($fullName === "" || $phone === "" || $gender === "" || $email === "" || strlen($password) < 6) {
    echo json_encode(["ok" => false, "error" => "Please fill in all required fields."]);
    exit;
}

// Check if phone or email already exists in that table
$checkSql = "SELECT id FROM $table WHERE phone = ? OR email = ?";
$checkStmt = mysqli_prepare($conn, $checkSql);
mysqli_stmt_bind_param($checkStmt, "ss", $phone, $email);
mysqli_stmt_execute($checkStmt);
$checkRes = mysqli_stmt_get_result($checkStmt);

if (mysqli_num_rows($checkRes) > 0) {
    echo json_encode(["ok" => false, "error" => "An account with this phone or email already exists."]);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

if ($table === "customer") {
    if ($address === "") {
        echo json_encode(["ok" => false, "error" => "Delivery address is required."]);
        exit;
    }

    $sql = "INSERT INTO customer (full_name, phone, gender, email, address, password)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssss", $fullName, $phone, $gender, $email, $address, $hashedPassword);
} elseif ($table === "admin") {
    $sql = "INSERT INTO admin (full_name, phone, gender, email, password)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $fullName, $phone, $gender, $email, $hashedPassword);
} else {
    if ($address === "" || $nid === "" || $bloodGroup === "" || $vehicleType === "" || $operatingArea === "") {
        echo json_encode(["ok" => false, "error" => "Please fill in all rider details."]);
        exit;
    }

    $bikeVal = ($bikeNumber === "") ? null : $bikeNumber;

    $sql = "INSERT INTO rider (full_name, phone, gender, email, address, nid, blood_group, vehicle_type, bike_number, operating_area, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssssss", $fullName, $phone, $gender, $email, $address, $nid, $bloodGroup, $vehicleType, $bikeVal, $operatingArea, $hashedPassword);
}

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["ok" => true]);
} else {
    echo json_encode(["ok" => false, "error" => "Could not create account."]);
}
?>