<?php
session_start();
include 'dbconnect.php';

echo "<h1>🔍 Ultimate Login Test</h1>";
echo "<hr>";

// 1. Check Database Connection
echo "<h3>1. Database Connection:</h3>";
try {
    $stmt = $pdo->query("SELECT 1");
    echo "<p style='color:green;'>✅ Database connected successfully!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// 2. Check User Table
echo "<h3>2. User Table:</h3>";
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'user'");
    $tableExists = $stmt->rowCount() > 0;
    if ($tableExists) {
        echo "<p style='color:green;'>✅ User table exists!</p>";
    } else {
        echo "<p style='color:red;'>❌ User table does NOT exist!</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Error checking table: " . $e->getMessage() . "</p>";
}

// 3. Check Admin User
echo "<h3>3. Admin User:</h3>";
try {
    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "<p style='color:green;'>✅ Admin user found!</p>";
        echo "<ul>";
        echo "<li>Username: <strong>" . $admin['username'] . "</strong></li>";
        echo "<li>Password: <strong>" . $admin['password'] . "</strong></li>";
        echo "</ul>";
    } else {
        echo "<p style='color:red;'>❌ Admin user NOT found!</p>";
        // Insert admin
        $stmt = $pdo->prepare("INSERT INTO user (username, password) VALUES ('admin', 'password123')");
        $stmt->execute();
        echo "<p style='color:green;'>✅ Admin user inserted!</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Error checking user: " . $e->getMessage() . "</p>";
}

// 4. Test Login
echo "<h3>4. Testing Login:</h3>";
$username = 'admin';
$password = 'password123';

try {
    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && $password === $user['password']) {
        $_SESSION['admin'] = true;
        $_SESSION['test_login'] = 'success';
        echo "<p style='color:green;'>✅ Login test SUCCESSFUL!</p>";
        echo "<p><a href='admin_menu.php' class='btn btn-primary'>Go to Admin Menu</a></p>";
    } else {
        echo "<p style='color:red;'>❌ Login test FAILED!</p>";
        if ($user) {
            echo "<p>Password in DB: " . $user['password'] . "</p>";
            echo "<p>Password entered: " . $password . "</p>";
        }
    }
} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Error testing login: " . $e->getMessage() . "</p>";
}

// 5. Show Session
echo "<h3>5. Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// 6. Show All Users
echo "<h3>6. All Users in Database:</h3>";
try {
    $stmt = $pdo->query("SELECT * FROM user");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password</th></tr>";
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['password'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>