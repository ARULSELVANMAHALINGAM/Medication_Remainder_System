<?php
require_once '../includes/auth_doctor.php';
require_once '../includes/db.php';

// Fetch all patients
$stmt = $pdo->query("SELECT id, name, email, phone FROM patients ORDER BY name ASC");
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>View Patients - Medication Reminder</title>
<style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
    h1 { color: #2980b9; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background-color: #2980b9; color: white; }
    a.view-link { color: #2980b9; text-decoration: none; }
    a.view-link:hover { text-decoration: underline; }
    a.back-link, a.logout { display: inline-block; margin: 10px 10px 20px 0; color: #2980b9; font-weight: bold; text-decoration: none; }
    a.back-link:hover, a.logout:hover { text-decoration: underline; }
</style>
</head>
<body>

<a href="dashboard.php" class="back-link">← Back to Dashboard</a>
<a href="../auth/logout.php" class="logout" style="float: right;">Logout</a>

<h1>Registered Patients</h1>

<?php if (empty($patients)): ?>
    <p>No patients registered yet.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Profile / Medications</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($patients as $patient): ?>
                <tr>
                    <td><?= htmlspecialchars($patient['name']) ?></td>
                    <td><?= htmlspecialchars($patient['email']) ?></td>
                    <td><?= htmlspecialchars($patient['phone']) ?></td>
                    <td>
                        <a href="patient_profile.php?id=<?= $patient['id'] ?>" class="view-link">View Profile</a> | 
                        <a href="../patient/view_medications.php?patient_id=<?= $patient['id'] ?>" class="view-link">Medications</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>
