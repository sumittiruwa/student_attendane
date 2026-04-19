<?php
require_once '../config/db.php';

$date = $_GET['date'] ?? date('Y-m-d');

$stmt = $conn->prepare("
    SELECT u.name, u.email, a.status, a.date
    FROM attendance a
    JOIN users u ON u.id = a.student_id
    WHERE a.date = ?
");
$stmt->execute([$date]);
$records = $stmt->fetchAll();
?>

<h2>📅 Attendance Report (<?= $date ?>)</h2>

<form method="GET">
    <input type="date" name="date" value="<?= $date ?>">
    <button>Filter</button>
</form>

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Status</th>
        <th>Date</th>
    </tr>

    <?php foreach ($records as $r): ?>
    <tr>
        <td><?= $r['name'] ?></td>
        <td><?= $r['email'] ?></td>
        <td><?= $r['status'] ?></td>
        <td><?= $r['date'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<a href="dashboard.php">Dashboard</a> |
<a href="attendance_report.php">Reports</a> |
<a href="export_csv.php">Export CSV</a>