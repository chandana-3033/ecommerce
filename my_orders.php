<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM orders
        WHERE user_id='$user_id'
        ORDER BY order_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <style>
        table{
            width:80%;
            border-collapse:collapse;
            margin:auto;
        }

        th,td{
            border:1px solid black;
            padding:10px;
            text-align:center;
        }

        h2{
            text-align:center;
        }

        a{
            text-decoration:none;
            color:blue;
        }
    </style>
</head>
<body>

<h2>My Orders</h2>

<table>

<tr>
    <th>Order ID</th>
    <th>Total Amount</th>
    <th>Payment Method</th>
    <th>Payment Status</th>
    <th>Order Status</th>
    <th>Order Date</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?php echo $row['order_id']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td><?php echo $row['payment_method']; ?></td>

<td><?php echo $row['payment_status']; ?></td>

<td><?php echo $row['order_status']; ?></td>

<td><?php echo $row['order_date']; ?></td>

<td>
    <a href="order_details.php?id=<?php echo $row['order_id']; ?>">
        View Details
    </a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>