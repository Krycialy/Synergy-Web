<?php
// Admin Dashboard Data API
header('Content-Type: application/json');
include '../config.php';

// Set error reporting
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Create tables if they don't exist
function ensureDataTables($conn) {
    // Quotes table
    $quotesSQL = "CREATE TABLE IF NOT EXISTS quote_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        company VARCHAR(100),
        service_type VARCHAR(100),
        message LONGTEXT,
        status VARCHAR(50) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX(status),
        INDEX(created_at)
    )";
    
    // Contact messages table
    $contactsSQL = "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        subject VARCHAR(255),
        message LONGTEXT NOT NULL,
        status VARCHAR(50) DEFAULT 'unread',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX(status),
        INDEX(created_at)
    )";
    
    $conn->query($quotesSQL);
    $conn->query($contactsSQL);
    
    // Also check for old table names and migrate if needed
    $result = $conn->query("SHOW TABLES LIKE 'contacts'");
    if ($result && $result->num_rows > 0) {
        // Old table exists, keep it compatible
        return;
    }
}

ensureDataTables($conn);

// Get all quotes with explicit unix timestamp to avoid timezone parsing ambiguity in JS
$quotes_sql = "SELECT *, UNIX_TIMESTAMP(created_at) AS created_at_ts FROM quote_requests ORDER BY created_at DESC LIMIT 100";
$quotes_result = $conn->query($quotes_sql);
$quotes = $quotes_result ? $quotes_result->fetch_all(MYSQLI_ASSOC) : [];

// Get all contacts with explicit unix timestamp to avoid timezone parsing ambiguity in JS
$contacts_sql = "SELECT *, UNIX_TIMESTAMP(created_at) AS created_at_ts FROM contact_messages ORDER BY created_at DESC LIMIT 100";
$contacts_result = $conn->query($contacts_sql);
$contacts = $contacts_result ? $contacts_result->fetch_all(MYSQLI_ASSOC) : [];

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $id = $_POST['id'] ?? '';
    $status = $_POST['status'] ?? '';
    
    if ($type === 'contact' && $id && $status) {
        $sql = "UPDATE contact_messages SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('si', $status, $id);
            $stmt->execute();
            $stmt->close();
        }
        echo json_encode(['success' => true, 'message' => 'Status updated']);
        exit;
    } elseif ($type === 'quote' && $id && $status) {
        $sql = "UPDATE quote_requests SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param('si', $status, $id);
            $stmt->execute();
            $stmt->close();
        }
        echo json_encode(['success' => true, 'message' => 'Status updated']);
        exit;
    }
}

// Calculate statistics
$quote_count = count($quotes);
$contact_count = count($contacts);

// Count pending/unread
$pending_quotes = count(array_filter($quotes, function($q) {
    return $q['status'] === 'pending' || $q['status'] === '';
}));

$unread_contacts = count(array_filter($contacts, function($c) {
    return $c['status'] === 'unread' || $c['status'] === '';
}));

$pending_items = $pending_quotes + $unread_contacts;
$completed_items = ($quote_count - $pending_quotes) + ($contact_count - $unread_contacts);

// Return all data as JSON
echo json_encode([
    'success' => true,
    'contacts' => $contacts,
    'quotes' => $quotes,
    'contactCount' => $contact_count,
    'quoteCount' => $quote_count,
    'pendingItems' => $pending_items,
    'completedItems' => $completed_items
]);

$conn->close();
?>
