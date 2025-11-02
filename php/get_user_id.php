<?php
header('Content-Type: application/json');

// Get the raw POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['email'])) {
    echo json_encode(['user_id' => null, 'message' => 'Invalid request.']);
    exit;
}

$email = $data['email'];

// Database connection
$host = 'localhost';
$dbname = 'DATAbase_name'; // Replace with your database name
$username = ''; // Default XAMPP username
$password = '';     // Default XAMPP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['user_id' => null, 'message' => 'Database connection failed.']);
    exit;
}

// Fetch user ID based on email
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo json_encode(['user_id' => $user['id']]);
} else {
    echo json_encode(['user_id' => null, 'message' => 'User not found.']);
}
?>  