<?php
session_start();

$course_id = $_GET['course_id'] ?? null;
$module_index = $_GET['module_index'] ?? null;

if (!$course_id || !$module_index) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

// Database connection
$host = 'localhost';
$dbname = 'your_database_name'; // Replace with your database name
$username = ''; // Default XAMPP username
$password = '';     // Default XAMPP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}

// Fetch course details
$stmt = $pdo->prepare("SELECT roadmap, ai_content FROM courses WHERE id = :id");
$stmt->execute(['id' => $course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    echo json_encode(['success' => false, 'message' => 'Course not found.']);
    exit;
}

// Parse the roadmap into modules
$roadmap = $course['roadmap'];
$modules = explode("\n\n", $roadmap); // Split by double newlines to separate modules

if (!isset($modules[$module_index])) {
    echo json_encode(['success' => false, 'message' => 'Module not found.']);
    exit;
}

// Extract subtopics from the module
$subtopics = array_filter(explode("\n", $modules[$module_index]), function ($line) {
    return trim($line) !== '' && strpos(trim($line), '-') === 0; // Lines starting with "-"
});

// Check if AI content is cached
$ai_content = json_decode($course['ai_content'], true);
if ($ai_content && isset($ai_content[$module_index])) {
    echo json_encode(['success' => true, 'content' => $ai_content[$module_index]]);
    exit;
}

// Generate AI content using Gemini API
$apiKey = "AIzaSyDyZWhPFBz78rehzmAvU0RJROiUvB_X6nQ"; // Replace with your actual API key
$endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=" . $apiKey;

$prompt = "Explain the following topics in detail:\n";
foreach ($subtopics as $subtopic) {
    $prompt .= "- $subtopic\n";
}
$prompt .= "Provide comprehensive explanations for each topic.";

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
    echo json_encode(['success' => false, 'message' => 'Error generating content for this module.']);
    exit;
}

$responseData = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE || !isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
    echo json_encode(['success' => false, 'message' => 'Error generating content for this module.']);
    exit;
}

$content = $responseData['candidates'][0]['content']['parts'][0]['text'];

// Cache the generated content
$ai_content = json_decode($course['ai_content'], true) ?? [];
$ai_content[$module_index] = $content;

$stmt = $pdo->prepare("UPDATE courses SET ai_content = :ai_content WHERE id = :id");
$stmt->execute([
    'ai_content' => json_encode($ai_content),
    'id' => $course_id
]);

echo json_encode(['success' => true, 'content' => $content]);
?>