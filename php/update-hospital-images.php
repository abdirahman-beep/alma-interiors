<?php
/**
 * Replace Hotel gallery category with Hospital and new hospital curtain images
 */
require_once __DIR__ . '/config.php';

$hospitalItems = [
    [
        'name' => 'Cream Hospital Privacy Curtain',
        'description' => 'Medical-grade cream privacy curtain with mesh top panel for airflow — ideal for hospitals, clinics, and treatment rooms.',
        'category' => 'Hospital',
        'image_path' => 'images/hospital-cream-privacy.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 1,
        'sort_order' => 11,
    ],
    [
        'name' => 'Blue Hospital Ward Curtains',
        'description' => 'Light blue hospital ward curtains with white mesh headers — durable, hygienic privacy for medical facilities.',
        'category' => 'Hospital',
        'image_path' => 'images/hospital-blue-privacy.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 1,
        'sort_order' => 12,
    ],
    [
        'name' => 'Striped Hospital Privacy Curtains',
        'description' => 'Pastel striped hospital curtains with floral pattern and fire-safe mesh top — bright, welcoming ward styling.',
        'category' => 'Hospital',
        'image_path' => 'images/hospital-striped-privacy.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 0,
        'sort_order' => 13,
    ],
    [
        'name' => 'White Hospital Privacy Curtain',
        'description' => 'Classic white hospital privacy curtain with mesh header — clean, professional protection around patient beds.',
        'category' => 'Hospital',
        'image_path' => 'images/hospital-white-privacy.png',
        'price_min' => 700,
        'price_max' => 1500,
        'is_featured' => 0,
        'sort_order' => 14,
    ],
];

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $pdo->exec(
        "ALTER TABLE curtain_samples MODIFY category ENUM(
            'Living Room', 'Bedroom', 'Office', 'Hotel', 'Hospital', 'Accessories', 'Sheers'
        ) NOT NULL DEFAULT 'Living Room'"
    );

    $pdo->exec("DELETE FROM curtain_samples WHERE category = 'Hotel'");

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

    $pdo->exec(
        "DELETE t1 FROM curtain_samples t1
         INNER JOIN curtain_samples t2
         WHERE t1.id > t2.id AND t1.name = t2.name AND t1.category = 'Hospital'"
    );

    $existsStmt = $pdo->prepare('SELECT id FROM curtain_samples WHERE name = :name LIMIT 1');

    foreach ($hospitalItems as $item) {
        $existsStmt->execute([':name' => $item['name']]);
        if ($existsStmt->fetchColumn()) {
            $updateStmt->execute($item);
        } else {
            $insertStmt->execute($item);
        }
    }

    $pdo->exec(
        "ALTER TABLE curtain_samples MODIFY category ENUM(
            'Living Room', 'Bedroom', 'Office', 'Hospital', 'Accessories', 'Sheers'
        ) NOT NULL DEFAULT 'Living Room'"
    );

    $count = (int) $pdo->query(
        "SELECT COUNT(*) FROM curtain_samples WHERE is_active = 1 AND category = 'Hospital'"
    )->fetchColumn();

    echo "Hospital gallery updated. Active Hospital samples: {$count}\n";
} catch (Throwable $e) {
    echo 'Update failed: ' . $e->getMessage() . "\n";
    exit(1);
}
