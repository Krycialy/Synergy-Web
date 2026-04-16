<?php
/**
 * Shared Handler Utilities
 * Reduces code duplication across form handlers
 */

// Set JSON response header
function setJsonHeader() {
    header('Content-Type: application/json');
}

// Enable CORS for local development
function enableCORS() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
}

// Handle preflight requests
function handlePreflight() {
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

// Validate HTTP method
function validateRequestMethod($method = 'POST') {
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }
}

// Get request data from JSON or POST
function getRequestData() {
    $rawInput = file_get_contents('php://input');
    $data = json_decode($rawInput, true);
    
    // If no JSON data, check POST data
    if (!$data) {
        $data = $_POST;
    }
    
    return $data;
}

// Log request (optional)
function logRequest($type, $data = null) {
    $logFile = __DIR__ . '/submission_debug.log';
    $timestamp = date('Y-m-d H:i:s');
    $method = $_SERVER['REQUEST_METHOD'];
    
    file_put_contents($logFile, "\n[$timestamp] $type\n", FILE_APPEND);
    file_put_contents($logFile, "Method: $method\n", FILE_APPEND);
    
    if ($data) {
        file_put_contents($logFile, "Data: " . json_encode($data) . "\n", FILE_APPEND);
    }
}

// Send success response
function sendSuccess($message = 'Success', $data = []) {
    echo json_encode(array_merge(['success' => true, 'message' => $message], $data));
    exit;
}

// Send error response
function sendError($message = 'Error', $errors = [], $statusCode = 400) {
    http_response_code($statusCode);
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => $message, 'errors' => $errors]);
    } else {
        echo json_encode(['success' => false, 'message' => $message]);
    }
    exit;
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Clean input
function cleanInput($data) {
    if (is_array($data)) {
        return array_map('cleanInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>
