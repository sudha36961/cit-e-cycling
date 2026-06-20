<?php
include 'dbconnect.php';

try {
    echo "<h2>Checking Users in Database</h2>";
    
    $stmt = $pdo->query("SELECT * FROM user");
    $users = $stmt->fetchAll();
    
    if (count($users) > 0) {
        echo "<h3>Users found:</h3>";
        foreach ($users as $user) {
            echo "<p>Username: <strong>" . $user['username'] . "</strong> | Password: <strong>" . $user['password'] . "</strong></p>";
        }
    } else {
        echo "<p style='color:red;'>❌ No users found in the database!</p>";
    }
    
    // Also check if the admin user exists
    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p style='color:green;'>✅ Admin user found!</p>";
        echo "<p>Username: " . $admin['username'] . "</p>";
        echo "<p>Password: " . $admin['password'] . "</p>";
    } else {
        echo "<p style='color:red;'>❌ Admin user NOT found in the database!</p>";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>