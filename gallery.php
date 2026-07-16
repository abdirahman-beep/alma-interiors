<?php
$pageTitle = 'Curtain Gallery';
$currentPage = 'gallery';
require_once 'php/db.php';

$curtains = getCurtains();
$categories = getCategories();

include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Curtain Gallery</h1>
        <p>Browse our premium collection of curtain styles. Filter by room type to find the perfect match for your space.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Category Filter -->
        <div class="gallery-filter fade-in">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $cat): ?>
            <button class="filter-btn" data-filter="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></button>
            <?php endforeach; ?>
        </div>

        <!-- Gallery Grid -->
        <div class="gallery-grid" id="galleryGrid">
            <?php foreach ($curtains as $curtain): ?>
            <article class="gallery-card fade-in" data-category="<?php echo htmlspecialchars($curtain['category']); ?>">
                <div class="gallery-card-image"
                     data-lightbox
                     data-src="<?php echo htmlspecialchars($curtain['image_path']); ?>"
                     data-title="<?php echo htmlspecialchars($curtain['name']); ?>"
                     data-desc="<?php echo htmlspecialchars($curtain['category'] . ' — ' . formatPriceRange($curtain['price_min'], $curtain['price_max'])); ?>">
                    <img src="<?php echo htmlspecialchars($curtain['image_path']); ?>"
                         alt="<?php echo htmlspecialchars($curtain['name']); ?>" loading="lazy">
                    <div class="card-zoom"><i class="fas fa-search-plus"></i></div>
                </div>
                <div class="gallery-card-body">
                    <h3><?php echo htmlspecialchars($curtain['name']); ?></h3>
                    <p><?php echo htmlspecialchars($curtain['description']); ?></p>
                    <div class="card-meta">
                        <span class="card-category"><?php echo htmlspecialchars($curtain['category']); ?></span>
                        <span class="card-price"><?php echo formatPriceRange($curtain['price_min'], $curtain['price_max']); ?></span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <?php if (empty($curtains)): ?>
        <div class="admin-notice fade-in">
            <i class="fas fa-images"></i>
            <h3>No curtains to display yet</h3>
            <p>Curtain samples will appear here once added through the admin dashboard.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="section section-alt">
    <div class="container" style="text-align:center;">
        <h2>Found Something You Love?</h2>
        <p style="color:var(--text-light);margin:16px 0 32px;max-width:500px;margin-left:auto;margin-right:auto;">Contact us for a free consultation and quote. We'll help you choose the perfect curtains for your space.</p>
        <a href="contact.php" class="btn btn-primary">Get a Quote</a>
        <a href="<?php echo WHATSAPP_URL; ?>" class="btn btn-secondary" target="_blank" rel="noopener" style="margin-left:12px;"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
