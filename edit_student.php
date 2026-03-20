<?php
include 'config.php';
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">

<h2>Edit Student</h2>

<form action="update_student.php" method="POST" class="form-grid">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<div class="form-group">
<input name="student_id" value="<?php echo $row['student_id']; ?>">
<input name="first_name" value="<?php echo $row['first_name']; ?>">
<input name="last_name" value="<?php echo $row['last_name']; ?>">
<input type="date" name="birthdate" value="<?php echo $row['birthdate']; ?>">
<input name="father" value="<?php echo $row['father_name']; ?>">
<input name="mother" value="<?php echo $row['mother_name']; ?>">
</div>

<div class="form-group">
<input name="gender" value="<?php echo $row['gender']; ?>">
<input name="grade" value="<?php echo $row['grade']; ?>">
<input name="section" value="<?php echo $row['section']; ?>">
<input name="age" value="<?php echo $row['age']; ?>">
<input name="address" value="<?php echo $row['address']; ?>">
<input name="contact" value="<?php echo $row['contact']; ?>">
</div>

<div class="form-btn">
<button name="update">Update</button>
</div>

</form>

</div>

</body>
</html>