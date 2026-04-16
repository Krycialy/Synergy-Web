<?php
// Debug Admin Account
header('Content-Type: application/json');
include '../config.php';

// Check if this is being run from localhost only
$allowed_ips = ['127.0.0.1', 'localhost', '::1'];
$client_ip = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($client_ip, $allowed_ips)) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

// Get all admin accounts
$result = $conn->query("SELECT id, username, email, password_hash, full_name, is_active FROM admin_accounts");

$accounts = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $accounts[] = [
            'id' => $row['id'],
            'username' => $row['username'],
            'email' => $row['email'],
            'full_name' => $row['full_name'],
            'is_active' => $row['is_active'],
            'password_hash' => substr($row['password_hash'], 0, 20) . '...' // Show only first 20 chars for security
        ];
    }
}

// Test password verification
$test_password = 'cindy1113';
$test_username = 'admin';

// Get the admin account
$sql = "SELECT password_hash FROM admin_accounts WHERE username = ?";
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param('s', $test_username);
    $stmt->execute();
    $test_result = $stmt->get_result();
    
    if ($test_result->num_rows > 0) {
        $admin = $test_result->fetch_assoc();
        $password_matches = password_verify($test_password, $admin['password_hash']);
        
        echo json_encode([
            'success' => true,
            'admin_accounts' => $accounts,
            'password_test' => [
                'username_tested' => $test_username,
                'password_tested' => $test_password,
                'password_matches' => $password_matches,
                'full_hash' => $admin['password_hash']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'admin_accounts' => $accounts,
            'password_test' => 'Admin account not found'
        ]);
    }
    $stmt->close();
} else {
    echo json_encode([
        'success' => true,
        'admin_accounts' => $accounts,
        'password_test' => 'Could not prepare statement'
    ]);
}

$conn->close();
?>
