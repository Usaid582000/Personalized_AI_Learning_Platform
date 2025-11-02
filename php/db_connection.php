<?php
// Database credentials
$host = 'localhost'; // Database host (usually 'localhost' for XAMPP)
$dbname = 'DATABASE_NAME'; // Replace with your database name
$username = 'PASSWORD_HERE'; // Default XAMPP username
$password = ''; // Default XAMPP password (leave empty if no password)

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    // Set error mode to exception for better error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Optional: Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Handle connection errors
    die("Database connection failed: " . $e->getMessage());
}
?>