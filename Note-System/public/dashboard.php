<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container width">
        <div class="space">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
            <p style="color: green;" >You are now logged in.</p>
    
            <a href="new_note.php" class="btn">New Note <br></a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>

        <h3>Your Notes</h3>

        <div class="table-container">
            <table>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
                <?php
                require '../config/config.php';
                $user_id = $_SESSION['user_id'];
                $stmt = $pdo->prepare("SELECT id, title, DATE(created_at) as date FROM notes WHERE user_id = ? ORDER BY created_at DESC");
                $stmt->execute([$user_id]);
                $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($notes)) {
                    echo "<tr><td colspan='3'>No notes found. <a href='new_note.php'>Create one</a></td></tr>";
                } else {
                    foreach ($notes as $note) {
                        echo "<tr>
                                <td>" . htmlspecialchars($note['title']) . "</td>
                                <td>" . htmlspecialchars($note['date']) . "</td>
                                <td>
                                    <a href='edit_note.php?id=" . $note['id'] . "' class='btn-small edit'>Edit</a>
                                    <a href='delete_note.php?id=" . $note['id'] . "' class='btn-small delete'>Delete</a>
                                </td>
                              </tr>";
                    }
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>