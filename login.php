<?php
session_start();
include 'includes/db.php';

$message = "";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0)
    {
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password']))
        {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['full_name'] = $row['full_name'];

            header("Location: index.php");
            exit();
        }
        else
        {
            $message = "Incorrect Password!";
        }
    }
    else
    {
        $message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<title>Login</title>

<link rel="stylesheet" href="css/style.css">

<script src="js/validation.js"></script>

</head>

<body>

<div class="container">

<h2>User Login</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST" onsubmit="return validateLogin()">

<input
type="email"
name="email"
id="email"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
id="password"
placeholder="Enter Password"
required>

<input
type="submit"
name="login"
value="Login">

</form>

<br>

<a href="register.php">Create New Account</a>

</div>

</body>
</html>