<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

    <div class="logo">
        <img src="logo5.png" width="80">
        <h3>Student Record Management System<br>for RBEMNHS</h3>
        <hr>
    </div>

    <h2>Register</h2>

    <form action="process.php" method="POST">

<div class="input-box">
    <input type="text" name="name" placeholder="Enter Name" required>
    <i class="fa fa-user"></i>
</div>

<div class="input-box">
    <input type="email" name="email" placeholder="Enter Email" required>
    <i class="fa fa-envelope"></i>
</div>

<div class="input-box">
    <input type="password" name="password" placeholder="Enter Password" required>
    <i class="fa fa-eye-slash"></i>
</div>

<div class="input-box">
    <input type="password" name="confirm" placeholder="Confirm Password" required>
    <i class="fa fa-eye-slash"></i>
</div>

<button name="register">Register</button>

</form>

    <a href="login.php">Back to Login</a>

</div>

<script src="script.js"></script>
</body>
</html>