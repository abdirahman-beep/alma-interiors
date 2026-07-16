<?php
/**
 * Update Living Room gallery images and remove old Living Room entries
 */
require_once __DIR__ . '/config.php';

$updates = [
    1 => [
        'name' => 'Gold Damask Living Room',
        'description' => 'Warm beige damask drapes with embroidered sheer panels, gold tie-backs, and a fully styled modern living room.',
        'category' => 'Living Room',
        'image_path' => 'images/living-room-gold-damask.png',
    ],
    2 => [
        'name' => 'Navy Layered Living Room',
        'description' => 'Navy and grey layered curtains with white voile sheers, braided tie-backs, and elegant gold hardware.',
        'category' => 'Living Room',
        'image_path' => 'images/living-room-navy-grey.png',
    ],
];

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $updateStmt = $pdo->prepare(
        'UPDATE curtain_samples
         SET name = :name, description = :description, category = :category, image_path = :image_path
         WHERE id = :id'
    );

    foreach ($updates as $id => $row) {
        $updateStmt->execute([
            ':id' => $id,
            ':name' => $row['name'],
            ':description' => $row['description'],
            ':category' => $row['category'],
            ':image_path' => $row['image_path'],
        ]);
    }

    $pdo->exec(
        "UPDATE curtain_samples SET is_active = 0
         WHERE category = 'Living Room'
         AND name NOT IN ('Gold Damask Living Room', 'Navy Layered Living Room')"
    );

    $pdo->exec(
        "UPDATE curtain_samples SET is_active = 0
         WHERE name IN ('Floral Elegance Collection', 'Marble Wave Collection', 'Premium Mixed Fabrics')"
    );

    $insertStmt = $pdo->prepare(
        'INSERT INTO curtain_samples (name, description, category, image_path, price_min, price_max, is_featured, sort_order)
         SELECT :name, :description, :category, :image_path, :price_min, :price_max, :is_featured, :sort_order
         WHERE NOT EXISTS (SELECT 1 FROM curtain_samples WHERE name = :name)'
    );

    $insertStmt->execute([
        ':name' => 'Navy Blackout Living Room',
        ':description' => 'Solid navy blue blackout eyelet curtains on a sleek silver rod — clean, modern, and perfect for light control.',
        ':category' => 'Living Room',
        ':image_path' => 'images/living-room-navy-blackout.png',
        ':price_min' => 700,
        ':price_max' => 1500,
        ':is_featured' => 0,
        ':sort_order' => 3,
    ]);

    $count = (int) $pdo->query(
        "SELECT COUNT(*) FROM curtain_samples WHERE is_active = 1 AND category = 'Living Room'"
    )->fetchColumn();

    echo "Living Room gallery updated. Active Living Room samples: {$count}\n";
} catch (Throwable $e) {
    echo 'Update failed: ' . $e->getMessage() . "\n";
    exit(1);
}
