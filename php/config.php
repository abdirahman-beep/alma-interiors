<?php
/**
 * Alma Interiors - Site Configuration
 */

define('SITE_NAME', 'Alma Interiors');
define('SITE_TAGLINE', 'Curtains & Interior Design');

// Database defaults — override in php/config.local.php on local or live server
$dbHost = '127.0.0.1';
$dbName = 'alma_interiors';
$dbUser = 'root';
$dbPass = '';
$siteUrl = '';

if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

if (!empty($siteUrl)) {
    define('SITE_URL', $siteUrl);
} else {
    define('SITE_URL', 'http://localhost/Alma%20interiors');
}

define('DB_HOST', $dbHost);
define('DB_NAME', $dbName);
define('DB_USER', $dbUser);
define('DB_PASS', $dbPass);
define('DB_CHARSET', 'utf8mb4');

// Contact details
define('PHONE_PRIMARY', '0707401237');
define('PHONE_SECONDARY', '0111494176');
define('WHATSAPP_NUMBER', '254707401237');
define('WHATSAPP_URL', 'https://wa.me/254707401237');
define('EMAIL', 'almainteriorsltd@gmail.com');
define('ADDRESS', 'ALMA Interiors, Nairobi, Kenya');
define('MAP_URL', 'https://maps.app.goo.gl/p7ZZHY2VpQCNTSiK6');
define('MAP_EMBED_URL', 'https://maps.google.com/maps?q=ALMA+INTERIORS,-1.2793565,36.8470123&hl=en&z=17&output=embed');

// Social media
define('INSTAGRAM_URL', 'https://instagram.com/alma.interiors10');
define('TIKTOK_URL', 'https://tiktok.com/@almainteriors1');
define('FACEBOOK_URL', 'https://www.facebook.com/share/1Hd1N1tPhL/?mibextid=wwXIfr');

// Upload settings (for future admin dashboard)
define('UPLOAD_DIR', __DIR__ . '/../uploads/curtains/');
define('UPLOAD_URL', 'uploads/curtains/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// Pricing info
define('CURTAIN_PRICE_MIN', 700);
define('CURTAIN_PRICE_MAX', 1500);
define('RINGTAPE_PRICE_MIN', 400);
define('RINGTAPE_PRICE_MAX', 500);
