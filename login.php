<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">
	<div class="logo">
        <img src="logo5.png" width="80">
        <h3>Student Record Management System<br>for RBEMNHS</h3>
        <hr>
    </div>

    <h2>Login</h2>

    <form action="process.php" method="POST">

        <div class="input-box">
            <input type="email" name="email" placeholder="Enter Email" required>
            <i class="fa fa-envelope"></i>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Enter Password" required>
            <i class="fa fa-eye-slash toggle-password"></i>
        </div>

        <button name="login">Login</button>

    </form>

    <a href="forgot.php">Forgot Password?</a>
    <a href="register.php">Create Account</a>

</div>

<script src="script.js"></script>

</body>
</html>