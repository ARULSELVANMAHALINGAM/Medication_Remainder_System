<?php
session_start();

require_once '../includes/db.php';  // This defines $pdo
require_once '../includes/mailer.php';
date_default_timezone_set('Asia/Kolkata');
include '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /arul/auth/login.php');
    exit;
}

$doctor_id = $_SESSION['user_id'];
$now = date('H:i');
$today = date('Y-m-d');

function timeMatches($prescribedTime, $now, $buffer = 2) {
    $prescribed = strtotime($prescribedTime);
    $current = strtotime($now);
    return abs($prescribed - $current) <= ($buffer * 60);
}

if (!isset($pdo)) {
    die("Database connection not established.");
}

// Fetch prescriptions due today for this doctor
$stmt = $pdo->prepare("
    SELECT p.*, pt.name AS patient_name, pt.email
    FROM prescriptions p
    JOIN patients pt ON p.patient_id = pt.id
    WHERE p.doctor_id = ? AND ? BETWEEN p.start_date AND p.end_date
");
$stmt->execute([$doctor_id, $today]);
$results = $stmt->fetchAll();

$sent_count = 0;
$prescription_statuses = [];

foreach ($results as $row) {
    $prescription_id = $row['id'];
    $patient_id = $row['patient_id'];
    $patient_name = $row['patient_name'];
    $medicine = $row['medicine_name'];
    $email = $row['email'];

    $timeSlots = [
        'morning' => $row['morning_time'],
        'afternoon' => $row['afternoon_time'],
        'night' => $row['night_time'],
    ];

    $statuses = [];

    foreach ($timeSlots as $slot => $time) {
        if (!$time) {
            $statuses[$slot] = '⛔ Not Scheduled';
            continue;
        }

        // Check if reminder was already sent
        $checkStmt = $pdo->prepare("
            SELECT id FROM prescription_responses
            WHERE prescription_id = ? 
            AND DATE(response_time) = ? 
            AND action = 'sent'
            AND slot = ?
        ");
        $checkStmt->execute([$prescription_id, $today, $slot]);
        $alreadySent = $checkStmt->fetch();

        if ($alreadySent) {
            $statuses[$slot] = '✅ Already Sent';
        } elseif (timeMatches($time, $now)) {
            // Generate token
            $token = bin2hex(random_bytes(16));

            if (sendReminderEmail($email, $patient_name, $medicine, $prescription_id, $slot, $token)) {
                // Log sent reminder
                $logStmt = $pdo->prepare("
                    INSERT INTO prescription_responses 
                    (prescription_id, token, action, response_time, slot) 
                    VALUES (?, ?, 'sent', NOW(), ?)
                ");
                $logStmt->execute([$prescription_id, $token, $slot]);

                $statuses[$slot] = '✅ Sent Now';
                $sent_count++;
            } else {
                $statuses[$slot] = '❌ Failed to Send';
            }
        } else {
            $statuses[$slot] = '🕒 Pending (Time: ' . date('h:i A', strtotime($time)) . ')';
        }
    }

    $prescription_statuses[] = [
        'patient' => $patient_name,
        'medicine' => $medicine,
        'slots' => $statuses,
    ];
}
?>

<!-- HTML output stays the same -->

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">📋 Prescription Reminder Status for <?= date('d M Y', strtotime($today)) ?></h2>
        </div>
        <div class="card-body">
            <?php if ($sent_count > 0): ?>
                <div class="alert alert-success">
                    ✅ <?= $sent_count ?> reminder<?= $sent_count > 1 ? 's' : '' ?> sent just now.
                </div>
            <?php endif; ?>

            <?php if (empty($prescription_statuses)): ?>
                <div class="alert alert-info">
                    No active prescriptions found for today.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Patient</th>
                                <th>Medicine</th>
                                <th>Morning</th>
                                <th>Afternoon</th>
                                <th>Night</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($prescription_statuses as $entry): ?>
                                <tr>
                                    <td><?= htmlspecialchars($entry['patient']) ?></td>
                                    <td><?= htmlspecialchars($entry['medicine']) ?></td>
                                    <td><?= $entry['slots']['morning'] ?? '—' ?></td>
                                    <td><?= $entry['slots']['afternoon'] ?? '—' ?></td>
                                    <td><?= $entry['slots']['night'] ?? '—' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
