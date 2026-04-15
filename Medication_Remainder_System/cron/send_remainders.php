<?php
// Run this script via CLI or cron every 5-10 minutes

require_once __DIR__ . '/../includes/db.php';

// Set timezone for consistent time checks
date_default_timezone_set('UTC');

// Current timestamp
$now = new DateTime();
$now_str = $now->format('Y-m-d H:i:s');

// Fetch reminders scheduled for now or within next 10 minutes and not sent yet
// Assuming reminders table has: id, patient_id, medication_id, reminder_time (datetime), sent (boolean)
$stmt = $pdo->prepare("
    SELECT r.id as reminder_id, p.email, p.name as patient_name, m.name as medication_name, m.dosage, r.reminder_time
    FROM reminders r
    JOIN patients p ON r.patient_id = p.id
    JOIN medications m ON r.medication_id = m.id
    WHERE r.reminder_time BETWEEN ? AND ? AND r.sent = 0
");
$start_window = $now_str;
$end_window = $now->modify('+10 minutes')->format('Y-m-d H:i:s');
$stmt->execute([$start_window, $end_window]);
$reminders = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$reminders) {
    echo "No reminders to send at " . date('Y-m-d H:i:s') . "\n";
    exit;
}

// Email sending function (simplified)
function send_email($to, $subject, $message) {
    $headers = "From: no-reply@medreminder.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    return mail($to, $subject, $message, $headers);
}

foreach ($reminders as $reminder) {
    $subject = "Medication Reminder: {$reminder['medication_name']}";
    $message = "Hello {$reminder['patient_name']},\n\nThis is a reminder to take your medication '{$reminder['medication_name']}' (Dosage: {$reminder['dosage']}) scheduled for " . date('H:i', strtotime($reminder['reminder_time'])) . ".\n\nPlease mark it as taken in your medication reminder system.\n\nStay healthy!\n";

    $success = send_email($reminder['email'], $subject, $message);

    if ($success) {
        // Mark reminder as sent
        $update = $pdo->prepare("UPDATE reminders SET sent = 1 WHERE id = ?");
        $update->execute([$reminder['reminder_id']]);
        echo "Reminder sent to {$reminder['email']} for medication {$reminder['medication_name']}.\n";
    } else {
        echo "Failed to send reminder to {$reminder['email']}.\n";
    }
}
