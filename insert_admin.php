<?php
include 'dbconnect.php';

try {
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p style='color:green;'>✅ Admin user already exists!</p>";
        echo "<p>Username: " . $admin['username'] . "</p>";
        echo "<p>Password: " . $admin['password'] . "</p>";
    } else {
        // Insert admin user
        $stmt = $pdo->prepare("INSERT INTO user (username, password) VALUES ('admin', 'password123')");
        $stmt->execute();
        echo "<p style='color:green;'>✅ Admin user inserted successfully!</p>";
        echo "<p>Username: admin</p>";
        echo "<p>Password: password123</p>";
    }
    
    // Show all users
    $stmt = $pdo->query("SELECT * FROM user");
    $users = $stmt->fetchAll();
    echo "<h3>All users in database:</h3>";
    foreach ($users as $user) {
        echo "<p>Username: " . $user['username'] . " | Password: " . $user['password'] . "</p>";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>