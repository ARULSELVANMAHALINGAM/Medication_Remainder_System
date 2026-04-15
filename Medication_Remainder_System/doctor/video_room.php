<?php
require_once '../includes/auth_doctor.php';
require_once '../includes/db.php';

$doctor_id = $_SESSION['user_id'];
$call_id = $_GET['call_id'] ?? null;

if (!$call_id) {
    die("Call ID missing.");
}

// Verify the call request belongs to this doctor and is accepted
$stmt = $pdo->prepare("SELECT * FROM call_requests WHERE id = ? AND doctor_id = ? AND status = 'accepted'");
$stmt->execute([$call_id, $doctor_id]);
$call = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$call) {
    die("Invalid or unauthorized call.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Video Call Room</title>
<style>
  body, html { margin: 0; padding: 0; height: 100%; background: #222; display: flex; justify-content: center; align-items: center; flex-direction: column; }
  video { width: 45%; max-width: 600px; border-radius: 8px; background: black; }
  #videos { display: flex; justify-content: center; gap: 10px; width: 90%; }
  #status { color: white; margin: 10px; }
</style>
</head>
<body>

<h2 style="color:white;">Video Call Room</h2>
<div id="status">Connecting...</div>

<div id="videos">
  <video id="localVideo" autoplay muted></video>
  <video id="remoteVideo" autoplay></video>
</div>

<script src="https://cdn.jsdelivr.net/npm/simple-peer@9/simplepeer.min.js"></script>

<script>
  // This is a very basic WebRTC peer connection setup placeholder
  // You need a signaling server for exchanging SDP & ICE candidates.
  // This code won't work standalone without signaling implemented.

  const localVideo = document.getElementById('localVideo');
  const remoteVideo = document.getElementById('remoteVideo');
  const status = document.getElementById('status');

  // Get media stream from webcam & mic
  navigator.mediaDevices.getUserMedia({ video: true, audio: true })
    .then(stream => {
      localVideo.srcObject = stream;

      // Placeholder for peer connection initiation
      // Normally, signaling server code would be here

      status.textContent = 'Waiting for connection...';

      // Example: create a SimplePeer instance (initiator or not)
      // const peer = new SimplePeer({ initiator: true, trickle: false, stream: stream });

      // peer.on('signal', data => {
      //   // Send 'data' to remote peer via signaling server
      //   console.log('SIGNAL', JSON.stringify(data));
      // });

      // peer.on('connect', () => {
      //   status.textContent = 'Connected!';
      // });

      // peer.on('stream', remoteStream => {
      //   remoteVideo.srcObject = remoteStream;
      // });

      // You need to implement signaling server logic to exchange signaling data.

    })
    .catch(err => {
      status.textContent = 'Error accessing media devices: ' + err.message;
      console.error(err);
    });
</script>

</body>
</html>
