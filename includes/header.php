<?php
/**
 * Alma Interiors - Reusable Header Component
 */
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/../php/config.php';
}

$pageTitle = $pageTitle ?? SITE_NAME;
$currentPage = $currentPage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Alma Interiors — premium custom curtains, installation, and interior design in Nairobi.">
    <title><?php echo htmlspecialchars($pageTitle); ?> | <?php echo SITE_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body<?php echo $currentPage ? ' class="page-' . htmlspecialchars($currentPage) . '"' : ''; ?>>

<!-- Page Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-content">
        <div class="loader-spinner"></div>
        <p class="loader-text">Alma Interiors</p>
    </div>
</div>

<!-- Site Header -->
<header class="site-header-wrap" id="siteHeader">
    <!-- Sky Blue Top Bar with Logo -->
    <div class="top-bar">
        <a href="index.php" class="top-logo-circle" aria-label="Alma Interiors Home">
            <img src="images/alma-logo.png" alt="Alma Interiors Logo">
        </a>
    </div>

    <!-- White Navigation Bar -->
    <div class="site-nav-bar">
        <div class="container nav-bar-inner">
            <nav class="main-nav" id="mainNav">
                <ul class="nav-list nav-list-left">
                    <li><a href="index.php" class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="gallery.php" class="<?php echo $currentPage === 'gallery' ? 'active' : ''; ?>">Gallery</a></li>
                    <li><a href="services.php" class="<?php echo $currentPage === 'services' ? 'active' : ''; ?>">Services</a></li>
                </ul>
                <div class="nav-logo-spacer" aria-hidden="true"></div>
                <ul class="nav-list nav-list-right">
                    <li><a href="about.php" class="<?php echo $currentPage === 'about' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="contact.php" class="<?php echo $currentPage === 'contact' ? 'active' : ''; ?>">Contacts</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <div class="header-social">
                    <a href="<?php echo INSTAGRAM_URL; ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo FACEBOOK_URL; ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo TIKTOK_URL; ?>" target="_blank" rel="noopener" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    <a href="<?php echo WHATSAPP_URL; ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
                <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </div>
</header>

<main>
