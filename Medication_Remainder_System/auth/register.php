<?php
session_start();
require_once '../includes/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    // Validate inputs
    if (empty($email) || empty($password) || empty($role)) {
        $error = 'All fields are required.';
    } elseif (!in_array($role, ['patient', 'doctor'])) {
        $error = 'Invalid role selected.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        // Check if email already registered with this role
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND role = ?");
        $stmt->execute([$email, $role]);
        if ($stmt->fetch()) {
            $error = "Email already registered as $role.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, role) VALUES (?, ?, ?)");
            if ($stmt->execute([$email, $passwordHash, $role])) {
                $success = 'Registration successful! You can now login.';
            } else {
                $error = 'Error during registration. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Register - Medication Reminder</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
        /* Same styling as before */
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to right, #dff6ff, #bae8e8);
            margin: 0; padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            max-width: 420px;
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2 { text-align: center; color: #2c3e50; font-weight: 700; }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #34495e;
        }
        input, select {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 14px;
            background-color: #3498db;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        button:hover {
            background-color: #2980b9;
            transform: translateY(-1px);
            cursor: pointer;
        }
        .error {
            color: #e74c3c;
            margin-bottom: 16px;
            text-align: center;
            font-weight: 600;
        }
        .success {
            color: #27ae60;
            margin-bottom: 16px;
            text-align: center;
            font-weight: 600;
        }
        .login-link {
            text-align: center;
            font-size: 14px;
        }
        .login-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="register.php" method="POST" autocomplete="off">
        <label for="role">Register as</label>
        <select id="role" name="role" required>
            <option value="" disabled selected>Select your role</option>
            <option value="patient" <?= (isset($role) && $role === 'patient') ? 'selected' : '' ?>>Patient</option>
            <option value="doctor" <?= (isset($role) && $role === 'doctor') ? 'selected' : '' ?>>Doctor</option>
        </select>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required placeholder="your@example.com" value="<?= htmlspecialchars($email ?? '') ?>" />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Your password" />

        <button type="submit">Register</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

</body>
</html>
