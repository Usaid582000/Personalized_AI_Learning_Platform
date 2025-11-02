<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$course_id = $_GET['id'] ?? null;

if (!$course_id) {
    echo "Invalid course ID.";
    exit;
}

// Database connection
$host = 'localhost';
$dbname = 'DATABASE_NAME'; // Replace with your database name
$username = 'root'; // Default XAMPP username
$password = '';     // Default XAMPP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Database connection failed.";
    exit;
}

// Fetch course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = :id");
$stmt->execute(['id' => $course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    echo "Course not found.";
    exit;
}

// Parse the roadmap into modules
$roadmap = $course['roadmap'];
$modules = explode("\n\n", $roadmap); // Split by double newlines to separate modules

// Remove '**' marks from modules and descriptions
$modules = array_map(function($module) {
    return str_replace('**', '', $module);
}, $modules);
$course['description'] = str_replace('**', '', $course['description']);
$course['title'] = str_replace('**', '', $course['title']);

// Pass data to the HTML template
$data = [
    'title' => htmlspecialchars($course['title']),
    'description' => nl2br(htmlspecialchars($course['description'])),
    'modules' => array_map('htmlspecialchars', $modules),
    'course_id' => $course_id, // Pass the course ID to the template
];

// Include the HTML template
include '../course_detail.html';
?>
