<?php
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'patient') {
        header("Location: patient/dashboard.php");
        exit();
    } elseif ($_SESSION['role'] == 'doctor') {
        header("Location: doctor/dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medication Reminder System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to right, #eef2f3, #8e9eab);
            margin: 0;
            padding: 0;
            color: #2c3e50;
        }

        .container {
            max-width: 600px;
            margin: auto;
            padding: 60px 20px;
            text-align: center;
            background-color: #ffffffcc;
            border-radius: 16px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            margin-top: 80px;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            font-weight: 700;
        }

        p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            color: #555;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 10px;
            font-size: 16px;
            font-weight: 600;
            background: #3498db;
            color: #fff;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        .section {
            margin-top: 30px;
        }

        @media (max-width: 600px) {
            .btn {
                width: 100%;
                margin: 8px 0;
            }

            .container {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Welcome to the Medication Reminder System</h1>
    <p>Organize your health better by managing your medication schedule. Log in or register to get started.</p>

<div class="section">
    <a href="auth/login.php" class="btn">Login</a>
    <a href="auth/register.php" class="btn">Register</a>

</div>


</body>
</html>
