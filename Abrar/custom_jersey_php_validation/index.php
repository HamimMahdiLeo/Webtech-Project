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
    <title>Threaded Stories - Custom Jersey Studio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h2 class="logo"><a href="../../Rafi/index.php">THREADED<span> STORIES</span></a></h2>
</header>

<div class="card">
    <h2>Custom Jersey Studio</h2>
    <p class="subtitle">Upload your design, choose a fabric and list your squad. Minimum 8 jerseys.</p>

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

    <form id="studioForm" action="process.php" method="POST" enctype="multipart/form-data" novalidate>

        <div class="row-2">
            <div class="form-group">
                <label for="teamName">Team Name</label>
                <input type="text" id="teamName" name="teamName" placeholder="e.g. Dhaka Strikers">
                <span class="error" id="teamError"></span>
            </div>
            <div class="form-group">
                <label for="jerseyAmount">Number of Jerseys (minimum 8)</label>
                <input type="number" id="jerseyAmount" name="jerseyAmount" value="8">
                <span class="error" id="amountError"></span>
            </div>
        </div>

        <div class="form-group">
            <label for="fabric">Fabric Type</label>
            <select id="fabric" name="fabric">
                <option value="">Select</option>
                <option value="box_mesh">Box Mesh Fabric</option>
                <option value="pp_mesh">PP Mesh Fabric</option>
                <option value="leaf_jacquard">Leaf Jacquard Fabric</option>
                <option value="cube_jacquard">Cube Jacquard Fabric</option>
            </select>
            <span class="error" id="fabricError"></span>
            <span class="hint" id="fabricHint">Half sleeve and full sleeve prices appear after you choose a fabric.</span>
        </div>

        <div class="form-group">
            <label>Squad List</label>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Player Name</th>
                            <th>Number</th>
                            <th>Size</th>
                            <th>GK</th>
                            <th>Sleeve</th>
                            <th>Price</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="rosterBody"></tbody>
                </table>
            </div>
            <span class="error" id="rosterError"></span>
            <button type="button" id="addRowBtn" class="secondary">+ Add Player</button>
        </div>

        <div class="row-3">
            <div class="form-group">
                <label for="playerKit">Player Jersey Design (required)</label>
                <input type="file" id="playerKit" name="playerKit" accept="image/jpeg,image/png,image/webp">
                <img id="playerPreview" class="preview" alt="Player design preview">
                <span class="error" id="playerError"></span>
            </div>
            <div class="form-group">
                <label for="gkKit">GK Jersey Design (optional)</label>
                <input type="file" id="gkKit" name="gkKit" accept="image/jpeg,image/png,image/webp">
                <img id="gkPreview" class="preview" alt="GK design preview">
                <span class="error" id="gkError"></span>
            </div>
            <div class="form-group">
                <label for="detailKit">Additional Details (optional)</label>
                <input type="file" id="detailKit" name="detailKit" accept="image/jpeg,image/png,image/webp">
                <img id="detailPreview" class="preview" alt="Details preview">
                <span class="error" id="detailError"></span>
            </div>
        </div>

        <div class="total-box">
            <span id="summaryText">8 jerseys</span>
            <strong id="totalPrice">&#2547;0</strong>
        </div>

        <button type="submit">Submit Custom Order</button>
    </form>

    <h3 id="sizeChart">Size Chart</h3>
    <table class="chart">
        <tr><th>Size</th><th>Chest</th><th>Length</th><th>Fit</th></tr>
        <tr><td>S</td><td>36"</td><td>26"</td><td>Slim / Athletic</td></tr>
        <tr><td>M</td><td>38"</td><td>27"</td><td>Regular</td></tr>
        <tr><td>L</td><td>40"</td><td>28"</td><td>Regular</td></tr>
        <tr><td>XL</td><td>42"</td><td>29"</td><td>Relaxed / Goalkeeper</td></tr>
        <tr><td>XXL</td><td>44"</td><td>30"</td><td>Loose / Oversized</td></tr>
    </table>
</div>

<a href="#sizeChart" class="help-btn">Size Chart</a>
<script src="script.js"></script>
</body>
</html>