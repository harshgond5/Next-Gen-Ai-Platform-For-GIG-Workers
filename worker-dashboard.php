<?php
session_start();
if (!isset($_SESSION['worker_id'])) {
    header("Location: worker-login.php");
    exit();
}

echo "Welcome to your Worker Dashboard, Worker ID: " . $_SESSION['worker_id'];
?>

<!-- Link to log out -->
<a href="logout.php">Logout</a>
