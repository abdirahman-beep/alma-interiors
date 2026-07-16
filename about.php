<?php
$pageTitle = 'About Us';
$currentPage = 'about';
require_once 'php/db.php';

$siteStats = getSiteStats();

include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>About Alma Interiors</h1>
        <p>Passionate about bringing elegance, comfort, and style to every space through premium curtains and interior design.</p>
    </div>
</section>

<!-- Company Story -->
<section class="section">
    <div class="container about-grid">
        <div class="intro-image fade-in">
            <img src="images/brand-sign-red.jpg" alt="Alma Interiors storefront" loading="lazy">
        </div>
        <div class="fade-in">
            <p class="eyebrow">Our Story</p>
            <h2>Bringing Beauty to Every Window</h2>
            <p>Alma Interiors was founded with a simple vision: to make premium curtains and interior design accessible to every home and business in Nairobi. What started as a small curtain shop in Eastleigh has grown into a trusted name for quality window treatments across Kenya.</p>
            <p>Our Nairobi showroom displays hundreds of curtain styles — from luxurious damask and floral patterns to modern marble and geometric designs. Our in-house tailoring team ensures every curtain is crafted to perfection.</p>
            <p>We serve homeowners, hotels, offices, and interior designers who demand quality, style, and professional service at fair prices.</p>
        </div>
    </div>
</section>

<!-- Mission, Vision, Values -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header fade-in">
            <p class="eyebrow">What Drives Us</p>
            <h2>Mission, Vision &amp; Values</h2>
        </div>
        <div class="values-grid">
            <article class="value-card fade-in">
                <h3><i class="fas fa-bullseye"></i> Our Mission</h3>
                <p>To provide high-quality, affordable curtains and interior design services that transform spaces and exceed customer expectations. We are committed to craftsmanship, honesty, and exceptional customer care.</p>
            </article>
            <article class="value-card fade-in">
                <h3><i class="fas fa-eye"></i> Our Vision</h3>
                <p>To become East Africa's leading curtain and interior design destination — known for premium products, expert service, and innovative designs that set the standard in the industry.</p>
            </article>
            <article class="value-card fade-in">
                <h3><i class="fas fa-award"></i> Quality Commitment</h3>
                <p>Every curtain we produce meets strict quality standards. We source premium fabrics, use skilled tailoring techniques, and inspect every panel before delivery. Your satisfaction is our guarantee.</p>
            </article>
            <article class="value-card fade-in">
                <h3><i class="fas fa-handshake"></i> Professional Service</h3>
                <p>From your first consultation to final installation, our team provides attentive, knowledgeable service. We listen to your needs, offer honest advice, and deliver results that exceed expectations.</p>
            </article>
        </div>
    </div>
</section>

<!-- Showroom Gallery -->
<section class="section">
    <div class="container">
        <div class="section-header fade-in">
            <p class="eyebrow">Our Showroom</p>
            <h2>See Our Work in Person</h2>
            <p>Visit our beautifully arranged showroom to experience our curtain collections firsthand.</p>
        </div>
        <div class="product-grid">
            <div class="product-card fade-in">
                <div class="product-card-image">
                    <img src="images/curtain-gold-aqua.jpg" alt="Gold and aqua curtain fabrics" loading="lazy">
                </div>
                <div class="product-card-body">
                    <h3>Luxury Collection</h3>
                    <p>Gold, aqua, and pink premium fabrics with embroidered sheers.</p>
                </div>
            </div>
            <div class="product-card fade-in">
                <div class="product-card-image">
                    <img src="images/curtain-marble-collection.jpg" alt="Marble pattern curtain fabrics" loading="lazy">
                </div>
                <div class="product-card-body">
                    <h3>Premium Display</h3>
                    <p>Marble-wave damask, silvery-blue textures, and layered sheers.</p>
                </div>
            </div>
            <div class="product-card fade-in">
                <div class="product-card-image">
                    <img src="images/ringtapes.jpg" alt="Decorative eyelet ringtapes" loading="lazy">
                </div>
                <div class="product-card-body">
                    <h3>Ringtapes &amp; Hardware</h3>
                    <p>Chrome, black, gold, and bronze eyelet rings from KSh 400–500.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Counters -->
<section class="section section-alt">
    <div class="container">
        <div class="counters-grid fade-in">
            <div class="counter-item">
                <h3 data-count="<?php echo (int) $siteStats['projects_completed']; ?>">0</h3>
                <p>Projects Completed</p>
            </div>
            <div class="counter-item">
                <h3 data-count="<?php echo (int) $siteStats['fabric_styles']; ?>">0</h3>
                <p>Fabric Styles</p>
            </div>
            <div class="counter-item">
                <h3 data-count="<?php echo (int) $siteStats['hotel_office_clients']; ?>">0</h3>
                <p>Hospital &amp; Office Clients</p>
            </div>
            <div class="counter-item">
                <h3 data-count="<?php echo (int) $siteStats['years_excellence']; ?>">0</h3>
                <p>Years of Excellence</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="container" style="text-align:center;">
        <h2>Experience Alma Interiors</h2>
        <p style="color:var(--text-light);margin:16px 0 32px;max-width:550px;margin-left:auto;margin-right:auto;">Visit our Nairobi showroom or contact us to schedule a free home consultation.</p>
        <a href="contact.php" class="btn btn-primary">Contact Us</a>
        <a href="gallery.php" class="btn btn-secondary" style="margin-left:12px;">Browse Gallery</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
