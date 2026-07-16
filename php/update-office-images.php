<?php
/**
 * Update Office gallery images and remove old Office entries
 */
require_once __DIR__ . '/config.php';

$officeItems = [
    [
        'name' => 'Executive Office Vertical Blinds',
        'description' => 'Light grey vertical blinds in a bright executive office — professional light control for desks and meeting spaces.',
        'category' => 'Office',
        'image_path' => 'images/office-grey-vertical-blinds.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 1,
        'sort_order' => 8,
    ],
    [
        'name' => 'Cream Vertical Blinds',
        'description' => 'Cream vertical blinds on French doors — clean, modern window dressing for offices and commercial spaces.',
        'category' => 'Office',
        'image_path' => 'images/office-cream-vertical-blinds.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 0,
        'sort_order' => 9,
    ],
    [
        'name' => 'Home Office Curtains',
        'description' => 'Tan blackout curtains with white sheers in a contemporary home office — privacy and style for productive workspaces.',
        'category' => 'Office',
        'image_path' => 'images/office-tan-curtains.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 0,
        'sort_order' => 10,
    ],
];

$legacyNames = [
    'Navy Geometric Damask',
    'Zebra Blinds Collection',
    'Office Roller Blinds',
];

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $pdo->exec("UPDATE curtain_samples SET is_active = 0 WHERE category = 'Office'");

    $placeholders = implode(',', array_fill(0, count($legacyNames), '?'));
    $deactivateLegacy = $pdo->prepare(
        "UPDATE curtain_samples SET is_active = 0 WHERE name IN ({$placeholders})"
    );
    $deactivateLegacy->execute($legacyNames);

    $updateStmt = $pdo->prepare(
        'UPDATE curtain_samples
         SET description = :description, category = :category, image_path = :image_path,
             price_min = :price_min, price_max = :price_max, is_featured = :is_featured,
             sort_order = :sort_order, is_active = 1
         WHERE name = :name'
    );

    $insertStmt = $pdo->prepare(
        'INSERT INTO curtain_samples (name, description, category, image_path, price_min, price_max, is_featured, sort_order, is_active)
         VALUES (:name, :description, :category, :image_path, :price_min, :price_max, :is_featured, :sort_order, 1)'
    );

    foreach ($officeItems as $item) {
        $updateStmt->execute($item);
        if ($updateStmt->rowCount() === 0) {
            $insertStmt->execute($item);
        }
    }

    $count = (int) $pdo->query(
        "SELECT COUNT(*) FROM curtain_samples WHERE is_active = 1 AND category = 'Office'"
    )->fetchColumn();

    echo "Office gallery updated. Active Office samples: {$count}\n";
} catch (Throwable $e) {
    echo 'Update failed: ' . $e->getMessage() . "\n";
    exit(1);
}
