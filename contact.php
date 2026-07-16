<?php
$pageTitle = 'Contact Us';
$currentPage = 'contact';
include 'includes/header.php';

$services = [
    'Custom Curtains',
    'Curtain Installation',
    'Interior Decoration',
    'Window Measurements',
    'Site Visit',
    'Consultation',
    'Ringtapes & Accessories',
    'Other',
];

$visitTimes = [];
for ($hour = 9; $hour <= 19; $hour++) {
    $visitTimes[] = date('g:i A', strtotime(sprintf('%02d:00', $hour)));
}
?>

<section class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Get in touch for a free consultation, quote, or visit our showroom. We'd love to hear from you.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <!-- Contact Info -->
        <div class="contact-info-card fade-in">
            <h3>Get In Touch</h3>
            <div class="contact-detail">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Visit Us</strong><br>
                    <a href="<?php echo MAP_URL; ?>" target="_blank" rel="noopener"><?php echo ADDRESS; ?></a>
                </div>
            </div>
            <div class="contact-detail">
                <i class="fas fa-phone"></i>
                <div>
                    <strong>Call Us</strong><br>
                    <a href="tel:<?php echo PHONE_PRIMARY; ?>"><?php echo PHONE_PRIMARY; ?></a><br>
                    <a href="tel:<?php echo PHONE_SECONDARY; ?>"><?php echo PHONE_SECONDARY; ?></a>
                </div>
            </div>
            <div class="contact-detail">
                <i class="fab fa-whatsapp"></i>
                <div>
                    <strong>WhatsApp</strong><br>
                    <a href="<?php echo WHATSAPP_URL; ?>" target="_blank" rel="noopener">+<?php echo WHATSAPP_NUMBER; ?></a>
                </div>
            </div>
            <div class="contact-detail">
                <i class="fas fa-envelope"></i>
                <div>
                    <strong>Email</strong><br>
                    <a href="mailto:<?php echo EMAIL; ?>"><?php echo EMAIL; ?></a>
                </div>
            </div>
            <div class="contact-detail">
                <i class="fas fa-clock"></i>
                <div>
                    <strong>Opening Hours</strong><br>
                    Mon – Sat: 8:00 AM – 7:00 PM<br>
                    Sunday: Closed
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="fade-in">
            <h2 style="margin-bottom:8px;">Send Us a Message</h2>
            <p style="color:var(--text-light);margin-bottom:28px;">Fill out the form below and we'll get back to you within 24 hours.</p>

            <div class="form-success" id="formSuccess"></div>

            <form id="contactForm" novalidate>
                <div class="form-group">
                    <label for="full_name">Full Name <span class="required">*</span></label>
                    <input type="text" id="full_name" name="full_name" class="form-control" required placeholder="Your full name">
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone" class="form-control" required placeholder="e.g. 0707401237">
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="your@email.com">
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="location">Location <span class="required">*</span></label>
                    <input type="text" id="location" name="location" class="form-control" required placeholder="e.g. Eastleigh, Nairobi">
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="service_needed">Service Needed <span class="required">*</span></label>
                    <select id="service_needed" name="service_needed" class="form-control" required>
                        <option value="">Select a service</option>
                        <?php foreach ($services as $service): ?>
                        <option value="<?php echo htmlspecialchars($service); ?>"><?php echo htmlspecialchars($service); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <label for="visit_time">Preferred Site Visit Time <span class="required">*</span></label>
                    <select id="visit_time" name="visit_time" class="form-control" required>
                        <option value="">Select a time (9:00 AM – 7:00 PM)</option>
                        <?php foreach ($visitTimes as $time): ?>
                        <option value="<?php echo htmlspecialchars($time); ?>"><?php echo htmlspecialchars($time); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-message"></div>
                </div>

                <div class="form-group">
                    <textarea id="message" name="message" class="form-control" required placeholder="Tell us about your project, room dimensions, preferred styles, etc."></textarea>
                    <div class="error-message"></div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Send Message</button>
            </form>
        </div>
    </div>
</section>

<!-- Map -->
<section class="map-section">
    <div class="container fade-in">
        <div class="map-embed">
            <iframe src="<?php echo MAP_EMBED_URL; ?>" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Alma Interiors location on Google Maps"></iframe>
        </div>
        <div style="text-align:center;margin-top:20px;">
            <a href="<?php echo MAP_URL; ?>" target="_blank" rel="noopener" class="btn btn-primary">Get Directions</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
