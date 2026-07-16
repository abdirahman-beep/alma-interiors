<?php
/**
 * Point gallery curtain material entries to freshly generated image files
 */
require_once __DIR__ . '/config.php';

$imageMap = [
    'Floral Elegance Collection' => 'images/curtain-floral-collection.jpg',
    'Marble Wave Collection' => 'images/curtain-marble-collection.jpg',
    'Grey Pleated & Gold Damask' => 'images/curtain-grey-damask.jpg',
    'Royal Blue Damask' => 'images/curtain-royal-blue.jpg',
    'Premium Mixed Fabrics' => 'images/curtain-premium-mix.jpg',
    'Navy Geometric Damask' => 'images/curtain-navy-geometric.jpg',
    'Gold & Aqua Luxury' => 'images/curtain-gold-aqua.jpg',
    'Luxury Trio Set' => 'images/curtain-luxury-trio.jpg',
    'White Voile with Roses' => 'images/curtain-generated-sheers.jpg',
];

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $stmt = $pdo->prepare('UPDATE curtain_samples SET image_path = :image_path WHERE name = :name');

    foreach ($imageMap as $name => $imagePath) {
        $stmt->execute([
            ':name' => $name,
            ':image_path' => $imagePath,
        ]);
    }

    echo "Generated curtain images are now active in the gallery.\n";
} catch (Throwable $e) {
    echo 'Update failed: ' . $e->getMessage() . "\n";
    exit(1);
}
