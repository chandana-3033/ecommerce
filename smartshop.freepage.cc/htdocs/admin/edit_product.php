<?php

session_start();

include '../includes/db.php';


if(!isset($_SESSION['admin_id']))
{
    header("location:admin_login.php");
    exit();
}


$id = $_GET['id'];


// Fetch product details

$result = $conn->query(
"SELECT * FROM products 
WHERE product_id='$id'"
);


$row = $result->fetch_assoc();



// Update product

if(isset($_POST['update_product']))
{


$product_name = $_POST['product_name'];

$brand = $_POST['brand'];

$description = $_POST['description'];

$price = $_POST['price'];

$discount = $_POST['discount'];

$stock = $_POST['stock'];

$status = $_POST['status'];



// Update without changing image

$sql="UPDATE products SET

product_name='$product_name',
brand='$brand',
description='$description',
price='$price',
discount='$discount',
stock='$stock',
status='$status'

WHERE product_id='$id'";



if($conn->query($sql))
{

echo "Product Updated Successfully";

}

else
{

echo "Error: ".$conn->error;

}


}



?>


<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>Edit Product</title>


<style>

input,textarea,select{

width:300px;
padding:8px;
margin:5px;

}


button{

padding:10px 20px;
background:black;
color:white;

}

</style>


</head>


<body>


<h2>Edit Product</h2>



<form method="POST">


Product Name:

<br>

<input type="text"
name="product_name"
value="<?php echo $row['product_name']; ?>">


<br>


Brand:

<br>

<input type="text"
name="brand"
value="<?php echo $row['brand']; ?>">


<br>


Description:

<br>

<textarea name="description">

<?php echo $row['description']; ?>

</textarea>


<br>


Price:

<br>

<input type="number"
name="price"
value="<?php echo $row['price']; ?>">


<br>


Discount:

<br>

<input type="number"
name="discount"
value="<?php echo $row['discount']; ?>">


<br>


Stock:

<br>

<input type="number"
name="stock"
value="<?php echo $row['stock']; ?>">


<br>


Status:

<br>


<select name="status">


<option value="Available"
<?php if($row['status']=="Available") echo "selected"; ?>>
Available
</option>


<option value="Out of Stock"
<?php if($row['status']=="Out of Stock") echo "selected"; ?>>
Out of Stock
</option>


</select>


<br><br>


<button name="update_product">

Update Product

</button>



</form>


</body>

</html>