<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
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
        <a href="students.php" class="active"><i class="fa fa-users"></i> Students</a>
        <a href="add_student.php" ><i class="fa fa-plus"></i> Add Student</a>
        <a href="active.php"><i class="fa fa-user-check"></i> Active Students</a>
        <a href="report.php"><i class="fa fa-file"></i> Reports</a>
        <a href="login.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">
    	<?php if(isset($_GET['msg'])){ ?>
<div class="alert">
    <?php echo $_GET['msg']; ?>
</div>
<?php } ?>

        <h2><i class="fa fa-file"></i> Students</h2>

        <!-- SEARCH + BUTTON -->
        <div class="top-bar">
            <input type="text" id="search" placeholder="Search student...">
            <a href="add_student.php" class="btn-add">+ Add Student</a>
        </div>

        <!-- TABLE -->
        <div class="table-container">
            <table>
                <thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Grade</th>
    <th>Section</th> <!-- ✅ ADD THIS -->
    <th>Status</th>
    <th class="actions-header">Actions</th>
</tr>
</thead>

<tbody>
<?php
$res = $conn->query("SELECT * FROM students");
while($row = $res->fetch_assoc()){
?>
<tr>
    <td><?php echo $row['student_id']; ?></td>
    <td><?php echo $row['first_name']." ".$row['last_name']; ?></td>
    <td><?php echo $row['grade']; ?></td>
    <td><?php echo $row['section']; ?></td> <!-- ✅ MATCHED -->
    <td class="status"><?php echo strtolower($row['status']); ?></td>
    <td class="actions">
        <a href="view_student.php?id=<?php echo $row['id']; ?>" class="btn view">View</a>
        <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn edit">Edit</a>
        <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="btn delete">Delete</a>
    </td>
</tr>
<?php } ?>
</tbody>
            </table>
        </div>

    </div>

</div>

<!-- SEARCH -->
<script>
document.getElementById("search").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
</html>