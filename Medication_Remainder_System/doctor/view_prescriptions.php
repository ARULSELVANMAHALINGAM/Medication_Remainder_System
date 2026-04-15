<?php
session_start();
require_once '../includes/db.php'; // This must define $pdo

if (!isset($_SESSION['user_id'])) {
    header("Location: /arul/auth/login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];
$doctor_name = $_SESSION['user_name'] ?? 'Doctor';

try {
    // Fetch prescriptions for this doctor
    $stmt = $pdo->prepare("
        SELECT pr.id, p.name AS patient_name, pr.medicine_name, pr.dosage, pr.start_date, pr.end_date
        FROM prescriptions pr
        JOIN patients p ON pr.patient_id = p.id
        WHERE pr.doctor_id = ?
        ORDER BY pr.start_date DESC
    ");
    $stmt->execute([$doctor_id]);
    $prescriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching prescriptions: " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="container mt-4">
    <h3 class="mb-4">📋 View Prescriptions</h3>

    <?php if (empty($prescriptions)): ?>
        <div class="alert alert-warning">No prescriptions found for you.</div>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Patient</th>
                    <th>Medicine</th>
                    <th>Dosage</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prescriptions as $prescription): ?>
                    <tr>
                        <td><?= htmlspecialchars($prescription['patient_name']) ?></td>
                        <td><?= htmlspecialchars($prescription['medicine_name']) ?></td>
                        <td><?= htmlspecialchars($prescription['dosage']) ?></td>
                        <td><?= htmlspecialchars($prescription['start_date']) ?></td>
                        <td><?= htmlspecialchars($prescription['end_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
