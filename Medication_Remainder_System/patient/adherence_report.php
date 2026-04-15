<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'];

// Fetch all medications for the patient
$stmt = $pdo->prepare("SELECT id, name FROM medications WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$medications = $stmt->fetchAll(PDO::FETCH_ASSOC);

$report = [];

foreach ($medications as $med) {
    $med_id = $med['id'];

    // Count total reminders set for this medication
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reminders WHERE patient_id = ? AND medication_id = ?");
    $stmt->execute([$patient_id, $med_id]);
    $total_reminders = $stmt->fetchColumn();

    // Count total times medication was marked taken
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM medication_logs WHERE patient_id = ? AND medication_id = ?");
    $stmt->execute([$patient_id, $med_id]);
    $taken_count = $stmt->fetchColumn();

    // Simple adherence calculation: % of times taken vs reminders (if reminders > 0)
    $adherence_percent = $total_reminders > 0 ? round(($taken_count / $total_reminders) * 100, 2) : null;

    $report[] = [
        'med_name' => $med['name'],
        'total_reminders' => $total_reminders,
        'taken_count' => $taken_count,
        'adherence_percent' => $adherence_percent,
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Adherence Report - Medication Reminder</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fefefe; margin: 0; padding: 0; }
        header { background: #3498db; color: white; padding: 15px; }
        main { max-width: 800px; margin: 40px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #3498db; color: white; }
        a.logout { float: right; color: white; text-decoration: none; font-weight: bold; }
        a.logout:hover { text-decoration: underline; }
        a.back-link { display: inline-block; margin-top: 15px; color: #3498db; text-decoration: none; }
        a.back-link:hover { text-decoration: underline; }
        .no-data { font-style: italic; color: #777; margin-top: 20px; }
    </style>
</head>
<body>

<header>
    Medication Adherence Report
    <a href="../auth/logout.php" class="logout">Logout</a>
</header>

<main>
    <h1>Your Medication Adherence Report</h1>

    <?php if (empty($report)): ?>
        <p class="no-data">No medications found to report.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Medication Name</th>
                    <th>Total Reminders</th>
                    <th>Times Taken</th>
                    <th>Adherence (%)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($report as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['med_name']) ?></td>
                        <td><?= $row['total_reminders'] ?></td>
                        <td><?= $row['taken_count'] ?></td>
                        <td>
                            <?= is_null($row['adherence_percent']) ? 'N/A' : $row['adherence_percent'] . '%' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</main>

</body>
</html>
