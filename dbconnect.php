<?php
$servername = "localhost";
$port = 8889;
$username = "root";
$password = "root";
$database = "cycling";

try {
    $pdo = new PDO("mysql:host=$servername;port=$port;dbname=$database;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    error_log($e->getMessage());
    exit('Database connection failed: ' . $e->getMessage());
}
?>