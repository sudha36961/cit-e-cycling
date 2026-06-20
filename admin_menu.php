<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Menu - Cit-E Cycling</title>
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
                        <a class="nav-link active" href="admin_menu.php">Admin Menu</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="login-container">
            <?php if(isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>
                <h1 class="text-center">Cit-E Cycling Admin Portal</h1>
                
                <!-- BANNER IMAGE - BICYCLE -->
                <div class="text-center mb-4">
                    <img src="bicycle.jpg" alt="Cycling" style="max-height: 120px; width: 100%; object-fit: cover; border-radius: 8px;">
                </div>
                
                <div class="list-group">
                    <a href="index.html" class="list-group-item list-group-item-action">🏠 Return Home</a>
                    <a href="search_form.php" class="list-group-item list-group-item-action">🔍 Search Clubs & Participants</a>
                    <a href="view_participants_edit_delete.php" class="list-group-item list-group-item-action">✏️ Edit & Delete Participants</a>
                    <a href="logout.php" class="list-group-item list-group-item-action text-danger">🚪 Logout</a>
                </div>
            <?php else: ?>
                <div class="alert alert-danger text-center">
                    <h4>Access Denied</h4>
                    <p>Please login as an admin to access this page.</p>
                    <a href="admin_login.php" class="btn btn-primary">Login</a>
                </div>
            <?php endif; ?>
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