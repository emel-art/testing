<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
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

        <a href="dashboard.php" class="active"><i class="fa fa-chart-bar"></i> Dashboard</a>
        <a href="students.php"><i class="fa fa-users"></i> Students</a>
        <a href="add_student.php"><i class="fa fa-plus"></i> Add Student</a>
        <a href="active.php"><i class="fa fa-user-check"></i> Active Students</a>
        <a href="report.php"><i class="fa fa-file"></i> Reports</a>
        <a href="login.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">

        <h1>Dashboard</h1>

        <?php
        $total = $conn->query("SELECT * FROM students")->num_rows;
        $active = $conn->query("SELECT * FROM students WHERE status='Active'")->num_rows;
        ?>

        <div class="cards">

            <div class="card gray">
                <h2><?php echo $total; ?></h2>
                <p>Students</p>
            </div>

            <div class="card green">
                <h2><?php echo $active; ?></h2>
                <p>Active</p>
            </div>

            <div class="card red">
                <h2>0</h2>
                <p>Reports</p>
            </div>

           

        </div>

<div class="chart-box">
    <canvas id="studentChart"></canvas>
</div>
    </div>


</div>



<script>
const ctx = document.getElementById('studentChart').getContext('2d');

let chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Active', 'Inactive'],
        datasets: [{
            label: 'Student Status',
            data: [0, 0],
            backgroundColor: [
                '#3498db',
                '#95a5a6'
            ],
            borderRadius: 5,
            barPercentage: 0.5,
            categoryPercentage: 0.5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

function loadChartData(){
    fetch('data.php')
    .then(res => res.json())
    .then(data => {
        chart.data.datasets[0].data = [
            data.active,
            data.inactive
        ];
        chart.update();
    });
}

loadChartData();
setInterval(loadChartData, 3000);
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
</html>