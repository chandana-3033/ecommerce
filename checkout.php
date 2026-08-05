<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id=$_SESSION['user_id'];

$sql="SELECT cart.*,products.product_name,products.price,products.image1
FROM cart
JOIN products
ON cart.product_id=products.product_id
WHERE cart.user_id='$user_id'";

$result=$conn->query($sql);

$total=0;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=1200">

<title>SmartShop Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 <link rel="stylesheet" href="css/mobile.css">

    <link rel="stylesheet" href="css/theme.css">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{

background:linear-gradient(135deg,#3a7bd5,#00d2ff,#6a11cb);

font-family:'Segoe UI',sans-serif;

min-height:100vh;

}

/* Navbar */

.navbar{

background:#0d1b52;

box-shadow:0 5px 15px rgba(0,0,0,.3);

}

.navbar-brand{

font-size:30px;

font-weight:bold;

color:white!important;

}

.nav-link{

color:white!important;

font-weight:bold;

margin-left:15px;

}

.nav-link:hover{

color:#ffd700!important;

}

/* Checkout Box */

.checkout-box{

width:95%;

max-width:1200px;

margin:40px auto;

background:white;

padding:35px;

border-radius:25px;

box-shadow:0px 15px 40px rgba(0,0,0,.25);

}

/* Title */

.checkout-title{

text-align:center;

font-size:40px;

font-weight:bold;

color:#0d6efd;

margin-bottom:10px;

}

.checkout-sub{

text-align:center;

color:gray;

margin-bottom:30px;

}

/* Table */

table{

width:100%;

border-collapse:collapse;

}

th{

background:linear-gradient(to right,#ff512f,#dd2476);

color:white;

padding:18px;

font-size:18px;

}

td{

padding:18px;

text-align:center;

border-bottom:1px solid #eee;

}

tr:hover{

background:#fff8ea;

transition:.3s;

}

/* Product Image */

.product-img{

width:90px;

height:90px;

border-radius:15px;

object-fit:cover;

transition:.4s;

}

.product-img:hover{

transform:scale(1.1);

}

/* Grand Total */

.total-row{

background:#ff9800;

color:white;

font-size:22px;

font-weight:bold;

}

/* Section */

.section-title{

font-size:28px;

font-weight:bold;

color:#0d6efd;

margin-top:40px;

margin-bottom:20px;

}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand"
href="index.php">

🛒 SmartShop

</a>

<div>

<a href="index.php"
class="nav-link d-inline">

Home

</a>

<a href="products.php"
class="nav-link d-inline">

Products

</a>

<a href="cart.php"
class="nav-link d-inline">

Cart

</a>

</div>

</div>

</nav>

<div class="checkout-box desktop-layout">

<h1 class="checkout-title">

🛍 Secure Checkout

</h1>

<p class="checkout-sub">

Complete your order safely and securely

</p>

<div class="row">

<?php

while($row = $result->fetch_assoc())
{

$item_total = $row['price'] * $row['quantity'];

$total += $item_total;

?>

<div class="col-12 mb-4">

<div class="card shadow border-0 rounded-4">

<div class="card-body">


<div class="row align-items-center">

<div class="col-12 col-md-3 text-center mb-3">

<img src="images/<?php echo $row['image1']; ?>"
class="img-fluid rounded product-img">

</div>

<div class="col-12 col-md-6 text-center text-md-start mb-3">

<h4><?php echo $row['product_name']; ?></h4>

<p>
💰 Price:
<b class="text-success">
₹<?php echo number_format($row['price'],2); ?>
</b>
</p>

<p>
📦 Quantity:
<b><?php echo $row['quantity']; ?></b>
</p>

<p>
💳 Total:
<b class="text-danger">
₹<?php echo number_format($item_total,2); ?>
</b>
</p>

</div>

<div class="col-12 col-md-3 text-center">

<a href="product-details.php?id=<?php echo $row['product_id']; ?>"
class="btn btn-primary w-100">

View Product

</a>

</div>

</div>

</div>

</div>

</div>

<?php
}
?>

</div>
<h2 class="section-title">

💳 Payment Method

</h2>

<form action="place_order.php" method="POST">

<input
type="hidden"
name="total"
value="<?php echo $total; ?>">
    <div class="row">

<div class="col-md-4 mb-4">

<label class="payment-card">

<input
type="radio"
name="payment_method"
value="Cash on Delivery"
required>

<div class="text-center">

<i class="bi bi-truck payment-icon text-success"></i>

<h4>Cash On Delivery</h4>

<p>Pay when the product reaches your home.</p>

</div>

</label>

</div>

<div class="col-md-4 mb-4">

<label class="payment-card">

<input
type="radio"
name="payment_method"
value="UPI">

<div class="text-center">

<i class="bi bi-phone payment-icon text-primary"></i>

<h4>UPI Payment</h4>

<p>Google Pay, PhonePe, Paytm</p>

</div>

</label>

</div>

<div class="col-md-4 mb-4">

<label class="payment-card">

<input
type="radio"
name="payment_method"
value="Card">

<div class="text-center">

<i class="bi bi-credit-card payment-icon text-danger"></i>

<h4>Debit / Credit Card</h4>

<p>Visa, MasterCard & RuPay</p>

</div>

</label>

</div>

</div>

<hr class="my-5">




<div class="summary-box">

<h3 class="mb-4">

💰 Order Summary

</h3>

<div class="d-flex justify-content-between">

<span>Products Total</span>

<b>

₹<?php echo number_format($total,2); ?>

</b>

</div>

<hr>

<div class="d-flex justify-content-between">

<span>Shipping Charge</span>

<span class="text-success">

FREE

</span>

</div>

<hr>

<div class="d-flex justify-content-between">

<span>Discount</span>

<span class="text-primary">

₹0.00

</span>

</div>

<hr>

<div class="d-flex justify-content-between">

<h4>Total Amount</h4>

<h4 class="text-danger">

₹<?php echo number_format($total,2); ?>

</h4>

</div>

</div>

<br>

<button
type="submit"
class="place-btn">

<i class="bi bi-bag-check-fill"></i>

Place Order

</button>

</form>

<div class="text-center mt-4">

<a
href="cart.php"
class="btn btn-outline-primary btn-lg">

<i class="bi bi-arrow-left-circle"></i>

Back To Cart

</a>

</div>

</div>

<style>

.payment-card{

display:block;

background:white;

padding:25px;

border-radius:20px;

border:3px solid #ddd;

cursor:pointer;

transition:.4s;

height:100%;

}

.payment-card:hover{

transform:translateY(-10px);

border-color:#0d6efd;

box-shadow:0 15px 30px rgba(0,0,0,.25);

}

.payment-card input{

margin-bottom:15px;

}

.payment-icon{

font-size:55px;

margin-bottom:15px;

}

.address-box{

background:linear-gradient(135deg,#e3f2fd,#ffffff);

padding:25px;

border-radius:20px;

box-shadow:0 8px 20px rgba(0,0,0,.15);

}

.summary-box{

background:linear-gradient(135deg,#fff8e1,#ffe082);

padding:25px;

border-radius:20px;

box-shadow:0 10px 20px rgba(0,0,0,.15);

}

.place-btn{

width:100%;

padding:18px;

font-size:22px;

font-weight:bold;

border:none;

border-radius:15px;

background:linear-gradient(to right,#00c853,#64dd17);

color:white;

transition:.4s;

}

.place-btn:hover{

background:linear-gradient(to right,#ff512f,#dd2476);

transform:scale(1.03);

box-shadow:0 15px 30px rgba(0,0,0,.30);

}

footer{

margin-top:60px;

background:#0d1b52;

color:white;

text-align:center;

padding:25px;

font-size:18px;

}

@media(max-width:768px){

.checkout-title{

font-size:30px;

}

.payment-card{

margin-bottom:20px;

}

}
.desktop-layout{
    min-width:1200px;
}

body{
    overflow-x:auto;
}

@media(max-width:768px){

    body{
        min-width:1200px;
    }

    .checkout-box{
        width:1200px;
        margin:20px auto;
    }

}
</style>

<footer>

<h3>

🛒 SmartShop

</h3>

<p>

Your Trusted Online Shopping Destination

</p>

<p>

© 2026 SmartShop. All Rights Reserved.

</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>