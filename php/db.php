<?php
/**
 * Alma Interiors - Database Connection & Helpers
 */

require_once __DIR__ . '/config.php';

/**
 * Get PDO database connection (singleton)
 */
function getDB(): ?PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        return null;
    }
}

/**
 * Fetch all active curtain samples from database
 */
function getCurtains(?string $category = null, bool $featuredOnly = false): array
{
    $db = getDB();
    if (!$db) {
        return getFallbackCurtains($category, $featuredOnly);
    }

    try {
        $sql = 'SELECT * FROM curtain_samples WHERE is_active = 1';
        $params = [];

        if ($category && $category !== 'all') {
            $sql .= ' AND category = :category';
            $params[':category'] = $category;
        }

        if ($featuredOnly) {
            $sql .= ' AND is_featured = 1';
        }

        $sql .= ' ORDER BY sort_order ASC, id ASC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();

        return $results ?: getFallbackCurtains($category, $featuredOnly);
    } catch (PDOException $e) {
        error_log('Failed to fetch curtains: ' . $e->getMessage());
        return getFallbackCurtains($category, $featuredOnly);
    }
}

/**
 * Fallback curtain data when database is unavailable
 */
function getFallbackCurtains(?string $category = null, bool $featuredOnly = false): array
{
    $curtains = [
        [
            'id' => 1, 'name' => 'Gold Damask Living Room',
            'description' => 'Warm beige damask drapes with embroidered sheer panels, gold tie-backs, and a fully styled modern living room.',
            'category' => 'Living Room', 'image_path' => 'images/living-room-gold-damask.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 1, 'sort_order' => 1
        ],
        [
            'id' => 2, 'name' => 'Navy Layered Living Room',
            'description' => 'Navy and grey layered curtains with white voile sheers, braided tie-backs, and elegant gold hardware.',
            'category' => 'Living Room', 'image_path' => 'images/living-room-navy-grey.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 1, 'sort_order' => 2
        ],
        [
            'id' => 16, 'name' => 'Navy Blackout Living Room',
            'description' => 'Solid navy blue blackout eyelet curtains on a sleek silver rod — clean, modern, and perfect for light control.',
            'category' => 'Living Room', 'image_path' => 'images/living-room-navy-blackout.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 3
        ],
        [
            'id' => 17, 'name' => 'Grey Layered Bedroom',
            'description' => 'Floor-to-ceiling grey drapes with a full-width white sheer — soft light control for a calm bedroom space.',
            'category' => 'Bedroom', 'image_path' => 'images/bedroom-grey-layered.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 1, 'sort_order' => 4
        ],
        [
            'id' => 18, 'name' => 'Charcoal Blackout Bedroom',
            'description' => 'Solid charcoal grey blackout eyelet curtains — available in multiple colours for a restful, light-controlled bedroom.',
            'category' => 'Bedroom', 'image_path' => 'images/bedroom-charcoal-blackout.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 1, 'sort_order' => 5
        ],
        [
            'id' => 19, 'name' => 'Taupe Modern Bedroom',
            'description' => 'Taupe pleated curtains with a Roman shade in a serene, neutral-toned modern farmhouse bedroom.',
            'category' => 'Bedroom', 'image_path' => 'images/bedroom-taupe-modern.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 6
        ],
        [
            'id' => 20, 'name' => 'Grey Divider Bedroom',
            'description' => 'Ceiling-track grey ripple curtains as a stylish room divider in a contemporary open-plan bedroom.',
            'category' => 'Bedroom', 'image_path' => 'images/bedroom-grey-divider.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 7
        ],
        [
            'id' => 24, 'name' => 'Cream Hospital Privacy Curtain',
            'description' => 'Medical-grade cream privacy curtain with mesh top panel for airflow — ideal for hospitals, clinics, and treatment rooms.',
            'category' => 'Hospital', 'image_path' => 'images/hospital-cream-privacy.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 1, 'sort_order' => 11
        ],
        [
            'id' => 25, 'name' => 'Blue Hospital Ward Curtains',
            'description' => 'Light blue hospital ward curtains with white mesh headers — durable, hygienic privacy for medical facilities.',
            'category' => 'Hospital', 'image_path' => 'images/hospital-blue-privacy.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 1, 'sort_order' => 12
        ],
        [
            'id' => 26, 'name' => 'Striped Hospital Privacy Curtains',
            'description' => 'Pastel striped hospital curtains with floral pattern and fire-safe mesh top — bright, welcoming ward styling.',
            'category' => 'Hospital', 'image_path' => 'images/hospital-striped-privacy.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 13
        ],
        [
            'id' => 27, 'name' => 'White Hospital Privacy Curtain',
            'description' => 'Classic white hospital privacy curtain with mesh header — clean, professional protection around patient beds.',
            'category' => 'Hospital', 'image_path' => 'images/hospital-white-privacy.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 14
        ],
        [
            'id' => 21, 'name' => 'Executive Office Vertical Blinds',
            'description' => 'Light grey vertical blinds in a bright executive office — professional light control for desks and meeting spaces.',
            'category' => 'Office', 'image_path' => 'images/office-grey-vertical-blinds.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 1, 'sort_order' => 8
        ],
        [
            'id' => 22, 'name' => 'Cream Vertical Blinds',
            'description' => 'Cream vertical blinds on French doors — clean, modern window dressing for offices and commercial spaces.',
            'category' => 'Office', 'image_path' => 'images/office-cream-vertical-blinds.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 9
        ],
        [
            'id' => 23, 'name' => 'Home Office Curtains',
            'description' => 'Tan blackout curtains with white sheers in a contemporary home office — privacy and style for productive workspaces.',
            'category' => 'Office', 'image_path' => 'images/office-tan-curtains.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 10
        ],
        [
            'id' => 9, 'name' => 'Decorative Eyelet Ringtapes',
            'description' => 'Premium eyelet rings in chrome, black, gold, and bronze finishes. Standard from KSh 400, premium from KSh 500.',
            'category' => 'Accessories', 'image_path' => 'images/ringtapes.jpg',
            'price_min' => 400, 'price_max' => 500, 'is_featured' => 0, 'sort_order' => 9
        ],
        [
            'id' => 28, 'name' => 'White Grommet Sheer Curtains',
            'description' => 'Bright white grommet-top sheer curtains on a black rod with tie-back — soft light, privacy, and a clean modern finish.',
            'category' => 'Sheers', 'image_path' => 'images/sheer-white-grommet.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 1, 'sort_order' => 8
        ],
        [
            'id' => 10, 'name' => 'Soft Grey Sheer Elegance',
            'description' => 'Light grey sheer panels in a bright modern room with soft natural light and clean vertical pleats.',
            'category' => 'Sheers', 'image_path' => 'images/sheers-2.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 10
        ],
        [
            'id' => 11, 'name' => 'Modern Layered Living Room',
            'description' => 'Layered off-white drapes and translucent sheers styled in a minimalist contemporary living space.',
            'category' => 'Sheers', 'image_path' => 'images/sheers-1.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 11
        ],
        [
            'id' => 12, 'name' => 'White Voile with Roses',
            'description' => 'Crisp white voile sheers with soft pleats, perfect for bright bedrooms and living areas.',
            'category' => 'Sheers', 'image_path' => 'images/sheers-3.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 12
        ],
        [
            'id' => 13, 'name' => 'Airy Living Sheers',
            'description' => 'Flowing white sheer curtains in a sun-filled room with a relaxed, luxurious atmosphere.',
            'category' => 'Sheers', 'image_path' => 'images/sheers-5.png',
            'price_min' => 700, 'price_max' => 1500, 'is_featured' => 0, 'sort_order' => 13
        ],
    ];

    if ($featuredOnly) {
        $curtains = array_filter($curtains, fn($c) => $c['is_featured']);
    }

    if ($category && $category !== 'all') {
        $curtains = array_filter($curtains, fn($c) => $c['category'] === $category);
    }

    return array_values($curtains);
}

/**
 * Get unique curtain categories
 */
function getCategories(): array
{
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->query(
                'SELECT DISTINCT category FROM curtain_samples WHERE is_active = 1 ORDER BY category ASC'
            );
            $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
            if (!empty($categories)) {
                return $categories;
            }
        } catch (PDOException $e) {
            error_log('Failed to fetch categories: ' . $e->getMessage());
        }
    }

    return ['Living Room', 'Bedroom', 'Office', 'Hospital', 'Accessories', 'Sheers'];
}

/**
 * Fetch site statistics for the About page
 */
function getSiteStats(): array
{
    $defaults = [
        'projects_completed'   => 300,
        'fabric_styles'        => 100,
        'hotel_office_clients' => 30,
        'years_excellence'     => 4,
    ];

    $db = getDB();
    if (!$db) {
        return $defaults;
    }

    try {
        $stmt = $db->query('SELECT * FROM site_stats WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch();

        if (!$row) {
            return $defaults;
        }

        return [
            'projects_completed'   => (int) $row['projects_completed'],
            'fabric_styles'      => (int) $row['fabric_styles'],
            'hotel_office_clients' => (int) $row['hotel_office_clients'],
            'years_excellence'   => (int) $row['years_excellence'],
        ];
    } catch (PDOException $e) {
        error_log('Failed to fetch site stats: ' . $e->getMessage());
        return $defaults;
    }
}

/**
 * Format price range for display
 */
function formatPriceRange($min, $max): string
{
    $min = number_format((float)$min, 0);
    $max = number_format((float)$max, 0);
    if ($min === $max) {
        return 'KSh ' . $min;
    }
    return 'KSh ' . $min . ' – ' . $max;
}
