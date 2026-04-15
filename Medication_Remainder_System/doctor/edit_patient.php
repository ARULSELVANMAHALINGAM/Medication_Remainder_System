<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /arul/auth/login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    echo "No patient selected.";
    exit;
}

$patient_id = $_GET['id'];

// Fetch patient
$stmt = $conn->prepare("SELECT * FROM patients WHERE id = ? AND doctor_id = ?");
$stmt->bind_param("ii", $patient_id, $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Patient not found.";
    exit;
}

$patient = $result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $update = $conn->prepare("UPDATE patients SET name = ?, email = ? WHERE id = ? AND doctor_id = ?");
    $update->bind_param("ssii", $name, $email, $patient_id, $doctor_id);

    if ($update->execute()) {
        header("Location: view_patients.php");
        exit;
    } else {
        $error = "Update failed.";
    }
}

include '../includes/header.php';
?>

<h3>Edit Patient</h3>

<?php if (isset($error)): ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($patient['name']) ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($patient['email']) ?>" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Update</button>
  <a href="view_patients.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include '../includes/footer.php'; ?>
