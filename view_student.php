<?php
include 'config.php';
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>View Student</title>
<link rel="stylesheet" href="style.css">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body {
    background: #f4f6f9;
    font-family: Arial, sans-serif;
}

/* CENTER EVERYTHING */
.main {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

/* TITLE */
.main h2 {
    margin-bottom: 20px;
    font-size: 26px;
}

/* CARD */
.card {
    background: #ffffff;
    padding: 30px;
    border-radius: 16px;
    width: 550px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* GRID LAYOUT (KEY FIX 🔥) */
.card .info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px 20px;
}

/* EACH ITEM */
.item {
    background: #f9fafb;
    padding: 12px 15px;
    border-radius: 10px;
}

/* LABEL */
.item b {
    display: block;
    font-size: 13px;
    color: #777;
    margin-bottom: 5px;
}

/* VALUE */
.item span {
    font-size: 16px;
    color: #222;
    font-weight: 600;
}

/* BACK BUTTON */
.btn.back {
    display: block;
    margin: 10px auto 0;
    padding: 4px;
    width: 70px;
    text-align: center;
    background: #6c757d;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
}

.btn.back:hover {
    background: #5a6268;
}

</style>

</head>
<body>

<div class="main">

<h2><i class="fa fa-user"></i> Student Details</h2>

<div class="card">

    <div class="info">

        <div class="item">
            <b>ID</b>
            <span><?php echo $row['student_id']; ?></span>
        </div>

        <div class="item">
            <b>Name</b>
            <span><?php echo $row['first_name']." ".$row['last_name']; ?></span>
        </div>

        <div class="item">
            <b>Gender</b>
            <span><?php echo $row['gender']; ?></span>
        </div>

        <div class="item">
            <b>Grade</b>
            <span><?php echo $row['grade']; ?></span>
        </div>

        <div class="item">
            <b>Section</b>
            <span><?php echo $row['section']; ?></span>
        </div>

        <div class="item">
            <b>Birthdate</b>
            <span><?php echo $row['birthdate']; ?></span>
        </div>

        <div class="item">
            <b>Age</b>
            <span><?php echo $row['age']; ?></span>
        </div>

        <div class="item">
            <b>Father</b>
            <span><?php echo $row['father_name']; ?></span>
        </div>

        <div class="item">
            <b>Mother</b>
            <span><?php echo $row['mother_name']; ?></span>
        </div>

        <div class="item" style="grid-column: span 2;">
            <b>Address</b>
            <span><?php echo $row['address']; ?></span>
        </div>

        <div class="item" style="grid-column: span 2;">
            <b>Contact</b>
            <span><?php echo $row['contact']; ?></span>
        </div>

    </div>

    <a href="students.php" class="btn back">← Back</a>

</div>

</div>

</body>
</html>