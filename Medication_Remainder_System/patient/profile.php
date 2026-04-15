<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch current patient info
$stmt = $pdo->prepare("SELECT name, email FROM patients WHERE id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($name) || empty($email)) {
        $error = 'Name and email cannot be empty.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        // Check if email is taken by another patient
        $stmt = $pdo->prepare("SELECT id FROM patients WHERE email = ? AND id != ?");
        $stmt->execute([$email, $patient_id]);
        if ($stmt->fetch()) {
            $error = 'Email is already used by another account.';
        } else {
            // Update patient profile
            $stmt = $pdo->prepare("UPDATE patients SET name = ?, email = ? WHERE id = ?");
            if ($stmt->execute([$name, $email, $patient_id])) {
                $success = 'Profile updated successfully.';
                $patient['name'] = $name;
                $patient['email'] = $email;
            } else {
                $error = 'Failed to update profile.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Patient Profile - Medication Reminder</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; padding: 0; margin: 0; }
        header { background: #3498db; color: white; padding: 15px; }
        main { max-width: 500px; margin: 40px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h1 { margin-top: 0; }
        label { display: block; margin-top: 12px; }
        input[type="text"], input[type="email"] {
            width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 4px;
        }
        button {
            margin-top: 20px; padding: 12px; background-color: #3498db; color: white; border: none; border-radius: 4px;
            font-size: 16px;
        }
        button:hover { background-color: #2980b9; cursor: pointer; }
        .error { color: red; margin-top: 10px; }
        .success { color: green; margin-top: 10px; }
        a.logout { float: right; color: white; text-decoration: none; font-weight: bold; }
        a.logout:hover { text-decoration: underline; }
    </style>
</head>
<body>

<header>
    Patient Profile
    <a href="../auth/logout.php" class="logout">Logout</a>
</header>

<main>
    <h1>Edit Profile</h1>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="profile.php" method="POST" autocomplete="off">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($patient['name']) ?>">

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($patient['email']) ?>">

        <button type="submit">Update Profile</button>
    </form>
</main>

</body>
</html>
