<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "sql200.infinityfree.com";
$user = "if0_42446375";
$pass = "chandana3033";
$db   = "if0_42446375_ecommerce";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Database Connected!";
?>