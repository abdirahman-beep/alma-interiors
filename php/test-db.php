<?php
/**
 * Quick database connection test
 */
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $curtains = (int) $pdo->query('SELECT COUNT(*) FROM curtain_samples')->fetchColumn();
    $stats = $pdo->query('SELECT * FROM site_stats WHERE id = 1')->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'connected' => true,
        'database' => DB_NAME,
        'curtain_samples' => $curtains,
        'site_stats' => $stats,
    ], JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'connected' => false,
        'error' => $e->getMessage(),
        'hint' => 'Run: php php/setup-database.php YOUR_MYSQL_PASSWORD',
    ], JSON_PRETTY_PRINT);
}
