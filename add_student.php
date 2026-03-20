<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <img src="logo5.png" class="logo">
        <h3>Student Record<br>Management System<br>for RBEMNHS</h3>

        <a href="dashboard.php"><i class="fa fa-chart-bar"></i> Dashboard</a>
        <a href="students.php"><i class="fa fa-users"></i> Students</a>
        <a href="#" class="active"><i class="fa fa-plus"></i> Add Student</a>
        <a href="active.php"><i class="fa fa-user-check"></i> Active Students</a>
        <a href="report.php"><i class="fa fa-file"></i> Reports</a>
        <a href="login.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <h2><i class="fa fa-plus"></i> Add Student</h2>

        <form action="process.php" method="POST" class="form-grid">

            <!-- LEFT -->
            <div class="form-group">
                <input name="student_id" placeholder="Student ID" required>
                <input name="first_name" placeholder="First Name" required>
                <input name="last_name" placeholder="Last Name" required>
                <input type="date" name="birthdate" required>
                <input name="father" placeholder="Father's Name">
                <input name="mother" placeholder="Mother's Name">
            </div>

            <!-- RIGHT -->
            <div class="form-group">
                <input name="gender" placeholder="Gender">
                <input name="grade" placeholder="Grade">
                <input name="section" placeholder="Section">
                <input name="age" placeholder="Age">
                <input name="address" placeholder="Address">
                <input name="contact" placeholder="Contact Number">
            </div>

            <!-- BUTTON -->
            <div class="form-btn">
                <button name="add_student">+ Add Student</button>
            </div>

        </form>

    </div>

</div>

</body>
</html>