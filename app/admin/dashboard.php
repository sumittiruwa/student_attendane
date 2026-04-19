<?php
require_once '../config/db.php';
session_start();

/* TOTAL STUDENTS */
$stmt = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='student'");
$totalStudents = $stmt->fetch()['total'];

/* TOTAL ATTENDANCE RECORDS */
$stmt = $conn->query("SELECT COUNT(*) as total FROM attendance");
$totalAttendance = $stmt->fetch()['total'];

/* PRESENT TODAY */
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM attendance WHERE date = ? AND status='Present'");
$stmt->execute([$today]);
$presentToday = $stmt->fetch()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f6f9;
            padding:20px;
        }

        .container{
            max-width:1000px;
            margin:auto;
        }

        .card{
            display:inline-block;
            width:30%;
            background:white;
            margin:10px;
            padding:20px;
            border-radius:10px;
            box-shadow:0px 0px 10px #ccc;
            text-align:center;
        }

        h2{
            text-align:center;
        }

        .value{
            font-size:30px;
            color:green;
        }
    </style>
</head>

<body>

<div class="container">

<h2>📊 Admin Dashboard</h2>

<div class="card">
    <h3>Total Students</h3>
    <div class="value"><?= $totalStudents ?></div>
</div>

<div class="card">
    <h3>Total Attendance Records</h3>
    <div class="value"><?= $totalAttendance ?></div>
</div>

<div class="card">
    <h3>Present Today</h3>
    <div class="value"><?= $presentToday ?></div>
</div>

</div>

</body>
</html> 
<a href="dashboard.php">Dashboard</a> |
<a href="attendance_report.php">Reports</a> |
<a href="export_csv.php">Export CSV</a>