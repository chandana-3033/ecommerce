<?php
session_start();
include 'includes/db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT wishlist.*, products.product_name, products.price, products.image1
        FROM wishlist
        JOIN products
        ON wishlist.product_id = products.product_id
        WHERE wishlist.user_id='$user_id'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>My Wishlist</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">❤️ My Wishlist</h2>

<table class="table table-bordered table-hover">

<tr>

<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Action</th>

</tr>

<?php

if($result->num_rows > 0)
{
    while($row = $result->fetch_assoc())
    {
?>

<tr>

<td>

<img src="images/<?php echo $row['image1']; ?>" width="100">

</td>

<td>

<?php echo $row['product_name']; ?>

</td>

<td>

₹<?php echo $row['price']; ?>

</td>

<td>

<a href="add_to_cart.php?id=<?php echo $row['product_id']; ?>" class="btn btn-success btn-sm">

Add To Cart

</a>

<a href="remove_wishlist.php?id=<?php echo $row['wishlist_id']; ?>" class="btn btn-danger btn-sm">

Remove

</a>

</td>

</tr>

<?php

    }
}
else
{
    echo "<tr><td colspan='4' class='text-center'>Your wishlist is empty.</td></tr>";
}

?>

</table>

<a href="products.php" class="btn btn-primary">

Continue Shopping

</a>

</div>

</body>

</html>