<?php
require_once '../includes/db.php';
require_once '../includes/mailer.php';

date_default_timezone_set('Asia/Kolkata');
$now = date('Y-m-d H:i');

// Fetch all due reminders
$stmt = $conn->prepare("
    SELECT sr.*, pt.email, pt.name AS patient_name, p.medicine_name
    FROM scheduled_reminders sr
    JOIN prescriptions p ON sr.prescription_id = p.id
    JOIN patients pt ON sr.patient_id = pt.id
    WHERE sr.scheduled_time <= ?
");
$stmt->bind_param("s", $now);
$stmt->execute();
$result = $stmt->get_result();

$sent_count = 0;

while ($row = $result->fetch_assoc()) {
    $prescription_id = $row['prescription_id'];
    $patient_id = $row['patient_id'];
    $slot = $row['time_slot'];

    // Send the mail
    if (sendReminderEmail($row['email'], $row['patient_name'], $row['medicine_name'], $prescription_id, $slot, $row['token'])) {
        // Remove after sending
        $del = $conn->prepare("DELETE FROM scheduled_reminders WHERE id = ?");
        $del->bind_param("i", $row['id']);
        $del->execute();

        // Optional: Log it in `prescription_responses` table
        $log = $conn->prepare("INSERT INTO prescription_responses
            (prescription_id, patient_id, time_slot, scheduled_time, sent_time)
            VALUES (?, ?, ?, ?, NOW())");
        $log->bind_param("iiss", $prescription_id, $patient_id, $slot, $row['scheduled_time']);
        $log->execute();

        $sent_count++;
    }
}

echo "✅ $sent_count reminders sent at $now.";
?>
