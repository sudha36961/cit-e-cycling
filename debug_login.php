<?php
include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    echo "<h2>Debug Login</h2>";
    echo "<p>Username entered: " . htmlspecialchars($username) . "</p>";
    echo "<p>Password entered: " . htmlspecialchars($password) . "</p>";
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "<p style='color:green;'>✅ User found in database!</p>";
            echo "<p>Database username: " . $user['username'] . "</p>";
            echo "<p>Database password: " . $user['password'] . "</p>";
            
            if ($password === $user['password']) {
                echo "<p style='color:green;'>✅ Password matches!</p>";
            } else {
                echo "<p style='color:red;'>❌ Password does NOT match!</p>";
                echo "<p>Entered: " . $password . "</p>";
                echo "<p>Database: " . $user['password'] . "</p>";
            }
        } else {
            echo "<p style='color:red;'>❌ User not found in database!</p>";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container">
            <div class="login-container">
                <h2>Debug Login</h2>
                <form method="POST">
                    <div class="form-group">
                        <input type="text" name="username" class="form-control" placeholder="Username" value="admin">
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="Password" value="password123">
                    </div>
                    <button type="submit" class="btn btn-primary">Debug Login</button>
                </form>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>