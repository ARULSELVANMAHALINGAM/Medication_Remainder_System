<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'];

if (!isset($_GET['reminder_id']) || !is_numeric($_GET['reminder_id'])) {
    die('Invalid reminder ID.');
}

$reminder_id = (int)$_GET['reminder_id'];

// Verify that the reminder belongs to this patient
$stmt = $pdo->prepare("SELECT medication_id FROM reminders WHERE id = ? AND patient_id = ?");
$stmt->execute([$reminder_id, $patient_id]);
$reminder = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reminder) {
    die('Reminder not found or unauthorized.');
}

// Log the medication taken event with current timestamp
$stmt = $pdo->prepare("INSERT INTO medication_logs (patient_id, medication_id, reminder_id, taken_at) VALUES (?, ?, ?, NOW())");
$stmt->execute([$patient_id, $reminder['medication_id'], $reminder_id]);

// Redirect back to patient's dashboard or reminders page with success message
header('Location: dashboard.php?msg=Medication+marked+as+taken');
exit;
