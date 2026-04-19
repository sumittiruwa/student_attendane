<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user = $_SESSION['user'];
?>

<h1>👨‍🎓 Student Dashboard</h1>

<p>Welcome, <?= $user['name']; ?> 👋</p>

<ul>
    <li><a href="view_attendance.php">📊 View Attendance</a></li>
    <li><a href="../logout.php">🚪 Logout</a></li>
</ul>