<?php

$name = $_GET["name"] ?? "";
$email = $_GET["email"] ?? "";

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

<p>Your admin signup form passed PHP validation.</p>

<a href="index.php">Sign Up Again</a>
<a href="../../Rafi/signin.html">Log in</a>

</body>
</html>
