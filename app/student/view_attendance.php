<?php
require_once '../config/db.php';
session_start();

$userId = $_SESSION['user']['id'];

// fetch attendance
$stmt = $conn->prepare("
    SELECT * FROM attendance 
    WHERE student_id = ?
    ORDER BY date DESC
");
$stmt->execute([$userId]);
$records = $stmt->fetchAll();

// calculate percentage
$total = count($records);
$present = 0;

foreach ($records as $r) {
    if ($r['status'] == 'Present') {
        $present++;
    }
}

$percentage = $total > 0 ? ($present / $total) * 100 : 0;
?>

<h2>👨‍🎓 My Attendance</h2>

<h3>📊 Attendance: <?= round($percentage, 2) ?>%</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>Date</th>
        <th>Status</th>
    </tr>

    <?php foreach ($records as $r): ?>
    <tr>
        <td><?= $r['date'] ?></td>
        <td><?= $r['status'] ?></td>
    </tr>
    <?php endforeach; ?>

</table>