<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'] ?? 0;
$patient = null;
$reminders = [];

if ($patient_id) {
    // Fetch patient info
    $stmt = $pdo->prepare("SELECT name FROM patients WHERE id = ?");
    $stmt->execute([$patient_id]);
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch upcoming reminders (with reminder_id)
    $stmt = $pdo->prepare("
        SELECT r.id AS reminder_id, m.name AS medication_name, r.reminder_time, m.dosage
        FROM reminders r
        JOIN medications m ON r.medication_id = m.id
        WHERE m.patient_id = ?
        AND r.reminder_time >= NOW()
        AND r.reminder_time <= DATE_ADD(NOW(), INTERVAL 1 DAY)
        ORDER BY r.reminder_time ASC
    ");
    $stmt->execute([$patient_id]);
    $reminders = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Patient Dashboard - Medication Reminder</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');
    * { box-sizing: border-box; }
    body {
      font-family: 'Inter', sans-serif;
      background: #eef2f7;
      margin: 0;
      padding: 0;
      color: #34495e;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    a { text-decoration: none; transition: all 0.3s ease; }
    header {
      background: #3498db;
      color: white;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    header h1 {
      margin: 0;
      font-weight: 600;
      font-size: 1.8rem;
    }
    a.logout {
      background: #e74c3c;
      padding: 8px 18px;
      border-radius: 6px;
      font-weight: 600;
      color: white;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    a.logout:hover { background: #c0392b; }
    nav {
      background: white;
      max-width: 900px;
      margin: 15px auto 30px auto;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
      padding: 12px 0;
    }
    nav a {
      color: #2980b9;
      font-weight: 600;
      padding: 8px 14px;
      border-radius: 6px;
    }
    nav a:hover,
    nav a.active {
      background: #2980b9;
      color: white;
    }
    main {
      max-width: 900px;
      margin: 0 auto 40px auto;
      padding: 0 20px 40px;
      flex-grow: 1;
    }
    h2 {
      margin-bottom: 24px;
      font-weight: 600;
      font-size: 1.6rem;
      color: #2c3e50;
    }
    .reminders-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 24px;
    }
    .reminder-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.07);
      padding: 20px 24px;
      transition: box-shadow 0.3s ease;
      cursor: default;
    }
    .reminder-card:hover {
      box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }
    .reminder-medication {
      font-weight: 700;
      font-size: 1.25rem;
      margin-bottom: 6px;
      color: #2c3e50;
    }
    .reminder-dosage {
      font-weight: 500;
      color: #7f8c8d;
      margin-bottom: 10px;
    }
    .reminder-time {
      font-size: 0.95rem;
      color: #2980b9;
      font-weight: 600;
    }
    .snooze-button {
      margin-top: 12px;
      display: inline-block;
      padding: 6px 12px;
      background-color: #f39c12;
      color: white;
      font-weight: 600;
      border-radius: 6px;
      font-size: 0.9rem;
    }
    .snooze-button:hover {
      background-color: #e67e22;
    }
    .no-data {
      text-align: center;
      padding: 50px 0;
      font-size: 1.2rem;
      color: #7f8c8d;
    }
    @media (max-width: 600px) {
      header, nav, main {
        padding-left: 15px;
        padding-right: 15px;
      }
      nav { gap: 12px; }
    }
  </style>
</head>
<body>

<header>
  <h1>Welcome, <?= htmlspecialchars($patient['name'] ?? 'Patient') ?></h1>
  <a href="../auth/logout.php" class="logout">Logout</a>
</header>

<nav>
  <a href="view_medication.php">View Medications</a>
  <a href="add_medication.php">Add Medication</a>
  <a href="adherence_report.php">Adherence Report</a>
  <a href="schedule_reminder.php">Schedule Reminder</a>
  <a href="video_call.php">Video Call</a>
  <a href="view_logs.php">View Logs</a>
  <a href="profile.php" class="active">Profile</a>
</nav>

<main>
  <h2>Your Upcoming Medication Reminders (Next 24 Hours)</h2>

  <?php if (empty($reminders)): ?>
    <div class="no-data">No upcoming reminders in the next 24 hours.</div>
  <?php else: ?>
    <div class="reminders-grid" role="list" aria-label="Upcoming medication reminders">
      <?php foreach ($reminders as $reminder): ?>
        <article class="reminder-card" role="listitem" tabindex="0">
          <div class="reminder-medication"><?= htmlspecialchars($reminder['medication_name']) ?></div>
          <div class="reminder-dosage">Dosage: <?= htmlspecialchars($reminder['dosage']) ?></div>
          <div class="reminder-time">
            Reminder at: <?= date('D, M j, Y - H:i', strtotime($reminder['reminder_time'])) ?>
          </div>
          <a class="snooze-button" href="snooze.php?reminder_id=<?= urlencode($reminder['reminder_id']) ?>&minutes=10" onclick="return confirm('Snooze this reminder for 10 minutes?');">
            Snooze 10 min
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

</body>
</html>
