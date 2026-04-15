<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $frequency = trim($_POST['frequency'] ?? '');
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $instructions = trim($_POST['instructions'] ?? '');

    // Basic validation
    if (empty($name) || empty($dosage) || empty($frequency) || empty($start_date) || empty($end_date)) {
        $error = 'Please fill in all required fields.';
    } elseif (strtotime($start_date) > strtotime($end_date)) {
        $error = 'Start date cannot be later than end date.';
    } else {
        // Insert medication
        $stmt = $pdo->prepare("INSERT INTO medications (patient_id, name, dosage, frequency, start_date, end_date, instructions) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$patient_id, $name, $dosage, $frequency, $start_date, $end_date, $instructions])) {
            $success = 'Medication added successfully.';
        } else {
            $error = 'Failed to add medication, please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Medication - Medication Reminder</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; padding: 0; margin: 0; }
        header { background: #3498db; color: white; padding: 15px; }
        main { max-width: 600px; margin: 40px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h1 { margin-top: 0; }
        label { display: block; margin-top: 12px; }
        input[type="text"], input[type="date"], textarea, select {
            width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        textarea { resize: vertical; height: 80px; }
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
    Add Medication
    <a href="../auth/logout.php" class="logout">Logout</a>
</header>

<main>
    <h1>Add New Medication</h1>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="add_medication.php" method="POST" autocomplete="off">
        <label for="name">Medication Name *</label>
        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

        <label for="dosage">Dosage (e.g. 500mg) *</label>
        <input type="text" id="dosage" name="dosage" required value="<?= htmlspecialchars($_POST['dosage'] ?? '') ?>">

        <label for="frequency">Frequency *</label>
        <select id="frequency" name="frequency" required>
            <option value="">-- Select frequency --</option>
            <option value="Once daily" <?= (($_POST['frequency'] ?? '') === 'Once daily') ? 'selected' : '' ?>>Once daily</option>
            <option value="Twice daily" <?= (($_POST['frequency'] ?? '') === 'Twice daily') ? 'selected' : '' ?>>Twice daily</option>
            <option value="Thrice daily" <?= (($_POST['frequency'] ?? '') === 'Thrice daily') ? 'selected' : '' ?>>Thrice daily</option>
            <option value="Weekly" <?= (($_POST['frequency'] ?? '') === 'Weekly') ? 'selected' : '' ?>>Weekly</option>
            <option value="Custom" <?= (($_POST['frequency'] ?? '') === 'Custom') ? 'selected' : '' ?>>Custom</option>
        </select>

        <label for="start_date">Start Date *</label>
        <input type="date" id="start_date" name="start_date" required value="<?= htmlspecialchars($_POST['start_date'] ?? '') ?>">

        <label for="end_date">End Date *</label>
        <input type="date" id="end_date" name="end_date" required value="<?= htmlspecialchars($_POST['end_date'] ?? '') ?>">

        <label for="instructions">Special Instructions</label>
        <textarea id="instructions" name="instructions"><?= htmlspecialchars($_POST['instructions'] ?? '') ?></textarea>

        <button type="submit">Add Medication</button>
    </form>
</main>

</body>
</html>
