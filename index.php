<?php
$pageTitle = 'Home';
$currentPage = 'home';
require_once 'php/db.php';

$productCategories = [
    [
        ['title' => 'Curtains', 'image' => 'images/living-room-navy-grey.png', 'desc' => 'Explore our wide range of premium curtains — from elegant damask and florals to modern marbles and solids. Custom-made from KSh ' . number_format(CURTAIN_PRICE_MIN) . ' to KSh ' . number_format(CURTAIN_PRICE_MAX) . '.', 'link' => 'gallery.php'],
        ['title' => 'Blinds', 'image' => 'images/blinds-zebra.png', 'desc' => 'Stylish window blinds for homes, offices, and hotels. Perfect for light control, privacy, and a clean modern look in any room.', 'link' => 'gallery.php'],
        ['title' => 'Sheers', 'image' => 'images/sheer-white-grommet.png', 'desc' => 'Beautiful sheer curtains and voile panels that let in soft natural light while maintaining privacy. Layered with heavy drapes for a premium finish.', 'link' => 'gallery.php'],
        ['title' => 'Curtain Rods', 'image' => 'images/curtain-rods.png', 'desc' => 'Quality curtain rods, tracks, and decorative finials for a polished window dressing. Durable hardware for every installation.', 'link' => 'services.php'],
    ],
    [
        ['title' => 'Curtain Rails', 'image' => 'images/curtain-rails.png', 'desc' => 'From modern minimalist interiors to heavy-duty commercial installations, our rail systems deliver long-lasting performance and elegant finishing.', 'link' => 'services.php'],
        ['title' => 'Accessories', 'image' => 'images/ringtapes.jpg', 'desc' => 'Decorative eyelet ringtapes from KSh ' . number_format(RINGTAPE_PRICE_MIN) . ' to KSh ' . number_format(RINGTAPE_PRICE_MAX) . ', tie-backs, finials, and hooks that complement our premium curtains perfectly.', 'link' => 'gallery.php'],
        ['title' => 'Our Services', 'image' => 'images/bedroom-taupe-modern.png', 'desc' => 'Our expert teams deliver reliable, high-quality curtain and interior design services for residential, commercial, and hospitality projects across Kenya.', 'link' => 'services.php'],
    ],
];

include 'includes/header.php';
?>

<!-- Hero Banner -->
<section class="hero hero-compact">
    <div class="hero-bg">
        <img src="images/living-room-gold-damask.png" alt="Luxurious gold damask curtains in a modern living room">
    </div>
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1>Alma Interiors</h1>
        <p class="hero-text">Kenya's trusted curtain &amp; interior design experts for homes, offices &amp; hospitality.</p>
        <div class="hero-actions">
            <a href="contact.php" class="btn btn-hero">Book Us</a>
            <a href="gallery.php" class="btn btn-outline">Shop Now</a>
        </div>
    </div>
</section>

<!-- Our Products -->
<section class="products-showcase section">
    <div class="container">
        <h2 class="products-main-title fade-in">Our Products</h2>
        <p class="products-intro fade-in">
            <strong>Alma Interiors</strong> is Kenya's trusted curtain and interior design specialists.
            We offer a wide range of premium curtains, sheers, blinds, rods, rails, and accessories
            for homes, offices, and hotels in <strong>Nairobi</strong> and across Kenya.
            Visit our showroom or book a free consultation today.
        </p>

        <?php foreach ($productCategories as $rowIndex => $row): ?>
        <div class="products-category-grid <?php echo $rowIndex > 0 ? 'products-category-grid--spaced' : ''; ?>">
            <?php foreach ($row as $item): ?>
            <article class="product-category-card fade-in">
                <?php if (!empty($item['image'])): ?>
                <a href="<?php echo $item['link']; ?>" class="product-category-image">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" loading="lazy">
                </a>
                <?php else: ?>
                <a href="<?php echo $item['link']; ?>" class="product-category-image product-category-image--placeholder"></a>
                <?php endif; ?>
                <h3 class="product-category-title">
                    <a href="<?php echo $item['link']; ?>"><?php echo htmlspecialchars($item['title']); ?></a>
                </h3>
                <p class="product-category-desc"><?php echo $item['desc']; ?></p>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header fade-in">
            <h2 class="products-main-title">Why Choose Alma Interiors</h2>
        </div>
        <div class="features-grid features-grid--4">
            <article class="feature-card fade-in">
                <div class="feature-icon"><i class="fas fa-ruler-combined"></i></div>
                <h3>Custom Sizing</h3>
                <p>Every curtain tailored to your exact window measurements.</p>
            </article>
            <article class="feature-card fade-in">
                <div class="feature-icon"><i class="fas fa-gem"></i></div>
                <h3>Premium Fabrics</h3>
                <p>Luxurious damask, velvet, linen, and blackout fabrics.</p>
            </article>
            <article class="feature-card fade-in">
                <div class="feature-icon"><i class="fas fa-tools"></i></div>
                <h3>Expert Installation</h3>
                <p>Professional fitting of rods, tracks, and tie-backs.</p>
            </article>
            <article class="feature-card fade-in">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <h3>Free Consultation</h3>
                <p>Visit our showroom or book a free home visit.</p>
            </article>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section">
    <div class="container">
        <div class="section-header fade-in">
            <h2 class="products-main-title">What Our Customers Say</h2>
        </div>
        <div class="testimonials-grid">
            <article class="testimonial-card fade-in">
                <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"Alma Interiors transformed our living room with beautiful damask curtains. The quality is outstanding and the installation was flawless."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">FK</div>
                    <div>
                        <div class="testimonial-name">Fatima K.</div>
                        <div class="testimonial-location">Eastleigh, Nairobi</div>
                    </div>
                </div>
            </article>
            <article class="testimonial-card fade-in">
                <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"We furnished our entire hotel with curtains from Alma Interiors. Professional service, great prices, and stunning designs."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">AM</div>
                    <div>
                        <div class="testimonial-name">Ahmed M.</div>
                        <div class="testimonial-location">Nairobi CBD</div>
                    </div>
                </div>
            </article>
            <article class="testimonial-card fade-in">
                <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"From consultation to installation, the team was wonderful. They helped me choose the perfect curtains for my bedroom."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">SN</div>
                    <div>
                        <div class="testimonial-name">Sarah N.</div>
                        <div class="testimonial-location">Kilimani, Nairobi</div>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header fade-in">
            <h2 class="products-main-title">Frequently Asked Questions</h2>
        </div>
        <div class="faq-list fade-in">
            <div class="faq-item">
                <button class="faq-question">What is the price range for your curtains? <i class="fas fa-chevron-down"></i></button>
                <div class="faq-answer"><p>Our curtains range from KSh <?php echo number_format(CURTAIN_PRICE_MIN); ?> to KSh <?php echo number_format(CURTAIN_PRICE_MAX); ?>. Ringtapes from KSh <?php echo number_format(RINGTAPE_PRICE_MIN); ?> to KSh <?php echo number_format(RINGTAPE_PRICE_MAX); ?>.</p></div>
            </div>
            <div class="faq-item">
                <button class="faq-question">Do you offer home visits for measurements? <i class="fas fa-chevron-down"></i></button>
                <div class="faq-answer"><p>Yes! We offer free site visits and window measurements. Contact us via phone, WhatsApp, or our contact form.</p></div>
            </div>
            <div class="faq-item">
                <button class="faq-question">Where is your showroom located? <i class="fas fa-chevron-down"></i></button>
                <div class="faq-answer"><p>Visit us at <?php echo ADDRESS; ?>. Call <?php echo PHONE_PRIMARY; ?> for directions.</p></div>
            </div>
        </div>
    </div>
</section>

<!-- Map -->
<section class="map-section">
    <div class="container fade-in">
        <h2 class="products-main-title" style="text-align:center;margin-bottom:32px;">Visit Our Showroom</h2>
        <div class="map-embed">
            <iframe src="<?php echo MAP_EMBED_URL; ?>" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Alma Interiors on Google Maps"></iframe>
        </div>
        <div style="text-align:center;margin-top:20px;">
            <a href="<?php echo MAP_URL; ?>" target="_blank" rel="noopener" class="btn btn-primary">Open in Google Maps</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
