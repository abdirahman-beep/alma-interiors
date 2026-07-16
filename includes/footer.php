</main>

<!-- Mobile Bottom Navigation -->
<nav class="mobile-bottom-nav" aria-label="Mobile navigation">
    <a href="index.php" class="mobile-bottom-nav__link <?php echo $currentPage === 'home' ? 'active' : ''; ?>">
        <i class="fas fa-house" aria-hidden="true"></i>
        <span>Home</span>
    </a>
    <a href="gallery.php" class="mobile-bottom-nav__link <?php echo $currentPage === 'gallery' ? 'active' : ''; ?>">
        <i class="fas fa-images" aria-hidden="true"></i>
        <span>Gallery</span>
    </a>
    <a href="services.php" class="mobile-bottom-nav__link <?php echo $currentPage === 'services' ? 'active' : ''; ?>">
        <i class="fas fa-screwdriver-wrench" aria-hidden="true"></i>
        <span>Services</span>
    </a>
    <a href="about.php" class="mobile-bottom-nav__link <?php echo $currentPage === 'about' ? 'active' : ''; ?>">
        <i class="fas fa-circle-info" aria-hidden="true"></i>
        <span>About</span>
    </a>
    <a href="contact.php" class="mobile-bottom-nav__link <?php echo $currentPage === 'contact' ? 'active' : ''; ?>">
        <i class="fas fa-envelope" aria-hidden="true"></i>
        <span>Contact</span>
    </a>
</nav>

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="index.php" class="logo footer-logo">
                    <span class="logo-main">ALMA</span>
                    <span class="logo-sub">INTERIORS</span>
                </a>
                <p>Premium curtains and interior design services in Nairobi. Visit our showroom today.</p>
                <div class="footer-social">
                    <a href="<?php echo INSTAGRAM_URL; ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo FACEBOOK_URL; ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo TIKTOK_URL; ?>" target="_blank" rel="noopener" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    <a href="<?php echo WHATSAPP_URL; ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="gallery.php">Curtain Gallery</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Services</h4>
                <ul>
                    <li><a href="services.php">Custom Curtains</a></li>
                    <li><a href="services.php">Curtain Installation</a></li>
                    <li><a href="services.php">Interior Decoration</a></li>
                    <li><a href="services.php">Window Measurements</a></li>
                    <li><a href="services.php">Consultation</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4>Contact Us</h4>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> <a href="<?php echo MAP_URL; ?>" target="_blank" rel="noopener"><?php echo ADDRESS; ?></a></li>
                    <li><i class="fas fa-phone"></i> <a href="tel:<?php echo PHONE_PRIMARY; ?>"><?php echo PHONE_PRIMARY; ?></a></li>
                    <li><i class="fas fa-phone"></i> <a href="tel:<?php echo PHONE_SECONDARY; ?>"><?php echo PHONE_SECONDARY; ?></a></li>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:<?php echo EMAIL; ?>"><?php echo EMAIL; ?></a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            <p>Curtains from KSh <?php echo number_format(CURTAIN_PRICE_MIN); ?> – <?php echo number_format(CURTAIN_PRICE_MAX); ?> | Ringtapes from KSh <?php echo number_format(RINGTAPE_PRICE_MIN); ?> – <?php echo number_format(RINGTAPE_PRICE_MAX); ?></p>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Button -->
<a href="<?php echo WHATSAPP_URL; ?>" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
    <span class="whatsapp-tooltip">Chat with us</span>
</a>

<!-- Scroll to Top -->
<button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Lightbox -->
<div class="lightbox" id="lightbox">
    <button class="lightbox-close" id="lightboxClose" aria-label="Close lightbox">&times;</button>
    <button class="lightbox-prev" id="lightboxPrev" aria-label="Previous image"><i class="fas fa-chevron-left"></i></button>
    <div class="lightbox-content">
        <img src="" alt="" id="lightboxImg">
        <div class="lightbox-info" id="lightboxInfo"></div>
    </div>
    <button class="lightbox-next" id="lightboxNext" aria-label="Next image"><i class="fas fa-chevron-right"></i></button>
</div>

<script src="js/main.js"></script>
</body>
</html>
