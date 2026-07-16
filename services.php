<?php
$pageTitle = 'Our Services';
$currentPage = 'services';
include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Our Services</h1>
        <p>From custom curtain design to full interior decoration — we offer comprehensive solutions for homes, offices, and hotels.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="services-grid">
            <article class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-cut"></i></div>
                <h3>Custom Curtains</h3>
                <p>Handcrafted curtains tailored to your exact window dimensions. Choose from hundreds of fabrics, patterns, and styles including damask, floral, marble, geometric, and solid designs. Prices from KSh <?php echo number_format(CURTAIN_PRICE_MIN); ?> to KSh <?php echo number_format(CURTAIN_PRICE_MAX); ?>.</p>
            </article>
            <article class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-hammer"></i></div>
                <h3>Curtain Installation</h3>
                <p>Professional installation of curtains, rods, tracks, ringtapes, and tie-backs. Our experienced team ensures a flawless fit and polished finish for every window in your home or business.</p>
            </article>
            <article class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-couch"></i></div>
                <h3>Interior Decoration</h3>
                <p>Complete interior styling services to transform your space. We coordinate curtains, sheers, holdbacks, and accessories to create cohesive, elegant room designs that reflect your personal style.</p>
            </article>
            <article class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-ruler"></i></div>
                <h3>Window Measurements</h3>
                <p>Accurate on-site window measurements for a perfect fit every time. We visit your home or office, measure all windows, and provide detailed specifications for your custom curtains.</p>
            </article>
            <article class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-comments"></i></div>
                <h3>Consultation</h3>
                <p>Free expert consultation to help you choose the right fabrics, colours, and styles. Visit our Nairobi showroom or schedule a home visit — we bring samples to you.</p>
            </article>
            <article class="service-card fade-in">
                <div class="service-icon"><i class="fas fa-ring"></i></div>
                <h3>Ringtapes &amp; Accessories</h3>
                <p>Decorative eyelet ringtapes in chrome, black, gold, and bronze finishes. Standard rings from KSh <?php echo number_format(RINGTAPE_PRICE_MIN); ?>, premium from KSh <?php echo number_format(RINGTAPE_PRICE_MAX); ?>. Pearl tie-backs and holdbacks also available.</p>
            </article>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header fade-in">
            <p class="eyebrow">How It Works</p>
            <h2>From Consultation to Installation</h2>
        </div>
        <div class="features-grid">
            <article class="feature-card fade-in">
                <div class="feature-icon">01</div>
                <h3>Consult</h3>
                <p>Share your room photos, visit our showroom, or schedule a free home visit for measurements and fabric selection.</p>
            </article>
            <article class="feature-card fade-in">
                <div class="feature-icon">02</div>
                <h3>Choose</h3>
                <p>Select from our wide range of fabrics, patterns, headings, linings, and ringtape accessories.</p>
            </article>
            <article class="feature-card fade-in">
                <div class="feature-icon">03</div>
                <h3>Craft</h3>
                <p>Our skilled tailors handcraft each curtain panel to your exact specifications and measurements.</p>
            </article>
            <article class="feature-card fade-in">
                <div class="feature-icon">04</div>
                <h3>Install</h3>
                <p>Professional on-site installation with rods, tracks, and tie-backs for a polished, lasting result.</p>
            </article>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="container" style="text-align:center;">
        <h2>Ready to Transform Your Space?</h2>
        <p style="color:var(--text-light);margin:16px 0 32px;">Book a free consultation today and let our experts help you find the perfect curtains.</p>
        <a href="contact.php" class="btn btn-primary">Book Consultation</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
