<?php
session_start();
include 'includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM products WHERE product_id='$id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Product not found!");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Product Details</title>
    

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f4f4;
}

.product-box{
    margin-top:40px;
    background:#fff;
    border-radius:10px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.product-image{
    width:100%;
    height:400px;
    object-fit:contain;
}

.price{
    font-size:30px;
    color:#28a745;
    font-weight:bold;
}

.old-price{
    text-decoration:line-through;
    color:gray;
}

.stock{
    font-weight:bold;
}

.qty{
    width:80px;
}
    /* FORCE SMARTSHOP BLACK + ORANGE THEME */

html,
body {
    background-color: #000000 !important;
    color: #ffffff !important;
}

.container,
.row {
    background-color: transparent !important;
}

.product-box {
    background-color: #111111 !important;
    color: #ffffff !important;
    border: 2px solid #ff7900 !important;
}

.product-box h2,
.product-box h4 {
    color: #ff7900 !important;
}

.product-box h5 {
    color: #cccccc !important;
}

.product-box p {
    color: #ffffff !important;
}

.product-image {
    background-color: #111111 !important;
}

.price {
    color: #00a651 !important;
}

.old-price {
    color: #888888 !important;
}

.btn-cart,
.btn-buy {
    background-color: #ff7900 !important;
    color: #000000 !important;
    border: none !important;
}

.btn-cart:hover,
.btn-buy:hover {
    background-color: #ff9500 !important;
    color: #000000 !important;
}

.description-section {
    border-top: 1px solid #444444 !important;
}

.description-section h4 {
    color: #ff7900 !important;
}

.description-section p {
    color: #dddddd !important;
}

.btn-back {
    background-color: #111111 !important;
    color: #ff7900 !important;
    border: 1px solid #ff7900 !important;
}

.btn-back:hover {
    background-color: #ff7900 !important;
    color: #000000 !important;
}

.navbar {
    background-color: #080808 !important;
    border-bottom: 2px solid #ff7900 !important;
}

.navbar-brand {
    color: #ff7900 !important;
}

footer {
    background-color: #080808 !important;
    color: #ffffff !important;
    border-top: 2px solid #ff7900 !important;
}

</style>

</head>

<body>

<div class="container">

<div class="product-box">

<div class="row">

<div class="col-md-5 text-center">

<img src="images/<?php echo $row['image1']; ?>" class="product-image">

</div>

<div class="col-md-7">

<h2><?php echo $row['product_name']; ?></h2>

<h5 class="text-secondary"><?php echo $row['brand']; ?></h5>

<p>

⭐⭐⭐⭐☆

</p>

<p class="price">

₹<?php echo $row['price']; ?>

<?php
if($row['discount']>0){
$old=$row['price']+($row['price']*$row['discount']/100);
?>

<span class="old-price">
₹<?php echo number_format($old,2); ?>
</span>

<?php
}
?>

</p>

<p>

<b>Discount:</b>

<?php echo $row['discount']; ?>%

</p>

<p class="stock">

<?php

if($row['stock']>0)
{
echo "<span class='text-success'>Available</span>";
}
else
{
echo "<span class='text-danger'>Out Of Stock</span>";
}

?>

</p>

<div class="mb-3">

<label>Quantity</label>

<input type="number" value="1" min="1" class="form-control qty">

</div>

<a href="add_to_cart.php?id=<?php echo $row['product_id']; ?>" class="btn btn-primary">
Add To Cart
</a>

<a href="checkout.php?id=<?php echo $row['product_id']; ?>" class="btn btn-success">
Buy Now
</a>

<hr>

<h4>Description</h4>

<p>

<?php echo nl2br($row['description']); ?>

</p>

</div>

</div>

</div>

</div>

</body>
</html>
