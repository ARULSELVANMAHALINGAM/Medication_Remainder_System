<?php
session_start();
session_unset();
session_destroy();
header("Location: ../index.php"); // adjust if your login is elsewhere
exit();
