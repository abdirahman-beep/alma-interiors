/**
 * Alma Interiors — Main JavaScript
 * Handles: loader, navigation, slider, lightbox, filters,
 *          form validation, counters, FAQ, scroll-to-top
 */

document.addEventListener('DOMContentLoaded', () => {
    initLoader();
    initNavigation();
    initHeroSlider();
    initScrollEffects();
    initScrollToTop();
    initLightbox();
    initGalleryFilter();
    initFAQ();
    initCounters();
    initContactForm();
    initNewsletterForm();
    initFadeInAnimations();
});

/* --- Page Loader --- */
function initLoader() {
    const loader = document.getElementById('pageLoader');
    if (!loader) return;

    window.addEventListener('load', () => {
        setTimeout(() => loader.classList.add('hidden'), 600);
    });

    // Fallback timeout
    setTimeout(() => loader.classList.add('hidden'), 3000);
}

/* --- Sticky Navigation --- */
function initNavigation() {
    const header = document.getElementById('siteHeader');
    const toggle = document.getElementById('navToggle');
    const nav = document.getElementById('mainNav');

    if (header) {
        window.addEventListener('scroll', () => {
            header.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            toggle.classList.toggle('active');
            nav.classList.toggle('open');
        });

        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                toggle.classList.remove('active');
                nav.classList.remove('open');
            });
        });
    }
}

/* --- Hero Image Slider --- */
function initHeroSlider() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    if (slides.length === 0) return;

    let current = 0;
    const total = slides.length;

    function goTo(index) {
        slides[current].classList.remove('active');
        if (dots[current]) dots[current].classList.remove('active');
        current = (index + total) % total;
        slides[current].classList.add('active');
        if (dots[current]) dots[current].classList.add('active');
    }

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => goTo(i));
    });

    setInterval(() => goTo(current + 1), 5000);
}

/* --- Scroll Effects --- */
function initScrollEffects() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

/* --- Scroll to Top --- */
function initScrollToTop() {
    const btn = document.getElementById('scrollTop');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        btn.classList.toggle('visible', window.scrollY > 400);
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

/* --- Lightbox --- */
let lightboxImages = [];
let lightboxIndex = 0;

function initLightbox() {
    const lightbox = document.getElementById('lightbox');
    const closeBtn = document.getElementById('lightboxClose');
    const prevBtn = document.getElementById('lightboxPrev');
    const nextBtn = document.getElementById('lightboxNext');

    if (!lightbox) return;

    document.querySelectorAll('[data-lightbox]').forEach((el, index) => {
        el.addEventListener('click', () => {
            lightboxImages = Array.from(document.querySelectorAll('[data-lightbox]'));
            lightboxIndex = lightboxImages.indexOf(el);
            openLightbox(el);
        });
    });

    closeBtn?.addEventListener('click', closeLightbox);
    prevBtn?.addEventListener('click', () => navigateLightbox(-1));
    nextBtn?.addEventListener('click', () => navigateLightbox(1));

    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('active')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') navigateLightbox(-1);
        if (e.key === 'ArrowRight') navigateLightbox(1);
    });
}

function openLightbox(el) {
    const lightbox = document.getElementById('lightbox');
    const img = document.getElementById('lightboxImg');
    const info = document.getElementById('lightboxInfo');

    const src = el.dataset.src || el.querySelector('img')?.src;
    const title = el.dataset.title || '';
    const desc = el.dataset.desc || '';

    img.src = src;
    img.alt = title;
    info.innerHTML = title ? `<strong>${title}</strong>${desc ? '<br>' + desc : ''}` : '';

    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
}

function navigateLightbox(direction) {
    lightboxIndex = (lightboxIndex + direction + lightboxImages.length) % lightboxImages.length;
    openLightbox(lightboxImages[lightboxIndex]);
}

/* --- Gallery Category Filter --- */
function initGalleryFilter() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.gallery-card');

    if (filterBtns.length === 0) return;

    function applyFilter(category) {
        filterBtns.forEach(b => {
            b.classList.toggle('active', b.dataset.filter === category);
        });

        items.forEach(item => {
            const match = category === 'all' || item.dataset.category === category;
            item.style.display = match ? '' : 'none';
            if (match) {
                item.style.animation = 'none';
                item.offsetHeight;
                item.style.animation = 'fadeIn 0.4s ease';
            }
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => applyFilter(btn.dataset.filter));
    });

    const params = new URLSearchParams(window.location.search);
    const category = params.get('category') || params.get('filter');
    if (category) {
        const hasCategory = Array.from(filterBtns).some(btn => btn.dataset.filter === category);
        if (hasCategory) applyFilter(category);
    }
}

/* --- FAQ Accordion --- */
function initFAQ() {
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.addEventListener('click', () => {
            const item = btn.parentElement;
            const wasActive = item.classList.contains('active');

            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
            if (!wasActive) item.classList.add('active');
        });
    });
}

/* --- Animated Counters --- */
function initCounters() {
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length === 0) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
}

function animateCounter(el) {
    const target = parseInt(el.dataset.count, 10);
    const suffix = el.dataset.suffix || '';
    const duration = 2000;
    const start = performance.now();

    function update(now) {
        const elapsed = now - start;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.floor(eased * target);
        el.textContent = current.toLocaleString() + suffix;
        if (progress < 1) requestAnimationFrame(update);
    }

    requestAnimationFrame(update);
}

/* --- Contact Form Validation & Submission --- */
function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        if (!validateContactForm(form)) return;

        const submitBtn = form.querySelector('[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Sending...';
        submitBtn.disabled = true;

        try {
            const formData = new FormData(form);
            const response = await fetch('php/contact-handler.php', {
                method: 'POST',
                body: formData,
            });
            const result = await response.json();

            const successEl = document.getElementById('formSuccess');
            if (result.success) {
                successEl.textContent = result.message;
                successEl.classList.add('visible');
                form.reset();
                successEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                alert(result.message || 'Something went wrong. Please try again.');
            }
        } catch (err) {
            alert('Network error. Please check your connection and try again.');
        } finally {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
    });

    // Real-time validation on blur
    form.querySelectorAll('.form-control').forEach(field => {
        field.addEventListener('blur', () => validateField(field));
    });
}

function validateContactForm(form) {
    let valid = true;
    form.querySelectorAll('[required]').forEach(field => {
        if (!validateField(field)) valid = false;
    });
    return valid;
}

function validateField(field) {
    const errorEl = field.parentElement.querySelector('.error-message');
    let message = '';

    if (field.hasAttribute('required') && !field.value.trim()) {
        message = 'This field is required.';
    } else if (field.type === 'email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
        message = 'Please enter a valid email address.';
    } else if (field.name === 'phone' && field.value && !/^[0-9+\-\s()]{7,20}$/.test(field.value)) {
        message = 'Please enter a valid phone number.';
    } else if (field.tagName === 'TEXTAREA' && field.hasAttribute('required') && field.value.trim().length < 10) {
        message = 'Message must be at least 10 characters.';
    }

    field.classList.toggle('error', !!message);
    if (errorEl) {
        errorEl.textContent = message;
        errorEl.classList.toggle('visible', !!message);
    }

    return !message;
}

/* --- Newsletter Form --- */
function initNewsletterForm() {
    const form = document.getElementById('newsletterForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const emailInput = form.querySelector('[name="email"]');
        const email = emailInput.value.trim();

        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert('Please enter a valid email address.');
            return;
        }

        try {
            const formData = new FormData();
            formData.append('email', email);
            const response = await fetch('php/newsletter-handler.php', {
                method: 'POST',
                body: formData,
            });
            const result = await response.json();
            alert(result.message);
            if (result.success) form.reset();
        } catch (err) {
            alert('Subscription failed. Please try again.');
        }
    });
}

/* --- Fade-in on Scroll --- */
function initFadeInAnimations() {
    const elements = document.querySelectorAll('.fade-in');
    if (elements.length === 0) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('visible'), i * 100);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    elements.forEach(el => observer.observe(el));
}

/* --- CSS Animation Keyframe (injected) --- */
const style = document.createElement('style');
style.textContent = `@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }`;
document.head.appendChild(style);
