<?php
session_start();
require __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die('Unauthorized. <a href="../public/login.php">Login</a>');
}

$id = (int)($_POST['id'] ?? 0);
$first = trim($_POST['first_name'] ?? '');
$middle = trim($_POST['middle_name'] ?? '');
$last = trim($_POST['last_name'] ?? '');
$suffix = trim($_POST['suffix'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($id <= 0) {
    die('Invalid ID. <a href="../public/list.php">Back</a>');
}
if ($first === '' || $last === '' || $email === '') {
    die('First name, Last name, and Email are required. <a href="../public/edit.php?id=' . urlencode($id) . '">Back</a>');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email format. <a href="../public/edit.php?id=' . urlencode($id) . '">Back</a>');
}

$middle = ($middle === '') ? null : $middle;
$suffix = ($suffix === '') ? null : $suffix;

try {
    $stmt = $pdo->prepare(
        'UPDATE users SET first_name=?, middle_name=?, last_name=?, suffix=?, email=? WHERE id=?'
    );
    $stmt->execute([$first, $middle, $last, $suffix, $email]);
} catch (PDOException $e) {
    if (stripos($e->getMessage(), 'duplicate') !== false) {
        die('That email already exists. <a href="../public/edit.php?id=' . urlencode($id) . '">Back</a>');
    }
    die('Database error.');
}

header('Location: ../public/dashboard.php');
exit;