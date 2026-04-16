<?php
// Admin Authentication Handler
header('Content-Type: application/json');
include '../config.php';

// Set error reporting
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Get action from request
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Validate login
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!$username || !$password) {
        echo json_encode(['success' => false, 'message' => 'Username and password are required']);
        exit;
    }
    
    // Get admin account
    $sql = "SELECT id, username, password_hash, full_name, email, is_active FROM admin_accounts WHERE username = ? AND is_active = 1 LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
        $stmt->close();
        exit;
    }
    
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    // Verify password
    if (!password_verify($password, $admin['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
        exit;
    }
    
    // Update last login
    $update_sql = "UPDATE admin_accounts SET last_login = NOW() WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    if ($update_stmt) {
        $update_stmt->bind_param('i', $admin['id']);
        $update_stmt->execute();
        $update_stmt->close();
    }
    
    // Return success with session data
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'admin' => [
            'id' => (int)$admin['id'],
            'username' => $admin['username'],
            'full_name' => $admin['full_name'],
            'email' => $admin['email']
        ]
    ]);
    exit;
}

// Forgot password: reset by username + email and return a temporary password.
if ($action === 'forgot-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!$username || !$email) {
        echo json_encode(['success' => false, 'message' => 'Username and email are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }

    $sql = "SELECT id FROM admin_accounts WHERE username = ? AND email = ? AND is_active = 1 LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }

    $stmt->bind_param('ss', $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'No active admin account matched the provided details']);
        exit;
    }

    $admin = $result->fetch_assoc();
    $stmt->close();

    $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%^&*';
    $temp_password = '';
    for ($i = 0; $i < 12; $i++) {
        $temp_password .= $characters[random_int(0, strlen($characters) - 1)];
    }

    $temp_password_hash = password_hash($temp_password, PASSWORD_DEFAULT);
    $update_sql = "UPDATE admin_accounts SET password_hash = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    if (!$update_stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }

    $update_stmt->bind_param('si', $temp_password_hash, $admin['id']);
    if (!$update_stmt->execute()) {
        $update_stmt->close();
        echo json_encode(['success' => false, 'message' => 'Unable to reset password']);
        exit;
    }

    $update_stmt->close();
    echo json_encode([
        'success' => true,
        'message' => 'Password reset successful',
        'temporary_password' => $temp_password
    ]);
    exit;
}

// Get current admin session
if ($action === 'get-session' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $session_json = $_GET['session'] ?? '';
    if (!$session_json) {
        echo json_encode(['success' => false, 'message' => 'No session data']);
        exit;
    }
    
    $session = json_decode($session_json, true);
    if (!$session || !isset($session['admin_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid session']);
        exit;
    }
    
    $admin_id = intval($session['admin_id']);
    
    // Get admin from database
    $sql = "SELECT id, username, full_name, email, is_active FROM admin_accounts WHERE id = ? AND is_active = 1 LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    
    $stmt->bind_param('i', $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Admin not found']);
        $stmt->close();
        exit;
    }
    
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'admin' => $admin
    ]);
    exit;
}

// Logout (just return success - frontend handles session clearing)
if ($action === 'logout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
    exit;
}

// Verify admin session (find admin by username since we'll pass that from client)
function verifyAdminSession($conn, $username) {
    $sql = "SELECT id FROM admin_accounts WHERE username = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        $stmt->close();
        return $admin['id'];
    }
    $stmt->close();
    return null;
}

// Update admin email
if ($action === 'update-email' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = $_POST['admin_id'] ?? '';
    $username = $_POST['username'] ?? '';
    $new_email = $_POST['email'] ?? '';
    
    if (!$new_email) {
        echo json_encode(['success' => false, 'message' => 'Missing email field']);
        exit;
    }
    
    // Try to use admin_id first, fallback to username
    if (!$admin_id && $username) {
        $admin_id = verifyAdminSession($conn, $username);
    }
    
    if (!$admin_id) {
        echo json_encode(['success' => false, 'message' => 'Unable to verify admin session']);
        exit;
    }
    
    // Validate email format
    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }
    
    // Update email
    $sql = "UPDATE admin_accounts SET email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    
    $stmt->bind_param('si', $new_email, $admin_id);
    if ($stmt->execute()) {
        $stmt->close();
        echo json_encode(['success' => true, 'message' => 'Email updated successfully']);
    } else {
        $stmt->close();
        echo json_encode(['success' => false, 'message' => 'Failed to update email']);
    }
    exit;
}

// Update admin password
if ($action === 'update-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = $_POST['admin_id'] ?? '';
    $username = $_POST['username'] ?? '';
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (!$current_password || !$new_password || !$confirm_password) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
    
    // Verify new passwords match
    if ($new_password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'New passwords do not match']);
        exit;
    }
    
    // Check password length
    if (strlen($new_password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
        exit;
    }
    
    // Try to use admin_id first, fallback to username
    if (!$admin_id && $username) {
        $admin_id = verifyAdminSession($conn, $username);
    }
    
    if (!$admin_id) {
        echo json_encode(['success' => false, 'message' => 'Unable to verify admin session']);
        exit;
    }
    
    // Get current password hash
    $sql = "SELECT password_hash FROM admin_accounts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    
    $stmt->bind_param('i', $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Admin not found']);
        $stmt->close();
        exit;
    }
    
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    // Verify current password
    if (!password_verify($current_password, $admin['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
        exit;
    }
    
    // Hash new password and update
    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    $update_sql = "UPDATE admin_accounts SET password_hash = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    if (!$update_stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    
    $update_stmt->bind_param('si', $new_password_hash, $admin_id);
    if ($update_stmt->execute()) {
        $update_stmt->close();
        echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
    } else {
        $update_stmt->close();
        echo json_encode(['success' => false, 'message' => 'Failed to update password']);
    }
    exit;
}

// Update admin username
if ($action === 'update-username' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_id = $_POST['admin_id'] ?? '';
    $username = $_POST['username'] ?? '';
    $new_username = $_POST['new_username'] ?? '';
    $current_password = $_POST['current_password'] ?? '';
    
    if (!$new_username || !$current_password) {
        echo json_encode(['success' => false, 'message' => 'New username and current password are required']);
        exit;
    }
    
    // Validate new username format
    if (strlen($new_username) < 3) {
        echo json_encode(['success' => false, 'message' => 'Username must be at least 3 characters']);
        exit;
    }
    
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $new_username)) {
        echo json_encode(['success' => false, 'message' => 'Username can only contain letters, numbers, underscores, and hyphens']);
        exit;
    }
    
    // Prevent same username
    if ($new_username === $username) {
        echo json_encode(['success' => false, 'message' => 'New username must be different from current username']);
        exit;
    }
    
    // Try to use admin_id first, fallback to username
    if (!$admin_id && $username) {
        $admin_id = verifyAdminSession($conn, $username);
    }
    
    if (!$admin_id) {
        echo json_encode(['success' => false, 'message' => 'Unable to verify admin session']);
        exit;
    }
    
    // Get current password hash to verify
    $sql = "SELECT password_hash FROM admin_accounts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    
    $stmt->bind_param('i', $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Admin not found']);
        $stmt->close();
        exit;
    }
    
    $admin = $result->fetch_assoc();
    $stmt->close();
    
    // Verify current password
    if (!password_verify($current_password, $admin['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
        exit;
    }
    
    // Check if new username already exists
    $check_sql = "SELECT id FROM admin_accounts WHERE username = ? AND id != ?";
    $check_stmt = $conn->prepare($check_sql);
    if (!$check_stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    
    $check_stmt->bind_param('si', $new_username, $admin_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $check_stmt->close();
        echo json_encode(['success' => false, 'message' => 'Username already taken']);
        exit;
    }
    $check_stmt->close();
    
    // Update username
    $update_sql = "UPDATE admin_accounts SET username = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    if (!$update_stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    
    $update_stmt->bind_param('si', $new_username, $admin_id);
    if ($update_stmt->execute()) {
        $update_stmt->close();
        echo json_encode(['success' => true, 'message' => 'Username updated successfully']);
    } else {
        $update_stmt->close();
        echo json_encode(['success' => false, 'message' => 'Failed to update username']);
    }
    exit;
}

// Default response
echo json_encode(['success' => false, 'message' => 'Invalid action']);
$conn->close();
?>
