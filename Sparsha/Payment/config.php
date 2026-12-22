<?php
$conn = new mysqli("localhost", "root", "", "threaded_stories");
if ($conn->connect_error) {
   die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
