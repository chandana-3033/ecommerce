<?php
session_start();
include 'includes/db.php';

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['email'] = $row['email'];

            header("Location: index.php");
            exit();

        } else {

            $message = "Invalid password!";

        }

    } else {

        $message = "User not found!";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SmartShop - Login</title>

<style>

/* ==============================
   SMARTSHOP BLACK + ORANGE LOGIN
============================== */

* {
    box-sizing: border-box;
}

html,
body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #000000 !important;
    color: #ffffff !important;
}


/* ==============================
   MAIN
============================== */

.login-page {

    min-height: 100vh;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 30px 15px;

    background: #000000 !important;
}


/* ==============================
   LOGIN BOX
============================== */

.login-box {

    width: 100%;

    max-width: 420px;

    background: #111111 !important;

    border: 2px solid #ff7900;

    border-radius: 15px;

    padding: 35px;

    box-shadow:
        0 0 20px rgba(255, 121, 0, 0.20);
}


/* ==============================
   LOGO
============================== */

.logo {

    text-align: center;

    color: #ff7900 !important;

    font-size: 32px;

    font-weight: bold;

    margin-bottom: 8px;
}


/* ==============================
   TITLE
============================== */

.login-title {

    text-align: center;

    color: #ffffff !important;

    font-size: 25px;

    margin-bottom: 25px;
}


/* ==============================
   LABEL
============================== */

label {

    display: block;

    color: #ffffff !important;

    font-weight: 600;

    margin-bottom: 7px;
}


/* ==============================
   INPUT
============================== */

input[type="email"],
input[type="password"] {

    width: 100%;

    padding: 12px;

    background: #1a1a1a !important;

    color: #ffffff !important;

    border: 1px solid #555555;

    border-radius: 6px;

    margin-bottom: 18px;

    font-size: 15px;
}

input::placeholder {

    color: #999999;
}

input:focus {

    outline: none;

    border-color: #ff7900;

    box-shadow:
        0 0 7px rgba(255, 121, 0, 0.35);
}


/* ==============================
   LOGIN BUTTON
============================== */

.login-btn {

    width: 100%;

    padding: 12px;

    background: #ff7900 !important;

    color: #000000 !important;

    border: none;

    border-radius: 6px;

    font-size: 16px;

    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;
}

.login-btn:hover {

    background: #ff9500 !important;

    transform: translateY(-1px);
}


/* ==============================
   MESSAGE
============================== */

.message {

    background: #1a1a1a;

    border: 1px solid #ff4444;

    color: #ff6666;

    padding: 10px;

    border-radius: 6px;

    text-align: center;

    margin-bottom: 18px;
}


/* ==============================
   REGISTER
============================== */

.register-text {

    text-align: center;

    color: #cccccc;

    margin-top: 20px;
}

.register-text a {

    color: #ff7900 !important;

    font-weight: bold;

    text-decoration: none;
}

.register-text a:hover {

    color: #ff9500 !important;

    text-decoration: underline;
}


/* ==============================
   MOBILE
============================== */

@media (max-width: 576px) {

    .login-page {

        padding: 20px 12px;

    }

    .login-box {

        padding: 25px 20px;

    }

    .logo {

        font-size: 27px;

    }

    .login-title {

        font-size: 22px;

    }

}

</style>

</head>


<body>


<div class="login-page">


<div class="login-box">


<!-- LOGO -->

<div class="logo">

🛒 SmartShop

</div>


<h2 class="login-title">

Login

</h2>


<?php

if ($message != "") {

?>

<div class="message">

<?php echo htmlspecialchars($message); ?>

</div>

<?php

}

?>


<form method="POST">


<label>

Email

</label>

<input
type="email"
name="email"
placeholder="Enter your email"
required
>


<label>

Password

</label>

<input
type="password"
name="password"
placeholder="Enter your password"
required
>


<button
type="submit"
name="login"
class="login-btn"
>

Login

</button>


</form>


<div class="register-text">

Don't have an account?

<a href="register.php">

Register

</a>

</div>


</div>

</div>


</body>

</html>