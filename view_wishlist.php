<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT wishlist.*, products.product_name, products.price, products.image1
        FROM wishlist
        JOIN products
        ON wishlist.product_id = products.product_id
        WHERE wishlist.user_id='$user_id'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Wishlist</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/mobile.css">
    <link rel="stylesheet" href="css/theme.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
    background:linear-gradient(135deg,#36d1dc,#5b86e5,#6a11cb);
    min-height:100vh;
    font-family:'Segoe UI',sans-serif;
}

.navbar{
    background:#0d1b52;
}

.navbar-brand{
    color:white!important;
    font-size:28px;
    font-weight:bold;
}

.nav-link{
    color:white!important;
    font-weight:bold;
    margin-left:15px;
}

.banner{
    background:white;
    border-radius:20px;
    padding:30px;
    margin:30px 0;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.banner h1{
    color:#e91e63;
    font-weight:bold;
}

.product-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    transition:.4s;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
    height:100%;
}

.product-card:hover{
    transform:translateY(-10px);
}

.product-card img{
    width:100%;
    height:240px;
    object-fit:cover;
}

.card-body{
    text-align:center;
}

.price{
    color:green;
    font-size:24px;
    font-weight:bold;
}

.rating{
    color:#ff9800;
    font-size:18px;
}

.stock{
    display:inline-block;
    background:#28a745;
    color:white;
    padding:5px 15px;
    border-radius:20px;
    margin-bottom:15px;
}

.btn-cart{
    width:100%;
    margin-bottom:10px;
}

.btn-remove{
    width:100%;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand" href="index.php">

🛒 SmartShop

</a>

<div>

<a href="index.php" class="nav-link d-inline">Home</a>

<a href="products.php" class="nav-link d-inline">Products</a>

<a href="cart.php" class="nav-link d-inline">Cart</a>

<a href="logout.php" class="nav-link d-inline">Logout</a>

</div>

</div>

</nav>

<div class="container">

<div class="banner">

<h1>❤️ My Wishlist</h1>

<p>Save your favourite products and buy them anytime.</p>

</div>

<div class="row">

<?php

if($result->num_rows>0)
{

while($row=$result->fetch_assoc())
{

?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="product-card">

<img src="images/<?php echo $row['image1']; ?>">

<div class="card-body">

<h4>

<?php echo $row['product_name']; ?>

</h4>

<div class="rating">

⭐⭐⭐⭐⭐

</div>

<p class="price">

₹<?php echo number_format($row['price'],2); ?>

</p>

<span class="stock">

Available

</span>

<a href="add_to_cart.php?id=<?php echo $row['product_id']; ?>" class="btn btn-success btn-cart">

🛒 Add To Cart

</a>

<a href="remove_wishlist.php?id=<?php echo $row['wishlist_id']; ?>" class="btn btn-danger btn-remove">

🗑 Remove

</a>

</div>

</div>

</div>

<?php

}

}

else

{

?>

<div class="col-12">

<div class="alert alert-warning text-center">

<h3>❤️ Your Wishlist is Empty</h3>

<p>Add products to your wishlist and they will appear here.</p>

<a href="products.php" class="btn btn-primary">

Continue Shopping

</a>

</div>

</div>

<?php

}

?>

</div>

<div class="text-center mt-4 mb-5">

<a href="products.php" class="btn btn-lg btn-warning">

🛍 Continue Shopping

</a>

</div>

</div>