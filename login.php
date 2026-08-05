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

    if($result && $result->num_rows > 0)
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



<?php
session_start();
include 'includes/db.php';

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['full_name'] = $row['full_name'];

            header("Location: index.php");
            exit();

        } else {

            $message = "Incorrect Password!";

        }

    } else {

        $message = "Email not found!";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartShop Login</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    >

    <!-- Login CSS -->
    <link rel="stylesheet" href="css/login.css">

</head>

<body>

<div class="shop-header">

    <i class="bi bi-cart4"></i>

    <h1>SmartShop</h1>

    <p>Login to continue shopping</p>

</div>


<div class="login-container">

    <div class="login-box">

        <div class="cart-icon">
            <i class="bi bi-cart4"></i>
        </div>

        <h2>SmartShop Login</h2>

        <?php if ($message != "") { ?>

            <div class="error-message">
                <?php echo $message; ?>
            </div>

        <?php } ?>


        <form method="POST">

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter Email"
                    required
                >

            </div>


            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter Password"
                    required
                >

            </div>


            <button
                type="submit"
                name="login"
                class="btn-login">

                Login

            </button>


            <p class="register-text">

                Don't have an account?

                <a href="register.php">
                    Register Here
                </a>

            </p>

        </form>

    </div>

</div>

</body>
</html>