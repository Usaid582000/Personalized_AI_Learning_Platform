<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to view courses.']);
    exit;
}

$user_id = $_GET['user_id'] ?? $_SESSION['user_id'];

// Database connection
$host = 'localhost';
$dbname = 'DATAbaseName'; // Replace with your database name
$username = 'PASSWORD'; // Default XAMPP username
$password = '';     // Default XAMPP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

// Fetch courses for the user, including the description
$stmt = $pdo->prepare("SELECT id, title, description FROM courses WHERE user_id = :user_id");
$stmt->execute(['user_id' => $user_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($courses) {
    echo json_encode(['success' => true, 'courses' => $courses]);
} else {
    echo json_encode(['success' => false, 'message' => 'No courses found.']);
}
?>