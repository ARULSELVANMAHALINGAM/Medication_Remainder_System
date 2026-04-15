<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid medication ID.');
}

$med_id = (int)$_GET['id'];

// Delete only if medication belongs to the logged-in patient
$stmt = $pdo->prepare("DELETE FROM medications WHERE id = ? AND patient_id = ?");
$stmt->execute([$med_id, $patient_id]);

// Redirect back to dashboard or medication list after deletion
header('Location: dashboard.php?msg=Medication+deleted+successfully');
exit;
