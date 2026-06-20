<?php
session_start();
include 'dbconnect.php';

// Test with hardcoded values
$username = 'admin';
$password = 'password123';

echo "<h2>Testing Login Directly</h2>";

try {
    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<pre>";
    print_r($user);
    echo "</pre>";
    
    if ($user) {
        echo "<p style='color:green;'>✅ User found: " . $user['username'] . "</p>";
        echo "<p>Password in DB: " . $user['password'] . "</p>";
        echo "<p>Password entered: " . $password . "</p>";
        
        if ($password === $user['password']) {
            echo "<p style='color:green;'>✅ Password matches!</p>";
            $_SESSION['admin'] = true;
            echo "<p><a href='admin_menu.php' class='btn btn-primary'>Go to Admin Menu</a></p>";
        } else {
            echo "<p style='color:red;'>❌ Password does NOT match!</p>";
        }
    } else {
        echo "<p style='color:red;'>❌ User not found!</p>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>