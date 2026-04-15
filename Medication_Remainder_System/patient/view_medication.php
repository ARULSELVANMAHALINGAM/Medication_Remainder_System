<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'];

// Optional: show messages passed via GET
$msg = $_GET['msg'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM medications WHERE patient_id = ? ORDER BY start_date DESC");
$stmt->execute([$patient_id]);
$medications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Your Medications - Medication Reminder</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; margin: 0; padding: 0; }
        header { background: #3498db; color: white; padding: 15px; }
        main { max-width: 900px; margin: 40px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #3498db; color: white; }
        a.button {
            background-color: #3498db; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 14px;
        }
        a.button:hover { background-color: #2980b9; }
        .message { margin-top: 15px; color: green; font-weight: bold; }
        a.logout { float: right; color: white; text-decoration: none; font-weight: bold; }
        a.logout:hover { text-decoration: underline; }
        .actions a { margin-right: 8px; }
    </style>
    <script>
        function confirmDelete(name) {
            return confirm('Are you sure you want to delete medication "' + name + '"?');
        }
    </script>
</head>
<body>

<header>
    Your Medications
    <a href="../auth/logout.php" class="logout">Logout</a>
</header>

<main>
    <h1>Your Medications</h1>

    <?php if ($msg): ?>
        <div class="message"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <a href="add_medication.php" class="button">+ Add New Medication</a>

    <?php if (count($medications) === 0): ?>
        <p>No medications found. Add some to get started.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Dosage</th>
                    <th>Frequency</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Instructions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($medications as $med): ?>
                <tr>
                    <td><?= htmlspecialchars($med['name']) ?></td>
                    <td><?= htmlspecialchars($med['dosage']) ?></td>
                    <td><?= htmlspecialchars($med['frequency']) ?></td>
                    <td><?= htmlspecialchars($med['start_date']) ?></td>
                    <td><?= htmlspecialchars($med['end_date']) ?></td>
                    <td><?= nl2br(htmlspecialchars($med['instructions'])) ?></td>
                    <td class="actions">
                        <a href="edit_medication.php?id=<?= $med['id'] ?>" class="button">Edit</a>
                        <a href="delete_medication.php?id=<?= $med['id'] ?>" class="button" style="background:#e74c3c;" onclick="return confirmDelete('<?= addslashes(htmlspecialchars($med['name'])) ?>');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

</body>
</html>
