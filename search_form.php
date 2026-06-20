<?php
session_start();

// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - Cit-E Cycling</title>
    <link rel="icon" type="image/x-icon" href="logo.png">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <img src="logo.png" alt="Cit-E Cycling Logo" class="mr-2"> Cit-E Cycling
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
            <h1 class="text-center">Search</h1>
            
            <!-- Participant Search -->
            <h4 class="mt-4">Search for a Participant</h4>
            <form action="search_result.php" method="POST">
                <div class="form-group">
                    <input type="text" name="firstname" class="form-control" 
                           placeholder="Participant First Name or Surname" required>
                </div>
                <input type="hidden" name="participant" value="1">
                <button type="submit" class="btn btn-primary btn-block">Search Participant</button>
            </form>
            
            <hr>
            
            <!-- Club Search -->
            <h4>Search for a Club</h4>
            <form action="search_result.php" method="POST">
                <div class="form-group">
                    <input type="text" name="club" class="form-control" 
                           placeholder="Club Name" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Search Club</button>
            </form>
            
            <div class="mt-3 text-center">
                <a href="admin_menu.php" class="btn btn-secondary">Back to Admin Menu</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>