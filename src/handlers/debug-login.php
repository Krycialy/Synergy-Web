<?php
// Detailed Login Debug
header('Content-Type: application/json');
include '../config.php';

// Check what's in the POST request
$post_data = $_POST;
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$action = $_POST['action'] ?? '';

$response = [
    'received_data' => [
        'action' => $action,
        'username_received' => $username,
        'password_received' => $password,
        'password_length' => strlen($password),
        'username_length' => strlen($username)
    ]
];

// Now check database
$sql = "SELECT COUNT(*) as count FROM admin_accounts";
$result = $conn->query($sql);
$count_result = $result->fetch_assoc();
$response['database_accounts_count'] = $count_result['count'];

// List all accounts
$all_accounts = [];
$list_result = $conn->query("SELECT id, username, email FROM admin_accounts");
if ($list_result) {
    while ($row = $list_result->fetch_assoc()) {
        $all_accounts[] = $row;
    }
}
$response['all_accounts_in_db'] = $all_accounts;

// Try to login
if ($username && $password) {
    $login_sql = "SELECT id, username, password_hash, full_name, email, is_active FROM admin_accounts WHERE username = ? AND is_active = 1 LIMIT 1";
    $stmt = $conn->prepare($login_sql);
    
    if ($stmt) {
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $login_result = $stmt->get_result();
        
        $response['account_found'] = ($login_result->num_rows > 0);
        
        if ($login_result->num_rows > 0) {
            $admin = $login_result->fetch_assoc();
            $password_verify_result = password_verify($password, $admin['password_hash']);
            
            $response['password_verification'] = [
                'result' => $password_verify_result,
                'hash_first_20_chars' => substr($admin['password_hash'], 0, 20),
                'full_hash' => $admin['password_hash']
            ];
            
            if ($password_verify_result) {
                $response['login_status'] = 'SUCCESS';
            } else {
                $response['login_status'] = 'PASSWORD_MISMATCH';
            }
        } else {
            $response['login_status'] = 'ACCOUNT_NOT_FOUND';
        }
        
        $stmt->close();
    } else {
        $response['login_status'] = 'PREPARE_ERROR';
        $response['error'] = $conn->error;
    }
}

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$conn->close();
?>
