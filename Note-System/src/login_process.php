<?php
session_start();
require __DIR__ . '/../config/config.php';

// Read inputs
$email = trim($_POST['email'] ?? '');
$pass = trim($_POST['password'] ?? '');

if ($email === '' || $pass === '') {
    die('Email and password are required. <a href="../public/login.php">Back</a>');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email. <a href="../public/login.php">Back</a>');
}

try {
    $stmt = $pdo->prepare("SELECT id, first_name, password_hash FROM users WHERE email = ?"); // Ensure 'users', not 'login_users'
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['first_name'];
        $_SESSION['user_email'] = $email;

        // Redirect to dashboard
        header("Location: ../public/dashboard.php");
        exit;
    } else {
        die('Invalid email or password. <a href="../public/login.php">Back</a>');
    }
} catch (PDOException $e) {
    die('Login failed. Please try again. <a href="../public/login.php">Back</a>');
}