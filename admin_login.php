<?php
// Check for error messages from login.php
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Cit-E Cycling</title>
    <link rel="icon" type="image/x-icon" href="logo.png">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <!-- NAVBAR WITH BICYCLE IMAGE AS LOGO -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <img src="bicycle.jpg" alt="Cit-E Cycling Logo" class="mr-2" height="60" style="border-radius: 8px;"> Cit-E Cycling
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="register_form.html">Register Interest</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin_login.php">Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="login-container">
            <h1 class="text-center">Admin Login</h1>
            
            <!-- BANNER IMAGE - BICYCLE -->
            <div class="text-center mb-4">
                <img src="bicycle.jpg" alt="Cycling" style="max-height: 150px; width: 100%; object-fit: cover; border-radius: 8px;">
            </div>
            
            <?php if ($error == 'invalid'): ?>
                <div class="alert alert-danger text-center">
                    <strong>Invalid Credentials</strong><br>
                    Please check your username and password.
                </div>
            <?php endif; ?>
            
            <?php if ($error == 'empty'): ?>
                <div class="alert alert-warning text-center">
                    Please fill in both username and password.
                </div>
            <?php endif; ?>
            
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required placeholder="Enter username" class="form-control" value="admin">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required placeholder="Enter password" class="form-control" value="password123">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="text-center mt-3">
                <small class="text-muted">Default: admin / password123</small>
            </div>
        </div>
    </div>

    <!-- FOOTER WITH BICYCLE IMAGE -->
    <footer class="text-center bg-dark text-light py-3 mt-5">
        <div class="container">
            <img src="bicycle.jpg" alt="Cit-E Cycling" style="max-height: 50px; width: auto; border-radius: 8px; margin-bottom: 10px;">
            <p>&copy; 2025 Cit-E Cycling. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>