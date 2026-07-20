<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'];

$check = "SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'";
$result = $conn->query($check);
echo "<h2>Rows Found: " . $result->num_rows . "</h2>";

$total = 0;

if($result->num_rows > 0)
{
    $conn->query("UPDATE cart
                  SET quantity = quantity + 1
                  WHERE user_id='$user_id'
                  AND product_id='$product_id'");
}
else
{
    $conn->query("INSERT INTO cart(user_id, product_id, quantity)
                  VALUES('$user_id','$product_id',1)");
}

header("Location: cart.php");
exit();
?>