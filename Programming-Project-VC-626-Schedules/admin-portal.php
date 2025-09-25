<?php
session_start();

include("functions\databaseConnection.php");

$page = "admin";
include("functions\accountVerification.php");

// Get users from database
$users = [];
try {
    include("functions/databaseConnection.php");
    
    $stmt = $conn->prepare('SELECT id, name, email, role, active, created_at FROM users ORDER BY created_at DESC');
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $users[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'email' => $row['email'],
            'role' => $row['role'],
            'active' => (bool)$row['active'],
            'created_at' => date('d/m/Y', strtotime($row['created_at']))
        ];
    }
} catch (Exception $e) {
    error_log("Database error in admin-portal.php: " . $e->getMessage());
}

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['fullName'] ?? '';
    $username = $_POST['username'] ?? '';
    $role = $_POST['role'] ?? '';
    $email = $_POST['email'] ?? '';
    $contact = $_POST['contact'] ?? '';
    
    if ($fullName && $username && $role && $email && $contact) {
        try {
            // Check if username already exists
            $stmt = $conn->prepare('SELECT id FROM users WHERE username = ?');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $message = 'Username already exists. Please choose a different username.';
            } else {
                // Check if email already exists
                $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $message = 'Email already exists. Please use a different email address.';
                } else {
                    // Generate a temporary password
                    $tempPassword = bin2hex(random_bytes(8));
                    $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
                    
                    // Insert new user into database
                    $stmt = $conn->prepare('INSERT INTO users (username, name, email, role, password, active, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW())');
                    $stmt->bind_param('sssss', $username, $fullName, $email, $role, $hashedPassword);
                    
                    if ($stmt->execute()) {
                        $message = "User added successfully! Temporary password: {$tempPassword}";
                        // Refresh the users list
                        header("Location: admin-portal.php");
                        exit;
                    } else {
                        $message = 'Error adding user to database.';
                    }
                }
            }
        } catch (Exception $e) {
            $message = 'Database error: ' . $e->getMessage();
            error_log("Add user error: " . $e->getMessage());
        }
    } else {
        $message = 'Please fill in all required fields.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal</title>
    <link rel="stylesheet" href="admin-portal.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <header class="header">
            <div class="header-left">
                <div class="title-section">
                    <i class="fas fa-calendar-alt title-icon"></i>
                    <div class="title-text">
                        <h1>Admin portal</h1>
                        <p>Manage user accounts and permissions</p>
                    </div>
                </div>
            </div>
            <div class="header-right">
                <div class="user-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <button class="logout-btn" onclick="logout()">Logout</button>
                </div>
                <button class="add-user-btn" onclick="toggleAddUserForm()">
                    <i class="fas fa-user-plus"></i>
                    Add User
                </button>
            </div>
        </header>

        <!-- Add New User Form Section -->
        <section class="add-user-section" id="addUserSection" style="display: none;">
            <h2>Add New User</h2>
            <?php if ($message): ?>
                <div class="message <?php echo strpos($message, 'successfully') !== false ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            <form class="add-user-form" method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="fullName">Full Name*</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Enter Full name" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username*</label>
                        <input type="text" id="username" name="username" placeholder="Enter username" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="role">Role*</label>
                        <div class="select-wrapper">
                            <select id="role" name="role" required>
                                <option value="">Select a role...</option>
                                <option value="site-manager">Site Manager</option>
                                <option value="site-worker">Site Worker</option>
                            </select>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address*</label>
                        <input type="email" id="email" name="email" placeholder="Enter Email Address" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact">Site Contact*</label>
                        <input type="text" id="contact" name="contact" placeholder="Enter contact information" required>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="send-registration-btn">Send Registration</button>
                    <button type="button" class="cancel-btn" onclick="toggleAddUserForm()">Cancel</button>
                </div>
            </form>
        </section>

        <!-- Users Section -->
        <section class="users-section">
            <h2>Users</h2>
            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" id="searchUsers" placeholder="Search Users...">
            </div>
            
            <div class="users-list">
                <?php foreach ($users as $user): ?>
                <div class="user-card" data-user-id="<?php echo $user['id']; ?>">
                    <div class="user-info">
                        <i class="fas fa-users user-icon"></i>
                        <div class="user-details">
                            <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                            <p class="user-email"><?php echo htmlspecialchars($user['email']); ?></p>
                            <div class="user-tags">
                                <span class="role-tag <?php echo $user['role']; ?>"><?php echo ucfirst(str_replace('-', ' ', $user['role'])); ?></span>
                                <span class="status-tag <?php echo $user['active'] ? 'active' : 'inactive'; ?>"><?php echo $user['active'] ? 'Active' : 'Inactive'; ?></span>
                            </div>
                            <p class="created-date">Created: <?php echo $user['created_at']; ?></p>
                        </div>
                    </div>
                    <div class="user-actions">
                        <button class="<?php echo $user['active'] ? 'deactivate-btn' : 'activate-btn'; ?>" onclick="toggleUserStatus(<?php echo $user['id']; ?>, <?php echo $user['active'] ? 'false' : 'true'; ?>)">
                            <i class="fas fa-<?php echo $user['active'] ? 'eye-slash' : 'eye'; ?>"></i>
                            <?php echo $user['active'] ? 'Deactivate' : 'Activate'; ?>
                        </button>
                        <button class="more-options-btn" onclick="showMoreOptions(<?php echo $user['id']; ?>)">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    
    <script src="admin-portal.js"></script>
</body>
</html>
