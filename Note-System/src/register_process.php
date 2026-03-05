<?php
session_start();
require __DIR__ . '/../config/config.php';

// Read inputs
$first = trim($_POST['first_name'] ?? '');
$middle = trim($_POST['middle_name'] ?? '');
$last = trim($_POST['last_name'] ?? '');
$suffix = trim($_POST['suffix'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = trim($_POST['password'] ?? '');
$confirm = trim($_POST['confirm_password'] ?? '');

if ($first === '' || $last === '' || $email === '' || $pass === '') {
    die('All required fields must be filled. <a href="../public/register.php">Back</a>');
}

if ($pass !== $confirm) {
    die('Passwords do not match. <a href="../public/register.php">Back</a>');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email. <a href="../public/register.php">Back</a>');
}

// Password hashing
$hash = password_hash($pass, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("
        INSERT INTO users (first_name, middle_name, last_name, suffix, email, password_hash)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$first, $middle, $last, $suffix, $email, $hash]);

    $_SESSION['user_id'] = $pdo->lastInsertId(); // ID of newly created user
    $_SESSION['user_name'] = $first;             // First name for greeting
    $_SESSION['user_email'] = $email;            // Email (optional)

    // Redirect to dashboard
    header("Location: ../public/dashboard.php");
    exit;
} catch (PDOException $e) {
    if (stripos($e->getMessage(), 'duplicate') !== false) {
        die('Email already exists. <a href="../public/register.php">Back</a>');
    }
    die('Registration failed. Please try again. <a href="../public/register.php">Back</a>');
}