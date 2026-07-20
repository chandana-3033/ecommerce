<?php
session_start();

include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM products WHERE status='Available'";
$result = $conn->query($sql);
// Fetch Categories
$category_sql = "SELECT * FROM categories";
$category_result = $conn->query($category_sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>E-Commerce Website</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
    background:#f5f5f5;
}

.navbar{
    background:#0d6efd;
}

.navbar a{
    color:white !important;
}

.banner{
    background:linear-gradient(to right,#0d6efd,#6610f2);
    color:white;
    padding:60px;
    text-align:center;
    border-radius:10px;
    margin-top:20px;
}

.card{
    transition:.3s;
    border-radius:15px;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 10px 20px gray;
}

.card img{
    height:220px;
    object-fit:cover;
}

footer{
    margin-top:50px;
    background:#212529;
    color:white;
    text-align:center;
    padding:20px;
}

/* Banner Slider */
.carousel-item img{
    height:450px;
    object-fit:cover;
    border-radius:15px;
}

.carousel-caption{
    background:rgba(0,0,0,0.5);
    padding:20px;
    border-radius:10px;
}

.carousel-caption h1{
    font-size:40px;
    font-weight:bold;
}

.carousel-caption p{
    font-size:20px;
}

/* Category Cards */
.card{
    transition:0.3s;
    border-radius:15px;
    overflow:hidden;
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0px 10px 20px rgba(0,0,0,0.3);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}



</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand text-white fw-bold" href="index.php">
🛒 E-Shop
</a>

<div>

<a href="cart.php" class="btn btn-light">
🛒 Cart
</a>

<a href="my_orders.php" class="btn btn-warning">
📦 My Orders
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</div>

</nav>

<div class="container">
<div id="bannerSlider" class="carousel slide mt-3 mb-4" data-bs-ride="carousel">

<div class="carousel-inner">

<div class="carousel-item active">
<img src="images/banner1.jpg" class="d-block w-100" height="400">
</div>

<div class="carousel-item">
<img src="images/banner2.jpg" class="d-block w-100" height="400">
</div>

<div class="carousel-item">
<img src="images/banner3.webp" class="d-block w-100" height="400">
</div>

</div>

<button class="carousel-control-prev" type="button" data-bs-target="#bannerSlider" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button" data-bs-target="#bannerSlider" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>

<div class="text-center mb-4">

<h2>Welcome <?php echo $_SESSION['full_name']; ?></h2>

<p class="lead">Shop the latest products at the best prices.</p>

</div>


<br>
<!-- Categories Section -->

<h2 class="text-center mt-5 mb-4">
🛍 Shop By Categories
</h2>

<div class="row">

<?php
while($category = $category_result->fetch_assoc())
{
?>

<div class="col-md-2 col-sm-4 col-6 mb-4">

<div class="card text-center shadow">

<img src="images/<?php echo $category['category_image']; ?>"
class="card-img-top"
style="height:180px; object-fit:cover;">

<div class="card-body">

<h6>
<?php echo $category['category_name']; ?>
</h6>

<a href="products.php?category=<?php echo $category['category_id']; ?>"
class="btn btn-primary btn-sm">

View Products

</a>

</div>

</div>

</div>

<?php
}
?>

</div>

<h2 class="text-center mb-4">Featured Products</h2>

<div class="row">

<?php

while($row=$result->fetch_assoc())
{

?>

<div class="col-md-4 mb-4">

<div class="card">

<img src="images/<?php echo $row['image1']; ?>" class="card-img-top">

<div class="card-body">

<h4><?php echo $row['product_name']; ?></h4>

<h5 class="text-success">
₹<?php echo $row['price']; ?>
</h5>

<p>
<?php echo substr($row['description'],0,80); ?>...
</p>

<a href="product-details.php?id=<?php echo $row['product_id']; ?>" class="btn btn-primary">

View Details

</a>

<a href="add_to_cart.php?id=<?php echo $row['product_id']; ?>" class="btn btn-success">

Add To Cart

</a>

</div>

</div>

</div>

<?php

}

?>

</div>

</div>

<footer>

<h5>E-Shop</h5>

<p>© 2026 All Rights Reserved</p>

</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>