<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

	<div class="logo">
        <img src="logo5.png" width="80">
        <h3>Student Record Management System<br>for RBEMNHS</h3>
        <hr>
    </div>

    <h2>Reset Password</h2>

    <form action="process.php" method="POST">

        <div class="input-box">
            <input type="email" name="username" placeholder="Enter Email" required>
            <i class="fa fa-envelope"></i>
        </div>

        <div class="input-box">
            <input type="password" name="old_password" placeholder="Old Password" required>
            <i class="fa fa-eye-slash toggle-password"></i>
        </div>

        <div class="input-box">
            <input type="password" name="new_password" placeholder="New Password" required>
            <i class="fa fa-eye-slash toggle-password"></i>
        </div>

        <button name="reset">Update Password</button>

    </form>

    <a href="login.php">Back to Login</a>

</div>

<script src="script.js"></script>

</body>
</html>