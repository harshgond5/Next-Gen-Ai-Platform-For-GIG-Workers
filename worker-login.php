<?php
session_start();
include('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        $sql = "SELECT * FROM workers WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $worker = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($worker && password_verify($password, $worker['password'])) {
            $_SESSION['worker_id'] = $worker['id']; // Store worker ID in session
            header("Location: worker-dashboard.php"); // Redirect to worker dashboard
            exit();
        } else {
            echo "Invalid email or password!";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!-- Simple HTML form -->
<form method="POST" action="worker-login.php">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
