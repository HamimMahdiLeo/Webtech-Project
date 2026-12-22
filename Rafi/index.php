<?php
session_start();
require_once "db.php";

$jerseys = [];
$result = $conn->query("SELECT * FROM jersey_catalogue ORDER BY jersey_id DESC");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $jerseys[] = $row;
    }
}

$conn->close();

$userRole = $_SESSION["role"] ?? "";
$baseUrl = rtrim(dirname(dirname($_SERVER["SCRIPT_NAME"])), "/\\");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Threaded Stories</title>
  <link rel="stylesheet" href="style/mystyle.css">
</head>
<body>

  <!-- Header -->
  <header>
    <h2 class="logo">THREADED<span> STORIES</span></h2>

    <nav>
      <a href="#products" id="allJerseysBtn">ALL JERSEYS</a>
      <a href="#products" class="cat-link" data-filter="world cup">WORLD CUP</a>
      <a href="#products" class="cat-link" data-filter="club">CLUB KITS</a>
      <a href="#products" class="cat-link" data-filter="retro">RETRO</a>
      <a href="#products" class="cat-link" data-filter="trending">TRENDING</a>
      <a href="../Abrar/custom_jersey_php_validation/index.php">CUSTOM STUDIO</a>
      <a href="../Abrar/order_tracking_php_validation/index.php">TRACK ORDER</a>
      <?php if ($userRole === "admin"): ?>
        <a href="../Me/Admin/index.php">ADMIN</a>
      <?php elseif ($userRole === "delivery_man"): ?>
        <a href="../Sajib/rider_php_validation/index.php">DELIVERY</a>
      <?php endif; ?>
    </nav>

    <div class="header-right">
      <input type="text" id="searchInput" class="search" placeholder="Search jerseys..." autocomplete="off">
      <a href="../Me/Cart/index.php" class="cart-pill">MY BAG<b id="cartCount">0</b></a>
      <?php if ($userRole !== ""): ?>
        <a href="logout.php" class="signin-btn">LOGOUT</a>
      <?php else: ?>
        <a href="../Me/what_am_i/index.html" class="signin-btn">SIGN IN</a>
      <?php endif; ?>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero" id="home">
    <div class="hero-left">
      <p class="season">NEW SEASON 2026/27</p>
      <h1>WEAR THE <br><span>LEGACY.</span></h1>
      <p class="hero-desc">
        Built for ninety minutes and beyond.
        Rep your colors with our latest matchday and retro drops.
      </p>
      <a href="#products" class="shop-btn">SHOP NOW &#8595;</a>
    </div>

    <div class="hero-right">
      <h1>TS</h1>
    </div>
  </section>

  <!-- Products Section -->
  <section class="products" id="products">
    <div class="products-head">
      <h2>PRODUCTS</h2>
      <p class="items" id="itemCount"><?php echo count($jerseys); ?> items</p>
    </div>

    <div class="product-grid" id="catalog">

      <?php foreach ($jerseys as $jersey): ?>
        <?php $imgSrc = $baseUrl . '/Me/' . ltrim($jersey['image_path'], '/'); ?>
        <div class="product-card"
          data-id="<?php echo (int)$jersey['jersey_id']; ?>"
          data-name="<?php echo htmlspecialchars($jersey['kit_name'] . ' ' . $jersey['kit_type']); ?>"
          data-collection="<?php echo htmlspecialchars($jersey['collection']); ?>"
          data-caption="<?php echo htmlspecialchars($jersey['caption'] ?? ''); ?>"
          data-price="<?php echo htmlspecialchars($jersey['price']); ?>"
          data-img="<?php echo htmlspecialchars($imgSrc); ?>">

          <div class="card-img">
            <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($jersey['kit_name']); ?>">
            <span class="preview-badge">QUICK VIEW</span>
          </div>

          <div class="card-info">
            <small class="tag"><?php echo htmlspecialchars($jersey['collection']); ?></small>
            <h3><?php echo htmlspecialchars($jersey['kit_name'] . ' - ' . $jersey['kit_type']); ?></h3>
            <p class="price-row">&#2547;<?php echo number_format((float)$jersey['price'], 2); ?></p>
          </div>
        </div>
      <?php endforeach; ?>

      <div id="emptyState" class="empty" style="<?php echo count($jerseys) === 0 ? 'display: block;' : 'display: none;'; ?>">
        <h3>No jerseys available yet</h3>
        <p>New season drops will appear here once added by the admin.</p>
      </div>
    </div>
  </section>

  <!-- Product Detail Modal -->
  <div id="productModal" class="modal">
    <div class="modal-box">
      <button type="button" id="closeModalBtn" class="close-btn">&times;</button>

      <div class="modal-img">
        <img id="modalImg" src="" alt="Jersey Preview">
      </div>

      <div class="modal-info">
        <small id="modalEdition" class="tag"></small>
        <h2 id="modalTitle"></h2>
        <p id="modalCaption" class="caption"></p>
        <p class="modal-price">&#2547;<span id="modalPrice">0</span></p>

        <div class="sizes">
          <span>Size:</span>
          <button type="button" class="size-btn">S</button>
          <button type="button" class="size-btn selected">M</button>
          <button type="button" class="size-btn">L</button>
          <button type="button" class="size-btn">XL</button>
          <button type="button" class="size-btn">XXL</button>
        </div>

        <div class="modal-actions">
          <div class="qty-box">
            <button type="button" id="modalMinusBtn">-</button>
            <span id="modalQty">1</span>
            <button type="button" id="modalPlusBtn">+</button>
          </div>
          <button type="button" id="modalAddBtn" class="add-btn">ADD TO BAG</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="footer-about">
      <h2>THREADED<span> STORIES</span></h2>
      <ul class="contact-list">
        <li>
          <a href="https://www.facebook.com/profile.php?id=61566366863820" target="_blank" rel="noopener noreferrer">
            Threaded Stories
          </a>
        </li>
        <li><a href="tel:+8801420420420">+880 1420 420 420</a></li>
        <li><a href="mailto:hamimmahdi2602@gmail.com">hamimmahdi2602@gmail.com</a></li>
      </ul>
    </div>

    <div>
      <h4>JERSEYS</h4>
      <p>World Cup Kits</p>
      <p>Club Kits</p>
      <p>Retro Editions</p>
      <p>New Arrivals</p>
    </div>

    <div>
      <h4>SUPPORT</h4>
      <p>Help Center</p>
      <p>Returns</p>
      <p>Size Guide</p>
      <p>Track Order</p>
    </div>

    <div>
      <h4>COMPANY</h4>
      <p>About</p>
      <p>Careers</p>
      <p>Sustainability</p>
      <p>Admin</p>
    </div>
  </footer>

  <?php
  if (isset($_GET["login"]) && $_GET["login"] == "success") {
      echo "<script>alert('Sign in successful! Welcome back.');</script>";
  }
  ?>
  <script src="script.js"></script>
</body>
</html>
