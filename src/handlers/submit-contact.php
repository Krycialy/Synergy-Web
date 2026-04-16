<?php
// Handle contact form submissions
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
logRequest('CONTACT FORM SUBMISSION', $data);

// Validate required fields
$errors = [];

if (empty($data['contactName'])) {
    $errors[] = 'Name is required';
}

if (empty($data['contactEmail']) || !filter_var($data['contactEmail'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email is required';
}

if (empty($data['contactSubject'])) {
    $errors[] = 'Subject is required';
}

if (empty($data['contactMessage'])) {
    $errors[] = 'Message is required';
}

// Return validation errors
if (!empty($errors)) {
    sendError('Validation failed', $errors, 400);
}

// Sanitize inputs
$name = cleanInput($data['contactName']);
$email = cleanInput($data['contactEmail']);
$phone = isset($data['contactPhone']) ? cleanInput($data['contactPhone']) : '';
$subject = cleanInput($data['contactSubject']);
$message = cleanInput($data['contactMessage']);

// Insert into database - using contact_messages table
$sql = "INSERT INTO contact_messages (full_name, email, phone, subject, message, status) VALUES (?, ?, ?, ?, ?, 'unread')";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    sendError('Database error: ' . $conn->error, [], 500);
}

$stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);

if ($stmt->execute()) {
    sendSuccess('Your message has been sent successfully! We\'ll get back to you soon.', ['submissionId' => $stmt->insert_id]);
} else {
    sendError('Error submitting message: ' . $stmt->error, [], 500);
}

$stmt->close();
$conn->close();
?>
