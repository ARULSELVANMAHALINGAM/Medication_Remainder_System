<?php
require_once '../includes/auth_doctor.php';
require_once '../includes/db.php';

$doctor_id = $_SESSION['user_id'];
$message = '';

// Fetch current doctor info
$stmt = $pdo->prepare("SELECT name, email, specialization FROM doctors WHERE id = ?");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    die("Doctor not found.");
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');

    if ($name === '' || $email === '') {
        $message = "Name and Email cannot be empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        $stmt = $pdo->prepare("UPDATE doctors SET name = ?, email = ?, specialization = ? WHERE id = ?");
        $stmt->execute([$name, $email, $specialization, $doctor_id]);
        $message = "Profile updated successfully.";

        // Refresh data
        $doctor['name'] = $name;
        $doctor['email'] = $email;
        $doctor['specialization'] = $specialization;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Doctor Profile - Medication Reminder</title>
<style>
    body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
    h1 { margin-bottom: 20px; color: #2980b9; }
    form { display: flex; flex-direction: column; }
    label { margin: 10px 0 5px; font-weight: bold; }
    input[type="text"], input[type="email"] { padding: 8px; font-size: 1rem; border: 1px solid #ccc; border-radius: 4px; }
    button { margin-top: 20px; padding: 10px; font-size: 1rem; background-color: #2980b9; color: white; border: none; border-radius: 4px; cursor: pointer; }
    button:hover { background-color: #3498db; }
    .message { margin-bottom: 15px; color: green; }
    a.back-link { display: inline-block; margin-top: 20px; color: #2980b9; text-decoration: none; }
    a.back-link:hover { text-decoration: underline; }
    a.logout { float: right; color: #2980b9; font-weight: bold; text-decoration: none; }
    a.logout:hover { text-decoration: underline; }
</style>
</head>
<body>

<a href="../auth/logout.php" class="logout">Logout</a>
<h1>Doctor Profile</h1>

<?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST" action="profile.php">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($doctor['name']) ?>" required />

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($doctor['email']) ?>" required />

    <label for="specialization">Specialization</label>
    <input type="text" id="specialization" name="specialization" value="<?= htmlspecialchars($doctor['specialization']) ?>" />

    <button type="submit">Update Profile</button>
</form>

<a href="dashboard.php" class="back-link">← Back to Dashboard</a>

</body>
</html>
