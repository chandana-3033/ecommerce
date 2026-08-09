<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['id']))
{
    header("Location: orders.php");
    exit();
}

$order_id = $_GET['id'];

// Get order details
$order = $conn->query("
SELECT *
FROM orders
WHERE order_id='$order_id'
AND user_id='$user_id'
");

if($order->num_rows == 0)
{
    echo "Order not found!";
    exit();
}

$order_data = $order->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/theme.css">
<link rel="stylesheet" href="css/mobile.css">

<style>

body{
    background:#111;
    color:white;
    font-family:Arial,sans-serif;
}

.container{
    width:90%;
    margin:30px auto;
}

h2{
    color:#ff8800;
    margin-bottom:20px;
}

.card{
    background:#1d1d1d;
    color:white;
    border:none;
    border-radius:15px;
    margin-bottom:30px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#222;
}

th{
    background:#ff8800;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #444;
}

img{
    width:90px;
    height:90px;
    object-fit:cover;
    border-radius:10px;
}

tr:hover{
    background:#333;
}

.btn-back{
    background:#ff8800;
    color:white;
    text-decoration:none;
    padding:12px 25px;
    border-radius:8px;
}

.btn-back:hover{
    background:#ff6600;
    color:white;
}

</style>

</head>

<body>

<div class="container">

<h2>🛒 Order Details</h2>

<div class="card p-4">

<p><strong>Order ID :</strong> <?php echo $order_data['order_id']; ?></p>

<p><strong>Payment Method :</strong> <?php echo $order_data['payment_method']; ?></p>

<p><strong>Payment Status :</strong> <?php echo $order_data['payment_status']; ?></p>

<p><strong>Order Status :</strong> <?php echo $order_data['order_status']; ?></p>

<p><strong>Order Date :</strong> <?php echo $order_data['order_date']; ?></p>

</div>

<div class="table-responsive">

<table>

<tr>

<th>Image</th>
<th>Product</th>
<th>Quantity</th>
<th>Price</th>

</tr>

<?php

$items = $conn->query("
SELECT order_items.*, products.product_name, products.image1
FROM order_items
JOIN products
ON order_items.product_id = products.product_id
WHERE order_items.order_id='$order_id'
");

if($items->num_rows > 0)
{
    while($row = $items->fetch_assoc())
    {
?>

<tr>

<td>

<img src="images/<?php echo $row['image1']; ?>">

</td>

<td>

<?php echo $row['product_name']; ?>

</td>

<td>

<?php echo $row['quantity']; ?>

</td>

<td>

₹<?php echo number_format($row['price'],2); ?>

</td>

</tr>

<?php
    }
}
else
{
?>

<tr>

<td colspan="4">

No products found for this order.

</td>

</tr>

<?php
}
?>

</table>

</div>

<br>

<a href="orders.php" class="btn-back">

⬅ Back to My Orders

</a>

</div>

</body>

</html>