<?php

session_start();

include 'includes/db.php';


if(!isset($_SESSION['user_id']))
{
    header("location:login.php");
    exit();
}


$user_id=$_SESSION['user_id'];

$order_id=$_GET['id'];



// Get order details

$order=$conn->query(

"SELECT * FROM orders
WHERE order_id='$order_id'
AND user_id='$user_id'"

);


$order_data=$order->fetch_assoc();



?>



<!DOCTYPE html>

<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/mobile.css">
    <link rel="stylesheet" href="css/theme.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>Order Details</title>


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

width:80px;

}

</style>


</head>


<body>



<h2>Order Details</h2>



<p>
Order ID:
<?php echo $order_data['order_id']; ?>
</p>


<p>
Payment Method:
<?php echo $order_data['payment_method']; ?>
</p>


<p>
Order Status:
<?php echo $order_data['order_status']; ?>
</p>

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
WHERE order_items.order_id = '$order_id'
");

while($row = $items->fetch_assoc())
{
?>

<tr>

    <td>
        <img src="images/<?php echo $row['image1']; ?>" width="80">
    </td>

    <td>
        <?php echo $row['product_name']; ?>
    </td>

    <td>
        <?php echo $row['quantity']; ?>
    </td>

    <td>
        ₹<?php echo $row['price']; ?>
    </td>

</tr>

<?php
}
?>

</table>
</body>
</html>



<table>


<tr>

<th>Image</th>
<th>Product</th>
<th>Quantity</th>
<th>Price</th>

</tr>



<?php


$items=$conn->query(

"SELECT order_items.*, products.product_name, products.image1

FROM order_items

JOIN products

ON order_items.product_id=products.product_id

WHERE order_items.order_id='$order_id'"

);



while($row=$items->fetch_assoc())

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

₹<?php echo $row['price']; ?>

</td>


</tr>


<?php

}

?>


</table>


</body>

</html>