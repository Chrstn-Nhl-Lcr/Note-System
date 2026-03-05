<?php
$host = 'localhost';
$dbname = 'notes_db';
$username = 'root'; // Default XAMPP
$password = '';     // Default XAMPP (empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Notify in browser
    http_response_code(500);
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Database Error</title>
        <link rel="stylesheet" href="../public/style.css">
    </head>
    <body>
        <div class="container">
            <h2>Database Connection Failed</h2>
            <p>Is MySQL running? Please start XAMPP and ensure the database exists.</p>
            <p>Error: ' . htmlspecialchars($e->getMessage()) . '</p>
            <a href="../public/login.php">Try Again</a>
        </div>
    </body>
    </html>';
    exit;
}