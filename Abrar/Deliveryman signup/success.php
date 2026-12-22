<?php

session_start();

// Destroy the session and go back to the signup page
if (isset($_GET["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: index.php");
    exit();
}

// Open this page only after a successful signup
if (!isset($_SESSION["delivery_email"])) {
    header("Location: index.php");
    exit();
}

$name = $_SESSION["delivery_name"];
$email = $_SESSION["delivery_email"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
</head>

<body>

<h2>Registration Successful</h2>

<p>
    <strong>Name:</strong>
    <?php echo htmlspecialchars($name); ?>
</p>

<p>
    <strong>Email:</strong>
    <?php echo htmlspecialchars($email); ?>
</p>

<p>Your delivery man signup form passed PHP validation.</p>

<a href="success.php?logout=1">Sign Up Again</a>
<a href="../../Rafi/signin.html">Log in</a>

</body>
</html>
