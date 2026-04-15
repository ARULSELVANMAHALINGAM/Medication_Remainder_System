<?php
// ../includes/mailer.php

function sendReminderEmail($to, $patientName, $medicine, $prescriptionId, $timeSlot, $token) {
    $subject = "Prescription Reminder for $patientName";
    $message = "Dear $patientName,\n\nThis is a reminder to take your medicine '$medicine' for your prescription ID $prescriptionId at $timeSlot.\n\nPlease confirm your dose by clicking the link below:\n";
    $message .= "http://yourdomain.com/confirm.php?token=$token\n\nThank you.";
    $headers = "From: no-reply@yourdomain.com";

    // For development/testing, you can just simulate success:
    // return mail($to, $subject, $message, $headers);

    // Simulate success:
    return true;
}
?>
