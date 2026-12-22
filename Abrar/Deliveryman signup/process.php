<?php

session_start();

require_once "config.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $nid = trim($_POST["nid"] ?? "");
    $blood = trim($_POST["blood"] ?? "");
    $area = trim($_POST["area"] ?? "");
    $vehicle = trim($_POST["vehicle"] ?? "");
    $bikeName = trim($_POST["bikeName"] ?? "");
    $bikeNumber = trim($_POST["bikeNumber"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    // Full Name Validation
    if (empty($name)) {
        $errors[] = "Full name is required.";
    } elseif (!preg_match("/^[A-Za-z .]{3,}$/", $name)) {
        $errors[] = "Please enter a valid full name.";
    }

    // Phone Number Validation
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors[] = "Please enter a valid 11-digit Bangladeshi phone number.";
    }

    // Gender Validation
    if (empty($gender)) {
        $errors[] = "Please select your gender.";
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $errors[] = "Invalid gender selection.";
    }

    // Email Validation
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    // Address Validation
    if (empty($address)) {
        $errors[] = "Present address is required.";
    } elseif (strlen($address) < 5) {
        $errors[] = "Address must be at least 5 characters.";
    }

    // NID Validation
    if (empty($nid)) {
        $errors[] = "NID number is required.";
    } elseif (!preg_match("/^([0-9]{10}|[0-9]{13}|[0-9]{17})$/", $nid)) {
        $errors[] = "NID must be 10, 13, or 17 digits.";
    }

    // Blood Group Validation
    if (!in_array($blood, ["O+", "O-", "A+", "A-", "B+", "B-", "AB+", "AB-"], true)) {
        $errors[] = "Please select a valid blood group.";
    }

    // Operating Area Validation
    if (!in_array($area, ["Bashundhara & Uttara", "Mirpur", "Dhanmondi", "Banani & Gulshan", "Mohammadpur", "Motijheel"], true)) {
        $errors[] = "Please select a valid operating area.";
    }

    // Vehicle Validation
    if (!in_array($vehicle, ["cycle", "bike"], true)) {
        $errors[] = "Please select Cycle or Bike.";
    }

    // Bike Validation
    if ($vehicle === "bike") {
        $formatEn = "/^[A-Za-z ]+-[A-Za-z]{1,2}-[0-9]{2}-[0-9]{4}$/";
        $formatBn = "/^[\x{0980}-\x{09FF} ]+-[\x{0980}-\x{09FF}]{1,3}-[\x{09E6}-\x{09EF}]{2}-[\x{09E6}-\x{09EF}]{4}$/u";

        if (strlen($bikeName) < 2) {
            $errors[] = "Bike name is required.";
        }

        if (!preg_match($formatEn, $bikeNumber) && !preg_match($formatBn, $bikeNumber)) {
            $errors[] = "Bike number must match: Dhaka Metro-L-11-1229.";
        }
    } else {
        $bikeName = null;
        $bikeNumber = null;
    }

    // Password Validation
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must contain at least 8 characters.";
    }

    // Confirm Password Validation
    if (empty($confirmPassword)) {
        $errors[] = "Please confirm your password.";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Password and confirm password do not match.";
    }

    if (count($errors) == 0) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            // Save both tables together, or neither
            $conn->begin_transaction();

            $stmt = $conn->prepare(
                "INSERT INTO delivery_man (deliman_name, phone, gender, email, address, nid, blood_group, operating_area, vehicle, bike_name, bike)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sssssssssss", $name, $phone, $gender, $email, $address, $nid, $blood, $area, $vehicle, $bikeName, $bikeNumber);
            $stmt->execute();
            $stmt->close();

            $loginStmt = $conn->prepare(
                "INSERT INTO login (username, password)
                 VALUES (?, ?)"
            );
            $loginStmt->bind_param("ss", $email, $hashedPassword);
            $loginStmt->execute();
            $loginStmt->close();

            $conn->commit();
            $conn->close();

            // Save user info in the session
            session_regenerate_id(true);
            $_SESSION["delivery_name"] = $name;
            $_SESSION["delivery_email"] = $email;

            header("Location: success.php");

            exit();
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();

            if ($e->getCode() == 1062) {
                $errors[] = "This email or NID is already registered.";
            } else {
                $errors[] = "Registration could not be saved. Please try again.";
            }
        }
    }

    $conn->close();
} else {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Result</title>
</head>
<body>

<h2>Registration Result</h2>

<?php

if (count($errors) > 0) {

    echo "<h3>Registration Failed</h3>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

    echo '<a href="index.php">Go Back</a>';

}

?>

</body>
</html>
