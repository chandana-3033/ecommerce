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

<title>SmartShop - My Wishlist</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet"
>

<style>

/* =========================================
   SMARTSHOP WISHLIST
   BLACK + ORANGE THEME
========================================= */

* {
    box-sizing: border-box;
}

html,
body {
    margin: 0;
    padding: 0;
    min-height: 100%;
    background: #000000 !important;
    color: #ffffff !important;
    font-family: 'Segoe UI', Arial, sans-serif;
}


/* =========================================
   NAVBAR
========================================= */

.navbar {
    background: #080808 !important;
    border-bottom: 2px solid #ff7900;
    padding: 15px 0;
}

.navbar-brand {
    color: #ff7900 !important;
    font-size: 28px;
    font-weight: bold;
}

.nav-link {
    color: #ffffff !important;
    font-weight: bold;
    margin-left: 15px;
    text-decoration: none;
}

.nav-link:hover {
    color: #ff7900 !important;
}


/* =========================================
   WISHLIST BANNER
========================================= */

.banner {
    background: #111111 !important;

    border: 1px solid #ff7900;

    border-radius: 15px;

    padding: 30px;

    margin: 30px 0;

    text-align: center;

    box-shadow: 0 0 15px rgba(255,121,0,0.15);
}

.banner h1 {
    color: #ff7900 !important;

    font-weight: bold;

    margin-bottom: 10px;
}

.banner p {
    color: #cccccc !important;

    margin: 0;
}


/* =========================================
   PRODUCT CARD
========================================= */

.product-card {

    background: #111111 !important;

    color: #ffffff !important;

    border: 1px solid #333333;

    border-radius: 12px;

    overflow: hidden;

    transition: .3s;

    height: 100%;

    box-shadow: none;
}

.product-card:hover {

    transform: translateY(-7px);

    border-color: #ff7900;

    box-shadow:
        0 0 15px rgba(255,121,0,0.35);
}


/* =========================================
   PRODUCT IMAGE
========================================= */

.product-card img {

    width: 100%;

    height: 240px;

    object-fit: contain;

    padding: 15px;

    background: #080808 !important;
}


/* =========================================
   CARD BODY
========================================= */

.card-body {

    text-align: center;

    background: #111111 !important;

    padding: 20px;
}


/* =========================================
   PRODUCT NAME
========================================= */

.card-body h4 {

    color: #ff7900 !important;

    font-weight: bold;

    min-height: 30px;

    margin-bottom: 10px;
}


/* =========================================
   RATING
========================================= */

.rating {

    color: #ff7900 !important;

    font-size: 18px;

    margin-bottom: 10px;
}


/* =========================================
   PRICE
========================================= */

.price {

    color: #00a651 !important;

    font-size: 24px;

    font-weight: bold;

    margin-bottom: 15px;
}


/* =========================================
   STOCK
========================================= */

.stock {

    display: inline-block;

    background: #00a651 !important;

    color: #ffffff !important;

    padding: 5px 15px;

    border-radius: 20px;

    margin-bottom: 15px;

    font-weight: bold;
}


/* =========================================
   ADD TO CART
========================================= */

.btn-cart {

    width: 100%;

    margin-bottom: 10px;

    background: #ff7900 !important;

    color: #000000 !important;

    border: none !important;

    font-weight: bold;
}

.btn-cart:hover {

    background: #ff9500 !important;

    color: #000000 !important;
}


/* =========================================
   REMOVE BUTTON
========================================= */

.btn-remove {

    width: 100%;

    background: #222222 !important;

    color: #ff7900 !important;

    border: 1px solid #ff7900 !important;

    font-weight: bold;
}

.btn-remove:hover {

    background: #ff7900 !important;

    color: #000000 !important;
}


/* =========================================
   EMPTY WISHLIST
========================================= */

.empty-wishlist {

    background: #111111 !important;

    color: #ffffff !important;

    border: 1px solid #ff7900 !important;

    border-radius: 12px;

    padding: 35px;

    text-align: center;
}

.empty-wishlist h3 {

    color: #ff7900 !important;
}

.empty-wishlist p {

    color: #cccccc !important;
}


/* =========================================
   CONTINUE SHOPPING
========================================= */

.continue-shopping {

    background: #ff7900 !important;

    color: #000000 !important;

    border: none !important;

    font-weight: bold;

    padding: 12px 25px;

    border-radius: 6px;
}

.continue-shopping:hover {

    background: #ff9500 !important;

    color: #000000 !important;
}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 768px) {

    .navbar-brand {
        font-size: 22px;
    }

    .nav-link {
        font-size: 13px;
        margin-left: 5px;
    }

    .banner {
        padding: 20px;
        margin: 20px 0;
    }

    .banner h1 {
        font-size: 25px;
    }

    .product-card img {
        height: 200px;
    }

}

</style>

</head>


<body>


<!-- =========================================
     NAVBAR
========================================= -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a
class="navbar-brand"
href="index.php"
>

🛒 SmartShop

</a>


<div>

<a
href="index.php"
class="nav-link d-inline"
>
Home
</a>

<a
href="products.php"
class="nav-link d-inline"
>
Products
</a>

<a
href="cart.php"
class="nav-link d-inline"
>
Cart
</a>

<a
href="logout.php"
class="nav-link d-inline"
>
Logout
</a>

</div>

</div>

</nav>


<!-- =========================================
     MAIN
========================================= -->

<div class="container">


<!-- WISHLIST BANNER -->

<div class="banner">

<h1>❤️ My Wishlist</h1>

<p>
Save your favourite products and buy them anytime.
</p>

</div>


<!-- =========================================
     PRODUCTS
========================================= -->

<div class="row">


<?php

if($result->num_rows > 0)
{

while($row = $result->fetch_assoc())
{

?>


<div class="col-lg-4 col-md-6 mb-4">


<div class="product-card">


<!-- PRODUCT IMAGE -->

<img
src="images/<?php echo htmlspecialchars($row['image1']); ?>"
alt="<?php echo htmlspecialchars($row['product_name']); ?>"
>


<div class="card-body">


<!-- PRODUCT NAME -->

<h4>

<?php

echo htmlspecialchars($row['product_name']);

?>

</h4>


<!-- RATING -->

<div class="rating">

⭐⭐⭐⭐⭐

</div>


<!-- PRICE -->

<p class="price">

₹<?php

echo number_format($row['price'],2);

?>

</p>


<!-- STOCK -->

<span class="stock">

Available

</span>


<br>


<!-- ADD TO CART -->

<a
href="add_to_cart.php?id=<?php echo $row['product_id']; ?>"
class="btn btn-cart"
>

🛒 Add To Cart

</a>


<!-- REMOVE -->

<a
href="remove_wishlist.php?id=<?php echo $row['wishlist_id']; ?>"
class="btn btn-remove"
>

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


<!-- EMPTY WISHLIST -->

<div class="col-12">

<div class="empty-wishlist">

<h3>
❤️ Your Wishlist is Empty
</h3>

<p>
Add products to your wishlist and they will appear here.
</p>

<a
href="products.php"
class="btn continue-shopping"
>

Continue Shopping

</a>

</div>

</div>


<?php

}

?>


</div>


<!-- =========================================
     CONTINUE SHOPPING
========================================= -->

<div class="text-center mt-4 mb-5">

<a
href="products.php"
class="btn continue-shopping"
>

🛍 Continue Shopping

</a>

</div>


</div>


</body>

</html>