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
    <title>Search Results - Cit-E Cycling</title>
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
        
        <?php
        try {
            $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Check if searching for participant
            if (isset($_POST['participant']) && $_POST['participant'] == "1") {
                $searchQuery = trim($_POST['firstname']);
                $stmt = $conn->prepare("SELECT * FROM participant WHERE firstname LIKE ? OR surname LIKE ?");
                $stmt->execute(["%$searchQuery%", "%$searchQuery%"]);
                $participants = $stmt->fetchAll();

                echo "<h2 class='text-center text-white mt-4'>Search Results for Participant: $searchQuery</h2>";
                
                if (count($participants) > 0) {
                    foreach ($participants as $participant) {
                        echo "<div class='result-box'>";
                        echo "<h3>{$participant['firstname']} {$participant['surname']}</h3>";
                        echo "<p><strong>ID:</strong> {$participant['id']}</p>";
                        echo "<p><strong>Email:</strong> {$participant['email']}</p>";
                        
                        // Fetch club name
                        $clubId = $participant['club_id'];
                        $stmtClub = $conn->prepare("SELECT name FROM club WHERE id = ?");
                        $stmtClub->execute([$clubId]);
                        $club = $stmtClub->fetch();
                        if ($club) {
                            echo "<p><strong>Club:</strong> {$club['name']}</p>";
                        } else {
                            echo "<p><strong>Club:</strong> Not associated with a club</p>";
                        }
                        
                        echo "<p><strong>Distance Travelled:</strong> " . number_format($participant['distance'], 2) . " KM</p>";
                        echo "<p><strong>Power Output:</strong> " . number_format($participant['power_output'], 2) . " Watts</p>";
                        echo "</div>";
                    }
                } else {
                    echo "<div class='result-box'><p class='text-center'>No participants found with that name.</p></div>";
                }
            }
            
            // Check if searching for club
            if (isset($_POST['club'])) {
                $searchQuery = trim($_POST['club']);
                $stmt = $conn->prepare("SELECT * FROM club WHERE name LIKE ?");
                $stmt->execute(["%$searchQuery%"]);
                $clubs = $stmt->fetchAll();

                echo "<h2 class='text-center text-white mt-4'>Search Results for Club: $searchQuery</h2>";
                
                if (count($clubs) > 0) {
                    foreach ($clubs as $club) {
                        $clubId = $club['id'];
                        $stmt = $conn->prepare("SELECT * FROM participant WHERE club_id = ?");
                        $stmt->execute([$clubId]);
                        $participants = $stmt->fetchAll();

                        $totalDistance = 0;
                        $totalPowerOutput = 0;
                        $participantCount = count($participants);

                        foreach ($participants as $participant) {
                            $totalDistance += $participant['distance'];
                            $totalPowerOutput += $participant['power_output'];
                        }

                        $averageDistance = $participantCount > 0 ? $totalDistance / $participantCount : 0;
                        $averagePowerOutput = $participantCount > 0 ? $totalPowerOutput / $participantCount : 0;

                        echo "<div class='result-box'>";
                        echo "<h3>{$club['name']}</h3>";
                        echo "<p><strong>Location:</strong> {$club['location']}</p>";
                        echo "<p><strong>Total Distance:</strong> " . number_format($totalDistance, 2) . " KM</p>";
                        echo "<p><strong>Total Power Output:</strong> " . number_format($totalPowerOutput, 2) . " Watts</p>";
                        echo "<p><strong>Average Distance:</strong> " . number_format($averageDistance, 2) . " KM</p>";
                        echo "<p><strong>Average Power Output:</strong> " . number_format($averagePowerOutput, 2) . " Watts</p>";
                        echo "<p><strong>Number of Participants:</strong> $participantCount</p>";
                        echo "</div>";

                        // Display participants in this club
                        if ($participantCount > 0) {
                            echo "<div class='result-box'>";
                            echo "<h4>Participants in this Club:</h4>";
                            foreach ($participants as $participant) {
                                echo "<div class='p-2 border-bottom'>";
                                echo "<strong>{$participant['firstname']} {$participant['surname']}</strong><br>";
                                echo "ID: {$participant['id']} | Email: {$participant['email']}<br>";
                                echo "Distance: " . number_format($participant['distance'], 2) . " KM | Power: " . number_format($participant['power_output'], 2) . " Watts";
                                echo "</div>";
                            }
                            echo "</div>";
                        }
                    }
                } else {
                    echo "<div class='result-box'><p class='text-center'>No clubs found with that name.</p></div>";
                }
            }
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
        ?>
        
        <div class="text-center mt-3">
            <a href="search_form.php" class="btn btn-primary">New Search</a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>