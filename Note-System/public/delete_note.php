<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require '../config/config.php';
$user_id = $_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die('Invalid note ID. <a href="dashboard.php">Back</a>');
}

// Check if the note belongs to the user
$stmt = $pdo->prepare("SELECT id FROM notes WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$note = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$note) {
    die('Note not found or access denied. <a href="dashboard.php">Back</a>');
}

// Handle deletion
if (isset($_POST['confirm'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        header('Location: dashboard.php');
        exit;
    } catch (PDOException $e) {
        $error = "Failed to delete note. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Note</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Delete Note</h2>

        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <p>Are you sure you want to delete this note? This action cannot be undone.</p>

        <form method="post">
            <button type="submit" name="confirm" class="btn-danger">Yes, Delete</button>
            <a href="dashboard.php" class="btn">Cancel</a>
        </form>
    </div>
</body>
</html>