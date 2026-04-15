<?php
session_start();

// Check if user is logged in and role is patient
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    // Not logged in or not a patient, redirect to login page
    header("Location: ../auth/login_patient.php");
    exit();
}

// Optionally, you can retrieve user info from session or database here
// For example:
// $patient_id = $_SESSION['user_id'];
