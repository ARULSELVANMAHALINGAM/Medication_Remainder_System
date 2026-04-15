<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: /arul/auth/login.php');
  exit;
}

$doctor_id = $_SESSION['user_id'];

// Get counts for dashboard cards
$totalPrescriptions = $conn->query("SELECT COUNT(*) AS total FROM prescriptions WHERE doctor_id = $doctor_id")->fetch_assoc()['total'];
$today = date('Y-m-d');
$todayPrescriptions = $conn->query("SELECT COUNT(*) AS today FROM prescriptions WHERE doctor_id = $doctor_id AND '$today' BETWEEN start_date AND end_date")->fetch_assoc()['today'];

include '../includes/header.php';
?>

<h2 class="mb-4">👨‍⚕️ Welcome, Dr. <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

<div class="row">
  <div class="col-md-6 mb-4">
    <div class="card text-bg-primary p-4 shadow-sm">
      <h4>Total Prescriptions</h4>
      <p class="fs-3"><?= $totalPrescriptions ?></p>
    </div>
  </div>

  <div class="col-md-6 mb-4">
    <div class="card text-bg-success p-4 shadow-sm">
      <h4>Prescriptions Active Today</h4>
      <p class="fs-3"><?= $todayPrescriptions ?></p>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-4">
    <div class="card p-4 shadow-sm">
      <h4>Add Patient</h4>
      <p>Register a new patient under your care.</p>
      <a href="add_patient.php" class="btn btn-primary">Add Patient</a>
    </div>
  </div>

  <div class="col-md-6 mb-4">
    <div class="card p-4 shadow-sm">
      <h4>View Patients</h4>
      <p>See all your registered patients.</p>
      <a href="view_patients.php" class="btn btn-success">View Patients</a>
    </div>
  </div>

  <div class="col-md-6 mb-4">
    <div class="card p-4 shadow-sm">
      <h4>Prescribe Medicine</h4>
      <p>Add a new prescription for a patient.</p>
      <a href="prescribe.php" class="btn btn-warning">Prescribe</a>
    </div>
  </div>

  <div class="col-md-6 mb-4">
    <div class="card p-4 shadow-sm">
      <h4>View Prescriptions</h4>
      <p>Check all medicines prescribed to patients.</p>
      <a href="view_prescriptions.php" class="btn btn-info">View Prescriptions</a>
    </div>
  </div>

  <div class="col-md-12 mb-4">
  <div class="card p-4 shadow-sm bg-light">
    <h4>📅 Send Reminders</h4>
    <p>Choose when reminders should be sent for each prescription.</p>
    <a href="send_reminders.php" class="btn btn-secondary btn-lg">Go to Scheduler</a>
  </div>
</div>


<?php include '../includes/footer.php'; ?>
