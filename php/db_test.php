<?php
$host = 'localhost';
$dbname = 'DATABSE_NAME';
$username = 'PASSWORD_USER';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    echo "Database connected successfully!";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>