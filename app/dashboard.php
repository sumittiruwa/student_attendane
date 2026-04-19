<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}
?>

<h1>🎓 Attendance Dashboard</h1>

<p>Welcome, <?= $_SESSION['user']['name']; ?> 👋</p>

<hr>

<h3>📊 Menu</h3>

<ul>
    <li>👨‍🏫 Mark Attendance (Teacher)</li>
    <li>👨‍🎓 View Attendance (Student)</li>
</ul>

<a href="logout.php">Logout</a>