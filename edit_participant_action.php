<?php
session_start();

// Check if the user is not logged in, redirect to login page
if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.html');
    exit;
}

include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $power_output = $_POST['power_output'];
    $distance = $_POST['distance'];

    // Validate input
    if (!is_numeric($power_output) || $power_output < 0) {
        die("<div class='alert alert-danger'>Power output must be a positive number.</div>");
    }
    if (!is_numeric($distance) || $distance < 0) {
        die("<div class='alert alert-danger'>Distance must be a positive number.</div>");
    }

    try {
        $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare("UPDATE participant SET power_output = :power_output, distance = :distance WHERE id = :id");
        $stmt->bindParam(':power_output', $power_output);
        $stmt->bindParam(':distance', $distance);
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
                        <h4>✅ Participant Updated Successfully!</h4>
                        <p>The participant's scores have been updated.</p>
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