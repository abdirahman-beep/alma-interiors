<?php
/**
 * Alma Interiors - Contact Form Handler
 * Receives POST data, validates server-side, saves to MySQL
 */

header('Content-Type: application/json');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// Sanitize and collect input
$fullName      = trim($_POST['full_name'] ?? '');
$phone         = trim($_POST['phone'] ?? '');
$email         = trim($_POST['email'] ?? '');
$location      = trim($_POST['location'] ?? '');
$serviceNeeded = trim($_POST['service_needed'] ?? '');
$visitTime     = trim($_POST['visit_time'] ?? '');
$message       = trim($_POST['message'] ?? '');

$errors = [];

if (empty($fullName) || strlen($fullName) < 2) {
    $errors[] = 'Please enter your full name.';
}
if (empty($phone) || !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
    $errors[] = 'Please enter a valid phone number.';
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (empty($location)) {
    $errors[] = 'Please enter your location.';
}
if (empty($serviceNeeded)) {
    $errors[] = 'Please select a service.';
}
$allowedVisitTimes = [];
for ($hour = 9; $hour <= 19; $hour++) {
    $allowedVisitTimes[] = date('g:i A', strtotime(sprintf('%02d:00', $hour)));
}
if (empty($visitTime) || !in_array($visitTime, $allowedVisitTimes, true)) {
    $errors[] = 'Please select a valid site visit time between 9:00 AM and 7:00 PM.';
}
if (empty($message) || strlen($message) < 10) {
    $errors[] = 'Please enter a message (at least 10 characters).';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$db = getDB();

if (!$db) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database unavailable. Please call us at ' . PHONE_PRIMARY . '.']);
    exit;
}

try {
    $stmt = $db->prepare(
        'INSERT INTO contact_submissions (full_name, phone, email, location, service_needed, visit_time, message)
         VALUES (:full_name, :phone, :email, :location, :service_needed, :visit_time, :message)'
    );

    $stmt->execute([
        ':full_name'       => $fullName,
        ':phone'           => $phone,
        ':email'           => $email,
        ':location'        => $location,
        ':service_needed'  => $serviceNeeded,
        ':visit_time'      => $visitTime,
        ':message'         => $message,
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your message has been sent successfully. We will contact you shortly.',
    ]);
} catch (PDOException $e) {
    error_log('Contact form error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save your message. Please try again or call us.']);
}
