<?php
session_start();

if (!isset($_SESSION["completed_order"])) {
    header("Location: index.php");
    exit();
}

$order = $_SESSION["completed_order"];

// Read the saved rows from the existing custom_jersey table (MySQLi)
require_once __DIR__ . "/config.php";
/** @var mysqli $conn */

$databasePlayers = [];
$rowIds = array_map("intval", $order["rowIds"] ?? []);

if (!empty($rowIds)) {
    $placeholders = implode(",", array_fill(0, count($rowIds), "?"));
    $types = str_repeat("i", count($rowIds));

    $stmt = $conn->prepare("SELECT `id`, `team_name`, `amount`, `fabric`, `player_name`, `kit_number`, `size`, `isGK`, `sleeve`, `price`, `main_img`, `gk_img`, `additional`
        FROM `custom_jersey` WHERE `id` IN ($placeholders) ORDER BY `id` ASC");
    $stmt->bind_param($types, ...$rowIds);
    $stmt->execute();
    $result = $stmt->get_result();
    $databasePlayers = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$conn->close();

// Calculate displayed total from the rows actually saved in the database.
$databaseTotal = 0;
foreach ($databasePlayers as $savedPlayer) {
    $databaseTotal += (float)$savedPlayer["price"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
    <h2>Custom Order Submitted!</h2>
    <p class="subtitle">Your order has been saved to the database successfully.</p>

    <p><strong>Team Name:</strong> <?php echo htmlspecialchars($order["teamName"]); ?></p>
    <p><strong>Number of Jerseys:</strong> <?php echo htmlspecialchars((string)$order["jerseyAmount"]); ?></p>
    <p><strong>Fabric:</strong> <?php echo htmlspecialchars($order["fabricName"]); ?></p>
    <p><strong>Total Price:</strong> ৳<?php echo number_format($databaseTotal, 2); ?></p>
    <p><strong>Saved Player Records:</strong> <?php echo count($databasePlayers); ?></p>

    <h3>Squad Details</h3>
    <?php if (!empty($databasePlayers)): ?>
        <div class="table-wrap">
            <table>
                <tr>
                    <th>Player</th>
                    <th>Number</th>
                    <th>Size</th>
                    <th>Goalkeeper</th>
                    <th>Sleeve</th>
                    <th>Price</th>
                </tr>
                <?php foreach ($databasePlayers as $player): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($player["player_name"]); ?></td>
                        <td><?php echo htmlspecialchars((string)$player["kit_number"]); ?></td>
                        <td><?php echo htmlspecialchars($player["size"]); ?></td>
                        <td><?php echo ((int)$player["isGK"] === 1 ? "Yes" : "No"); ?></td>
                        <td><?php echo htmlspecialchars($player["sleeve"]); ?></td>
                        <td>৳<?php echo number_format((float)$player["price"], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php else: ?>
        <p>We could not retrieve the saved player records. Please check the database.</p>
    <?php endif; ?>

    <h3>Uploaded Design Files</h3>
    <p>Player design: <?php echo !empty($order["playerFile"]) ? htmlspecialchars($order["playerFile"]) : "Not uploaded"; ?></p>
    <p>GK design: <?php echo !empty($order["gkFile"]) ? htmlspecialchars($order["gkFile"]) : "Not uploaded"; ?></p>
    <p>Additional details: <?php echo !empty($order["detailFile"]) ? htmlspecialchars($order["detailFile"]) : "Not uploaded"; ?></p>

    <p class="hint">The uploaded images are stored in the uploads folder. Their filenames are saved in the custom_jersey table.</p>
    <a href="../../Rafi/index.php" class="signin-link">Threaded Stories</a>
</div>
</body>
</html>
<?php
// Remove the temporary confirmation data after displaying the saved order.
unset($_SESSION["completed_order"]);
?>
