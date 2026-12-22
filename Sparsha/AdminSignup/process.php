<?php

require_once "config.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    // Full Name Validation
    if (empty($name)) {
        $errors[] = "Full name is required.";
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

        $stmt = $conn->prepare(
            "INSERT INTO admin (admin_name, phone, gender, email, password)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $name, $phone, $gender, $email, $hashedPassword);

        try {
            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();

                header(
                    "Location: success.php?name=" .
                    urlencode($name) .
                    "&email=" .
                    urlencode($email)
                );

                exit();
            } else {
                $errors[] = "Registration could not be saved. Please try again.";
                $stmt->close();
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $errors[] = "This email is already registered.";
            } else {
                $errors[] = "Registration could not be saved. Please try again.";
            }
            $stmt->close();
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
