<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /arul/auth/login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    echo "No prescription selected.";
    exit;
}

$prescription_id = $_GET['id'];

// Get prescription
$stmt = $conn->prepare("SELECT * FROM prescriptions WHERE id = ? AND doctor_id = ?");
$stmt->bind_param("ii", $prescription_id, $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Prescription not found.";
    exit;
}

$prescription = $result->fetch_assoc();

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $medicine = $_POST['medicine_name'];
    $dosage = $_POST['dosage'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $morning = $_POST['morning_time'];
    $afternoon = $_POST['afternoon_time'];
    $night = $_POST['night_time'];

    $update = $conn->prepare("UPDATE prescriptions SET medicine_name = ?, dosage = ?, start_date = ?, end_date = ?, morning_time = ?, afternoon_time = ?, night_time = ? WHERE id = ? AND doctor_id = ?");
    $update->bind_param("sssssssii", $medicine, $dosage, $start, $end, $morning, $afternoon, $night, $prescription_id, $doctor_id);

    if ($update->execute()) {
        header("Location: view_prescriptions.php");
        exit;
    } else {
        $error = "Update failed.";
    }
}

include '../includes/header.php';
?>

<h3>Edit Prescription</h3>

<?php if (isset($error)): ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
  <div class="mb-3">
    <label>Medicine Name</label>
    <input type="text" name="medicine_name" value="<?= htmlspecialchars($prescription['medicine_name']) ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Dosage</label>
    <input type="text" name="dosage" value="<?= htmlspecialchars(string: $prescription['dosage']) ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label>Start Date</label>
    <input type="date" name="start_date" value="<?= $prescription['start_date'] ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>End Date</label>
    <input type="date" name="end_date" value="<?= $prescription['end_date'] ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Morning Time</label>
    <input type="time" name="morning_time" value="<?= $prescription['morning_time'] ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label>Afternoon Time</label>
    <input type="time" name="afternoon_time" value="<?= $prescription['afternoon_time'] ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label>Night Time</label>
    <input type="time" name="night_time" value="<?= $prescription['night_time'] ?>" class="form-control">
  </div>
  <button type="submit" class="btn btn-success">Update</button>
  <a href="view_prescriptions.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include '../includes/footer.php'; ?>
