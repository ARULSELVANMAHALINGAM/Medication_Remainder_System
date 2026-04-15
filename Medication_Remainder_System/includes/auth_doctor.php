<?php
session_start();

// Check if user is logged in and role is doctor
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    // Not logged in or not a doctor, redirect to doctor login page
    header("Location: ../auth/login_doctor.php");
    exit();
}

// Optionally, you can fetch doctor info here using $_SESSION['user_id']
