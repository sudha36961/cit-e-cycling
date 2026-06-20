<?php
session_start();

// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.html');
    exit;
}

include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Check if participant exists
        $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $participant = $stmt->fetch();

        if (!$participant) {
            echo "<!DOCTYPE html>
            <html>
            <head>
                <link rel='stylesheet' href='styles.css'>
                <link rel='stylesheet' href='https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css'>
            </head>
            <body>
                <div class='container'>
                    <div class='login-container text-center'>
                        <div class='alert alert-danger'>
                            <h4>❌ Error</h4>
                            <p>No participant found with ID $id.</p>
                            <a href='view_participants_edit_delete.php' class='btn btn-primary'>Back to Participants</a>
                        </div>
                    </div>
                </div>
            </body>
            </html>";
            exit;
        }

        // Delete participant
        $stmt = $conn->prepare("DELETE FROM participant WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        echo "<!DOCTYPE html>
        <html>
        <head>
            <link rel='stylesheet' href='styles.css'>
            <link rel='stylesheet' href='https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css'>
        </head>
        <body>
            <div class='container'>
                <div class='login-container text-center'>
                    <div class='alert alert-success'>
                        <h4>🗑️ Participant Deleted</h4>
                        <p>The participant with ID $id has been deleted successfully.</p>
                        <a href='view_participants_edit_delete.php' class='btn btn-primary'>Back to Participants</a>
                    </div>
                </div>
            </div>
        </body>
        </html>";
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
} else {
    header('Location: view_participants_edit_delete.php');
    exit;
}
?>