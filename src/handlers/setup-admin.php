<?php
// Admin Account Setup Script
header('Content-Type: application/json');
include '../config.php';

// Check if this is being run from localhost only
$allowed_ips = ['127.0.0.1', 'localhost', '::1'];
$client_ip = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($client_ip, $allowed_ips)) {
    echo json_encode(['success' => false, 'message' => 'Access denied: This setup can only be run from localhost']);
    exit;
}

// Create admin_accounts table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS admin_accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100),
    is_active BOOLEAN DEFAULT 1,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX(username),
    INDEX(is_active)
)";

if (!$conn->query($sql)) {
    echo json_encode(['success' => false, 'message' => 'Failed to create admin table: ' . $conn->error]);
    exit;
}

// DELETE ALL EXISTING ADMIN ACCOUNTS
$delete_sql = "DELETE FROM admin_accounts";
if (!$conn->query($delete_sql)) {
    echo json_encode(['success' => false, 'message' => 'Failed to clean admin table: ' . $conn->error]);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Admin accounts table cleaned and verified']);

// Now create the new admin account
$username = 'admin';
$email = 'cindydiancin5@gmail.com';
$password = 'cindy1113';
$full_name = 'Administrator';

// Hash the password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insert the new admin account
$insert_sql = "INSERT INTO admin_accounts (username, email, password_hash, full_name, is_active) VALUES (?, ?, ?, ?, 1)";
$insert_stmt = $conn->prepare($insert_sql);
if (!$insert_stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}

$insert_stmt->bind_param('ssss', $username, $email, $password_hash, $full_name);
if ($insert_stmt->execute()) {
    $insert_stmt->close();
    echo json_encode([
        'success' => true,
        'message' => 'Admin account setup completed successfully!',
        'account_details' => [
            'username' => $username,
            'email' => $email,
            'password' => $password
        ]
    ]);
} else {
    $insert_stmt->close();
    echo json_encode(['success' => false, 'message' => 'Failed to create admin account: ' . $conn->error]);
}

$conn->close();
?>
