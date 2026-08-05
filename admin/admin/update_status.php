<?php

session_start();

include '../includes/db.php';


if(!isset($_SESSION['admin_id']))
{
    header("location:admin_login.php");
    exit();
}



$order_id = $_GET['id'];



// Update status

if(isset($_POST['update_status']))
{

$order_status = $_POST['order_status'];



$sql = "UPDATE orders SET
order_status='$order_status'
WHERE order_id='$order_id'";



if($conn->query($sql))
{

echo "Order Status Updated Successfully";

}

else
{

echo "Error: ".$conn->error;

}

}



// Get order details

$result = $conn->query(
"SELECT * FROM orders
WHERE order_id='$order_id'"
);


$row = $result->fetch_assoc();


?>


<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>Update Order Status</title>


<style>

select,button{

padding:10px;
margin:10px;

}

button{

background:black;
color:white;
border:none;

}

</style>


</head>


<body>


<h2>Update Order Status</h2>



<p>
Order ID:
<?php echo $row['order_id']; ?>
</p>


<p>
Total Amount:
₹<?php echo $row['total_amount']; ?>
</p>



<form method="POST">


<label>
Order Status
</label>


<br>


<select name="order_status">


<option value="Pending"
<?php if($row['order_status']=="Pending") echo "selected"; ?>>
Pending
</option>


<option value="Processing"
<?php if($row['order_status']=="Processing") echo "selected"; ?>>
Processing
</option>


<option value="Shipped"
<?php if($row['order_status']=="Shipped") echo "selected"; ?>>
Shipped
</option>


<option value="Delivered"
<?php if($row['order_status']=="Delivered") echo "selected"; ?>>
Delivered
</option>


<option value="Cancelled"
<?php if($row['order_status']=="Cancelled") echo "selected"; ?>>
Cancelled
</option>


</select>


<br>


<button name="update_status">

Update Status

</button>


</form>


</body>

</html>