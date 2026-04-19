<!DOCTYPE html>
<html>
<head>
    <title>Student Attendance System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            width: 400px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: #4285F4;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #3367d6;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #999;
        }
    </style>

</head>

<body>

    <div class="container">

        <h1>🎓 Attendance System</h1>

        <p>Smart Student Attendance Management System using PHP, Docker & OAuth</p>

        <a class="btn" href="auth/login.php">
            🔐 Login with Google
        </a>

        <div class="footer">
            Built for BCA Project 🚀
        </div>

    </div>

</body>
</html>