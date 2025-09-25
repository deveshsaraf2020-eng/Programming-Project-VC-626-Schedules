<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$name = $input['name'] ?? null;
$username = $input['username'] ?? null;
$email = $input['email'] ?? null;
$role = $input['role'] ?? null;
$contact = $input['contact'] ?? null;

// Validate required fields
if (!$name || !$username || !$email || !$role || !$contact) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// Validate role
$validRoles = ['site-manager', 'site-worker'];
if (!in_array($role, $validRoles)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid role']);
    exit;
}

try {
    // Include database connection
    include("../../functions/databaseConnection.php");
    
    // Check if username already exists
    $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }
    
    // Check if email already exists
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        exit;
    }
    
    // Generate a temporary password
    $tempPassword = bin2hex(random_bytes(8));
    $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
    
    // Insert new user into database
    $stmt = $conn->prepare('INSERT INTO users (username, name, email, role, password, active, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW())');
    $stmt->bind_param('sssss', $username, $name, $email, $role, $hashedPassword);
    
    if ($stmt->execute()) {
        $userId = $conn->insert_id;
        
        echo json_encode([
            'success' => true,
            'message' => 'User added successfully',
            'user_id' => $userId,
            'temp_password' => $tempPassword,
            'user_data' => [
                'id' => $userId,
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'role' => $role,
                'contact' => $contact,
                'active' => true,
                'created_at' => date('d/m/Y')
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error adding user to database']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error adding user: ' . $e->getMessage()
    ]);
    error_log("Add user API error: " . $e->getMessage());
}
?>