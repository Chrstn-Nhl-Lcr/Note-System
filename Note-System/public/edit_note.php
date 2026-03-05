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

// Fetch the note
$stmt = $pdo->prepare("SELECT title, content FROM notes WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$note = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$note) {
    die('Note not found or access denied. <a href="dashboard.php">Back</a>');
}

// Handle form submission
if (isset($_POST['submit'])) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title && $content) {
        try {
            $stmt = $pdo->prepare("UPDATE notes SET title = ?, content = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$title, $content, $id, $user_id]);
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $e) {
            $error = "Failed to update note. Please try again.";
        }
    } else {
        $error = "Please enter both title and content.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Note</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Edit Note</h2>

        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="post">
            Title: <input type="text" name="title" value="<?php echo htmlspecialchars($note['title']); ?>" required><br><br>
            Content: <textarea name="content" rows="5" required><?php echo htmlspecialchars($note['content']); ?></textarea><br><br>
            <button type="submit" name="submit">Update Note</button>
        </form>

        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>