<?php
session_start();

if (!isset($_SESSION["message"])) {
    header("Location: index.php");
    exit();
}

$module = $_SESSION["module"] ?? "module1";
unset($_SESSION["module"]);

if (!in_array($module, ["module1", "module2", "module3"], true)) {
    $module = "module1";
}

// Do not unset the message here. index.php shows it once, then clears it.
header("Location: index.php?module=" . $module);
exit();