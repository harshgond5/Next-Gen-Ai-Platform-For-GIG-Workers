<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: client-login.php");
    exit();
}

echo "Welcome to your Client Dashboard, Client ID: " . $_SESSION['client_id'];
?>

<!-- Link to log out -->
<a href="logout.php">Logout</a>
