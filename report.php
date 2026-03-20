<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Report</title>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        /* HEADER */
        .report-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .school-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .school-info img {
            width: 70px;
        }

        .school-text h2 {
            margin: 0;
            font-size: 20px;
        }

        .school-text p {
            margin: 0;
            font-size: 14px;
            color: #555;
        }

        /* BUTTON */
        .print-btn {
            background: #007bff;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .print-btn:hover {
            background: #0056b3;
        }

        /* TITLE */
        .title {
            text-align: center;
            margin: 20px 0;
            font-size: 22px;
            font-weight: bold;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        /* FOOTER */
        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .sign {
            text-align: center;
        }

        .line {
            margin-top: 50px;
            border-top: 1px solid #000;
            width: 200px;
        }

        /* PRINT STYLE */
        @media print {
    .print-btn,
    .back-btn,
    .actions {
        display: none;
    }

    body {
        background: white;
    }

    .container {
        width: 100%;
        margin: 0;
    }
}

        .actions {
    display: flex;
    gap: 10px;
}

.back-btn {
    background: #6c757d;
    color: white;
    padding: 10px 10px;
    border-radius: 10px;
    text-decoration: none;
}

.back-btn:hover {
    background: #5a6268;
}

/* DATE STYLE */
.date {
    text-align: right;
    margin-bottom: 5px;
    font-size: 10px;
    color: #555;
}

    </style>
</head>
<body>

<div class="container">


    <!-- HEADER -->
    <div class="report-header">
        <div class="school-info">
            <img src="logo5.png">
            <div class="school-text">
                <h2>RBEMNHS</h2>
                <p>Student Record Management System</p>
            </div>
        </div>
        <button onclick="window.print()" class="print-btn">
            <i class="fa fa-print"></i> Print PDF
        </button>
        <br>
        <a href="dashboard.php" class="back-btn">
        <i class="fa fa-arrow-left"></i> Back
    </a>
    </div>


    <!-- TITLE -->
    <div class="title">Student Report</div>
    <div class="date">
    <?php echo date("F d, Y h:i A"); ?>
</div>


    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Grade</th>
                <th>Section</th>
                <th>Status</th>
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
                <td><?php echo $row['section']; ?></td>
                <td><?php echo $row['status']; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <div class="sign">
            <div class="line"></div>
            <p>Prepared by</p>
        </div>

        <div class="sign">
            <div class="line"></div>
            <p>Approved by</p>

        </div>
    </div>

</div>

</body>
</html>