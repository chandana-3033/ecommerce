<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders
        WHERE user_id='$user_id'
        ORDER BY order_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>My Orders</title>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/mobile.css">
    <link rel="stylesheet" href="css/theme.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
    background:linear-gradient(135deg,#000000,#111111,#222222);
    font-family:'Segoe UI',sans-serif;
    min-height:100vh;
    color:white;
}

/* Navbar */

.navbar{
    background:#111;
    box-shadow:0 5px 15px rgba(0,0,0,.5);
}

.navbar-brand{
    color:#ff8800!important;
    font-size:30px;
    font-weight:bold;
}

.nav-link{
    color:white!important;
    margin-left:15px;
    font-weight:bold;
}

.nav-link:hover{
    color:#ff8800!important;
}

/* Main Box */

.orders-box{
    width:95%;
    max-width:1200px;
    margin:40px auto;
    background:#1b1b1b;
    border-radius:20px;
    padding:30px;
    box-shadow:0 15px 35px rgba(0,0,0,.5);
}

/* Heading */

h2{
    text-align:center;
    color:#ff8800;
    font-size:38px;
    font-weight:bold;
    margin-bottom:30px;
}

/* Table */

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#ff8800;
    color:white;
    text-align:center;
    padding:15px;
}

td{
    background:#222;
    color:white;
    text-align:center;
    padding:15px;
    vertical-align:middle;
}

tr:hover td{
    background:#333;
}

/* Button */

.view-btn{
    background:#ff8800;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
}

.view-btn:hover{
    background:#ff6600;
    color:white;
}

/* Footer */

footer{
    background:#111;
    color:white;
    text-align:center;
    padding:25px;
    margin-top:40px;
    border-top:3px solid #ff8800;
}

/* Mobile */

@media(max-width:768px){

.orders-box{
    width:98%;
    padding:15px;
}

table{
    min-width:800px;
}

.table-responsive{
    overflow-x:auto;
}

h2{
    font-size:28px;
}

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

<div class="orders-box">

<h2>

📦 My Orders

</h2>

<div class="table-responsive">

<table class="table table-dark table-bordered table-hover align-middle">

<tr>

<th>Order ID</th>
<th>Total</th>
<th>Payment</th>
<th>Payment Status</th>
<th>Order Status</th>
<th>Date</th>
<th>Action</th>

</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td>

#<?php echo $row['order_id']; ?>

</td>

<td>

₹<?php echo number_format($row['total_amount'],2); ?>

</td>

<td>

<?php echo $row['payment_method']; ?>

</td>

<td>

<?php

if($row['payment_status']=="Paid")
{
echo "<span class='badge bg-success'>✔ Paid</span>";
}
else
{
echo "<span class='badge bg-warning text-dark'>⏳ Pending</span>";
}

?>

</td>

<td>

<?php

$status=$row['order_status'];

if($status=="Delivered")
{
    echo "<span class='badge bg-success'>✔ Delivered</span>";
}
elseif($status=="Processing")
{
    echo "<span class='badge bg-info text-dark'>🚚 Processing</span>";
}
elseif($status=="Cancelled")
{
    echo "<span class='badge bg-danger'>✖ Cancelled</span>";
}
else
{
    echo "<span class='badge bg-warning text-dark'>⏳ Pending</span>";
}

?>

</td>

<td>

<?php echo date("d M Y",strtotime($row['order_date'])); ?>

</td>

<td>

<a href="order_details.php?id=<?php echo $row['order_id']; ?>" class="view-btn">

👁 View Details

</a>

</td>

</tr>

<?php } ?>

</table>
    </div>

</div>

<footer>

<h4>🛒 SmartShop</h4>

<p>Happy Shopping ❤️</p>

<p>© 2026 SmartShop. All Rights Reserved.</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>