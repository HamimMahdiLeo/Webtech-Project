<?php
session_start();

$formErrors = $_SESSION["form_errors"] ?? [];
unset($_SESSION["form_errors"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Threaded Stories - Track Your Order</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h2 class="logo"><a href="../../Rafi/dashboard.php">THREADED<span> STORIES</span></a></h2>
    <nav>
        <a href="../../Rafi/dashboard.php#products">ALL JERSEYS</a>
        <a href="../../Rafi/dashboard.php#products">WORLD CUP</a>
        <a href="../../Rafi/dashboard.php#products">CLUB KITS</a>
        <a href="../../Rafi/dashboard.php#products">RETRO</a>
        <a href="../../Abrar/custom_jersey_php_validation/index.php">CUSTOM STUDIO</a>
        <a href="index.php" class="active-nav">TRACK ORDER</a>
    </nav>
    <a href="../../Rafi/signin.html" class="signin-link">SIGN IN</a>
</header>

<div class="card">
    <h2>Track Your Order</h2>
    <p class="subtitle">Enter your Order ID and Tracking ID to see where your jersey is right now.</p>

    <?php if (!empty($formErrors)): ?>
        <div class="error">
            <strong>Please fix these problems:</strong>
            <ul>
                <?php foreach ($formErrors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form id="trackForm" action="process.php" method="POST" novalidate>

        <div class="row-2">
            <div class="form-group">
                <label for="orderId">Order ID</label>
                <input type="text" id="orderId" name="orderId" placeholder="e.g. TS-261102-084">
                <span class="error" id="orderError"></span>
            </div>
            <div class="form-group">
                <label for="trackingId">Tracking ID (8 digits)</label>
                <input type="text" id="trackingId" name="trackingId" maxlength="8" placeholder="e.g. 23458039">
                <span class="error" id="trackingError"></span>
            </div>
        </div>

        <button type="submit">Track Order</button>
    </form>

    <span class="hint">For testing, use Order ID TS-261102-084 with Tracking ID 23458039.</span>
</div>

<script src="script.js"></script>
</body>
</html>
