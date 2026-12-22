<?php
session_start();
$errors = $_SESSION["errors"] ?? [];
unset($_SESSION["errors"]);
$userRole = $_SESSION["role"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Threaded Stories - My Bag</title>
 <link rel="stylesheet" href="style.css">
 <link rel="icon" href="../Dashboard/mainlogo.webp" type="image/webp">
</head>
<body>
 <header>
 <h2 class="logo"><a href="../../Rafi/index.php">THREADED<span> STORIES</span></a></h2>
 <nav>
 <a href="../../Rafi/index.php#products">ALL JERSEYS</a>
 <a href="../../Rafi/index.php#products">WORLD CUP</a>
 <a href="../../Rafi/index.php#products">CLUB KITS</a>
 <a href="../../Rafi/index.php#products">RETRO</a>
 <a href="../../Rafi/index.php#products">TRENDING</a>
 <a href="../../Abrar/custom_jersey_php_validation/index.php">CUSTOM STUDIO</a>
 <a href="../../Abrar/order_tracking_php_validation/index.php">TRACK ORDER</a>
 <?php if ($userRole === "admin"): ?>
 <a href="../Admin/index.php">ADMIN</a>
 <?php elseif ($userRole === "delivery_man"): ?>
 <a href="../../Sajib/rider_php_validation/index.php">DELIVERY</a>
 <?php endif; ?>
 </nav>
 <div class="header-right">
 <a href="index.php" class="cart-pill">MY BAG<b id="navCartCount">0</b></a>
 <?php if ($userRole !== ""): ?>
 <a href="../../Rafi/logout.php" class="signin-link">LOGOUT</a>
 <?php else: ?>
 <a href="../../Rafi/signin.html" class="signin-link">SIGN IN</a>
 <?php endif; ?>
 </div>
 </header>

 <main class="bag-main">
 <?php if (count($errors) > 0): ?>
 <div class="bag-errors">
 <?php foreach ($errors as $error): ?>
 <p><?php echo htmlspecialchars($error); ?></p>
 <?php endforeach; ?>
 </div>
 <?php endif; ?>

 <div class="bag-topbar">
 <div>
 <p class="bag-badge">MATCHDAY BAG</p>
 <h1>YOUR BAG</h1>
 </div>
 <div class="bag-topbar-actions">
 <span class="bag-count-label" id="bagItemsLabel">0 ITEMS</span>
 <button type="button" id="clearBagBtn" class="clear-btn">CLEAR BAG</button>
 </div>
 </div>

 <div id="emptyBagView" class="empty-bag-box">
 <h2>YOUR BAG IS CURRENTLY EMPTY</h2>
 <div class="empty-bag-links">
 <a href="../../Rafi/index.php#products" class="btn-lime">BROWSE JERSEYS</a>
 <a href="../../Abrar/custom_jersey_php_validation/index.php" class="btn-outline">CUSTOM STUDIO</a>
 </div>
 </div>

 <div id="activeBagView" class="bag-grid">
 <div id="bagItemsList" class="bag-items-list"></div>

 <div class="panel-box">
 <div class="panel-head">
 <h3>ORDER SUMMARY</h3>
 <span class="text-lime">BDT (&#2547;)</span>
 </div>

 <div class="zone-switch">
 <button type="button" id="zoneDhaka" class="zone-tab active">INSIDE DHAKA (FREE)</button>
 <button type="button" id="zoneOutside" class="zone-tab">OUTSIDE DHAKA (&#2547;130)</button>
 </div>

 <div class="total-line">
 <span>Jerseys Subtotal</span>
 <span id="subtotalVal">&#2547;0</span>
 </div>
 <div class="total-line">
 <span>Name &amp; Number Print</span>
 <span id="printTotalVal">&#2547;0</span>
 </div>
 <div class="total-line">
 <span>Delivery Charge</span>
 <span id="deliveryVal">FREE</span>
 </div>
 <div class="total-line grand-total">
 <span>TOTAL PAYABLE</span>
 <span id="grandTotalVal" class="text-lime">&#2547;0</span>
 </div>

 <form id="checkoutForm" method="POST" action="process.php">
 <input type="hidden" name="bagData" id="bagData">
 <input type="hidden" name="zone" id="zoneData">
 <button type="submit" class="btn-lime-full">PROCEED TO CHECKOUT</button>
 </form>
 <a href="../../Rafi/index.php#products" class="continue-link">&#8592; CONTINUE SHOPPING</a>
 </div>
 </div>
 </main>

 <footer>
 <div class="footer-about">
 <h2>THREADED<span> STORIES</span></h2>
 <ul class="footer-contact">
 <li><a href="https://www.facebook.com/profile.php?id=61566366863820" target="_blank">Threaded Stories</a></li>
 <li><a href="tel:+8801420420420">+880 1420 420 420</a></li>
 <li><a href="mailto:hamimmahdi2602@gmail.com">hamimmahdi2602@gmail.com</a></li>
 </ul>
 </div>
 <div>
 <h4>JERSEYS</h4>
 <p>World Cup Kits</p>
 <p>Club Kits</p>
 <p>Retro Editions</p>
 <p>Custom Team Orders</p>
 </div>
 <div>
 <h4>SUPPORT</h4>
 <p>Dhaka Express Delivery</p>
 <p>Size Guide</p>
 <p>Returns &amp; Exchange</p>
 </div>
 </footer>

 <div class="copyright">
 &copy; 2026 THREADED STORIES. All rights reserved.
 <span>Bangladesh &middot; BDT (&#2547;)</span>
 </div>

 <script src="script.js"></script>
</body>
</html>
