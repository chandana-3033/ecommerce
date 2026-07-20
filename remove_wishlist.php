<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_GET['id']))
{
    $wishlist_id = $_GET['id'];

    $sql = "DELETE FROM wishlist
            WHERE wishlist_id='$wishlist_id'";

    $conn->query($sql);
}

header("Location: view_wishlist.php");
exit();
?>