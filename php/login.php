<?php
session_start();

// Debugging: Log received POST data
error_log("POST Data: " . print_r($_POST, true));

// Database connection
$host = 'localhost';
$dbname = 'DATAbase_name'; // Replace with your database name
$username = 'root'; // Default XAMPP username
$password = '';     // Default XAMPP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// Get POST data
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Debugging: Log email and password
error_log("Email: $email, Password: $password");

// Validate input
if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
    exit;
}

// Query the database
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Debugging: Log fetched user data
error_log("Fetched User: " . print_r($user, true));

if ($user) {
    // Debugging: Log password verification result
    error_log("Password Verification Result: " . (password_verify($password, $user['password']) ? 'Success' : 'Failure'));

    if (password_verify($password, $user['password'])) {
        // Login successful
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        echo json_encode(value: ['success' => true, 'message' => 'Login successful.', 'redirect' => 'dashboard.html']);
    } else {
        // Login failed
        echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    }
} else {
    // User not found
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
}
?>