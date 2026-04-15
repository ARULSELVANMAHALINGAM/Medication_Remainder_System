<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /arul/auth/login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $prescription_id = $_GET['id'];

    // First delete from prescription_responses
    $stmt1 = $conn->prepare("DELETE FROM prescription_responses WHERE prescription_id = ?");
    $stmt1->bind_param("i", $prescription_id);
    $stmt1->execute();
    $stmt1->close();

    // Then delete from prescriptions
    $stmt2 = $conn->prepare("DELETE FROM prescriptions WHERE id = ? AND doctor_id = ?");
    $stmt2->bind_param("ii", $prescription_id, $doctor_id);
    $stmt2->execute();
    $stmt2->close();
}

$conn->close();
header("Location: view_prescriptions.php");
exit;
