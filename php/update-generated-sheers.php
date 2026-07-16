<?php
require_once __DIR__ . '/config.php';
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("UPDATE curtain_samples SET image_path = 'images/curtain-generated-sheers.jpg' WHERE name = 'White Voile with Roses'");
    echo "Sheers image updated.\n";
} catch (Throwable $e) {
    echo $e->getMessage() . "\n";
}
