<?php
require_once '../includes/auth_patient.php';
require_once '../includes/db.php';

$patient_id = $_SESSION['user_id'];
$message = '';
$doctor_id = null;

// Handle POST: send video call request to doctor
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = isset($_POST['doctor_id']) ? (int)$_POST['doctor_id'] : 0;
    if ($doctor_id > 0) {
        // Insert or update call_requests with status = 'pending'
        $stmt = $pdo->prepare("INSERT INTO call_requests (patient_id, doctor_id, status, created_at) VALUES (?, ?, 'pending', NOW())");
        $stmt->execute([$patient_id, $doctor_id]);
        $message = 'Video call request sent. Waiting for doctor to accept...';
    } else {
        $message = 'Invalid doctor selected.';
    }
}

// Fetch doctors list for dropdown (optional: limit by specialization, etc)
$doctors = $pdo->query("SELECT id, name FROM doctors ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Check if there is a pending or accepted call for this patient
$stmt = $pdo->prepare("SELECT * FROM call_requests WHERE patient_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$patient_id]);
$call_request = $stmt->fetch(PDO::FETCH_ASSOC);

// Check call status
$call_status = $call_request['status'] ?? null;
$call_id = $call_request['id'] ?? null;
$doctor_name = null;

if ($call_request) {
    // Get doctor name
    $stmt = $pdo->prepare("SELECT name FROM doctors WHERE id = ?");
    $stmt->execute([$call_request['doctor_id']]);
    $doctor_name = $stmt->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Video Call - Medication Reminder</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 700px; margin: auto; }
        header { background: #3498db; color: white; padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        select, button { font-size: 1rem; padding: 8px; }
        .message { margin: 15px 0; padding: 10px; background: #d1ecf1; border: 1px solid #bee5eb; border-radius: 5px; color: #0c5460; }
        .waiting { font-weight: bold; margin-top: 20px; }
        iframe { width: 100%; height: 400px; border: none; margin-top: 20px; }
        a.logout { float: right; color: white; text-decoration: none; font-weight: bold; }
        a.logout:hover { text-decoration: underline; }
    </style>
    <script>
        // Polling every 5 seconds to check if doctor accepted
        function checkStatus() {
            fetch('check_call_status.php?call_id=<?= $call_id ?? 0 ?>')
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'accepted') {
                        document.getElementById('status').innerText = 'Doctor accepted the call! Connecting...';
                        // Show video iframe or redirect to video page
                        document.getElementById('video-frame').style.display = 'block';
                    } else if (data.status === 'rejected') {
                        document.getElementById('status').innerText = 'Doctor rejected the call.';
                    } else {
                        // still pending
                        document.getElementById('status').innerText = 'Waiting for doctor to accept...';
                    }
                })
                .catch(console.error);
        }
        <?php if($call_status === 'pending'): ?>
        setInterval(checkStatus, 5000);
        <?php endif; ?>
    </script>
</head>
<body>

<header>
    Video Call
    <a href="../auth/logout.php" class="logout">Logout</a>
</header>

<?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if (!$call_request || $call_status === 'rejected' || $call_status === null): ?>
    <form method="POST" action="video_call.php">
        <label for="doctor_id">Select Doctor to Call:</label>
        <select id="doctor_id" name="doctor_id" required>
            <option value="">-- Select Doctor --</option>
            <?php foreach ($doctors as $doc): ?>
                <option value="<?= $doc['id'] ?>"><?= htmlspecialchars($doc['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Request Video Call</button>
    </form>

<?php elseif ($call_status === 'pending'): ?>
    <div id="status" class="waiting">Waiting for doctor to accept the video call...</div>

<?php elseif ($call_status === 'accepted'): ?>
    <div id="status" class="waiting">Doctor <?= htmlspecialchars($doctor_name) ?> accepted the call. Connecting...</div>
    <!-- Example embedded video call iframe - replace with real implementation -->
    <iframe id="video-frame" src="https://your-video-call-url.com/session/<?= $call_id ?>" style="display:block;"></iframe>
<?php endif; ?>

</body>
</html>
