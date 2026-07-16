<?php
/**
 * Alma Interiors - Curtains API (Admin-Ready CRUD)
 * GET    /php/api/curtains.php           — list all curtains
 * GET    /php/api/curtains.php?id=1      — get single curtain
 * POST   /php/api/curtains.php           — create curtain (admin)
 * PUT    /php/api/curtains.php           — update curtain (admin)
 * DELETE /php/api/curtains.php?id=1      — delete curtain (admin)
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

// For admin operations, check auth token (placeholder for future dashboard)
function checkAdminAuth(): bool
{
    // TODO: Replace with proper session/token auth when admin dashboard is built
    $token = $_SERVER['HTTP_X_ADMIN_TOKEN'] ?? '';
    return $token === 'alma_admin_secret_change_me';
}

switch ($method) {
    case 'GET':
        handleGet($db);
        break;
    case 'POST':
        if (!checkAdminAuth()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        handleCreate($db);
        break;
    case 'PUT':
        if (!checkAdminAuth()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        handleUpdate($db);
        break;
    case 'DELETE':
        if (!checkAdminAuth()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        handleDelete($db);
        break;
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}

function handleGet(?PDO $db): void
{
    $id = $_GET['id'] ?? null;
    $category = $_GET['category'] ?? null;
    $featured = isset($_GET['featured']) && $_GET['featured'] === '1';

    if (!$db) {
        $curtains = getFallbackCurtains($category, $featured);
        if ($id) {
            $curtains = array_filter($curtains, fn($c) => $c['id'] == $id);
            echo json_encode(['success' => true, 'data' => array_values($curtains)[0] ?? null]);
        } else {
            echo json_encode(['success' => true, 'data' => $curtains]);
        }
        return;
    }

    try {
        if ($id) {
            $stmt = $db->prepare('SELECT * FROM curtain_samples WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $curtain = $stmt->fetch();
            echo json_encode(['success' => true, 'data' => $curtain]);
        } else {
            $curtains = getCurtains($category, $featured);
            echo json_encode(['success' => true, 'data' => $curtains]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}

function handleCreate(PDO $db): void
{
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    $required = ['name', 'description', 'category', 'image_path'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Missing field: $field"]);
            return;
        }
    }

    $stmt = $db->prepare(
        'INSERT INTO curtain_samples (name, description, category, image_path, price_min, price_max, is_featured, sort_order)
         VALUES (:name, :description, :category, :image_path, :price_min, :price_max, :is_featured, :sort_order)'
    );

    $stmt->execute([
        ':name'         => $data['name'],
        ':description'  => $data['description'],
        ':category'     => $data['category'],
        ':image_path'   => $data['image_path'],
        ':price_min'    => $data['price_min'] ?? CURTAIN_PRICE_MIN,
        ':price_max'    => $data['price_max'] ?? CURTAIN_PRICE_MAX,
        ':is_featured'  => $data['is_featured'] ?? 0,
        ':sort_order'   => $data['sort_order'] ?? 0,
    ]);

    echo json_encode(['success' => true, 'id' => $db->lastInsertId(), 'message' => 'Curtain created']);
}

function handleUpdate(PDO $db): void
{
    $data = json_decode(file_get_contents('php://input'), true);
    $id = $data['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }

    $fields = [];
    $params = [':id' => $id];
    $allowed = ['name', 'description', 'category', 'image_path', 'price_min', 'price_max', 'is_featured', 'is_active', 'sort_order'];

    foreach ($allowed as $field) {
        if (isset($data[$field])) {
            $fields[] = "$field = :$field";
            $params[":$field"] = $data[$field];
        }
    }

    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No fields to update']);
        return;
    }

    $sql = 'UPDATE curtain_samples SET ' . implode(', ', $fields) . ' WHERE id = :id';
    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    echo json_encode(['success' => true, 'message' => 'Curtain updated']);
}

function handleDelete(PDO $db): void
{
    $id = $_GET['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }

    // Soft delete — set is_active = 0
    $stmt = $db->prepare('UPDATE curtain_samples SET is_active = 0 WHERE id = :id');
    $stmt->execute([':id' => $id]);

    echo json_encode(['success' => true, 'message' => 'Curtain deleted']);
}
