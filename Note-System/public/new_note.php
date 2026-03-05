<?php
session_start();
if (!isset($_SESSION['user_id'])) { // Fixed session key
    header('Location: login.php');
    exit;
}

// Handle form submission
if (isset($_POST['submit'])) {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? ''); // Added content field

    if ($title && $content) {
        require '../config/config.php'; // Connect to DB
        $user_id = $_SESSION['user_id'];
        try {
            $stmt = $pdo->prepare("INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $title, $content]);
            header('Location: dashboard.php'); // Fixed redirect
            exit;
        } catch (PDOException $e) {
            $error = "Failed to save note. Please try again.";
        }
    } else {
        $error = "Please enter both title and content.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>New Note</title>
    <link rel="stylesheet" href="styles.css"> <!-- Added CSS link -->
</head>
<body>
    <div class="container">
        <h2>New Note</h2>

        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="post">
            Title: <input type="text" name="title" required><br><br>
            Content: <textarea name="content" rows="5" required></textarea><br><br> <!-- Added content -->
            <button type="submit" name="submit">Add Note</button>
        </form>

        <p><a href="dashboard.php">Back to Dashboard</a></p> <!-- Fixed link -->
    </div>
</body>
</html>