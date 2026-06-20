<?php
session_start();
include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    if (empty($username) || empty($password)) {
        header('Location: admin_login.php?error=empty');
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM user WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && $password === $user['password']) {
            $_SESSION['admin'] = true;
            $_SESSION['username'] = $user['username'];
            header('Location: admin_menu.php');
            exit;
        } else {
            header('Location: admin_login.php?error=invalid');
            exit;
        }
    } catch (PDOException $e) {
        die('Database Error: ' . $e->getMessage());
    }
} else {
    header('Location: admin_login.php');
    exit;
}
?>