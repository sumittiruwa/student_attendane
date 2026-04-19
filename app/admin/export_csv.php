<?php
require_once '../config/db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="attendance.csv"');

$output = fopen("php://output", "w");

fputcsv($output, ['Name', 'Email', 'Date', 'Status']);

$stmt = $conn->query("
    SELECT u.name, u.email, a.date, a.status
    FROM attendance a
    JOIN users u ON u.id = a.student_id
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}

fclose($output);
exit;
?>
<a href="dashboard.php">Dashboard</a> |
<a href="attendance_report.php">Reports</a> |
<a href="export_csv.php">Export CSV</a>