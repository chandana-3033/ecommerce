<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['id']))
{
    $product_id = $_GET['id'];

    // Check if product already exists in wishlist
    $check = "SELECT * FROM wishlist
              WHERE user_id='$user_id'
              AND product_id='$product_id'";

    $result = $conn->query($check);

    if($result->num_rows == 0)
    {
        $sql = "INSERT INTO wishlist(user_id, product_id)
                VALUES('$user_id','$product_id')";

        $conn->query($sql);
    }

    header("Location: view_wishlist.php");
    exit();
}
?>