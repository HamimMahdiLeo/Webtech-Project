<?php
session_start();

if (!isset($_SESSION["checkout"])) {
    header("Location: index.php");
    exit();
}

header("Location: ../../Sparsha/Payment/index.php");
exit();
?>
