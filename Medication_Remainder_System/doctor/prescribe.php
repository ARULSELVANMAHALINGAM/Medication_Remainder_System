<?php
session_start();
require_once '../includes/db.php';

// Check if logged in and is a doctor
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    die("Unauthorized: No doctor ID found in session.");
}

$doctor_id = 1; // Make sure this ID exists in your doctors table

$doctor_name = $_SESSION['user_name'] ?? 'Doctor';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'] ?? null;
    $medicine = $_POST['medicine'] ?? null;
    $dosage = $_POST['dosage'] ?? null;
    $start = $_POST['start_date'] ?? null;
    $end = $_POST['end_date'] ?? null;
    $morning = $_POST['morning_time'] ?: null;
    $afternoon = $_POST['afternoon_time'] ?: null;
    $night = $_POST['night_time'] ?: null;

    if ($patient_id && $medicine && $start && $end) {
        $stmt = $pdo->prepare("INSERT INTO prescriptions 
            (patient_id, doctor_id, medicine_name, dosage, start_date, end_date, morning_time, afternoon_time, night_time) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt->execute([$patient_id, $doctor_id, $medicine, $dosage, $start, $end, $morning, $afternoon, $night])) {
            $msg = "✅ Prescription saved successfully. You can now schedule reminders.";
        } else {
            $msg = "❗ Error saving prescription.";
        }
    } else {
        $msg = "❗ Please fill all required fields.";
    }
}

// Fetch patients assigned to this doctor
$patients = $pdo->prepare("SELECT id, name FROM patients WHERE doctor_id = ?");
$patients->execute([$doctor_id]);

include '../includes/header.php';
?>

<div class="container mt-4">
    <h3 class="mb-4">📝 Prescribe Medicine</h3>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-select" required>
                <option value="">-- Select Patient --</option>
                <?php while ($p = $patients->fetch()): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Medicine Name</label>
            <input type="text" name="medicine" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dosage</label>
            <input type="text" name="dosage" class="form-control" placeholder="e.g. 1-0-1 after food">
        </div>

        <div class="mb-3">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Reminder Time - Morning</label>
            <input type="time" name="morning_time" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Reminder Time - Afternoon</label>
            <input type="time" name="afternoon_time" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Reminder Time - Night</label>
            <input type="time" name="night_time" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">💊 Save Prescription</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
