<?php

session_start();


if(!isset($_SESSION['admin_id']))
{
    header("location:admin_login.php");
    exit();
}

?>


<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>Admin Dashboard</title>


<style>

body{
    font-family:Arial;
}

a{

display:inline-block;
padding:10px 20px;
margin:10px;
background:black;
color:white;
text-decoration:none;

}


</style>


</head>


<body>


<h2>
Welcome Admin 
<?php echo $_SESSION['admin_name']; ?>
</h2>



<a href="add_product.php">
Add Product
</a>



<a href="manage_products.php">
Manage Products
</a>



<a href="view_orders.php">
View Orders
</a>



<a href="logout.php">
Logout
</a>



</body>

</html>