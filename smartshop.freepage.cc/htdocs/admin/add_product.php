<?php

session_start();

include '../includes/db.php';


if(!isset($_SESSION['admin_id']))
{
    header("location:admin_login.php");
    exit();
}



if(isset($_POST['add_product']))
{


$category_id = $_POST['category_id'];

$product_name = $_POST['product_name'];

$brand = $_POST['brand'];

$description = $_POST['description'];

$price = $_POST['price'];

$discount = $_POST['discount'];

$stock = $_POST['stock'];

$status = $_POST['status'];



// Image upload

$image1 = $_FILES['image1']['name'];
$image2 = $_FILES['image2']['name'];
$image3 = $_FILES['image3']['name'];


$temp1 = $_FILES['image1']['tmp_name'];
$temp2 = $_FILES['image2']['tmp_name'];
$temp3 = $_FILES['image3']['tmp_name'];



move_uploaded_file($temp1,"../images/".$image1);

move_uploaded_file($temp2,"../images/".$image2);

move_uploaded_file($temp3,"../images/".$image3);




// Insert product

$sql="INSERT INTO products
(category_id,product_name,brand,description,price,discount,stock,image1,image2,image3,status)

VALUES

('$category_id',
'$product_name',
'$brand',
'$description',
'$price',
'$discount',
'$stock',
'$image1',
'$image2',
'$image3',
'$status')";



if($conn->query($sql))
{

echo "Product Added Successfully";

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

<title>Add Product</title>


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


<h2>Add Product</h2>



<form method="POST" enctype="multipart/form-data">


Category ID:

<br>

<input type="number" name="category_id">


<br>


Product Name:

<br>

<input type="text" name="product_name" required>


<br>


Brand:

<br>

<input type="text" name="brand">


<br>


Description:

<br>

<textarea name="description"></textarea>


<br>


Price:

<br>

<input type="number" name="price" required>


<br>


Discount:

<br>

<input type="number" name="discount" value="0">


<br>


Stock:

<br>

<input type="number" name="stock" value="0">


<br>


Image 1:

<br>

<input type="file" name="image1">


<br>


Image 2:

<br>

<input type="file" name="image2">


<br>


Image 3:

<br>

<input type="file" name="image3">


<br>


Status:

<br>

<select name="status">

<option value="Available">
Available
</option>


<option value="Out of Stock">
Out of Stock
</option>


</select>


<br><br>


<button name="add_product">

Add Product

</button>


</form>


</body>

</html>