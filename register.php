<?php
include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $terms = isset($_POST['terms']) ? 1 : 0;

    // Validate form data
    if (empty($firstname) || empty($surname) || empty($email) || !isset($_POST['terms'])) {
        echo '<div class="alert alert-danger">All fields are required and you must accept the terms.</div>';
        echo '<a href="register_form.html" class="btn btn-primary">Go Back</a>';
        exit;
    }

    try {
        $conn = new PDO("mysql:host=$servername;port=$port;dbname=$database", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Insert data into the interest table
        $stmt = $conn->prepare("INSERT INTO interest (firstname, surname, email, terms) VALUES (:firstname, :surname, :email, :terms)");
        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':surname', $surname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':terms', $terms);
        $stmt->execute();
        
        header('Location: registered.php');
        exit;
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        echo '<a href="register_form.html" class="btn btn-primary">Go Back</a>';
    }
} else {
    header('Location: register_form.html');
    exit;
}
?>