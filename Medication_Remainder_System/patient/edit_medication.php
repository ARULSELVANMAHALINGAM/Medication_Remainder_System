<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get medication ID from GET parameter
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid medication ID.');
}

$med_id = (int)$_GET['id'];

// Fetch medication data to edit, ensure it belongs to this patient
$stmt = $pdo->prepare("SELECT * FROM medications WHERE id = ? AND patient_id = ?");
$stmt->execute([$med_id, $patient_id]);
$med = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$med) {
    die('Medication not found or access denied.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $frequency = trim($_POST['frequency'] ?? '');
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $instructions = trim($_POST['instructions'] ?? '');

    // Validation
    if (empty($name) || empty($dosage) || empty($frequency) || empty($start_date) || empty($end_date)) {
        $error = 'Please fill in all required fields.';
    } elseif (strtotime($start_date) > strtotime($end_date)) {
        $error = 'Start date cannot be later than end date.';
    } else {
        // Update medication
        $stmt = $pdo->prepare("UPDATE medications SET name = ?, dosage = ?, frequency = ?, start_date = ?, end_date = ?, instructions = ? WHERE id = ? AND patient_id = ?");
        if ($stmt->execute([$name, $dosage, $frequency, $start_date, $end_date, $instructions, $med_id, $patient_id])) {
            $success = 'Medication updated successfully.';
            // Refresh medication data
            $stmt = $pdo->prepare("SELECT * FROM medications WHERE id = ? AND patient_id = ?");
            $stmt->execute([$med_id, $patient_id]);
            $med = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = 'Failed to update medication.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Medication - Medication Reminder</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; margin: 0; padding: 0; }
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
        a.back-link { display: inline-block; margin-top: 15px; color: #3498db; text-decoration: none; }
        a.back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<header>
    Edit Medication
    <a href="../auth/logout.php" class="logout">Logout</a>
</header>

<main>
    <h1>Edit Medication</h1>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="edit_medication.php?id=<?= $med_id ?>" method="POST" autocomplete="off">
        <label for="name">Medication Name *</label>
        <input type="text" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? $med['name']) ?>">

        <label for="dosage">Dosage *</label>
        <input type="text" id="dosage" name="dosage" required value="<?= htmlspecialchars($_POST['dosage'] ?? $med['dosage']) ?>">

        <label for="frequency">Frequency *</label>
        <select id="frequency" name="frequency" required>
            <?php
            $freq_options = ['Once daily', 'Twice daily', 'Thrice daily', 'Weekly', 'Custom'];
            $current_freq = $_POST['frequency'] ?? $med['frequency'];
            foreach ($freq_options as $option) {
                $selected = ($option === $current_freq) ? 'selected' : '';
                echo "<option value=\"$option\" $selected>$option</option>";
            }
            ?>
        </select>

        <label for="start_date">Start Date *</label>
        <input type="date" id="start_date" name="start_date" required value="<?= htmlspecialchars($_POST['start_date'] ?? $med['start_date']) ?>">

        <label for="end_date">End Date *</label>
        <input type="date" id="end_date" name="end_date" required value="<?= htmlspecialchars($_POST['end_date'] ?? $med['end_date']) ?>">

        <label for="instructions">Special Instructions</label>
        <textarea id="instructions" name="instructions"><?= htmlspecialchars($_POST['instructions'] ?? $med['instructions']) ?></textarea>

        <button type="submit">Update Medication</button>
    </form>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</main>

</body>
</html>
