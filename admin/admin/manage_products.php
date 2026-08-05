<?php

session_start();

include '../includes/db.php';


if(!isset($_SESSION['admin_id']))
{
    header("location:admin_login.php");
    exit();
}


// Delete product

if(isset($_GET['delete']))
{

$id=$_GET['delete'];


$conn->query(
"DELETE FROM products 
WHERE product_id='$id'"
);


header("location:manage_products.php");

}



$result=$conn->query(
"SELECT * FROM products"
);


?>


<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>Manage Products</title>


<style>

table{

width:90%;
border-collapse:collapse;

}


th,td{

border:1px solid black;
padding:10px;
text-align:center;

}


img{

width:80px;
height:80px;

}


a{

text-decoration:none;

}

</style>


</head>


<body>


<h2>Manage Products</h2>



<table>


<tr>

<th>Image</th>
<th>Name</th>
<th>Brand</th>
<th>Price</th>
<th>Stock</th>
<th>Status</th>
<th>Action</th>

</tr>



<?php

while($row=$result->fetch_assoc())
{

?>


<tr>


<td>

<img src="../images/<?php echo $row['image1']; ?>">

</td>



<td>

<?php echo $row['product_name']; ?>

</td>



<td>

<?php echo $row['brand']; ?>

</td>



<td>

₹<?php echo $row['price']; ?>

</td>



<td>

<?php echo $row['stock']; ?>

</td>



<td>

<?php echo $row['status']; ?>

</td>



<td>


<a href="edit_product.php?id=<?php echo $row['product_id']; ?>">

Edit

</a>


<br><br>


<a href="manage_products.php?delete=<?php echo $row['product_id']; ?>"
onclick="return confirm('Delete this product?')">

Delete

</a>


</td>


</tr>


<?php

}

?>


</table>



</body>

</html>