<?php
/**
 * Restore premium fabric material images in the gallery database
 */
require_once __DIR__ . '/config.php';

$materialUpdates = [
    5 => [
        'name' => 'Premium Mixed Fabrics',
        'description' => 'Silver floral emboss, cream pleated textures, and deep navy branch-pattern panels with pearl holdbacks.',
        'category' => 'Living Room',
        'image_path' => 'images/curtain-premium-mix.jpg',
        'sort_order' => 5,
    ],
    6 => [
        'name' => 'Navy Geometric Damask',
        'description' => 'Deep navy satin panels with subtle tone-on-tone damask and modern geometric starburst patterns.',
        'category' => 'Office',
        'image_path' => 'images/curtain-navy-geometric.jpg',
        'sort_order' => 6,
    ],
];

$sheerRenames = [
    'Soft Grey Sheer Elegance' => [
        'description' => 'Light grey sheer panels in a bright modern room with soft natural light and clean vertical pleats.',
        'category' => 'Sheers',
        'image_path' => 'images/sheers-2.png',
        'sort_order' => 10,
    ],
    'Modern Layered Living Room' => [
        'description' => 'Layered off-white drapes and translucent sheers styled in a minimalist contemporary living space.',
        'category' => 'Sheers',
        'image_path' => 'images/sheers-1.png',
        'sort_order' => 11,
    ],
    'White Voile with Roses' => [
        'description' => 'Crisp white voile sheers with soft pleats, perfect for bright bedrooms and living areas.',
        'category' => 'Sheers',
        'image_path' => 'images/sheers-3.png',
        'sort_order' => 12,
    ],
    'Airy Living Sheers' => [
        'description' => 'Flowing white sheer curtains in a sun-filled room with a relaxed, luxurious atmosphere.',
        'category' => 'Sheers',
        'image_path' => 'images/sheers-5.png',
        'sort_order' => 13,
    ],
];

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $updateStmt = $pdo->prepare(
        'UPDATE curtain_samples
         SET name = :name, description = :description, category = :category,
             image_path = :image_path, sort_order = :sort_order
         WHERE id = :id'
    );

    foreach ($materialUpdates as $id => $row) {
        $updateStmt->execute([
            ':id' => $id,
            ':name' => $row['name'],
            ':description' => $row['description'],
            ':category' => $row['category'],
            ':image_path' => $row['image_path'],
            ':sort_order' => $row['sort_order'],
        ]);
    }

    $renameStmt = $pdo->prepare(
        'UPDATE curtain_samples
         SET description = :description, category = :category,
             image_path = :image_path, sort_order = :sort_order
         WHERE name = :name'
    );

    foreach ($sheerRenames as $name => $row) {
        $renameStmt->execute([
            ':name' => $name,
            ':description' => $row['description'],
            ':category' => $row['category'],
            ':image_path' => $row['image_path'],
            ':sort_order' => $row['sort_order'],
        ]);
    }

    echo "Curtain material images updated in the gallery.\n";
} catch (Throwable $e) {
    echo 'Update failed: ' . $e->getMessage() . "\n";
    exit(1);
}
