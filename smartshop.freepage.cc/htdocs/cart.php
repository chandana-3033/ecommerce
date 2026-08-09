<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT cart.*, products.product_name, products.price, products.image1
        FROM cart
        JOIN products
        ON cart.product_id = products.product_id
        WHERE cart.user_id='$user_id'";

$result = $conn->query($sql);

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>Shopping Cart</title>

<link rel="stylesheet" href="css/cart.css">
    <link rel="stylesheet" href="css/mobile.css">
    <link rel="stylesheet" href="css/theme.css">

</head>

<body>

<h1 align="center">Shopping Cart</h1>

<div class="table-responsive">

<table class="table table-dark table-bordered table-hover align-middle">

<tr>

<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>

</tr>

<?php

while($row = $result->fetch_assoc())
{
$itemTotal = $row['price'] * $row['quantity'];
$total += $itemTotal;

?>

<tr>

<td>

<img src="images/<?php echo $row['image1']; ?>" width="100">

</td>

<td>

<?php echo $row['product_name']; ?>

</td>

<td>

₹<?php echo $row['price']; ?>

</td>

<td>

<?php echo $row['quantity']; ?>

</td>

<td>

₹<?php echo $itemTotal; ?>

</td>

<td>

<a href="remove_cart.php?id=<?php echo $row['cart_id']; ?>">

Remove

</a>

</td>

</tr>

<?php

}

?>

<tr>

<td colspan="4">

<b>Grand Total</b>

</td>

<td colspan="2">

<b>

₹<?php echo $total; ?>

</b>

</td>

</tr>

</table>
    </div>

<br>

<center>

<a href="products.php">

<button>Continue Shopping</button>

</a>

<a href="checkout.php">

<button>Checkout</button>

</a>

</center>

</body>

</html>