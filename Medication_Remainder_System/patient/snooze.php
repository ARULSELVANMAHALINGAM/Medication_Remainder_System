<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'] ?? null;

if (!$patient_id) {
    header('Location: login_patient.php');
    exit;
}

// Validate reminder ID
$reminder_id = filter_input(INPUT_GET, 'reminder_id', FILTER_VALIDATE_INT);
if (!$reminder_id) {
    header('Location: dashboard.php?error=Invalid+reminder+ID');
    exit;
}

// Validate snooze minutes (default to 10)
$snooze_minutes = filter_input(INPUT_GET, 'minutes', FILTER_VALIDATE_INT);
$snooze_minutes = ($snooze_minutes && $snooze_minutes > 0) ? $snooze_minutes : 10;

// Check if the reminder belongs to this patient and fetch full DATETIME
$stmt = $pdo->prepare("
    SELECT r.reminder_time 
    FROM reminders r
    JOIN medications m ON r.medication_id = m.id
    WHERE r.id = ? AND m.patient_id = ?
");
$stmt->execute([$reminder_id, $patient_id]);
$reminder = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reminder) {
    header('Location: dashboard.php?error=Reminder+not+found+or+unauthorized');
    exit;
}

$reminder_datetime = new DateTime($reminder['reminder_time']);
$now = new DateTime();

// If reminder time already passed, snooze from now
if ($reminder_datetime < $now) {
    $reminder_datetime = $now;
}

$reminder_datetime->modify("+{$snooze_minutes} minutes");
$new_datetime = $reminder_datetime->format('Y-m-d H:i:s');

// Update reminder
$update = $pdo->prepare("
    UPDATE reminders r
    JOIN medications m ON r.medication_id = m.id
    SET r.reminder_time = ?
    WHERE r.id = ? AND m.patient_id = ?
");
$update->execute([$new_datetime, $reminder_id, $patient_id]);

// Redirect
header("Location: dashboard.php?msg=Reminder+snoozed+for+{$snooze_minutes}+minutes");
exit;
