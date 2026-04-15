<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: /arul/auth/login.php");
    exit;
}

// Default name fallback
$doctorName = isset($_SESSION['doctor_name']) ? $_SESSION['doctor_name'] : "Doctor";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Doctor Dashboard - MediTrack</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
    body { background-color: #eef3f9; color: #333; }
    header {
      background: #1a73e8;
      padding: 1rem 2rem;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 { font-size: 1.5rem; }
    nav a {
      color: #fff;
      text-decoration: none;
      margin-left: 2rem;
      font-weight: 600;
    }
    .container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 1rem;
    }
    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    .card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
      padding: 1.5rem;
      transition: transform 0.2s ease;
    }
    .card:hover { transform: translateY(-5px); }
    .card h3 { font-size: 1.2rem; margin-bottom: 0.5rem; }
    .card p { color: #666; margin-bottom: 1rem; }
    .btn {
      display: inline-block;
      padding: 0.5rem 1rem;
      border-radius: 5px;
      text-align: center;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s ease;
      cursor: pointer;
    }
    .btn-blue { background-color: #007bff; color: #fff; }
    .btn-blue:hover { background-color: #0069d9; }

    .btn-green { background-color: #28a745; color: #fff; }
    .btn-green:hover { background-color: #218838; }

    .btn-yellow { background-color: #ffc107; color: #000; }
    .btn-yellow:hover { background-color: #e0a800; }

    .btn-gray { background-color: #6c757d; color: #fff; }
    .btn-gray:hover { background-color: #5a6268; }

    .section-title {
      font-size: 1.2rem;
      margin: 2rem 0 1rem;
      color: #1a1a1a;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #eee;
    }
    th {
      background-color: #1a73e8;
      color: #fff;
      text-align: left;
    }
    .accept { background: #28a745; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; }
    .accept:hover { background: #218838; }
    .reject { background: #dc3545; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; }
    .reject:hover { background: #c82333; }
    .message {
      background-color: #d4edda;
      color: #155724;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.accept, .reject').forEach(button => {
    button.addEventListener('click', () => {
      const row = button.closest('tr');
      const patientName = row.querySelector('td').innerText;
      const callId = row.dataset.callId;
      const action = button.classList.contains('accept') ? 'accept' : 'reject';

      fetch('handle_call_request.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: new URLSearchParams({ call_id: callId, action: action })
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          alert(`${action.charAt(0).toUpperCase() + action.slice(1)}ed call request for ${patientName}`);
          row.remove(); // remove row from table
        } else {
          alert(data.message);
        }
      })
      .catch(err => alert('Error: ' + err.message));
    });
  });
});
</script>


  <header>
    <h1>MediTrack Dashboard</h1>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="../auth/logout.php" class="logout">Logout</a>
    </nav>
  </header>

  <div class="container">
    <h2>👨‍⚕️ Welcome, Dr. <?= htmlspecialchars($doctorName) ?></h2>

    <div class="dashboard-grid">
      <div class="card">
        <h3>Total Prescriptions</h3>
        <p>42</p>
      </div>
      <div class="card">
        <h3>Active Today</h3>
        <p>12</p>
      </div>
      <div class="card">
        <h3>Add Patient</h3>
        <p>Register a new patient.</p>
        <button class="btn btn-blue" onclick="window.location.href='add_patient.php'">Add</button>

      </div>
      <div class="card">
        <h3>View Patients</h3>
        <p>See patient list.</p>
        <button class="btn btn-green" onclick="window.location.href='view_patients.php'">View</button>
      </div>
      <div class="card">
        <h3>Prescribe</h3>
        <p>Assign medications.</p>
        <button class="btn btn-yellow" onclick="window.location.href='prescribe.php'">Prescribe</button>
      </div>
      <div class="card">
        <h3>Reminders</h3>
        <p>Manage alerts.</p>
        <button class="btn btn-gray" onclick="window.location.href='schedule_reminders.php'">Scheduler</button>
      </div>
    </div>

    <h3 class="section-title">📞 Pending Call Requests</h3>
    <div class="message">Call request from John Doe accepted.</div>

    <table>
      <thead>
        <tr>
          <th>Patient Name</th>
          <th>Requested At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Jane Doe</td>
          <td>2025-05-30 09:45</td>
          <td>
            <button class="accept">Accept</button>
            <button class="reject">Reject</button>
          </td>
        </tr>
        <tr>
          <td>John Smith</td>
          <td>2025-05-30 10:10</td>
          <td>
            <button class="accept">Accept</button>
            <button class="reject">Reject</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

</body>
</html>
