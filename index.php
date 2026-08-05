<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include 'includes/db.php';

/* Check login */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


/* =========================
   GET PRODUCTS
========================= */

$product_sql = "SELECT * FROM products WHERE status = 'Available'";
$product_result = $conn->query($product_sql);

if ($product_result === false) {
    die("Product Database Error: " . $conn->error);
}


/* =========================
   GET CATEGORIES
========================= */

$category_sql = "SELECT * FROM categories";
$category_result = $conn->query($category_sql);

if ($category_result === false) {
    die("Category Database Error: " . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SmartShop</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet"
>

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
>


<style>

/* =========================
   GENERAL
========================= */

body {
    margin: 0;
    background: #f3f3f3;
    font-family: Arial, sans-serif;
}


/* =========================
   NAVBAR
========================= */

.navbar {
    background: #111111;
    padding: 15px 0;
}

.navbar-brand {
    color: #ff7900 !important;
    font-size: 28px;
    font-weight: bold;
}

.navbar .btn {
    margin-left: 5px;
}


/* =========================
   BANNER
========================= */

.carousel-item img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

.carousel-caption {
    background: rgba(0,0,0,0.65);
    border-radius: 10px;
    padding: 15px;
}


/* =========================
   WELCOME
========================= */

.welcome {
    text-align: center;
    margin: 35px 0;
}

.welcome h2 {
    font-weight: bold;
    color: #111;
}


/* =========================
   SECTION TITLE
========================= */

.section-title {
    text-align: center;
    font-weight: bold;
    margin: 40px 0 25px;
    color: #111;
}


/* =========================
   CATEGORY
========================= */

.category-card {
    border: 1px solid #ddd;
    border-radius: 10px;
    overflow: hidden;
    background: white;
    transition: 0.3s;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.category-card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}

.category-card h5 {
    font-weight: bold;
}


/* =========================
   PRODUCT CARD
========================= */

.product-card {
    height: 100%;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    background: white;
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}


/* Product image */

.product-image {
    width: 100%;
    height: 200px;
    object-fit: contain;
    padding: 10px;
    background: white;
}


/* Product name */

.product-name {
    font-size: 17px;
    font-weight: bold;
    color: #ff7900;
    min-height: 42px;
}


/* Price */

.product-price {
    color: #008a45;
    font-size: 19px;
    font-weight: bold;
}


/* Description */

.product-description {
    font-size: 13px;
    color: #555;
    min-height: 38px;
}


/* Buttons */

.product-buttons {
    display: flex;
    gap: 5px;
}

.product-buttons .btn {
    flex: 1;
}


/* =========================
   FOOTER
========================= */

footer {
    background: #111;
    color: white;
    text-align: center;
    padding: 25px;
    margin-top: 50px;
}


/* =========================
   MOBILE
========================= */

@media (max-width: 576px) {

    .navbar-brand {
        font-size: 21px;
    }

    .navbar .btn {
        font-size: 11px;
        padding: 5px;
        margin: 2px;
    }

    .carousel-item img {
        height: 200px;
    }

    .product-image {
        height: 140px;
    }

    .product-card .card-body {
        padding: 9px;
    }

    .product-name {
        font-size: 14px;
        min-height: 35px;
    }

    .product-price {
        font-size: 16px;
    }

    .product-description {
        font-size: 11px;
    }

    .product-buttons .btn {
        font-size: 11px;
        padding: 5px 2px;
    }

}

</style>

</head>


<body>


<!-- =========================
     NAVBAR
========================= -->

<nav class="navbar">

<div class="container">

<a class="navbar-brand" href="index.php">
🛒 SmartShop
</a>

<div>

<a href="products.php" class="btn btn-light btn-sm">
Products
</a>

<a href="cart.php" class="btn btn-warning btn-sm">
🛒 Cart
</a>

<a href="view_wishlist.php" class="btn btn-danger btn-sm">
❤️ Wishlist
</a>

<a href="my_orders.php" class="btn btn-success">
    📦 My Orders
</a>

<a href="logout.php" class="btn btn-dark btn-sm">
Logout
</a>

</div>

</div>

</nav>


<div class="container mt-3">


<!-- =========================
     BANNER
========================= -->

<div
id="bannerSlider"
class="carousel slide"
data-bs-ride="carousel"
>

<div class="carousel-inner">


<div class="carousel-item active">

<img
src="images/banner1.jpg"
class="d-block w-100"
alt="Laptop Sale"
>

<div class="carousel-caption">

<h2>Laptop Mega Sale</h2>

<p>Up to 50% OFF</p>

</div>

</div>


<div class="carousel-item">

<img
src="images/banner2.jpg"
class="d-block w-100"
alt="Mobile Sale"
>

<div class="carousel-caption">

<h2>Latest Mobiles</h2>

<p>Starting from ₹9,999</p>

</div>

</div>


<div class="carousel-item">

<img
src="images/banner3.webp"
class="d-block w-100"
alt="Accessories"
>

<div class="carousel-caption">

<h2>Accessories Collection</h2>

<p>Mouse, Keyboard, Headphones</p>

</div>

</div>


</div>


<button
class="carousel-control-prev"
type="button"
data-bs-target="#bannerSlider"
data-bs-slide="prev"
>

<span class="carousel-control-prev-icon"></span>

</button>


<button
class="carousel-control-next"
type="button"
data-bs-target="#bannerSlider"
data-bs-slide="next"
>

<span class="carousel-control-next-icon"></span>

</button>

</div>



<!-- =========================
     WELCOME
========================= -->

<div class="welcome">

<h2>
Welcome,
<?php echo htmlspecialchars($_SESSION['full_name']); ?>
</h2>

<p>
Shop the latest products at the best prices.
</p>

</div>



<!-- =========================
     CATEGORIES
========================= -->

<h2 class="section-title">
🛍 Shop By Categories
</h2>


<div class="row g-3">

<?php while ($category = $category_result->fetch_assoc()) { ?>

<div class="col-6 col-md-4 col-lg-3">

<div class="card category-card h-100">


<img
src="images/<?php echo htmlspecialchars($category['category_image']); ?>"
class="card-img-top"
alt="<?php echo htmlspecialchars($category['category_name']); ?>"
>


<div class="card-body text-center">

<h5>
<?php echo htmlspecialchars($category['category_name']); ?>
</h5>


<a
href="products.php?category=<?php echo $category['category_id']; ?>"
class="btn btn-warning btn-sm"
>

View Products

</a>

</div>

</div>

</div>

<?php } ?>

</div>



<!-- =========================
     PRODUCTS
========================= -->

<h2 class="section-title">
🔥 Featured Products
</h2>


<div class="row g-3">


<?php while ($product = $product_result->fetch_assoc()) { ?>


<div class="col-6 col-md-4 col-lg-3">


<div class="card product-card h-100">


<img
src="images/<?php echo htmlspecialchars($product['image1']); ?>"
class="product-image"
alt="<?php echo htmlspecialchars($product['product_name']); ?>"
>


<div class="card-body">


<h5 class="product-name">

<?php echo htmlspecialchars($product['product_name']); ?>

</h5>


<div class="product-price">

₹<?php echo number_format($product['price'], 2); ?>

</div>


<p class="product-description">

<?php
echo htmlspecialchars(
    substr($product['description'], 0, 60)
);
?>...

</p>


<div class="product-buttons">


<a
href="product-details.php?id=<?php echo $product['product_id']; ?>"
class="btn btn-warning btn-sm"
>

View

</a>


<a
href="add_to_cart.php?id=<?php echo $product['product_id']; ?>"
class="btn btn-success btn-sm"
>

Cart

</a>


</div>


</div>

</div>


</div>


<?php } ?>


</div>


</div>


<!-- =========================
     FOOTER
========================= -->

<footer>

<h4>SmartShop</h4>

<p>© 2026 All Rights Reserved</p>

</footer>


<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>