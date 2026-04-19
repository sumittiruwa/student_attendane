<?php
require_once '../config/db.php';
session_start();

$stmt = $conn->prepare("SELECT * FROM users WHERE role='student'");
$stmt->execute();
$students = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date = date('Y-m-d');

    foreach ($_POST['status'] as $student_id => $status) {

        $stmt = $conn->prepare("
            INSERT INTO attendance (student_id, date, status)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([$student_id, $date, $status]);
    }

    echo "<script>alert('Attendance Saved Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        .container{
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }

        h2{
            text-align: center;
            color: #333;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th{
            background: #007bff;
            color: white;
            padding: 10px;
        }

        td{
            text-align: center;
            padding: 10px;
        }

        select{
            padding: 5px;
        }

        button{
            background: green;
            color: white;
            padding: 10px 20px;
            border: none;
            margin-top: 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover{
            background: darkgreen;
        }
    </style>

</head>

<body>

<div class="container">

    <h2>👨‍🏫 Mark Attendance</h2>

    <form method="POST">

    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Attendance</th>
        </tr>

        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['name'] ?></td>
            <td><?= $s['email'] ?></td>
            <td>
                <select name="status[<?= $s['id'] ?>]">
                    <option value="Present">Present</option>
                    <option value="Absent">Absent</option>
                </select>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

    <button type="submit">💾 Save Attendance</button>

    </form>

</div>

</body>
</html>