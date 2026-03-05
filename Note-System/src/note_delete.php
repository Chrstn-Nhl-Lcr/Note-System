<?php
session_start();
require __DIR__ . '/../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die('Unauthorized. <a href="../public/login.php">Login</a>');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    die('Invalid ID. <a href="../public/dashboard.php">Back</a>');
}

// Ensure the note belongs to the logged-in user (add this for security)
$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare('DELETE FROM notes WHERE id=? AND user_id=?');
    $stmt->execute([$id, $user_id]);
    if ($stmt->rowCount() === 0) {
        die('Note not found or unauthorized. <a href="../public/dashboard.php">Back</a>');
    }
} catch (PDOException $e) {
    die('Database error.');
}

header('Location: ../public/dashboard.php');
exit;