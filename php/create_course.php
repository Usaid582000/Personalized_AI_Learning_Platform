<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to create a course.']);
    exit;
}

// Database connection
$host = 'localhost';
$dbname = 'DATABASENAME_HERE'; // Replace with your database name
$username = 'root'; // Default XAMPP username
$password = '';     // Default XAMPP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database connection failed. Please try again later.']);
    exit;
}

// Get POST data
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

// Validate input
if (empty($title) || empty($description)) {
    echo json_encode(['success' => false, 'message' => 'Title and description are required.']);
    exit;
}

// Generate roadmap using Gemini API
$apiKey = "API_KEY_HERE"; // Replace with your actual API key
$endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=" . $apiKey;

$prompt = "Create a detailed roadmap for the topic '$title'. Include all relevant subtopics and steps. "
        . "The roadmap should satisfy the following description: $description. "
        . "Ensure the roadmap is comprehensive and actionable, suitable for generating a detailed learning path.";

$data = [
    "contents" => [
        [
            "parts" => [
                [
                    "text" => $prompt
                ]
            ]
        ]
    ]
];

$options = [
    "http" => [
        "header" => "Content-Type: application/json",
        "method" => "POST",
        "content" => json_encode($data),
    ],
];

$context = stream_context_create($options);
$response = @file_get_contents($endpoint, false, $context);

if ($response === FALSE) {
    error_log("Error connecting to Gemini API: $endpoint");
    echo json_encode(['success' => false, 'message' => 'Error connecting to Gemini API. Please try again later.']);
    exit;
}

$responseData = json_decode($response, true);

// Log the API response for debugging
error_log("Gemini API Response: " . print_r($responseData, true));

if (json_last_error() !== JSON_ERROR_NONE || !isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
    error_log("Failed to generate roadmap: " . json_last_error_msg());
    echo json_encode(['success' => false, 'message' => 'Failed to generate roadmap. Please try again later.']);
    exit;
}

$roadmap = $responseData['candidates'][0]['content']['parts'][0]['text'];

// Log the generated roadmap
error_log("Generated Roadmap: " . $roadmap);

// Sanitize and truncate roadmap if necessary
$roadmap = htmlspecialchars($roadmap, ENT_QUOTES, 'UTF-8'); // Escape special characters
if (strlen($roadmap) > 65535) {
    error_log("Roadmap content exceeds maximum length. Truncating...");
    $roadmap = substr($roadmap, 0, 65535); // Adjust based on your database schema
}

// Insert course into the database
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("INSERT INTO courses (user_id, title, description, roadmap) VALUES (:user_id, :title, :description, :roadmap)");

try {
    $stmt->execute([
        'user_id' => $user_id,
        'title' => $title,
        'description' => $description,
        'roadmap' => $roadmap
    ]);
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Course created successfully.'
    ]);
} catch (Exception $e) {
    error_log("Database Insertion Error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Database error: Unable to save course.',
        'details' => $e->getMessage() // Include error details for debugging (remove in production)
    ]);
}
?>