<?php
/**
 * Alma Interiors - Inquiries API (Admin-Ready)
 * GET /php/api/inquiries.php — list contact submissions (admin only)
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';

function checkAdminAuth(): bool
{
    $token = $_SERVER['HTTP_X_ADMIN_TOKEN'] ?? '';
    return $token === 'alma_admin_secret_change_me';
}

if (!checkAdminAuth()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$db = getDB();

if (!$db) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database unavailable']);
    exit;
}

try {
    $stmt = $db->query(
        'SELECT id, full_name, phone, email, location, service_needed, visit_time, message, created_at, is_read
         FROM contact_submissions ORDER BY created_at DESC'
    );
    $inquiries = $stmt->fetchAll();

    echo json_encode(['success' => true, 'data' => $inquiries, 'count' => count($inquiries)]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
