<?php
/**
 * Update Bedroom gallery images and remove old Bedroom entries
 */
require_once __DIR__ . '/config.php';

$bedroomItems = [
    [
        'name' => 'Grey Layered Bedroom',
        'description' => 'Floor-to-ceiling grey drapes with a full-width white sheer — soft light control for a calm bedroom space.',
        'category' => 'Bedroom',
        'image_path' => 'images/bedroom-grey-layered.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 1,
        'sort_order' => 4,
    ],
    [
        'name' => 'Charcoal Blackout Bedroom',
        'description' => 'Solid charcoal grey blackout eyelet curtains — available in multiple colours for a restful, light-controlled bedroom.',
        'category' => 'Bedroom',
        'image_path' => 'images/bedroom-charcoal-blackout.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 1,
        'sort_order' => 5,
    ],
    [
        'name' => 'Taupe Modern Bedroom',
        'description' => 'Taupe pleated curtains with a Roman shade in a serene, neutral-toned modern farmhouse bedroom.',
        'category' => 'Bedroom',
        'image_path' => 'images/bedroom-taupe-modern.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 0,
        'sort_order' => 6,
    ],
    [
        'name' => 'Grey Divider Bedroom',
        'description' => 'Ceiling-track grey ripple curtains as a stylish room divider in a contemporary open-plan bedroom.',
        'category' => 'Bedroom',
        'image_path' => 'images/bedroom-grey-divider.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 0,
        'sort_order' => 7,
    ],
];

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $pdo->exec("UPDATE curtain_samples SET is_active = 0 WHERE category = 'Bedroom'");
    $pdo->exec(
        "UPDATE curtain_samples SET is_active = 0
         WHERE name IN ('Grey Pleated & Gold Damask', 'Gold & Aqua Luxury')"
    );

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

    foreach ($bedroomItems as $item) {
        $updateStmt->execute($item);
        if ($updateStmt->rowCount() === 0) {
            $insertStmt->execute($item);
        }
    }

    $count = (int) $pdo->query(
        "SELECT COUNT(*) FROM curtain_samples WHERE is_active = 1 AND category = 'Bedroom'"
    )->fetchColumn();

    echo "Bedroom gallery updated. Active Bedroom samples: {$count}\n";
} catch (Throwable $e) {
    echo 'Update failed: ' . $e->getMessage() . "\n";
    exit(1);
}
