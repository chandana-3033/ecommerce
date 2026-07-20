<?php
session_start();
include 'includes/db.php';

if(!isset($_GET['id']))
{
    header("Location: products.php");
    exit();
}

$product_id = $_GET['id'];

$sql = "SELECT * FROM products WHERE product_id='$product_id'";
$result = $conn->query($sql);

if($result->num_rows == 0)
{
    echo "Product not found!";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title><?php echo $row['product_name']; ?></title>

<link rel="stylesheet" href="css/product-details.css">

</head>

<body>

<div class="container">

<div class="left">

<img class="main-image"
src="images/<?php echo $row['image1']; ?>">

<div class="gallery">

<?php if($row['image1']){ ?>
<img src="images/<?php echo $row['image1']; ?>">
<?php } ?>

<?php if($row['image2']){ ?>
<img src="images/<?php echo $row['image2']; ?>">
<?php } ?>

<?php if($row['image3']){ ?>
<img src="images/<?php echo $row['image3']; ?>">
<?php } ?>

</div>

</div>

<div class="right">

<h1><?php echo $row['product_name']; ?></h1>

<h2><?php echo $row['brand']; ?></h2>

<p>

<?php echo $row['description']; ?>

</p>

<h3>

Price :
₹ <?php echo $row['price']; ?>

</h3>

<h3>

Discount :
<?php echo $row['discount']; ?> %

</h3>

<h3>

Rating :
⭐ <?php echo $row['rating']; ?>

</h3>

<h3>

Stock :
<?php echo $row['stock']; ?>

</h3>

<h3>

Status :
<?php echo $row['status']; ?>

</h3>

<br>
<a href="add_to_cart.php?id=<?php echo $row['product_id']; ?>">
<button>Add To Cart</button>
</a>

<a href="wishlist.php?id=<?php echo $row['product_id']; ?>">
<button>Wishlist</button>
</a>

<br><br>

<a href="products.php">

<button>Back To Products</button>

</a>

<br><br>

<hr>

<h2>⭐ Write a Review</h2>

<form action="add_review.php" method="POST">

<input type="hidden"
name="product_id"
value="<?php echo $product_id; ?>">

<label>Rating</label>

<select name="rating" class="form-control" required>

<option value="">Select Rating</option>
<option value="5">⭐⭐⭐⭐⭐</option>
<option value="4">⭐⭐⭐⭐</option>
<option value="3">⭐⭐⭐</option>
<option value="2">⭐⭐</option>
<option value="1">⭐</option>

</select>

<br>

<label>Your Review</label>

<textarea
name="review"
class="form-control"
rows="4"
required></textarea>

<br>

<button type="submit" class="btn btn-primary">

Submit Review

</button>

</form>

<hr>

<h2>Customer Reviews</h2>

<?php

$review_sql = "SELECT reviews.*, users.full_name
               FROM reviews
               JOIN users
               ON reviews.user_id = users.user_id
               WHERE product_id='$product_id'
               ORDER BY review_date DESC";

$review_result = $conn->query($review_sql);

if($review_result->num_rows > 0)
{
    while($review = $review_result->fetch_assoc())
    {
?>

<div class="card mt-3">

<div class="card-body">

<h5><?php echo $review['full_name']; ?></h5>

<p>

<?php
for($i=1; $i<=$review['rating']; $i++)
{
    echo "⭐";
}
?>

</p>

<p>

<?php echo $review['review']; ?>

</p>

<small>

<?php echo $review['review_date']; ?>

</small>

</div>

</div>

<?php
    }
}
else
{
    echo "<p>No reviews available.</p>";
}
?>

</div>

</div>

</body>

</html>