<?php
session_start();
include 'dbconnect.php';

// Hardcoded test
$username = 'admin';
$password = 'password123';

try {
    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['admin'] = true;
        echo "<h2 style='color:green;'>✅ Login Successful!</h2>";
        echo "<p>Redirecting to admin menu...</p>";
        echo "<a href='admin_menu.php'>Click here if not redirected</a>";
        header('Location: admin_menu.php');
        exit;
    } else {
        echo "<h2 style='color:red;'>❌ Login Failed</h2>";
        echo "<p>Username: " . $username . "</p>";
        echo "<p>Password: " . $password . "</p>";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>