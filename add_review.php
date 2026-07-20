<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];

    $sql = "INSERT INTO reviews(user_id, product_id, rating, review)
            VALUES('$user_id','$product_id','$rating','$review')";

    if($conn->query($sql))
    {
        header("Location: product-details.php?id=".$product_id);
        exit();
    }
    else
    {
        echo "Error: ".$conn->error;
    }
}
?>