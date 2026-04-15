<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'] ?? 0;
$error = '';
$success = '';

// Fetch patient's medications for selection
$stmt = $pdo->prepare("SELECT id, name FROM medications WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$medications = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $med_id = $_POST['medication_id'] ?? '';
    $reminder_time = $_POST['reminder_time'] ?? '';
    $repeat_type = $_POST['repeat_type'] ?? '';
    $repeat_interval = $_POST['repeat_interval'] ?? null;

    // Validate inputs
    if (empty($med_id) || empty($reminder_time) || empty($repeat_type)) {
        $error = 'Please fill all required fields.';
    } elseif (!in_array($repeat_type, ['daily', 'weekly', 'custom'])) {
        $error = 'Invalid repeat type.';
    } elseif ($repeat_type === 'custom' && (!is_numeric($repeat_interval) || $repeat_interval < 1)) {
        $error = 'Custom repeat interval must be a positive number.';
    } else {
        // Verify medication belongs to patient
        $stmt = $pdo->prepare("SELECT id FROM medications WHERE id = ? AND patient_id = ?");
        $stmt->execute([$med_id, $patient_id]);
        if (!$stmt->fetch()) {
            $error = 'Invalid medication selected.';
        } else {
            // Insert reminder
            $stmt = $pdo->prepare("INSERT INTO reminders (patient_id, medication_id, reminder_time, repeat_type, repeat_interval) VALUES (?, ?, ?, ?, ?)");
            $repeat_interval_val = $repeat_type === 'custom' ? $repeat_interval : null;
            if ($stmt->execute([$patient_id, $med_id, $reminder_time, $repeat_type, $repeat_interval_val])) {
                $success = 'Reminder scheduled successfully.';
            } else {
                $error = 'Failed to schedule reminder.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Schedule Reminder - Medication Reminder</title>
<style>
    body { font-family: Arial, sans-serif; background: #eef2f7; margin: 0; padding: 0; }
    header { background: #3498db; color: white; padding: 15px; position: relative; }
    main { max-width: 600px; margin: 40px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
    h1 { margin-top: 0; }
    label { display: block; margin-top: 12px; font-weight: 600; }
    select, input[type="time"], input[type="number"] {
        width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        font-size: 1rem;
    }
    button {
        margin-top: 20px; padding: 12px; background-color: #3498db; color: white; border: none; border-radius: 4px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
    button:hover { background-color: #2980b9; }
    .error { color: #c0392b; margin-top: 10px; font-weight: 600; }
    .success { color: #27ae60; margin-top: 10px; font-weight: 600; }
    a.logout { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: white; text-decoration: none; font-weight: bold; }
    a.logout:hover { text-decoration: underline; }
    a.back-link { display: inline-block; margin-top: 15px; color: #3498db; text-decoration: none; font-weight: 600; }
    a.back-link:hover { text-decoration: underline; }
    #custom_interval_container { display: none; margin-top: 10px; }
</style>
<script>
    function toggleCustomInterval() {
        var repeatType = document.getElementById('repeat_type').value;
        var container = document.getElementById('custom_interval_container');
        if (repeatType === 'custom') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
        }
    }
    window.onload = function() {
        toggleCustomInterval();
    };
</script>
</head>
<body>

<header>
    Schedule Reminder
    <a href="../auth/logout.php" class="logout" aria-label="Logout">Logout</a>
</header>

<main>
    <h1>Schedule a Medication Reminder</h1>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="schedule_reminder.php" novalidate>
        <label for="medication_id">Select Medication *</label>
        <select id="medication_id" name="medication_id" required>
            <option value="">-- Select --</option>
            <?php foreach ($medications as $med): ?>
                <option value="<?= $med['id'] ?>" <?= (isset($_POST['medication_id']) && $_POST['medication_id'] == $med['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($med['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="reminder_time">Reminder Time (24h format) *</label>
        <input type="time" id="reminder_time" name="reminder_time" required value="<?= htmlspecialchars($_POST['reminder_time'] ?? '') ?>">

        <label for="repeat_type">Repeat *</label>
        <select id="repeat_type" name="repeat_type" required onchange="toggleCustomInterval()">
            <option value="">-- Select --</option>
            <option value="daily" <?= (isset($_POST['repeat_type']) && $_POST['repeat_type'] === 'daily') ? 'selected' : '' ?>>Daily</option>
            <option value="weekly" <?= (isset($_POST['repeat_type']) && $_POST['repeat_type'] === 'weekly') ? 'selected' : '' ?>>Weekly</option>
            <option value="custom" <?= (isset($_POST['repeat_type']) && $_POST['repeat_type'] === 'custom') ? 'selected' : '' ?>>Custom Interval (in days)</option>
        </select>

        <div id="custom_interval_container">
            <label for="repeat_interval">Repeat Interval (days)</label>
            <input type="number" id="repeat_interval" name="repeat_interval" min="1" value="<?= htmlspecialchars($_POST['repeat_interval'] ?? '') ?>">
        </div>

        <button type="submit">Schedule Reminder</button>
    </form>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</main>

</body>
</html>
