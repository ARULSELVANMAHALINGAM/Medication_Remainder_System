<?php
require_once '../includes/auth_doctor.php';
require_once '../includes/db.php';

$doctor_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $call_id = isset($_POST['call_id']) ? (int)$_POST['call_id'] : 0;
    $action = $_POST['action'] ?? '';

    if (!$call_id || !in_array($action, ['accept', 'reject'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
        exit;
    }

    // Verify that this call request belongs to thisdoctor and is pending
    $stmt = $pdo->prepare("SELECT status FROM call_requests WHERE id = ? AND doctor_id = ?");
    $stmt->execute([$call_id, $doctor_id]);
    $call = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$call || $call['status'] !== 'pending') {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Call request not found or already handled']);
        exit;
    }

    $new_status = $action === 'accept' ? 'accepted' : 'rejected';

    // Update status
    $stmt = $pdo->prepare("UPDATE call_requests SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $call_id]);

    echo json_encode(['status' => 'success', 'message' => "Call request $new_status."]);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
exit;
