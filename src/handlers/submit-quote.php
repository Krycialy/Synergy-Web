<?php
// Handle quote form submissions
include '../config.php';
include 'handler-utils.php';

// Setup headers and CORS
setJsonHeader();
enableCORS();
handlePreflight();

// Validate request method
validateRequestMethod('POST');

// Get request data
$data = getRequestData();
logRequest('QUOTE FORM SUBMISSION', $data);

// Validate required fields
$errors = [];

if (empty($data['fullName'])) {
    $errors[] = 'Full name is required';
}

if (empty($data['email']) || !isValidEmail($data['email'])) {
    $errors[] = 'Valid email is required';
}

if (empty($data['serviceType'])) {
    $errors[] = 'Service type is required';
}

if (empty($data['message'])) {
    $errors[] = 'Project details are required';
}

// Return validation errors
if (!empty($errors)) {
    sendError('Validation failed', $errors, 400);
}

// Sanitize inputs
$fullName = cleanInput($data['fullName']);
$email = cleanInput($data['email']);
$phone = isset($data['phone']) ? cleanInput($data['phone']) : '';
$company = isset($data['company']) ? cleanInput($data['company']) : '';
$serviceType = cleanInput($data['serviceType']);
$message = cleanInput($data['message']);

// Insert into database
$sql = "INSERT INTO quote_requests (full_name, email, phone, company, service_type, message, status) 
        VALUES (?, ?, ?, ?, ?, ?, 'pending')";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    sendError('Database error: ' . $conn->error, [], 500);
}

$stmt->bind_param('ssssss', $fullName, $email, $phone, $company, $serviceType, $message);

if ($stmt->execute()) {
    sendSuccess('Your quote request has been received! We\'ll get back to you soon.', ['submissionId' => $stmt->insert_id]);
} else {
    sendError('Error submitting quote: ' . $stmt->error, [], 500);
}

$stmt->close();
$conn->close();
?>
