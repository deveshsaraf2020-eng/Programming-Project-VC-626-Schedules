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

// Validate required fields
$userId = $input['user_id'] ?? null;
$name = $input['name'] ?? null;
$email = $input['email'] ?? null;
$role = $input['role'] ?? null;
$contact = $input['contact'] ?? null;

if (!$userId || !$name || !$email || !$role || !$contact) {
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
    
    // Check if user exists
    $stmt = $conn->prepare('SELECT id, email FROM users WHERE id = ?');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }
    
    $user = $result->fetch_assoc();
    $currentEmail = $user['email'];
    
    // Check if email is being changed and if new email already exists
    if ($email !== $currentEmail) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->bind_param('si', $email, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
            exit;
        }
    }
    
    // Update user information
    $stmt = $conn->prepare('UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?');
    $stmt->bind_param('sssi', $name, $email, $role, $userId);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'User updated successfully',
            'user_id' => $userId,
            'user_data' => [
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'contact' => $contact
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error updating user']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error updating user: ' . $e->getMessage()
    ]);
    error_log("Edit user API error: " . $e->getMessage());
}
?>
