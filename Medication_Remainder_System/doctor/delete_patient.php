<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /arul/auth/login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $patient_id = $_GET['id'];

    // Optional: delete associated prescriptions and responses before deleting patient
    $stmt1 = $conn->prepare("
        DELETE pr FROM prescription_responses pr
        JOIN prescriptions p ON pr.prescription_id = p.id
        WHERE p.patient_id = ?
    ");
    $stmt1->bind_param("i", $patient_id);
    $stmt1->execute();
    $stmt1->close();

    $stmt2 = $conn->prepare("DELETE FROM prescriptions WHERE patient_id = ?");
    $stmt2->bind_param("i", $patient_id);
    $stmt2->execute();
    $stmt2->close();

    // Finally delete the patient
    $stmt3 = $conn->prepare("DELETE FROM patients WHERE id = ? AND doctor_id = ?");
    $stmt3->bind_param("ii", $patient_id, $doctor_id);
    $stmt3->execute();
    $stmt3->close();
}

$conn->close();
header("Location: view_patients.php");
exit;
