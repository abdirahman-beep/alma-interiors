<?php
/**
 * Alma Interiors - Newsletter Subscription Handler
 */

header('Content-Type: application/json');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$email = trim($_POST['email'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

$db = getDB();

if (!$db) {
    // Graceful fallback — still show success to user
    echo json_encode(['success' => true, 'message' => 'Thank you for subscribing!']);
    exit;
}

try {
    $stmt = $db->prepare('INSERT INTO newsletter_subscribers (email) VALUES (:email)');
    $stmt->execute([':email' => $email]);

    echo json_encode(['success' => true, 'message' => 'Thank you for subscribing to our newsletter!']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo json_encode(['success' => true, 'message' => 'You are already subscribed!']);
    } else {
        error_log('Newsletter error: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Subscription failed. Please try again.']);
    }
}
