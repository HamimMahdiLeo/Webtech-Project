<?php
$conn = new mysqli("localhost", "root", "", "threaded_stories");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
