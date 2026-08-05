<?php
session_start();
include 'includes/db.php';

// Check if category is selected
if(isset($_GET['category']))
{
    $category_id = $_GET['category'];

    $sql = "SELECT * FROM products
            WHERE category_id='$category_id'
            AND status='Available'";
}
else
{
    $sql = "SELECT * FROM products
            WHERE status='Available'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="css/products.css">

<link rel="stylesheet" href="css/mobile.css">
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>Products</title>

<link rel="stylesheet" href="css/products.css">

<script src="js/script.js"></script>

</head>

<body>

<header>

<h1>SmartShop</h1>
<?php

if(isset($_GET['category']))
{
    $category_id = $_GET['category'];

    $cat = $conn->query("SELECT category_name FROM categories WHERE category_id='$category_id'");

    $category = $cat->fetch_assoc();

    echo "<h3 style='color:blue;'>Category : ".$category['category_name']."</h3>";
}

?>

<input
type="text"
id="search"
placeholder="Search Products..."
onkeyup="searchProducts()">
<br><br>

<a href="products.php" class="btn btn-primary">

Show All Products

</a>

<br><br>

</header>

<div class="container">

<?php

if($result->num_rows>0)
{

while($row=$result->fetch_assoc())
{

?>

<div class="card">

<img src="images/<?php echo $row['image1']; ?>">

<h2><?php echo $row['product_name']; ?></h2>

<h4><?php echo $row['brand']; ?></h4>

<p>

<?php

echo substr($row['description'],0,60);

?>

...

</p>

<h3>

₹ <?php echo $row['price']; ?>

</h3>

<p>

Discount :
<?php echo $row['discount']; ?> %

</p>

<p>

Rating :

⭐

<?php echo $row['rating']; ?>

</p>

<p>

Stock :

<?php echo $row['stock']; ?>

</p>

<div class="buttons">

<a href="product-details.php?id=<?php echo $row['product_id']; ?>">

<button class="btn btn-primary">

View Details

</button>

</a>

<a href="add_to_cart.php?id=<?php echo $row['product_id']; ?>">
    <button class="btn btn-success">

🛒 Add To Cart

</button>
</a>
<a href="wishlist.php?id=<?php echo $row['product_id']; ?>">
<button class="btn btn-danger">

❤️ Wishlist

</button>

</a>

</div>

</div>

<?php

}

}

else

{

echo "<h2>No Products Found</h2>";

}

?>

</div>

</body>

</html>