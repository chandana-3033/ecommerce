<?php
$conn = new mysqli(
    "sql200.infinityfree.com",
    "if0_42446375",
    "Chandana3033",
    "if0_42446375_ecommerce"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
