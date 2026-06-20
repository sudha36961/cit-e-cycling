<?php
session_start();

// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.html');
    exit;
}

include 'dbconnect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Participants - Cit-E Cycling</title>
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
        <div class="text-center mt-3">
            <a href="admin_menu.php" class="btn btn-secondary">← Back to Admin Menu</a>
        </div>
        
        <div class="filter-form">
            <h5>Filter Participants by ID</h5>
            <form method="GET" action="">
                <div class="form-group">
                    <input type="number" class="form-control" name="participantID" 
                           placeholder="Enter Participant ID">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Filter</button>
            </form>
        </div>

        <?php
        try {
            $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Prepare SQL statement based on whether an ID is provided
            if (isset($_GET['participantID']) && !empty($_GET['participantID'])) {
                $participantID = $_GET['participantID'];
                $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
                $stmt->bindParam(':id', $participantID, PDO::PARAM_INT);
            } else {
                $stmt = $conn->prepare("SELECT * FROM participant ORDER BY id");
            }

            $stmt->execute();
            $participants = $stmt->fetchAll();

            if (empty($participants)) {
                echo "<div class='result-box text-center'>";
                echo "<p>No participants found.</p>";
                echo "</div>";
            } else {
                foreach ($participants as $row) {
                    echo "<div class='result-box'>";
                    echo "<h3>Participant ID: {$row['id']}</h3>";
                    echo "<p><strong>Name:</strong> {$row['firstname']} {$row['surname']}</p>";
                    echo "<p><strong>Email:</strong> {$row['email']}</p>";

                    // Fetch and display club name
                    $clubId = $row['club_id'];
                    $stmtClub = $conn->prepare("SELECT name FROM club WHERE id = ?");
                    $stmtClub->execute([$clubId]);
                    $club = $stmtClub->fetch(PDO::FETCH_ASSOC);
                    if ($club) {
                        echo "<p><strong>Club:</strong> {$club['name']}</p>";
                    } else {
                        echo "<p><strong>Club:</strong> Not associated with a club</p>";
                    }

                    echo "<p><strong>Power Output:</strong> {$row['power_output']} Watts</p>";
                    echo "<p><strong>Distance:</strong> {$row['distance']} KM</p>";
                    
                    echo "<div class='mt-3'>";
                    echo "<a href='edit_participant.php?id={$row['id']}' class='btn btn-primary'>✏️ Edit</a> ";
                    echo "<a href='delete.php?id={$row['id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this participant?\")'>🗑️ Delete</a>";
                    echo "</div>";
                    echo "</div>";
                }
            }
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
        ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>