<?php

session_start();

include 'includes/db.php';



if(!isset($_SESSION['user_id']))
{
    header("location:login.php");
    exit();
}


$user_id = $_SESSION['user_id'];

$total = $_POST['total'];

$payment_method = $_POST['payment_method'];



// Insert order

$sql = "INSERT INTO orders
(user_id,total_amount,payment_method,payment_status,order_status)

VALUES

('$user_id',
'$total',
'$payment_method',
'Pending',
'Pending')";



if($conn->query($sql))
{


// Get last order id

$order_id = $conn->insert_id;



// Get cart products

$cart = $conn->query(

"SELECT cart.*, products.price
FROM cart
JOIN products
ON cart.product_id = products.product_id
WHERE cart.user_id='$user_id'"

);



while($row=$cart->fetch_assoc())
{


$product_id = $row['product_id'];

$quantity = $row['quantity'];

$price = $row['price'];



// Insert into order_items

$conn->query(

"INSERT INTO order_items
(order_id,product_id,quantity,price)

VALUES

('$order_id',
'$product_id',
'$quantity',
'$price')"

);


}



// Clear cart

$conn->query(

"DELETE FROM cart
WHERE user_id='$user_id'"

);



echo "

<h2>Order Placed Successfully</h2>

<p>Order ID: $order_id</p>

<a href='my_orders.php'>
View My Orders
</a>

";


}

else
{

echo "Order Failed ".$conn->error;

}


?>