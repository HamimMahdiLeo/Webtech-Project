THREADED STORIES PAYMENT CHECKOUT + DATABASE
=============================================

FILES:
index.php       -> Existing checkout form (design unchanged)
express.css     -> Existing CSS (unchanged)
express.js      -> Existing JavaScript (unchanged)
config.php      -> MySQL connection
database.sql    -> Creates threaded_stories database and payment_orders table
process.php     -> Validates checkout data and saves the order
success.php     -> Existing success page

SETUP:
1. Extract payment_php_validation_files into C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Select Import and import database.sql from this folder.
   This creates the threaded_stories database and payment_orders table.
5. Open:
   http://localhost/payment_php_validation_files/index.php
6. Submit an order. The details will be saved in:
   threaded_stories -> payment_orders

DATABASE CONNECTION (config.php):
<?php
$conn = new mysqli("localhost", "root", "", "threaded_stories");
if ($conn->connect_error) {
   die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>

NOTE:
The checkout form, CSS, and JavaScript are kept as they were.
The order is inserted using a prepared statement after PHP validation.
