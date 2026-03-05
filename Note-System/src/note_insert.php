<?php
session_start();
require __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die('Unauthorized. <a href="../public/login.php">Login</a>');
}

// Read inputs
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

if ($title === '' || $content === '') {
    die('Title and content are required. <a href="../public/dashboard.php">Back</a>');
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("
        INSERT INTO notes (user_id, title, content, created_at)
        VALUES (?, ?, ?, NOW())
    ");
    $stmt->execute([$user_id, $title, $content]);

    // Redirect to dashboard or notes list
    header("Location: ../public/dashboard.php");
    exit;
} catch (PDOException $e) {
    die('Failed to create note. <a href="../public/dashboard.php">Back</a>');
}