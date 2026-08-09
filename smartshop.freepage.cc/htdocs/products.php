<?php
session_start();
include 'includes/db.php';

/* =========================
   GET PRODUCTS
========================= */

if (isset($_GET['category'])) {

    $category_id = $_GET['category'];

    $sql = "SELECT * FROM products
            WHERE category_id='$category_id'
            AND status='Available'";

} else {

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

<title>SmartShop - Products</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet"
>

<style>

/* =========================================
   SMARTSHOP PRODUCTS
   BLACK + ORANGE THEME
========================================= */

* {
    box-sizing: border-box;
}

html,
body {
    margin: 0;
    padding: 0;
    min-height: 100%;
    background: #000000 !important;
    color: #ffffff !important;
    font-family: Arial, sans-serif;
}


/* =========================================
   HEADER
========================================= */

header {
    background: #080808 !important;
    color: #ffffff;
    text-align: center;
    padding: 25px 15px;
    border-bottom: 2px solid #ff7900;
}

header h1 {
    margin: 0 0 15px;
    color: #ff7900 !important;
    font-size: 35px;
    font-weight: bold;
}

header h3 {
    color: #ffffff !important;
    margin-bottom: 20px;
}


/* =========================================
   SEARCH BOX
========================================= */

#search {
    width: 90%;
    max-width: 500px;
    padding: 12px 15px;
    border-radius: 7px;
    border: 1px solid #ff7900;
    background: #181818 !important;
    color: #ffffff !important;
    font-size: 16px;
}

#search::placeholder {
    color: #aaaaaa;
}

#search:focus {
    outline: none;
    border-color: #ff9500;
    box-shadow: 0 0 10px rgba(255, 121, 0, 0.4);
}


/* =========================================
   SHOW ALL PRODUCTS BUTTON
========================================= */

header .btn-primary {
    background: #ff7900 !important;
    border: none !important;
    color: #000000 !important;
    font-weight: bold;
    padding: 9px 18px;
}

header .btn-primary:hover {
    background: #ff9500 !important;
    color: #000000 !important;
}


/* =========================================
   PRODUCTS CONTAINER
========================================= */

.container {
    background: #000000 !important;
    color: #ffffff !important;
    padding-top: 35px;
    padding-bottom: 50px;

    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
}


/* =========================================
   PRODUCT CARD
========================================= */

.card {
    background: #111111 !important;
    color: #ffffff !important;

    border: 1px solid #ff7900 !important;
    border-radius: 12px;

    padding: 15px;

    min-height: 500px;

    transition: 0.3s;

    display: flex;
    flex-direction: column;
}

.card:hover {
    transform: translateY(-6px);

    border-color: #ff9500 !important;

    box-shadow:
        0 0 10px rgba(255, 121, 0, 0.3),
        0 0 25px rgba(255, 121, 0, 0.15);
}


/* =========================================
   PRODUCT IMAGE
========================================= */

.card img {
    width: 100%;
    height: 210px;

    object-fit: contain;

    background: #111111 !important;

    border-radius: 8px;

    margin-bottom: 15px;
}


/* =========================================
   PRODUCT NAME
========================================= */

.card h2 {
    color: #ff7900 !important;

    font-size: 20px;
    font-weight: bold;

    margin: 5px 0 10px;
}


/* =========================================
   BRAND
========================================= */

.card h4 {
    color: #ffffff !important;

    font-size: 16px;

    margin-bottom: 10px;
}


/* =========================================
   DESCRIPTION
========================================= */

.card p {
    color: #cccccc !important;

    font-size: 14px;

    line-height: 1.5;
}


/* =========================================
   PRICE
========================================= */

.card h3 {
    color: #00a651 !important;

    font-size: 21px;

    font-weight: bold;

    margin: 10px 0;
}


/* =========================================
   DISCOUNT
========================================= */

.card p:nth-of-type(2) {
    color: #ff7900 !important;
}


/* =========================================
   RATING
========================================= */

.card p:nth-of-type(3) {
    color: #ffffff !important;
}


/* =========================================
   STOCK
========================================= */

.card p:nth-of-type(4) {
    color: #cccccc !important;
}


/* =========================================
   BUTTONS
========================================= */

.buttons {
    display: flex;

    gap: 7px;

    margin-top: auto;

    flex-wrap: wrap;
}

.buttons a {
    flex: 1;
    text-decoration: none;
}

.buttons button {
    width: 100%;
    min-height: 40px;

    border: none !important;

    font-weight: bold;

    border-radius: 6px;
}


/* View Details */

.buttons .btn-primary {
    background: #ff7900 !important;
    color: #000000 !important;
}


/* Add To Cart */

.buttons .btn-success {
    background: #ff7900 !important;
    color: #000000 !important;
}


/* Wishlist */

.buttons .btn-danger {
    background: #222222 !important;
    color: #ff7900 !important;

    border: 1px solid #ff7900 !important;
}


/* Hover */

.buttons .btn:hover {
    background: #ff9500 !important;
    color: #000000 !important;
}


/* =========================================
   NO PRODUCTS
========================================= */

.container > h2 {
    color: #ff7900 !important;

    text-align: center;

    grid-column: 1 / -1;
}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 992px) {

    .container {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 576px) {

    header h1 {
        font-size: 27px;
    }

    #search {
        width: 95%;
    }

    .container {
        grid-template-columns: 1fr;
        padding: 20px 15px;
    }

    .card {
        min-height: auto;
    }

    .card img {
        height: 200px;
    }

    .buttons {
        flex-direction: column;
    }

}

</style>

</head>


<body>


<!-- =========================================
     HEADER
========================================= -->

<header>

<h1>🛒 SmartShop</h1>


<?php

if (isset($_GET['category'])) {

    $category_id = $_GET['category'];

    $cat = $conn->query(
        "SELECT category_name
         FROM categories
         WHERE category_id='$category_id'"
    );

    $category = $cat->fetch_assoc();

    if ($category) {

        echo "<h3>Category : "
            . htmlspecialchars($category['category_name'])
            . "</h3>";
    }
}

?>


<!-- SEARCH -->

<input
type="text"
id="search"
placeholder="🔍 Search Products..."
onkeyup="searchProducts()"
>


<br><br>


<!-- SHOW ALL -->

<a
href="products.php"
class="btn btn-primary"
>

Show All Products

</a>


</header>


<!-- =========================================
     PRODUCTS
========================================= -->

<div class="container">

<?php

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

?>

<div class="card">


<!-- PRODUCT IMAGE -->

<img
src="images/<?php echo htmlspecialchars($row['image1']); ?>"
alt="<?php echo htmlspecialchars($row['product_name']); ?>"
>


<!-- PRODUCT NAME -->

<h2>

<?php
echo htmlspecialchars($row['product_name']);
?>

</h2>


<!-- BRAND -->

<h4>

<?php
echo htmlspecialchars($row['brand']);
?>

</h4>


<!-- DESCRIPTION -->

<p>

<?php

echo htmlspecialchars(
    substr($row['description'], 0, 60)
);

?>...

</p>


<!-- PRICE -->

<h3>

₹ <?php
echo number_format($row['price'], 2);
?>

</h3>


<!-- DISCOUNT -->

<p>

Discount :
<?php
echo htmlspecialchars($row['discount']);
?> %

</p>


<!-- RATING -->

<p>

Rating :

⭐

<?php
echo htmlspecialchars($row['rating']);
?>

</p>


<!-- STOCK -->

<p>

Stock :

<?php
echo htmlspecialchars($row['stock']);
?>

</p>


<!-- BUTTONS -->

<div class="buttons">


<!-- VIEW -->

<a
href="product-details.php?id=<?php echo $row['product_id']; ?>"
>

<button class="btn btn-primary">

View Details

</button>

</a>


<!-- CART -->

<a
href="add_to_cart.php?id=<?php echo $row['product_id']; ?>"
>

<button class="btn btn-success">

🛒 Add To Cart

</button>

</a>


<!-- WISHLIST -->

<a
href="wishlist.php?id=<?php echo $row['product_id']; ?>"
>

<button class="btn btn-danger">

❤️ Wishlist

</button>

</a>


</div>


</div>


<?php

    }

}

else {

?>

<h2>No Products Found</h2>

<?php

}

?>

</div>


<script>

/* =========================================
   SEARCH PRODUCTS
========================================= */

function searchProducts() {

    let input =
        document.getElementById("search")
        .value
        .toLowerCase();

    let cards =
        document.querySelectorAll(".card");

    cards.forEach(function(card) {

        let text =
            card.innerText.toLowerCase();

        if (text.includes(input)) {

            card.style.display = "";

        } else {

            card.style.display = "none";

        }

    });

}

</script>


</body>

</html>