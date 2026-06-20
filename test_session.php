<?php
session_start();
echo "<h2>Session Test</h2>";

// Set a test session
$_SESSION['test'] = 'Hello World';

echo "<p>Session test variable set to: " . $_SESSION['test'] . "</p>";

// Try to login programmatically
include 'dbconnect.php';

$username = 'admin';
$password = 'password123';

try {
    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) {
        $_SESSION['admin'] = true;
        echo "<p style='color:green;'>✅ Admin session set!</p>";
        echo "<a href='admin_menu.php'>Go to Admin Menu</a>";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "<h3>All Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
?>