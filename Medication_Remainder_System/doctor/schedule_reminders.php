<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
  header('Location: /arul/auth/login.php');
  exit;
}

$doctor_id = $_SESSION['user_id'];

include '../includes/header.php';
?>

<h2 class="mb-4">📅 Schedule Reminders</h2>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $prescription_id = $_POST['prescription_id'];
  $times = $_POST['times'];

  $stmt = $pdo->prepare("INSERT INTO scheduled_reminders (prescription_id, time_slot, scheduled_time) VALUES (:prescription_id, :time_slot, :scheduled_time)");

  foreach ($times as $slot => $time) {
    if (!empty($time)) {
      $stmt->execute([
        ':prescription_id' => $prescription_id,
        ':time_slot' => $slot,
        ':scheduled_time' => $time,
      ]);
    }
  }

  echo '<div class="alert alert-success">⏰ Reminders scheduled successfully!</div>';
}

$today = date('Y-m-d');
$sql = "SELECT p.*, pt.name AS patient_name 
        FROM prescriptions p 
        JOIN patients pt ON p.patient_id = pt.id 
        WHERE p.doctor_id = :doctor_id 
        AND :today BETWEEN p.start_date AND p.end_date";

$stmt = $pdo->prepare($sql);
$stmt->execute([
  ':doctor_id' => $doctor_id,
  ':today' => $today,
]);

$results = $stmt->fetchAll();

if (count($results) === 0) {
  echo '<p>No active prescriptions found today.</p>';
} else {
  foreach ($results as $row) {
    echo "<div class='card p-4 mb-4 shadow-sm'>";
    echo "<h5>🧾 Prescription for {$row['patient_name']} ({$row['medicine_name']})</h5>";
    echo "<form method='POST' class='mt-3'>";
    echo "<input type='hidden' name='prescription_id' value='{$row['id']}'>";

    if (!empty($row['morning_time'])) {
      echo "<div class='mb-2'><label>Morning Time: </label> <input type='time' name='times[morning]' required></div>";
    }
    if (!empty($row['afternoon_time'])) {
      echo "<div class='mb-2'><label>Afternoon Time: </label> <input type='time' name='times[afternoon]' required></div>";
    }
    if (!empty($row['night_time'])) {
      echo "<div class='mb-2'><label>Night Time: </label> <input type='time' name='times[night]' required></div>";
    }

    echo "<button type='submit' class='btn btn-primary'>Schedule Reminder</button>";
    echo "</form>";
    echo "</div>";
  }
}
?>

<div class="card p-4 shadow-sm bg-light mt-4">
  <h4>📧 Send Reminder Emails</h4>
  <p>Once you've scheduled reminders, click the button below to send all due reminders to patients.</p>
  <a href="send_reminders.php" class="btn btn-danger btn-lg">Send Reminders Now</a>
</div>

<?php include '../includes/footer.php'; ?>