<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'];

// Fetch medication logs with medication names
$stmt = $pdo->prepare("
    SELECT ml.taken_at, m.name AS medication_name, m.dosage
    FROM medication_logs ml
    JOIN medications m ON ml.medication_id = m.id
    WHERE ml.patient_id = ?
    ORDER BY ml.taken_at DESC
");
$stmt->execute([$patient_id]);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Medication Logs - Medication Reminder</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9fafb; margin: 0; padding: 0; }
        header { background: #3498db; color: white; padding: 15px; }
        main { max-width: 900px; margin: 40px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #3498db; color: white; }
        a.logout { float: right; color: white; text-decoration: none; font-weight: bold; }
        a.logout:hover { text-decoration: underline; }
        a.back-link { display: inline-block; margin-top: 15px; color: #3498db; text-decoration: none; }
        a.back-link:hover { text-decoration: underline; }
        .no-logs { margin-top: 20px; font-style: italic; color: #777; }
    </style>
</head>
<body>

<header>
    Medication Logs
    <a href="../auth/logout.php" class="logout">Logout</a>
</header>

<main>
    <h1>Your Medication Intake Logs</h1>

    <?php if (empty($logs)): ?>
        <p class="no-logs">No medication intake logs found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Medication Name</th>
                    <th>Dosage</th>
                    <th>Taken At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= htmlspecialchars($log['medication_name']) ?></td>
                        <td><?= htmlspecialchars($log['dosage']) ?></td>
                        <td><?= htmlspecialchars($log['taken_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
</main>

</body>
</html>
