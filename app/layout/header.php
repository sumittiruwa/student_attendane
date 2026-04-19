<!DOCTYPE html>
<html>
<head>
    <title>Attendance System</title>

    <style>
        body{
            font-family: Arial;
            margin:0;
            background:#f4f6f9;
        }

        .navbar{
            background:#007bff;
            padding:15px;
            color:white;
            display:flex;
            justify-content:space-between;
        }

        .navbar a{
            color:white;
            margin:0 10px;
            text-decoration:none;
        }

        .container{
            padding:20px;
        }

        .card{
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0px 0px 10px #ccc;
            margin-top:20px;
        }

        button{
            padding:8px 15px;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
    </style>
</head>

<body>

<div class="navbar">
    <div>🎓 Attendance System</div>
    <div>
        <a href="/admin/dashboard.php">Admin</a>
        <a href="/teacher/mark_attendance.php">Teacher</a>
        <a href="/student/view_attendance.php">Student</a>
        <a href="/auth/logout.php">Logout</a>
    </div>
</div>

<div class="container"></div>