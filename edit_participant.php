<?php
session_start();

// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.html');
    exit;
}

include 'dbconnect.php';

// Check if participant ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: view_participants_edit_delete.php');
    exit;
}

$participant_id = $_GET['id'];

try {
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch participant information
    $stmt = $conn->prepare("SELECT * FROM participant WHERE id = ?");
    $stmt->execute([$participant_id]);
    $participant = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$participant) {
        die("<div class='alert alert-danger'>Participant not found.</div>");
    }
} catch (PDOException $e) {
    die("<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Participant - Cit-E Cycling</title>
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
                        <a class="nav-link" href="admin_menu.php">Admin Menu</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="login-container">
            <h1 class="text-center">Edit Participant</h1>
            <p class="text-center text-muted">Edit scores for <?php echo htmlspecialchars($participant['firstname']) . ' ' . htmlspecialchars($participant['surname']); ?></p>
            
            <form action="edit_participant_action.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $participant['id']; ?>">
                
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($participant['firstname']); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label>Surname</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($participant['surname']); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="power_output">Power Output (Watts)</label>
                    <input type="number" step="0.01" class="form-control" id="power_output" 
                           name="power_output" value="<?php echo htmlspecialchars($participant['power_output']); ?>" 
                           min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="distance">Distance (KM)</label>
                    <input type="number" step="0.01" class="form-control" id="distance" 
                           name="distance" value="<?php echo htmlspecialchars($participant['distance']); ?>" 
                           min="0" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Update Participant</button>
            </form>
            
            <div class="text-center mt-3">
                <a href="view_participants_edit_delete.php" class="btn btn-secondary">Cancel</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>