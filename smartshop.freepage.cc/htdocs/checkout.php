
<?php
session_start();
include 'includes/db.php';

/* Check Login */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Get Cart Products */
$sql = "SELECT cart.*, products.product_name, products.price, products.image1
        FROM cart
        JOIN products
        ON cart.product_id = products.product_id
        WHERE cart.user_id='$user_id'";

$result = $conn->query($sql);

/* Calculate Subtotal */
$subtotal = 0;

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {

        $subtotal += $row['price'] * $row['quantity'];
    }
}

/* Run Query Again for Display */
$result = $conn->query($sql);

$shipping = 0;
$discount = 0;

$total = $subtotal + $shipping - $discount;
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Secure Checkout - SmartShop</title>

    <!-- Your Theme -->
    <link rel="stylesheet" href="css/theme.css">

    <!-- Mobile CSS -->
    <link rel="stylesheet" href="css/mobile.css">

    <style>

        /* ==============================
           GENERAL
        ============================== */

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #000;
            color: #fff;
            min-height: 100vh;
        }


        /* ==============================
           NAVBAR
        ============================== */

        .navbar {
            background: #000;
            border-bottom: 1px solid #ff7900;
            padding: 18px 7%;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: #ff7900;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #ff7900;
        }


        /* ==============================
           CHECKOUT HEADER
        ============================== */

        .checkout-header {
            text-align: center;
            padding: 45px 20px 30px;
        }

        .checkout-header h1 {
            color: #ff7900;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .checkout-header p {
            color: #aaa;
            font-size: 16px;
        }


        /* ==============================
           CHECKOUT CONTAINER
        ============================== */

        .checkout-container {
            width: 90%;
            max-width: 1150px;

            margin: 20px auto 60px;

            display: grid;

            grid-template-columns: 1.5fr 1fr;

            gap: 30px;
        }


        /* ==============================
           CARDS
        ============================== */

        .checkout-card {
            background: #111;

            border: 1px solid #2a2a2a;

            border-radius: 12px;

            padding: 25px;

            box-shadow: 0 5px 20px rgba(255, 121, 0, 0.08);
        }

        .checkout-card:hover {
            border-color: #ff7900;
        }


        /* ==============================
           CARD TITLE
        ============================== */

        .card-title {
            color: #ff7900;

            font-size: 21px;

            font-weight: bold;

            margin-bottom: 22px;

            border-bottom: 1px solid #333;

            padding-bottom: 14px;
        }


        /* ==============================
           PRODUCT
        ============================== */

        .product-item {
            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            padding: 15px 0;

            border-bottom: 1px solid #2a2a2a;
        }

        .product-left {
            display: flex;

            align-items: center;

            gap: 15px;
        }

        .product-image {
            width: 75px;

            height: 75px;

            object-fit: contain;

            background: #fff;

            border-radius: 8px;

            padding: 5px;
        }

        .product-info h3 {
            color: #fff;

            font-size: 16px;

            margin-bottom: 7px;
        }

        .product-info span {
            color: #aaa;

            font-size: 14px;
        }

        .product-price {
            color: #ff7900;

            font-weight: bold;

            white-space: nowrap;
        }


        /* ==============================
           PAYMENT
        ============================== */

        .payment-option {
            background: #181818;

            border: 1px solid #333;

            border-radius: 8px;

            padding: 15px;

            margin-bottom: 12px;

            cursor: pointer;

            transition: 0.3s;
        }

        .payment-option:hover {
            border-color: #ff7900;
        }

        .payment-option input {
            accent-color: #ff7900;

            margin-right: 10px;
        }

        .payment-option label {
            color: #fff;

            cursor: pointer;
        }


        /* ==============================
           SUMMARY
        ============================== */

        .summary-row {
            display: flex;

            justify-content: space-between;

            padding: 14px 0;

            border-bottom: 1px solid #292929;

            color: #ddd;
        }

        .summary-row span:last-child {
            color: #fff;
        }

        .free {
            color: #ff7900 !important;

            font-weight: bold;
        }

        .discount {
            color: #ff7900 !important;
        }

        .total-row {
            display: flex;

            justify-content: space-between;

            padding: 20px 0;

            margin-top: 8px;

            font-size: 21px;

            font-weight: bold;
        }

        .total-row span:last-child {
            color: #ff7900;
        }


        /* ==============================
           PLACE ORDER BUTTON
        ============================== */

        .place-order {
            width: 100%;

            background: #ff7900;

            color: #000;

            border: none;

            padding: 15px;

            border-radius: 7px;

            font-size: 17px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;

            margin-top: 10px;
        }

        .place-order:hover {
            background: #fff;

            color: #000;

            transform: translateY(-2px);
        }


        /* ==============================
           BACK TO CART
        ============================== */

        .back-cart {
            display: block;

            text-align: center;

            color: #ff7900;

            text-decoration: none;

            margin-top: 18px;

            font-weight: bold;
        }

        .back-cart:hover {
            color: #fff;
        }


        /* ==============================
           EMPTY CART
        ============================== */

        .empty-cart {
            text-align: center;

            padding: 30px 10px;

            color: #aaa;

            font-size: 16px;
        }


        /* ==============================
           FOOTER
        ============================== */

        footer {
            background: #0b0b0b;

            border-top: 1px solid #222;

            text-align: center;

            padding: 30px 15px;

            color: #888;
        }

        footer h2 {
            color: #ff7900;

            margin-bottom: 8px;
        }

        footer p {
            margin: 6px 0;
        }


        /* ==============================
           MOBILE
        ============================== */

        @media (max-width: 768px) {

            .navbar {
                padding: 15px 20px;

                flex-direction: column;

                gap: 15px;
            }

            .nav-links {
                gap: 18px;

                flex-wrap: wrap;

                justify-content: center;
            }

            .checkout-header h1 {
                font-size: 26px;
            }

            .checkout-container {
                width: 94%;

                grid-template-columns: 1fr;
            }

            .checkout-card {
                padding: 20px;
            }

            .product-item {
                gap: 10px;
            }

            .product-image {
                width: 60px;

                height: 60px;
            }

            .product-info h3 {
                font-size: 14px;
            }

            .product-price {
                font-size: 14px;
            }
        }

    </style>

</head>


<body>


<!-- ==============================
     NAVBAR
============================== -->

<nav class="navbar">

    <a href="index.php" class="logo">
        🛒 SmartShop
    </a>

    <ul class="nav-links">

        <li>
            <a href="index.php">
                Home
            </a>
        </li>

        <li>
            <a href="products.php">
                Products
            </a>
        </li>

        <li>
            <a href="cart.php">
                Cart
            </a>
        </li>

    </ul>

</nav>


<!-- ==============================
     HEADER
============================== -->

<section class="checkout-header">

    <h1>
        🛍 Secure Checkout
    </h1>

    <p>
        Complete your order safely and securely
    </p>

</section>


<!-- ==============================
     CHECKOUT CONTENT
============================== -->

<div class="checkout-container">


    <!-- ==============================
         LEFT SIDE
    ============================== -->

    <div>


        <!-- PRODUCTS -->

        <div class="checkout-card">

            <div class="card-title">
                🛒 Your Products
            </div>


            <?php if ($result && $result->num_rows > 0): ?>


                <?php while ($item = $result->fetch_assoc()): ?>


                    <div class="product-item">


                        <div class="product-left">


                            <!-- PRODUCT IMAGE -->

                            <img
                                src="images/<?php echo htmlspecialchars($item['image1']); ?>"
                                class="product-image"
                                alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                            >


                            <!-- PRODUCT DETAILS -->

                            <div class="product-info">

                                <h3>
                                    <?php
                                    echo htmlspecialchars(
                                        $item['product_name']
                                    );
                                    ?>
                                </h3>

                                <span>
                                    Quantity:
                                    <?php echo $item['quantity']; ?>
                                </span>

                            </div>


                        </div>


                        <!-- PRODUCT TOTAL -->

                        <div class="product-price">

                            ₹<?php

                            echo number_format(

                                $item['price'] * $item['quantity'],

                                2

                            );

                            ?>

                        </div>


                    </div>


                <?php endwhile; ?>


            <?php else: ?>


                <div class="empty-cart">

                    Your cart is empty.

                </div>


            <?php endif; ?>


        </div>


        <!-- PAYMENT METHOD -->

        <div
            class="checkout-card"
            style="margin-top:25px;"
        >

            <div class="card-title">

                💳 Payment Method

            </div>


            <div class="payment-option">

                <input
                    type="radio"
                    id="cod"
                    name="payment"
                    value="cod"
                    checked
                >

                <label for="cod">

                    Cash on Delivery

                </label>

            </div>


            <div class="payment-option">

                <input
                    type="radio"
                    id="online"
                    name="payment"
                    value="online"
                >

                <label for="online">

                    Online Payment

                </label>

            </div>


        </div>


    </div>


    <!-- ==============================
         RIGHT SIDE
    ============================== -->

    <div>


        <div class="checkout-card">


            <div class="card-title">

                💰 Order Summary

            </div>


            <!-- PRODUCTS TOTAL -->

            <div class="summary-row">

                <span>
                    Products Total
                </span>

                <span>

                    ₹<?php

                    echo number_format(
                        $subtotal,
                        2
                    );

                    ?>

                </span>

            </div>


            <!-- SHIPPING -->

            <div class="summary-row">

                <span>
                    Shipping Charge
                </span>

                <span class="free">

                    FREE

                </span>

            </div>


            <!-- DISCOUNT -->

            <div class="summary-row">

                <span>
                    Discount
                </span>

                <span class="discount">

                    ₹<?php

                    echo number_format(
                        $discount,
                        2
                    );

                    ?>

                </span>

            </div>


            <!-- TOTAL -->

            <div class="total-row">

                <span>
                    Total
                </span>

                <span>

                    ₹<?php

                    echo number_format(
                        $total,
                        2
                    );

                    ?>

                </span>

            </div>


            <!-- PLACE ORDER -->

            <button
                type="button"
                class="place-order"
                onclick="placeOrder()"
            >

                Place Order

            </button>


            <!-- BACK TO CART -->

            <a
                href="cart.php"
                class="back-cart"
            >

                ← Back To Cart

            </a>


        </div>


    </div>


</div>


<!-- ==============================
     FOOTER
============================== -->

<footer>

    <h2>
        🛒 SmartShop
    </h2>

    <p>
        Your Trusted Online Shopping Destination
    </p>

    <p>
        © 2026 SmartShop. All Rights Reserved.
    </p>

</footer>


<script>

function placeOrder() {

    alert("Order placed successfully!");

}

</script>


</body>

</html>
```
