<?php
include 'includes/db.php';

$message="";

if(isset($_POST['register']))
{

$fullname=$_POST['fullname'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
$address=$_POST['address'];
$city=$_POST['city'];
$state=$_POST['state'];
$pincode=$_POST['pincode'];

$sql="INSERT INTO users(full_name,email,phone,password,address,city,state,pincode)
VALUES('$fullname','$email','$phone','$password','$address','$city','$state','$pincode')";

if($conn->query($sql))
{
$message="Registration Successful";
}
else
{
$message="Email or Phone Already Exists";
}

}

?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/mobile.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<title>User Registration</title>

<link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/theme.css">

<script src="js/validation.js"></script>

</head>

<body>

<div class="container">

<h2>Create Account</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST" onsubmit="return validateForm()">

<input type="text"
name="fullname"
id="fullname"
placeholder="Full Name">

<input type="email"
name="email"
id="email"
placeholder="Email Address">

<input type="text"
name="phone"
id="phone"
placeholder="Mobile Number">

<input type="password"
name="password"
id="password"
placeholder="Password">

<textarea
name="address"
placeholder="Address"></textarea>

<input type="text"
name="city"
placeholder="City">

<input type="text"
name="state"
placeholder="State">

<input type="text"
name="pincode"
placeholder="Pincode">

<input
type="submit"
name="register"
value="Register">

</form>

<a href="login.php">Already have an account? Login</a>

</div>

</body>

</html>