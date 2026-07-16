<?php
/**
 * Apply visit_time column migration to existing database
 */
require_once __DIR__ . '/config.php';

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('ALTER TABLE contact_submissions ADD COLUMN IF NOT EXISTS visit_time VARCHAR(20) DEFAULT NULL AFTER service_needed');
    echo "Migration applied: visit_time column ready.\n";
} catch (Throwable $e) {
    echo 'Migration failed: ' . $e->getMessage() . "\n";
    exit(1);
}
