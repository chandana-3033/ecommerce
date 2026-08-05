<?php

session_start();

include '../includes/db.php';


if(!isset($_SESSION['admin_id']))
{
    header("location:admin_login.php");
    exit();
}



// Fetch all orders

$sql = "SELECT orders.*, users.full_name 
        FROM orders
        JOIN users
        ON orders.user_id = users.user_id
        ORDER BY order_date DESC";


$result = $conn->query($sql);


?>


<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>View Orders</title>


<style>

table{

width:95%;
border-collapse:collapse;

}


th,td{

border:1px solid black;
padding:10px;
text-align:center;

}


button{

padding:5px 10px;

}


</style>


</head>


<body>


<h2>Customer Orders</h2>



<table>


<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Total Amount</th>
<th>Payment Method</th>
<th>Payment Status</th>
<th>Order Status</th>
<th>Action</th>

</tr>



<?php

while($row=$result->fetch_assoc())
{

?>


<tr>


<td>

<?php echo $row['order_id']; ?>

</td>


<td>

<?php echo $row['full_name']; ?>

</td>


<td>

₹<?php echo $row['total_amount']; ?>

</td>


<td>

<?php echo $row['payment_method']; ?>

</td>


<td>

<?php echo $row['payment_status']; ?>

</td>


<td>

<?php echo $row['order_status']; ?>

</td>



<td>

<a href="update_status.php?id=<?php echo $row['order_id']; ?>">

Update

</a>


</td>



</tr>


<?php

}

?>


</table>


</body>

</html>