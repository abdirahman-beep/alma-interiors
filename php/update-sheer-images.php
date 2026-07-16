<?php
/**
 * Add white grommet sheer curtain to the Sheers gallery
 */
require_once __DIR__ . '/config.php';

$item = [
    'name' => 'White Grommet Sheer Curtains',
    'description' => 'Bright white grommet-top sheer curtains on a black rod with tie-back — soft light, privacy, and a clean modern finish.',
    'category' => 'Sheers',
    'image_path' => 'images/sheer-white-grommet.png',
    'price_min' => 700,
    'price_max' => 1500,
    'is_featured' => 1,
    'sort_order' => 8,
];

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $existsStmt = $pdo->prepare('SELECT id FROM curtain_samples WHERE name = :name LIMIT 1');
    $existsStmt->execute([':name' => $item['name']]);

    if ($existsStmt->fetchColumn()) {
        $stmt = $pdo->prepare(
            'UPDATE curtain_samples
             SET description = :description, category = :category, image_path = :image_path,
                 price_min = :price_min, price_max = :price_max, is_featured = :is_featured,
                 sort_order = :sort_order, is_active = 1
             WHERE name = :name'
        );
        $stmt->execute($item);
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO curtain_samples (name, description, category, image_path, price_min, price_max, is_featured, sort_order, is_active)
             VALUES (:name, :description, :category, :image_path, :price_min, :price_max, :is_featured, :sort_order, 1)'
        );
        $stmt->execute($item);
    }

    $count = (int) $pdo->query(
        "SELECT COUNT(*) FROM curtain_samples WHERE is_active = 1 AND category = 'Sheers'"
    )->fetchColumn();

    echo "Sheers gallery updated. Active Sheers samples: {$count}\n";
} catch (Throwable $e) {
    echo 'Update failed: ' . $e->getMessage() . "\n";
    exit(1);
}
