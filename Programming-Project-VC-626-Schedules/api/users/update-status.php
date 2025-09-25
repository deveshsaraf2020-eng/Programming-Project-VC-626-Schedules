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
$userId = $input['user_id'] ?? null;
$newStatus = $input['new_status'] ?? null;

if (!$userId || $newStatus === null) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'User ID and status are required']);
    exit;
}

// Validate status value
$newStatus = (int)$newStatus; // Convert to integer (1 for active, 0 for inactive)
if ($newStatus !== 0 && $newStatus !== 1) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid status value']);
    exit;
}

try {
    // Include database connection
    include("../../functions/databaseConnection.php");
    
    // Check if user exists
    $stmt = $conn->prepare('SELECT id, active FROM users WHERE id = ?');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }
    
    $user = $result->fetch_assoc();
    $currentStatus = $user['active'] ? 'active' : 'inactive';
    
    // Update user status
    $stmt = $conn->prepare('UPDATE users SET active = ? WHERE id = ?');
    $stmt->bind_param('ii', $newStatus, $userId);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'User status updated successfully',
            'user_id' => $userId,
            'old_status' => $currentStatus,
            'new_status' => $newStatus ? 'active' : 'inactive'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error updating user status']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error updating user status: ' . $e->getMessage()
    ]);
    error_log("Update status API error: " . $e->getMessage());
}
?>