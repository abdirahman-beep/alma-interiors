<?php
/**
 * Update gallery curtain images in the database
 */
require_once __DIR__ . '/config.php';

$updates = [
    5 => [
        'name' => 'Soft Grey Sheer Elegance',
        'description' => 'Light grey sheer panels in a bright modern room with soft natural light and clean vertical pleats.',
        'category' => 'Sheers',
        'image_path' => 'images/sheers-2.png',
    ],
    6 => [
        'name' => 'Modern Layered Living Room',
        'description' => 'Layered off-white drapes and translucent sheers styled in a minimalist contemporary living space.',
        'category' => 'Living Room',
        'image_path' => 'images/sheers-1.png',
    ],
];

$newItems = [
    [
        'name' => 'White Voile with Roses',
        'description' => 'Crisp white voile sheers with soft pleats, perfect for bright bedrooms and living areas.',
        'category' => 'Sheers',
        'image_path' => 'images/sheers-3.png',
        'price_min' => 700,
        'price_max' => 1500,
        'sort_order' => 10,
    ],
    [
        'name' => 'Airy Living Sheers',
        'description' => 'Flowing white sheer curtains in a sun-filled room with a relaxed, luxurious atmosphere.',
        'category' => 'Sheers',
        'image_path' => 'images/sheers-5.png',
        'price_min' => 700,
        'price_max' => 1500,
        'sort_order' => 11,
    ],
    [
        'name' => 'Zebra Blinds Collection',
        'description' => 'Modern zebra day-and-night blinds in black, grey, brown, yellow, white, and beige finishes.',
        'category' => 'Office',
        'image_path' => 'images/blinds-zebra.png',
        'price_min' => 700,
        'price_max' => 1500,
        'sort_order' => 12,
    ],
    [
        'name' => 'Office Roller Blinds',
        'description' => 'Sleek grey roller blinds with smooth light control, ideal for offices and modern homes.',
        'category' => 'Office',
        'image_path' => 'images/blinds-roller.png',
        'price_min' => 700,
        'price_max' => 1500,
        'sort_order' => 13,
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

    $insertStmt = $pdo->prepare(
        'INSERT INTO curtain_samples (name, description, category, image_path, price_min, price_max, is_featured, sort_order)
         SELECT :name, :description, :category, :image_path, :price_min, :price_max, 0, :sort_order
         WHERE NOT EXISTS (SELECT 1 FROM curtain_samples WHERE name = :name)'
    );

    foreach ($newItems as $item) {
        $insertStmt->execute($item);
    }

    $count = (int) $pdo->query('SELECT COUNT(*) FROM curtain_samples WHERE is_active = 1')->fetchColumn();
    echo "Gallery images updated. Active curtain samples: {$count}\n";
} catch (Throwable $e) {
    echo 'Update failed: ' . $e->getMessage() . "\n";
    exit(1);
}
