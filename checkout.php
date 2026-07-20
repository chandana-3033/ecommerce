<?php
session_start();
include 'includes/db.php';


if(!isset($_SESSION['user_id']))
{
    header("location:login.php");
    exit();
}


$user_id = $_SESSION['user_id'];


// Fetch cart products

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

<title>Checkout</title>

<style>

table{
    width:80%;
    border-collapse:collapse;
}

th,td{
    border:1px solid black;
    padding:10px;
    text-align:center;
}

img{
    width:100px;
    height:100px;
    object-fit:cover;
}

button{
    padding:10px 20px;
    background:black;
    color:white;
    border:none;
    cursor:pointer;
}

</style>

</head>


<body>


<h2>Checkout</h2>


<table>


<tr>

<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>

</tr>



<?php

while($row = $result->fetch_assoc())
{

$item_total = $row['price'] * $row['quantity'];

$total += $item_total;

?>


<tr>


<td>

<img src="images/<?php echo $row['image1']; ?>">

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

₹<?php echo $item_total; ?>

</td>


</tr>


<?php

}

?>


<tr>

<td colspan="4">

<b>Grand Total</b>

</td>


<td>

<b>
₹<?php echo $total; ?>
</b>

</td>


</tr>


</table>



<br><br>


<h3>Select Payment Method</h3>



<form action="place_order.php" method="POST">


<input type="hidden" 
name="total" 
value="<?php echo $total; ?>">



<input type="radio"
name="payment_method"
value="Cash on Delivery"
required>

Cash on Delivery


<br><br>


<input type="radio"
name="payment_method"
value="UPI">

UPI


<br><br>


<input type="radio"
name="payment_method"
value="Card">

Card


<br><br>



<button type="submit">

Place Order

</button>


</form>



</body>
</html>