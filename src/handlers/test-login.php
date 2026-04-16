<?php
// Test Admin Login
header('Content-Type: application/json');
include '../config.php';

// Test login with your credentials
$username = 'admin';
$password = 'cindy1113';

// Simulate POST request
$sql = "SELECT id, username, password_hash, full_name, email, is_active FROM admin_accounts WHERE username = ? AND is_active = 1 LIMIT 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    $conn->close();
    exit;
}

$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Account not found in database']);
    $stmt->close();
    $conn->close();
    exit;
}

$admin = $result->fetch_assoc();
$stmt->close();

// Verify password
$password_valid = password_verify($password, $admin['password_hash']);

if (!$password_valid) {
    echo json_encode([
        'success' => false,
        'message' => 'Password verification failed',
        'debug' => [
            'username_found' => true,
            'password_provided' => $password,
            'hash_from_db' => substr($admin['password_hash'], 0, 20) . '...',
            'password_verify_result' => $password_valid
        ]
    ]);
    $conn->close();
    exit;
}

// If we get here, login should succeed
echo json_encode([
    'success' => true,
    'message' => 'Login test SUCCESSFUL!',
    'admin_data' => [
        'id' => (int)$admin['id'],
        'username' => $admin['username'],
        'full_name' => $admin['full_name'],
        'email' => $admin['email'],
        'is_active' => (int)$admin['is_active']
    ]
]);

$conn->close();
?>
