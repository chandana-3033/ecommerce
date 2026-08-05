<?php

session_start();

include '../includes/db.php';


if(isset($_POST['login']))
{

$email = $_POST['email'];

$password = $_POST['password'];


// Check admin details

$sql = "SELECT * FROM admin 
        WHERE email='$email'
        AND password='$password'";


$result = $conn->query($sql);



if($result->num_rows > 0)
{

$row = $result->fetch_assoc();


$_SESSION['admin_id'] = $row['admin_id'];

$_SESSION['admin_name'] = $row['admin_name'];


header("location:dashboard.php");

exit();

}

else
{

echo "Invalid Email or Password";

}


}


?>


<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>Admin Login</title>

</head>


<body>


<h2>Admin Login</h2>


<form method="POST">


<label>Email</label>

<br>

<input type="email" name="email" required>


<br><br>


<label>Password</label>

<br>

<input type="password" name="password" required>


<br><br>


<button type="submit" name="login">

Login

</button>


</form>


</body>

</html>