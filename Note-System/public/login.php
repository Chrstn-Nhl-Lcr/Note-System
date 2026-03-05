<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php"); // Redirect to dashboard if logged in
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container width1">
        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <p id="error">
                    <?php
                        if ($_GET['error'] == "empty") echo "Please fill in all the fields.";
                        if ($_GET['error'] == "emailnotfound") echo "Email not found.";
                        if ($_GET['error'] == "wrongpassword") echo "Incorrect Password.";
                    ?>
                </p>
            </div>
        <?php endif; ?>
        <h2>Login</h2>

        <form action="../src/login_process.php" method="POST"> <!-- Updated to match your file -->
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br><br>

            <button type="submit">Login</button>
        </form>

        <a href="register.php">Create Account</a>
    </div>
</body>
</html>