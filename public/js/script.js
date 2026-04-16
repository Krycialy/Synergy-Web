// ==========================================
// SYNERGY BUSINESS WEBSITE - JAVASCRIPT
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all functions
    initLenisSmoothScroll();
    initNavbar();
    initMobileMenu();
    initSmoothScroll();
    initScrollAnimations();
    initCreativeMotion();
    initScrollVideoReveal();
    initStoryPromo();
    initProductsTimelineEffects();
    initAboutSlider();
    initFAQ();
    initForms();
    initScrollToTop();
    initActiveNavLinks();
    loadDynamicProducts();
    loadManagedPageContent();
    loadManagedServiceItems();
});

let managedServiceItems = [];
let managedProductsForModal = [];
let useCustomProductModalItems = false;
let aboutSliderController = null;
let lenisController = null;

function initLenisSmoothScroll() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    if (typeof window.Lenis !== 'function') {
        return;
    }

    lenisController = new window.Lenis({
        duration: 1,
        smoothWheel: true,
        smoothTouch: false,
        wheelMultiplier: 0.95
    });

    const raf = time => {
        if (lenisController) {
            lenisController.raf(time);
            requestAnimationFrame(raf);
        }
    };

    requestAnimationFrame(raf);
}

// ==========================================
// NAVBAR SCROLL EFFECT
// ==========================================
function initNavbar() {
    const navbar = document.getElementById('navbar');

    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

// ==========================================
// MOBILE MENU TOGGLE
// ==========================================
function initMobileMenu() {
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
            document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
        });

        // Close menu when clicking on a link
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }
}

// ==========================================
// SMOOTH SCROLL FOR ANCHOR LINKS
// ==========================================
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            // Skip if href is just "#"
            if (href === '#') {
                e.preventDefault();
                return;
            }

            const targetElement = document.querySelector(href);

            if (targetElement) {
                e.preventDefault();

                const navbarHeight = document.getElementById('navbar').offsetHeight;
                const targetPosition = targetElement.offsetTop - navbarHeight;

                if (lenisController) {
                    lenisController.scrollTo(targetPosition, {
                        duration: 1,
                        immediate: false
                    });
                } else {
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
}

// ==========================================
// SCROLL ANIMATIONS (INTERSECTION OBSERVER)
// ==========================================
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                // Optionally unobserve after animation
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Add animation to various elements
    const animatedElements = document.querySelectorAll(
        '.section-header, .service-tabs-wrapper, .service-card, .product-card, .testimonial-card, .mv-card, .stat-item, .about-img-wrapper, .about-text, .division-card, .product-showcase-card, .products-showcase-container, .faq-item, .contact-item, .quote-feature, .quote-form-wrapper, .contact-modal-content, .story-step, .story-copy, .story-media, .video-reveal-copy, .video-reveal-shell, .products-timeline-card'
    );

    animatedElements.forEach((el, index) => {
        el.setAttribute('data-animate', '');
        el.style.setProperty('--reveal-delay', `${(index % 8) * 70}ms`);
        observer.observe(el);
    });
}

function initProductsTimelineEffects() {
    const section = document.getElementById('products');
    const bg = document.getElementById('productsTimelineBg');
    const items = Array.from(document.querySelectorAll('.products-timeline-item'));

    if (!section || !items.length) return;

    const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    items.forEach((item, index) => {
        item.style.setProperty('--timeline-delay', String(index));
    });

    const revealObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('timeline-inview');
            revealObserver.unobserve(entry.target);
        });
    }, {
        threshold: 0.2,
        rootMargin: '0px 0px -12% 0px'
    });

    items.forEach(item => revealObserver.observe(item));

    if (reduceMotion || !bg) return;

    let ticking = false;
    const updateParallax = () => {
        const rect = section.getBoundingClientRect();
        const viewportHeight = window.innerHeight || document.documentElement.clientHeight;
        const progress = (viewportHeight - rect.top) / (viewportHeight + rect.height);
        const clamped = Math.max(0, Math.min(1, progress));
        const yOffset = (clamped - 0.5) * 50;

        bg.style.transform = `translate3d(0, ${yOffset.toFixed(2)}px, 0) scale(1.08)`;
        ticking = false;
    };

    const requestParallaxFrame = () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(updateParallax);
    };

    window.addEventListener('scroll', requestParallaxFrame, { passive: true });
    window.addEventListener('resize', requestParallaxFrame);
    requestParallaxFrame();
}

// ==========================================
// CREATIVE MOTION ENHANCEMENTS
// ==========================================
function initCreativeMotion() {
    const cards = document.querySelectorAll('.division-card, .product-showcase-card, .testimonial-card, .mv-card');

    cards.forEach(card => {
        card.addEventListener('mousemove', function(e) {
            const rect = card.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            card.style.setProperty('--pointer-x', `${x}%`);
            card.style.setProperty('--pointer-y', `${y}%`);
        });
    });

    const hero = document.querySelector('.hero');
    if (hero) {
        let rafId = null;
        let targetX = 0;
        let targetY = 0;

        const applyHeroMotion = () => {
            hero.style.setProperty('--hero-mx', targetX.toFixed(2));
            hero.style.setProperty('--hero-my', targetY.toFixed(2));
            rafId = null;
        };

        hero.addEventListener('mousemove', event => {
            const rect = hero.getBoundingClientRect();
            const relX = (event.clientX - rect.left) / rect.width;
            const relY = (event.clientY - rect.top) / rect.height;
            targetX = (relX - 0.5) * 20;
            targetY = (relY - 0.5) * 18;

            if (!rafId) {
                rafId = requestAnimationFrame(applyHeroMotion);
            }
        });

        hero.addEventListener('mouseleave', () => {
            targetX = 0;
            targetY = 0;
            if (!rafId) {
                rafId = requestAnimationFrame(applyHeroMotion);
            }
        });
    }
}

// ==========================================
// SCROLL-TRIGGERED VIDEO REVEAL
// ==========================================
function initScrollVideoReveal() {
    const section = document.getElementById('video-reveal');
    const shell = document.getElementById('videoRevealShell');
    const stage = document.getElementById('videoRevealStage');
    const video = document.getElementById('videoRevealPlayer');
    const hint = document.getElementById('videoRevealHint');
    const progressFill = document.getElementById('videoRevealProgressFill');
    const soundToggleBtn = document.getElementById('videoRevealSoundToggle');

    if (!section || !shell || !stage || !video || !progressFill) return;

    let sourceLoaded = false;
    let userEnabledSound = false;

    // Autoplay starts muted; user can explicitly enable sound.
    video.defaultMuted = true;
    video.muted = true;

    const lazyLoadSource = () => {
        if (sourceLoaded) return;

        const configuredSrc = (video.dataset.videoSrc || '').trim();
        if (!configuredSrc) return;

        video.src = configuredSrc;
        video.load();
        sourceLoaded = true;
    };

    const setProgress = () => {
        const rect = section.getBoundingClientRect();
        const viewport = window.innerHeight || document.documentElement.clientHeight;
        const range = rect.height + viewport;
        const passed = viewport - rect.top;
        const percent = Math.max(0, Math.min(1, passed / range));

        section.style.setProperty('--reveal-progress', percent.toFixed(3));
        progressFill.style.width = `${(percent * 100).toFixed(1)}%`;
    };

    const revealObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                section.classList.add('is-inview');
                shell.classList.add('is-active');
                shell.classList.add('is-revealed');
                if (hint) hint.style.opacity = '0';

                lazyLoadSource();
                video.removeAttribute('poster');
                video.play().catch(() => {
                    // Ignore autoplay blocks on strict browsers.
                });
            } else {
                shell.classList.remove('is-active');
                if (hint) hint.style.opacity = '';
                video.pause();
            }
        });
    }, {
        threshold: 0.45,
        rootMargin: '-8% 0px -18% 0px'
    });

    revealObserver.observe(section);

    const updateSoundButtonState = () => {
        if (!soundToggleBtn) return;

        const label = soundToggleBtn.querySelector('span');
        const icon = soundToggleBtn.querySelector('i');
        const soundOn = !video.muted;

        soundToggleBtn.classList.toggle('is-on', soundOn);
        soundToggleBtn.setAttribute('aria-label', soundOn ? 'Mute video' : 'Enable sound');

        if (label) label.textContent = soundOn ? 'Sound On' : 'Enable Sound';
        if (icon) {
            icon.classList.remove('fa-volume-up', 'fa-volume-mute');
            icon.classList.add(soundOn ? 'fa-volume-up' : 'fa-volume-mute');
        }
    };

    if (soundToggleBtn) {
        soundToggleBtn.addEventListener('click', () => {
            userEnabledSound = video.muted;
            video.muted = !video.muted;

            if (!video.muted) {
                video.volume = 1;
            }

            if (shell.classList.contains('is-active')) {
                video.play().catch(() => {
                    // Ignore interaction edge cases.
                });
            }

            updateSoundButtonState();
        });
        updateSoundButtonState();
    }

    // Slight cinematic depth while pointer moves over the media stage.
    stage.addEventListener('mousemove', event => {
        const rect = stage.getBoundingClientRect();
        const relX = (event.clientX - rect.left) / rect.width;
        const relY = (event.clientY - rect.top) / rect.height;
        const offsetX = (relX - 0.5) * 10;
        const offsetY = (relY - 0.5) * 8;

        video.style.transform = `scale(1.03) translate3d(${offsetX}px, ${offsetY}px, 0)`;
    });

    stage.addEventListener('mouseleave', () => {
        video.style.transform = '';
    });

    // Optional hover pause for desktop.
    stage.addEventListener('mouseenter', () => {
        if (shell.classList.contains('is-active')) {
            video.pause();
        }
    });

    stage.addEventListener('mouseleave', () => {
        if (shell.classList.contains('is-active')) {
            if (!userEnabledSound) {
                video.muted = true;
            }
            video.play().catch(() => {
                // Ignore autoplay blocks.
            });
        }
    });

    let rafId = null;
    const onScrollResize = () => {
        if (rafId) return;
        rafId = requestAnimationFrame(() => {
            setProgress();
            rafId = null;
        });
    };

    window.addEventListener('scroll', onScrollResize, { passive: true });
    window.addEventListener('resize', onScrollResize);
    setProgress();
}

// ==========================================
// STORY PROMO SECTION INTERACTIONS
// ==========================================
function initStoryPromo() {
    const section = document.getElementById('story-promo');
    if (!section) return;

    const steps = Array.from(section.querySelectorAll('.story-step'));
    const progressSteps = Array.from(section.querySelectorAll('.story-progress-step'));
    const storyVideos = Array.from(section.querySelectorAll('[data-story-video]'));

    if (!steps.length) return;

    const updateActiveProgress = targetKey => {
        progressSteps.forEach(btn => {
            const isActive = btn.dataset.storyTarget === targetKey;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-current', isActive ? 'step' : 'false');
        });
    };

    const stepObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;

            const step = entry.target;
            const key = step.dataset.storyStep;
            step.classList.add('is-visible');

            if (key) updateActiveProgress(key);
        });
    }, {
        threshold: 0.45,
        rootMargin: '-8% 0px -25% 0px'
    });

    steps.forEach(step => stepObserver.observe(step));

    progressSteps.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.storyTarget;
            const targetStep = section.querySelector(`[data-story-step="${target}"]`);
            if (!targetStep) return;

            targetStep.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    storyVideos.forEach(video => {
        const hasSource = Boolean(video.currentSrc || video.src || video.querySelector('source[src]'));
        if (!hasSource) {
            video.style.display = 'none';
            return;
        }

        video.muted = true;
        video.playsInline = true;

        video.addEventListener('mouseenter', () => {
            video.pause();
        });

        video.addEventListener('mouseleave', () => {
            const visible = video.dataset.inView === 'true';
            if (visible) {
                video.play().catch(() => {
                    // Browsers may block replay; fallback image stays visible.
                });
            }
        });
    });

    const videoObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            const video = entry.target;
            const hasSource = video.style.display !== 'none';
            if (!hasSource) return;

            if (entry.isIntersecting) {
                video.dataset.inView = 'true';
                video.play().catch(() => {
                    // Autoplay restrictions can prevent playback.
                });
            } else {
                video.dataset.inView = 'false';
                video.pause();
            }
        });
    }, {
        threshold: 0.6
    });

    storyVideos.forEach(video => {
        if (video.style.display !== 'none') {
            videoObserver.observe(video);
        }
    });
}

// ==========================================
// FAQ ACCORDION
// ==========================================
function initFAQ() {
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');

        question.addEventListener('click', function() {
            // Close other open items
            faqItems.forEach(otherItem => {
                if (otherItem !== item && otherItem.classList.contains('active')) {
                    otherItem.classList.remove('active');
                }
            });

            // Toggle current item
            item.classList.toggle('active');
        });
    });
}

// ==========================================
// FORM HANDLING
// ==========================================
function initForms() {
    // Quote Form
    const quoteForm = document.getElementById('quoteForm');
    if (quoteForm) {
        console.log('✓ Main quote form found');
        quoteForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('📤 Main quote form submitted');
            handleQuoteFormSubmit(quoteForm);
        });
    }
    
    const serviceQuoteForm = document.getElementById('serviceQuoteForm');
    if (serviceQuoteForm) {
        console.log('✓ Service quote form found');
        serviceQuoteForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('📤 Service quote form submitted');
            handleQuoteFormSubmit(serviceQuoteForm);
        });
    }

    // Contact Form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        console.log('✓ Contact form found');
        console.log('Form element:', contactForm);
        console.log('Form inputs:', contactForm.querySelectorAll('input, textarea'));
        
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('📤 Contact form submitted');
            console.log('Form element HTML:', contactForm.innerHTML);

            // Get form data
            const formData = new FormData(contactForm);
            console.log('FormData object created');
            
            // Log each field value
            for (let [key, value] of formData.entries()) {
                console.log(`  - ${key}: "${value}"`);
            }
            
            const data = Object.fromEntries(formData.entries());
            console.log('📋 Form data collected:', data);
            console.log('Checking individual field values:');
            console.log('  contactName value:', document.getElementById('contactName')?.value);
            console.log('  contactEmail value:', document.getElementById('contactEmail')?.value);
            console.log('  contactSubject value:', document.getElementById('contactSubject')?.value);
            console.log('  contactMessage value:', document.getElementById('contactMessage')?.value);

            // Validate form
            if (validateContactForm(data)) {
                console.log('✅ Form validation passed');
                // Show loading state
                const submitBtn = contactForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                submitBtn.classList.add('loading');
                submitBtn.innerHTML = '<span>Sending...</span>';
                submitBtn.disabled = true;

                // Prepare the request
                const jsonData = JSON.stringify(data);
                console.log('📦 Payload to send:', jsonData);
                console.log('🌐 Sending POST to: submit-contact.php');

                // Send to backend
                fetch('src/handlers/submit-contact.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: jsonData
                })
                .then(response => {
                    console.log('📥 Response received - Status:', response.status);
                    console.log('📥 Response headers:', response.headers);
                    return response.json();
                })
                .then(result => {
                    console.log('📥 Response body:', result);
                    if (result.success) {
                        console.log('✅ SUCCESS! Message ID:', result.submissionId);
                        showContactSuccessModal(result.message);
                        contactForm.reset();
                        closeContactModal();
                    } else {
                        const errorMsg = result.errors ? result.errors.join(', ') : result.message;
                        console.log('❌ Server returned error:', errorMsg);
                        showMessage(contactForm, 'error', errorMsg);
                    }
                    
                    // Restore button
                    submitBtn.classList.remove('loading');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                })
                .catch(error => {
                    console.error('❌ Fetch error:', error);
                    console.error('Error message:', error.message);
                    console.error('Error stack:', error.stack);
                    showMessage(contactForm, 'error', 'Connection error: ' + error.message);
                    
                    // Restore button
                    submitBtn.classList.remove('loading');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
            } else {
                console.log('❌ Form validation failed');
            }
        });
    } else {
        console.log('❌ Contact form NOT found on page');
    }
}

// Handle quote form submission (works for both main form and modal form)
function handleQuoteFormSubmit(form) {
    // Get form data
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    console.log('📋 Form data collected:', data);

    // Validate form
    if (validateQuoteForm(data, form)) {
        console.log('✅ Form validation passed');
        // Show loading state
        const submitBtn = form.querySelector('.btn-submit') || form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.classList.add('loading');
        submitBtn.innerHTML = '<span>Sending...</span>';
        submitBtn.disabled = true;

        // Prepare the request
        const jsonData = JSON.stringify(data);
        console.log('📦 Payload to send:', jsonData);
        console.log('🌐 Sending POST to: submit-quote.php');

        // Send to backend
        fetch('src/handlers/submit-quote.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: jsonData
        })
        .then(response => {
            console.log('📥 Response received - Status:', response.status);
            return response.json();
        })
        .then(result => {
            console.log('📥 Response body:', result);
            if (result.success) {
                console.log('✅ SUCCESS! Quote ID:', result.submissionId);
                showQuoteSuccessModal(result.message);
                form.reset();
                // Close modal if it's the service quote form
                if (form.id === 'serviceQuoteForm') {
                    setTimeout(closeQuoteModal, 1500);
                }
            } else {
                const errorMsg = result.errors ? result.errors.join(', ') : result.message;
                console.log('❌ Server returned error:', errorMsg);
                showMessage(form, 'error', errorMsg);
            }
            
            // Restore button
            submitBtn.classList.remove('loading');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        })
        .catch(error => {
            console.error('❌ Fetch error:', error);
            console.error('Error message:', error.message);
            showMessage(form, 'error', 'Connection error: ' + error.message);
            
            // Restore button
            submitBtn.classList.remove('loading');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }
}

// ==========================================
// FORM VALIDATION
// ==========================================
function validateQuoteForm(data, form) {
    // Get the form element (for showing error messages)
    form = form || document.getElementById('quoteForm');
    
    if (!data.fullName || data.fullName.trim() === '') {
        showMessage(form, 'error', 'Please enter your full name.');
        return false;
    }

    if (!data.email || !isValidEmail(data.email)) {
        showMessage(form, 'error', 'Please enter a valid email address.');
        return false;
    }

    if (!data.serviceType || data.serviceType === '') {
        showMessage(form, 'error', 'Please select a service or product.');
        return false;
    }

    if (!data.message || data.message.trim() === '') {
        showMessage(form, 'error', 'Please provide project details.');
        return false;
    }

    return true;
}

function validateContactForm(data) {
    console.log('🔍 Validating contact form with data:', data);
    
    if (!data.contactName || data.contactName.trim() === '') {
        console.log('❌ contactName is empty or missing');
        showMessage(document.getElementById('contactForm'), 'error', 'Please enter your name.');
        return false;
    }
    console.log('✓ contactName is valid:', data.contactName);

    if (!data.contactEmail || !isValidEmail(data.contactEmail)) {
        console.log('❌ contactEmail is invalid:', data.contactEmail);
        showMessage(document.getElementById('contactForm'), 'error', 'Please enter a valid email address.');
        return false;
    }
    console.log('✓ contactEmail is valid:', data.contactEmail);

    if (!data.contactSubject || data.contactSubject.trim() === '') {
        console.log('❌ contactSubject is empty or missing');
        showMessage(document.getElementById('contactForm'), 'error', 'Please enter a subject.');
        return false;
    }
    console.log('✓ contactSubject is valid:', data.contactSubject);

    if (!data.contactMessage || data.contactMessage.trim() === '') {
        console.log('❌ contactMessage is empty or missing');
        showMessage(document.getElementById('contactForm'), 'error', 'Please enter your message.');
        return false;
    }
    console.log('✓ contactMessage is valid:', data.contactMessage);

    console.log('✅ All contact form fields are valid!');
    return true;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// ==========================================
// SHOW MESSAGE
// ==========================================
function showMessage(form, type, text) {
    // Remove any existing messages
    const existingMessage = form.querySelector('.message');
    if (existingMessage) {
        existingMessage.remove();
    }

    // Create message element
    const message = document.createElement('div');
    message.className = `message ${type}`;
    message.textContent = text;

    // Insert message before form
    form.parentNode.insertBefore(message, form);

    // Show message with animation
    setTimeout(() => message.classList.add('show'), 10);

    // Remove message after 5 seconds
    setTimeout(() => {
        message.classList.remove('show');
        setTimeout(() => message.remove(), 300);
    }, 5000);
}

// ==========================================
// SCROLL TO TOP BUTTON
// ==========================================
function initScrollToTop() {
    const scrollTopBtn = document.getElementById('scrollTop');

    if (scrollTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        });

        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

// ==========================================
// ACTIVE NAV LINKS ON SCROLL
// ==========================================
function initActiveNavLinks() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    window.addEventListener('scroll', function() {
        let current = '';

        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;

            if (window.scrollY >= sectionTop - 100) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${current}`) {
                link.classList.add('active');
            }
        });
    });
}

// ==========================================
// LOCAL STORAGE FUNCTIONS
// ==========================================
function storeQuoteRequest(data) {
    // Get existing quotes from localStorage
    let quotes = JSON.parse(localStorage.getItem('quoteRequests') || '[]');

    // Add timestamp and ID
    data.timestamp = new Date().toISOString();
    data.id = Date.now().toString();
    data.status = 'pending';

    // Add new quote
    quotes.push(data);

    // Store back in localStorage
    localStorage.setItem('quoteRequests', JSON.stringify(quotes));
}

function storeContactMessage(data) {
    // Get existing messages from localStorage
    let messages = JSON.parse(localStorage.getItem('contactMessages') || '[]');

    // Add timestamp and ID
    data.timestamp = new Date().toISOString();
    data.id = Date.now().toString();
    data.status = 'unread';

    // Add new message
    messages.push(data);

    // Store back in localStorage
    localStorage.setItem('contactMessages', JSON.stringify(messages));
}

// ==========================================
// UTILITY FUNCTIONS
// ==========================================

// Format date for display
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Debounce function for performance
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// ==========================================
// COUNTER ANIMATION FOR STATS
// ==========================================
function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);

    const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(start);
        }
    }, 16);
}

// Initialize counter animation when stats section is visible
const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const statItems = document.querySelectorAll('.stat-item h4');
            statItems.forEach(item => {
                const text = item.textContent;
                const number = parseInt(text.replace(/\D/g, ''));
                if (number) {
                    item.textContent = '0';
                    animateCounter(item, number);
                    // Add back any suffix (like +, %)
                    if (text.includes('+')) {
                        setTimeout(() => {
                            item.textContent = item.textContent + '+';
                        }, 2000);
                    }
                    if (text.includes('%')) {
                        setTimeout(() => {
                            item.textContent = item.textContent + '%';
                        }, 2000);
                    }
                }
            });
            statsObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

const aboutSection = document.querySelector('.about');
if (aboutSection) {
    statsObserver.observe(aboutSection);
}

// ==========================================
// PRODUCT CARD HOVER EFFECTS
// ==========================================
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px) scale(1.02)';
    });

    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});

// ==========================================
// PRELOAD OPTIMIZATION
// ==========================================
window.addEventListener('load', function() {
    // Remove any loading overlays if present
    const loader = document.querySelector('.page-loader');
    if (loader) {
        loader.style.opacity = '0';
        setTimeout(() => loader.remove(), 300);
    }

    // Log page load time for performance monitoring
    const loadTime = performance.now();
    console.log(`Page loaded in ${Math.round(loadTime)}ms`);
});

// ==========================================
// CONSOLE MESSAGE
// ==========================================
console.log('%cSynergy Business Solutions', 'color: #2563eb; font-size: 24px; font-weight: bold;');
console.log('%cWebsite designed and developed with ❤️', 'color: #10b981; font-size: 14px;');
console.log('%cFor admin access, visit: public/admin-login.html', 'color: #f59e0b; font-size: 12px;');

// ==========================================
// SERVICE TAB SWITCHING
// ==========================================

function switchTab(tabName) {
    // Hide all tab contents
    const allTabs = document.querySelectorAll('.tab-content');
    allTabs.forEach(tab => {
        tab.classList.remove('active');
    });

    // Remove active class from all buttons
    const allButtons = document.querySelectorAll('.tab-btn');
    allButtons.forEach(btn => {
        btn.classList.remove('active');
    });

    // Show selected tab
    const selectedTab = document.getElementById(tabName + '-tab');
    if (selectedTab) {
        selectedTab.classList.add('active');
    }

    // Add active class to clicked button safely
    const clickedBtn = document.querySelector(`.service-tabs .tab-btn[onclick="switchTab('${tabName}')"]`);
    if (clickedBtn) {
        clickedBtn.classList.add('active');
    }
}

// ==========================================
// SERVICE MODAL FUNCTIONS
// ==========================================

function syncModalBodyScroll() {
    const modals = document.querySelectorAll('.modal');
    const hasVisibleModal = Array.from(modals).some(modal => modal.style.display === 'flex');
    document.body.style.overflow = hasVisibleModal ? 'hidden' : '';
}

function animateOpenModal(modal) {
    if (!modal) return;
    modal.style.display = 'flex';
    modal.classList.remove('is-closing');

    requestAnimationFrame(() => {
        modal.classList.add('is-open');
    });

    syncModalBodyScroll();
}

function animateCloseModal(modal) {
    if (!modal || modal.style.display !== 'flex') return;

    modal.classList.remove('is-open');
    modal.classList.add('is-closing');

    setTimeout(() => {
        modal.style.display = 'none';
        modal.classList.remove('is-closing');
        syncModalBodyScroll();
    }, 240);
}

function openServiceModal(service, productName, itemId = null) {
    const modal = document.getElementById('serviceModal');
    const selectedItem = managedServiceItems.find(item => Number(item.id) === Number(itemId));
    const tabLabelMap = {
        stickers: 'Stickers',
        pms: 'PMS',
        photopaper: 'Photopaper & Blacklit',
        tarpaulin: 'Tarpaulin',
        blockout: 'Blockout'
    };

    const imagePaths = [
        selectedItem && selectedItem.item_image ? selectedItem.item_image : '',
        selectedItem && selectedItem.item_image_2 ? selectedItem.item_image_2 : '',
        selectedItem && selectedItem.item_image_3 ? selectedItem.item_image_3 : ''
    ].filter(Boolean);

    const displayImages = imagePaths.length ? imagePaths : [''];
    const descriptionText = selectedItem && selectedItem.item_description
        ? selectedItem.item_description
        : `Get professional-quality printing with our ${productName}. Our experienced team ensures excellent results for all your printing needs.`;
    const featureItems = selectedItem && selectedItem.item_features
        ? selectedItem.item_features.split(/\r?\n/).map(item => item.trim()).filter(Boolean)
        : ['Premium Quality', 'Fast Turnaround', 'Competitive Pricing', 'Expert Support'];

    document.getElementById('modalServiceTitle').textContent = productName || service;

    const mainImage = displayImages[0]
        ? displayImages[0]
        : `data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 300'%3E%3Crect fill='%231e40af' width='400' height='300'/%3E%3Ctext x='50%25' y='50%25' text-anchor='middle' dy='.3em' fill='white' font-size='24' font-family='Arial'%3E${encodeURIComponent(productName || service || 'Service')}%3C/text%3E%3C/svg%3E`;

    const thumbsHtml = displayImages.map((img, index) => `
        <button type="button" class="gallery-thumb" data-image="${img || ''}" data-thumb-index="${index}" onclick="updateModalImage(this)" aria-label="View image ${index + 1}">
            ${img ? `<img src="${img}" alt="Thumbnail ${index + 1}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">` : '<i class="fas fa-image"></i>'}
        </button>
    `).join('');
    
    let contentHTML = `
        <div class="service-modal-layout">
            <div class="modal-gallery">
                <div class="gallery-image-container">
                    <div class="gallery-main">
                        <img id="modalMainImage" src="${mainImage}" alt="${productName || service}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px; background: linear-gradient(135deg, #1e40af, #3b82f6);"/>
                        <div class="gallery-controls">
                            <button type="button" class="gallery-nav-btn" onclick="stepModalImage(-1)" aria-label="Previous image"><i class="fas fa-chevron-left"></i></button>
                            <button type="button" class="gallery-nav-btn" onclick="stepModalImage(1)" aria-label="Next image"><i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>
                    <div class="gallery-thumbnails">
                        ${thumbsHtml}
                    </div>
                </div>
            </div>
            <div class="modal-product-info">
                <div class="service-info-card">
                    <div class="service-info-topline">
                        <strong class="service-name">${productName || service}</strong>
                        ${selectedItem && selectedItem.tab_key ? `<span class="service-tab-chip">${tabLabelMap[(selectedItem.tab_key || '').toLowerCase()] || selectedItem.tab_key}</span>` : ''}
                    </div>
                    <p class="service-description">${descriptionText}</p>
                </div>
                <div class="product-specs">
                    <h4>Why Choose This Option?</h4>
                    <ul class="service-features-list">
                    ${featureItems.map(item => `<li><i class="fas fa-check-circle" style="color: #2563eb; margin-right: 10px;"></i>${item}</li>`).join('')}
                    </ul>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('modalServiceContent').innerHTML = contentHTML;
    
    window.currentModalImageIndex = 0;
    setTimeout(() => {
        const firstThumb = document.querySelector('#serviceModal .gallery-thumb');
        if (firstThumb) {
            firstThumb.classList.add('active');
        }
    }, 0);

    const mainImageElement = document.getElementById('modalMainImage');
    if (mainImageElement) {
        let startX = 0;
        let endX = 0;

        mainImageElement.addEventListener('touchstart', event => {
            startX = event.changedTouches[0]?.clientX || 0;
            endX = startX;
        }, { passive: true });

        mainImageElement.addEventListener('touchmove', event => {
            endX = event.changedTouches[0]?.clientX || endX;
        }, { passive: true });

        mainImageElement.addEventListener('touchend', () => {
            const deltaX = endX - startX;
            if (Math.abs(deltaX) < 30) return;
            stepModalImage(deltaX > 0 ? -1 : 1);
        }, { passive: true });
    }

    modal.onkeydown = event => {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            stepModalImage(-1);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            stepModalImage(1);
        }
    };
    
    // Store current service for quote modal
    window.currentService = productName || service;
    
    animateOpenModal(modal);
    setTimeout(() => {
        if (modal && typeof modal.focus === 'function') {
            modal.focus();
        }
    }, 0);
}

function updateModalImage(element) {
    const mainImage = document.getElementById('modalMainImage');
    if (mainImage) {
        const imagePath = element.getAttribute('data-image');
        if (imagePath) {
            mainImage.src = imagePath;
            mainImage.style.background = 'none';
        } else {
            mainImage.style.background = window.getComputedStyle(element).background;
        }
        
        // Remove active class from all thumbs
        document.querySelectorAll('#serviceModal .gallery-thumb').forEach(thumb => {
            thumb.classList.remove('active');
        });
        
        // Add active class to clicked thumb
        element.classList.add('active');

        const nextIndex = Number(element.getAttribute('data-thumb-index') || 0);
        window.currentModalImageIndex = Number.isNaN(nextIndex) ? 0 : nextIndex;
    }
}

function stepModalImage(direction) {
    const thumbs = Array.from(document.querySelectorAll('#serviceModal .gallery-thumb'));
    if (!thumbs.length) return;

    const current = Number(window.currentModalImageIndex || 0);
    const next = (current + direction + thumbs.length) % thumbs.length;
    const target = thumbs[next];
    if (target) updateModalImage(target);
}

function tabLabelToKey(label) {
    const map = {
        'Stickers': 'stickers',
        'PMS': 'pms',
        'Photopaper & Blacklit': 'photopaper',
        'Tarpaulin': 'tarpaulin',
        'Blockout': 'blockout'
    };
    return map[label] || '';
}

function iconForTab(tabKey) {
    const map = {
        stickers: 'fa-tag',
        pms: 'fa-palette',
        photopaper: 'fa-image',
        tarpaulin: 'fa-flag',
        blockout: 'fa-square'
    };
    return map[tabKey] || 'fa-circle';
}

function loadManagedServiceItems() {
    fetch(`src/handlers/manage-content.php?action=get-service-items&_=${Date.now()}`, { cache: 'no-store' })
        .then(response => response.json())
        .then(data => {
            if (!data.success || !Array.isArray(data.data)) {
                return;
            }

            managedServiceItems = data.data;

            ['stickers', 'pms', 'photopaper', 'tarpaulin', 'blockout'].forEach(tabKey => {
                const tabContainer = document.getElementById(`${tabKey}-tab`);
                if (!tabContainer) return;

                const grid = tabContainer.querySelector('.products-showcase-grid');
                if (!grid) return;

                const tabItems = managedServiceItems
                    .filter(item => (item.tab_key || '').toLowerCase() === tabKey)
                    .sort((a, b) => Number(a.display_order || 0) - Number(b.display_order || 0));

                if (!tabItems.length) {
                    grid.innerHTML = `
                        <div class="template-grid-empty" style="grid-column: 1/-1; text-align:center; padding: 28px 16px; border: 2px dashed #cbd5e1; border-radius: 12px; color: #64748b; background:#f8fafc;">
                            No cards yet in this segment. Add cards from the Admin Content Manager.
                        </div>
                    `;
                    return;
                }

                grid.innerHTML = tabItems.map(item => `
                    <div class="product-showcase-card">
                        <div class="card-icon" style="overflow:hidden;">
                            ${item.item_image ? `<img src="${item.item_image}" alt="${item.item_name}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">` : `<i class="fas ${iconForTab(tabKey)}"></i>`}
                        </div>
                        <button class="btn btn-view product-card-label" onclick="openServiceModal('${tabKey}', '${(item.item_name || '').replace(/'/g, "\\'")}', ${item.id})">${item.item_name}</button>
                    </div>
                `).join('');
            });
        })
        .catch(() => {
            // Keep default static cards if API unavailable.
        });
}

function closeServiceModal() {
    const modal = document.getElementById('serviceModal');
    if (modal) {
        modal.onkeydown = null;
    }
    animateCloseModal(modal);
}

function openQuoteModal(service) {
    const title = service || window.currentService || 'Custom Service';
    const quoteForm = document.getElementById('serviceQuoteForm');
    const serviceField = document.getElementById('serviceQuoteService');

    if (quoteForm) {
        quoteForm.reset();
    }

    if (serviceField) {
        serviceField.value = title;
    }
    
    const quoteModal = document.getElementById('quoteModal');
    animateOpenModal(quoteModal);
    
    // Store current service
    window.currentService = service;
}

function openQuoteModalFromDetails() {
    closeServiceModal();
    if (window.currentService) {
        openQuoteModal(window.currentService);
    }
}

function closeQuoteModal() {
    const modal = document.getElementById('quoteModal');
    animateCloseModal(modal);
}

// Show success modal for quote
function showQuoteSuccessModal(message) {
    console.log('📢 Showing success modal with message:', message);
    document.getElementById('successMessage').textContent = message || 'Your quote request has been sent successfully! We\'ll get back to you soon.';
    const modal = document.getElementById('quoteSuccessModal');
    animateOpenModal(modal);
    
    // Auto-close after 5 seconds
    setTimeout(function() {
        closeQuoteSuccessModal();
    }, 5000);
}

// Close success modal
function closeQuoteSuccessModal() {
    const modal = document.getElementById('quoteSuccessModal');
    animateCloseModal(modal);
}

// Show success modal for contact
function showContactSuccessModal(message) {
    console.log('📢 Showing contact success modal with message:', message);
    document.getElementById('contactSuccessMessage').textContent = message || 'Your message has been sent successfully! We\'ll get back to you soon.';
    const modal = document.getElementById('contactSuccessModal');
    animateOpenModal(modal);
    
    // Auto-close after 5 seconds
    setTimeout(function() {
        closeContactSuccessModal();
    }, 5000);
}

// Close contact success modal
function closeContactSuccessModal() {
    const modal = document.getElementById('contactSuccessModal');
    animateCloseModal(modal);
}

// ==========================================
// LOAD DYNAMIC PRODUCTS
// ==========================================
function loadDynamicProducts() {
    const container = document.getElementById('dynamicProductsContainer');
    const grid = document.getElementById('featuredProductsGrid');
    
    if (!grid) return;
    
    fetch(`src/handlers/manage-content.php?action=get-products&_=${Date.now()}`, { cache: 'no-store' })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data && data.data.length > 0) {
                managedProductsForModal = data.data;
                syncDivisionProductsFromAdmin(data.data);

                if (container) container.style.display = 'block';
                
                grid.innerHTML = data.data.map(product => `
                    <div class="product-showcase-card" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; transition: all 0.3s ease;">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; overflow: hidden;">
                            ${product.product_image ? `<img src="${product.product_image}" style="width: 100%; height: 100%; object-fit: cover;">` : '<i class="fas fa-box"></i>'}
                        </div>
                        <h4 style="font-size: 1.2rem; margin-bottom: 10px; color: var(--text-dark);">${product.product_name}</h4>
                        <p style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">${product.product_description || 'Premium product for your needs'}</p>
                        ${product.product_price ? `<p style="font-size: 1.3rem; font-weight: 700; color: var(--primary-color); margin-bottom: 15px;">$${parseFloat(product.product_price).toFixed(2)}</p>` : ''}
                        <a href="#quote" style="display: inline-block; padding: 10px 20px; background: var(--primary-color); color: white; text-decoration: none; border-radius: 6px; transition: all 0.3s ease; font-weight: 600;" onmouseover="this.style.background='var(--primary-dark)'" onmouseout="this.style.background='var(--primary-color)'">
                            Get Quote
                        </a>
                    </div>
                `).join('');
            } else {
                managedProductsForModal = [];
                syncDivisionProductsFromAdmin([]);
                grid.innerHTML = '';
                if (container) container.style.display = 'none';
            }
        })
        .catch(error => {
            console.log('Error loading products:', error);
            managedProductsForModal = [];
            syncDivisionProductsFromAdmin([]);
            if (container) container.style.display = 'none';
        });
}

function syncDivisionProductsFromAdmin(products) {
    if (useCustomProductModalItems) {
        return;
    }

    const mappedItems = Array.isArray(products)
        ? products
            .map(product => {
                const name = (product && product.product_name ? String(product.product_name) : '').trim();
                const detail = (product && product.product_description ? String(product.product_description) : '').trim();
                const rawCategory = (product && product.product_category ? String(product.product_category) : '').trim();

                if (!name) return null;

                return {
                    name,
                    detail: detail || 'Premium printing and branding solution tailored for your campaign goals.',
                    category: normalizeDivisionCategory(rawCategory)
                };
            })
            .filter(Boolean)
        : [];

    divisionDetails.products.items = mappedItems;
}

function applyTextIfPresent(elementId, value) {
    if (!value) return;
    const element = document.getElementById(elementId);
    if (element) {
        element.textContent = value;
    }
}

function escapeHtmlText(value) {
    return String(value || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function applyImageIfPresent(elementId, srcValue) {
    if (!srcValue) return;
    const element = document.getElementById(elementId);
    if (element) {
        element.src = srcValue;
    }
}

function renderAboutStats(items) {
    if (!Array.isArray(items) || !items.length) return;
    const grid = document.getElementById('aboutStatsGrid');
    if (!grid) return;

    const filteredItems = items
        .map(item => ({
            value: (item && item.value ? String(item.value) : '').trim(),
            label: (item && item.label ? String(item.label) : '').trim()
        }))
        .filter(item => item.value && item.label)
        .slice(0, 6);

    if (!filteredItems.length) return;

    grid.innerHTML = filteredItems.map(item => `
        <div class="stat-item">
            <h4>${escapeHtmlText(item.value)}</h4>
            <p>${escapeHtmlText(item.label)}</p>
        </div>
    `).join('');
}

function applyListWithChecks(listId, items) {
    if (!Array.isArray(items) || !items.length) return;
    const list = document.getElementById(listId);
    if (!list) return;

    list.innerHTML = items.map(item => `
        <li><i class="fas fa-check"></i><span>${item}</span></li>
    `).join('');
}

function renderTestimonials(items) {
    if (!Array.isArray(items) || !items.length) return;
    const wrapper = document.getElementById('testimonialsWrapper');
    if (!wrapper) return;

    wrapper.innerHTML = items.map(item => `
        <div class="testimonial-card">
            <div class="testimonial-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p class="testimonial-text">"${item.quote || ''}"</p>
            <div class="testimonial-author">
                <div class="author-avatar" style="overflow: hidden;">
                    ${item.image ? `<img src="${item.image}" alt="${item.name || 'Client'}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">` : '<i class="fas fa-user"></i>'}
                </div>
                <div class="author-info">
                    <h4>${item.name || 'Anonymous'}</h4>
                    <p>${item.role || ''}</p>
                </div>
            </div>
        </div>
    `).join('');
}

function renderFaq(items) {
    if (!Array.isArray(items) || !items.length) return;
    const container = document.getElementById('faqContainer');
    if (!container) return;

    container.innerHTML = items.map(item => `
        <div class="faq-item">
            <div class="faq-question">
                <h3>${item.question || ''}</h3>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="faq-answer">
                <p>${item.answer || ''}</p>
            </div>
        </div>
    `).join('');

    initFAQ();
}

function parseItemsFromPipeText(value) {
    if (!value) return [];
    return value
        .split(/\r?\n/)
        .map(line => line.trim())
        .filter(Boolean)
        .map(line => {
            const parts = line.split('|').map(v => v.trim());
            return { name: parts[0] || '', detail: parts.slice(1).join(' | ') || '' };
        })
        .filter(item => item.name && item.detail);
}

function initAboutSlider(slides = null) {
    const slider = document.getElementById('aboutImageSlider');
    const track = document.getElementById('aboutSliderTrack');
    const dotsContainer = document.getElementById('aboutSliderDots');
    const prevButton = document.getElementById('aboutSliderPrev');
    const nextButton = document.getElementById('aboutSliderNext');
    const counter = document.getElementById('aboutSliderCounter');
    const progressFill = document.getElementById('aboutSliderProgress');
    const AUTOPLAY_MS = 4500;

    if (!slider || !track || !dotsContainer || !prevButton || !nextButton) {
        return;
    }

    slider.setAttribute('tabindex', '0');

    if (aboutSliderController && typeof aboutSliderController.stop === 'function') {
        aboutSliderController.stop();
    }

    const fallbackImage = document.getElementById('aboutMainImage')?.getAttribute('src') || 'public/assets/images/synergy.png';
    const fallbackAlt = document.getElementById('aboutMainImage')?.getAttribute('alt') || 'Synergy Graphics showcase';

    const sourceSlides = Array.isArray(slides) && slides.length
        ? slides
        : [{ image_path: fallbackImage, image_caption: '', image_alt: fallbackAlt }];

    const normalizedSlides = sourceSlides
        .filter(item => item && item.image_path)
        .map((item, index) => ({
            imagePath: item.image_path,
            caption: (item.image_caption || '').trim(),
            alt: (item.image_alt || item.image_caption || `About image ${index + 1}`).trim()
        }));

    if (!normalizedSlides.length) {
        normalizedSlides.push({ imagePath: fallbackImage, caption: '', alt: fallbackAlt });
    }

    track.innerHTML = normalizedSlides.map((slide, index) => `
        <figure class="about-slide ${index === 0 ? 'is-active' : ''} ${slide.caption ? 'has-caption' : ''}">
            <img src="${escapeHtmlText(slide.imagePath)}" alt="${escapeHtmlText(slide.alt)}" class="about-img-logo" loading="lazy">
            <figcaption class="about-slide-caption">${escapeHtmlText(slide.caption || '')}</figcaption>
        </figure>
    `).join('');

    dotsContainer.innerHTML = normalizedSlides.map((_, index) => `
        <button type="button" class="about-slider-dot ${index === 0 ? 'active' : ''}" data-slide-index="${index}" aria-label="Go to slide ${index + 1}"></button>
    `).join('');

    const allSlides = Array.from(track.querySelectorAll('.about-slide'));
    const dots = Array.from(dotsContainer.querySelectorAll('.about-slider-dot'));
    const isSingleSlide = normalizedSlides.length <= 1;
    slider.classList.toggle('single-slide', isSingleSlide);

    let activeIndex = 0;
    let autoplayTimer = null;
    let pointerStartX = 0;
    let pointerCurrentX = 0;
    let pointerActive = false;
    let pointerMoved = false;

    function getRelativeOffset(index, active, total) {
        let offset = index - active;
        if (offset > total / 2) offset -= total;
        if (offset < -total / 2) offset += total;
        return offset;
    }

    function applyCoverflowClasses() {
        allSlides.forEach((slide, idx) => {
            const offset = getRelativeOffset(idx, activeIndex, normalizedSlides.length);
            slide.classList.remove('is-active', 'is-left', 'is-right', 'is-far-left', 'is-far-right', 'is-hidden');

            if (offset === 0) {
                slide.classList.add('is-active');
                return;
            }
            if (offset === -1) {
                slide.classList.add('is-left');
                return;
            }
            if (offset === 1) {
                slide.classList.add('is-right');
                return;
            }
            if (offset === -2) {
                slide.classList.add('is-far-left');
                return;
            }
            if (offset === 2) {
                slide.classList.add('is-far-right');
                return;
            }

            slide.classList.add('is-hidden');
        });
    }

    function refreshProgressAnimation() {
        if (!progressFill) return;
        progressFill.classList.remove('is-animating');
        void progressFill.offsetWidth;
        if (!isSingleSlide && autoplayTimer) {
            progressFill.classList.add('is-animating');
        }
    }

    function setActiveSlide(nextIndex) {
        activeIndex = (nextIndex + normalizedSlides.length) % normalizedSlides.length;
        applyCoverflowClasses();
        dots.forEach((dot, idx) => {
            dot.classList.toggle('active', idx === activeIndex);
        });
        if (counter) {
            counter.textContent = `${activeIndex + 1} / ${normalizedSlides.length}`;
        }
        refreshProgressAnimation();
    }

    function queueNextSlide() {
        autoplayTimer = window.setTimeout(() => {
            setActiveSlide(activeIndex + 1);
            queueNextSlide();
        }, AUTOPLAY_MS);
    }

    function startAutoplay() {
        if (isSingleSlide) return;
        stopAutoplay();
        queueNextSlide();
        refreshProgressAnimation();
    }

    function stopAutoplay() {
        if (autoplayTimer) {
            window.clearTimeout(autoplayTimer);
            autoplayTimer = null;
        }
        if (progressFill) {
            progressFill.classList.remove('is-animating');
        }
    }

    function onKeyDown(event) {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            setActiveSlide(activeIndex - 1);
            startAutoplay();
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            setActiveSlide(activeIndex + 1);
            startAutoplay();
        }
    }

    function onPointerDown(event) {
        pointerActive = true;
        pointerMoved = false;
        pointerStartX = event.clientX || 0;
        pointerCurrentX = pointerStartX;
        slider.classList.add('dragging');
        stopAutoplay();
    }

    function onPointerMove(event) {
        if (!pointerActive) return;
        pointerCurrentX = event.clientX || pointerCurrentX;
        if (Math.abs(pointerCurrentX - pointerStartX) > 6) {
            pointerMoved = true;
        }
    }

    function onPointerEnd() {
        if (!pointerActive) return;
        pointerActive = false;
        slider.classList.remove('dragging');

        const deltaX = pointerCurrentX - pointerStartX;
        const threshold = 34;
        if (Math.abs(deltaX) >= threshold) {
            if (deltaX > 0) {
                setActiveSlide(activeIndex - 1);
            } else {
                setActiveSlide(activeIndex + 1);
            }
        } else if (pointerMoved) {
            setActiveSlide(activeIndex);
        }

        startAutoplay();
    }

    function onVisibilityChange() {
        if (document.hidden) {
            stopAutoplay();
        } else {
            startAutoplay();
        }
    }

    prevButton.onclick = () => {
        setActiveSlide(activeIndex - 1);
        startAutoplay();
    };

    nextButton.onclick = () => {
        setActiveSlide(activeIndex + 1);
        startAutoplay();
    };

    dotsContainer.onclick = (event) => {
        const dot = event.target.closest('[data-slide-index]');
        if (!dot) return;
        setActiveSlide(Number(dot.getAttribute('data-slide-index') || 0));
        startAutoplay();
    };

    slider.onmouseenter = stopAutoplay;
    slider.onmouseleave = startAutoplay;
    slider.onfocus = stopAutoplay;
    slider.onblur = startAutoplay;
    slider.addEventListener('keydown', onKeyDown);
    slider.addEventListener('pointerdown', onPointerDown);
    slider.addEventListener('pointermove', onPointerMove);
    slider.addEventListener('pointerup', onPointerEnd);
    slider.addEventListener('pointercancel', onPointerEnd);
    slider.addEventListener('pointerleave', onPointerEnd);
    document.addEventListener('visibilitychange', onVisibilityChange);

    setActiveSlide(0);
    startAutoplay();

    aboutSliderController = {
        stop() {
            stopAutoplay();
            slider.onmouseenter = null;
            slider.onmouseleave = null;
            slider.onfocus = null;
            slider.onblur = null;
            prevButton.onclick = null;
            nextButton.onclick = null;
            dotsContainer.onclick = null;
            slider.removeEventListener('keydown', onKeyDown);
            slider.removeEventListener('pointerdown', onPointerDown);
            slider.removeEventListener('pointermove', onPointerMove);
            slider.removeEventListener('pointerup', onPointerEnd);
            slider.removeEventListener('pointercancel', onPointerEnd);
            slider.removeEventListener('pointerleave', onPointerEnd);
            document.removeEventListener('visibilitychange', onVisibilityChange);
        }
    };
}

function loadAboutSliderImages(fallbackImagePath = '') {
    fetch(`src/handlers/manage-content.php?action=get-about-slider&_=${Date.now()}`, { cache: 'no-store' })
        .then(response => response.json())
        .then(data => {
            if (!data.success || !Array.isArray(data.data) || !data.data.length) {
                initAboutSlider([{ image_path: fallbackImagePath || 'public/assets/images/synergy.png', image_caption: '' }]);
                return;
            }
            initAboutSlider(data.data);
        })
        .catch(() => {
            initAboutSlider([{ image_path: fallbackImagePath || 'public/assets/images/synergy.png', image_caption: '' }]);
        });
}

function loadManagedPageContent() {
    fetch(`src/handlers/manage-content.php?action=get-content&_=${Date.now()}`, { cache: 'no-store' })
        .then(response => response.json())
        .then(data => {
            if (!data.success || !Array.isArray(data.data)) {
                return;
            }

            const sections = {};
            data.data.forEach(item => {
                if (item && item.section_name) {
                    sections[item.section_name] = item;
                }
            });

            const about = sections.about;
            if (about) {
                applyTextIfPresent('aboutSectionTitle', about.section_title);
                applyTextIfPresent('aboutSectionSubtitle', about.hero_subtitle);
                applyTextIfPresent('aboutLeadTitle', about.hero_title);
                applyTextIfPresent('aboutLeadText', about.section_description);
                applyTextIfPresent('aboutBodyText', about.about_text);

                let customData = {};
                try {
                    customData = about.custom_data ? JSON.parse(about.custom_data) : {};
                } catch {
                    customData = {};
                }
                const fallbackAboutImage = customData.about_image || 'public/assets/images/synergy.png';
                applyTextIfPresent('aboutDescriptionTag', customData.about_description_tag);
                renderAboutStats(customData.about_stats || []);
                loadAboutSliderImages(fallbackAboutImage);
            }

            const video = sections.video;
            if (video) {
                let customData = {};
                try {
                    customData = video.custom_data ? JSON.parse(video.custom_data) : {};
                } catch {
                    customData = {};
                }

                const videoPlayer = document.getElementById('videoRevealPlayer');
                const videoThumb = document.getElementById('videoRevealThumb');
                if (videoPlayer && customData.video_src) {
                    videoPlayer.dataset.videoSrc = customData.video_src;
                    videoPlayer.setAttribute('aria-label', customData.video_description || 'Homepage video reveal');
                    videoPlayer.src = customData.video_src;
                    videoPlayer.load();
                }
                if (videoThumb && customData.video_poster) {
                    videoThumb.src = customData.video_poster;
                }
                if (videoPlayer && !customData.video_poster) {
                    videoPlayer.setAttribute('poster', 'public/assets/images/synergy.png');
                } else if (videoPlayer && customData.video_poster) {
                    videoPlayer.setAttribute('poster', customData.video_poster);
                }
            }

            const products = sections.products;
            if (products) {
                applyTextIfPresent('productsSectionTitle', products.section_title);
                applyTextIfPresent('productsSectionSubtitle', products.hero_subtitle);
                applyTextIfPresent('productsCardTitle', products.hero_title);
                applyTextIfPresent('productsCardText', products.section_description);
                applyTextIfPresent('servicesCardTitle', products.about_text);

                let customData = {};
                try {
                    customData = products.custom_data ? JSON.parse(products.custom_data) : {};
                } catch {
                    customData = {};
                }

                useCustomProductModalItems = false;
                if (customData.products_modal_title) {
                    divisionDetails.products.title = customData.products_modal_title;
                }
                if (customData.products_intro) {
                    divisionDetails.products.intro = customData.products_intro;
                }
                if (customData.products_modal_action_label) {
                    divisionModalState.detailsLabel = customData.products_modal_action_label;
                }
                if (customData.products_modal_items) {
                    const items = parseItemsFromPipeText(customData.products_modal_items);
                    if (items.length) {
                        divisionDetails.products.items = items;
                        useCustomProductModalItems = true;
                    }
                } else if (customData.products_items) {
                    const items = parseItemsFromPipeText(customData.products_items);
                    if (items.length) {
                        divisionDetails.products.items = items;
                        useCustomProductModalItems = true;
                    }
                }
                if (customData.services_intro) {
                    divisionDetails.services.intro = customData.services_intro;
                }
                if (customData.services_items) {
                    const items = parseItemsFromPipeText(customData.services_items);
                    if (items.length) divisionDetails.services.items = items;
                }
            }

            const services = sections.services;
            if (services) {
                applyTextIfPresent('servicesSectionTitle', services.section_title);
                applyTextIfPresent('servicesSectionSubtitle', services.hero_subtitle);
                applyTextIfPresent('servicesCardTitle', services.hero_title);
                applyTextIfPresent('servicesCardText', services.section_description);
            }

            const missionVision = sections['mission-vision'];
            if (missionVision) {
                applyTextIfPresent('missionVisionSectionTitle', missionVision.section_title);

                let customData = {};
                try {
                    customData = missionVision.custom_data ? JSON.parse(missionVision.custom_data) : {};
                } catch {
                    customData = {};
                }

                applyTextIfPresent('missionTitle', customData.mission_title);
                applyTextIfPresent('missionText', customData.mission_text);
                applyTextIfPresent('visionTitle', customData.vision_title);
                applyTextIfPresent('visionText', customData.vision_text);
                applyListWithChecks('missionList', customData.mission_points);
                applyListWithChecks('visionList', customData.vision_points);
            }

            const testimonials = sections.testimonials;
            if (testimonials) {
                applyTextIfPresent('testimonialsSectionTitle', testimonials.section_title);
                applyTextIfPresent('testimonialsSectionSubtitle', testimonials.hero_subtitle);
                let customData = {};
                try {
                    customData = testimonials.custom_data ? JSON.parse(testimonials.custom_data) : {};
                } catch {
                    customData = {};
                }
                renderTestimonials(customData.items || []);
            }

            const faq = sections.faq;
            if (faq) {
                applyTextIfPresent('faqSectionTitle', faq.section_title);
                applyTextIfPresent('faqSectionSubtitle', faq.hero_subtitle);
                let customData = {};
                try {
                    customData = faq.custom_data ? JSON.parse(faq.custom_data) : {};
                } catch {
                    customData = {};
                }
                renderFaq(customData.items || []);
            }

            const cta = sections.cta;
            if (cta) {
                applyTextIfPresent('ctaTitle', cta.section_title);
                applyTextIfPresent('ctaSubtitle', cta.section_description);
                let customData = {};
                try {
                    customData = cta.custom_data ? JSON.parse(cta.custom_data) : {};
                } catch {
                    customData = {};
                }
                applyTextIfPresent('ctaButton', customData.button_text);
            }

            const quote = sections.quote;
            if (quote) {
                applyTextIfPresent('quoteSectionTitle', quote.section_title);
                applyTextIfPresent('quoteSectionSubtitle', quote.section_description);
            }

            const contact = sections.contact;
            if (contact) {
                applyTextIfPresent('contactTitle', contact.section_title);
                applyTextIfPresent('contactSubtitle', contact.section_description);
                applyTextIfPresent('contactHighlight', contact.hero_subtitle);
                let customData = {};
                try {
                    customData = contact.custom_data ? JSON.parse(contact.custom_data) : {};
                } catch {
                    customData = {};
                }
                applyTextIfPresent('contactBadge', customData.badge);
                applyTextIfPresent('contactButtonText', customData.button_text);
                if (customData.contact_logo) {
                    applyImageIfPresent('contactModalLogo', customData.contact_logo);
                }
            }

            const footer = sections.footer;
            if (footer) {
                let customData = {};
                try {
                    customData = footer.custom_data ? JSON.parse(footer.custom_data) : {};
                } catch {
                    customData = {};
                }
                applyTextIfPresent('footerCopyright', customData.copyright);
                if (customData.footer_logo) {
                    applyImageIfPresent('footerLogoImg', customData.footer_logo);
                }
            }

            const branding = sections.branding;
            if (branding) {
                let customData = {};
                try {
                    customData = branding.custom_data ? JSON.parse(branding.custom_data) : {};
                } catch {
                    customData = {};
                }
                applyTextIfPresent('navBrandName', customData.site_brand);
                applyImageIfPresent('navLogoImg', customData.nav_logo);
                applyImageIfPresent('footerLogoImg', customData.footer_logo);
                applyImageIfPresent('contactModalLogo', customData.contact_logo);
            }

            const hero = sections.hero;
            if (hero) {
                const heroTitle = document.getElementById('heroTitle');
                const heroSubtitle = document.querySelector('.hero-subtitle');
                if (heroTitle && hero.hero_title) {
                    heroTitle.innerHTML = hero.hero_title;
                }
                if (heroSubtitle && hero.hero_subtitle) {
                    heroSubtitle.textContent = hero.hero_subtitle;
                }

                let customData = {};
                try {
                    customData = hero.custom_data ? JSON.parse(hero.custom_data) : {};
                } catch {
                    customData = {};
                }
                applyTextIfPresent('heroPrimaryBtn', customData.primary_button_text);
                applyTextIfPresent('heroSecondaryBtn', customData.secondary_button_text);
                if (customData.hero_logo) {
                    applyImageIfPresent('heroLogoImg', customData.hero_logo);
                }
            }
        })
        .catch(() => {
            // Keep default static content if API is unavailable.
            initAboutSlider();
        });
}

// ==========================================
// DIVISION MODAL FUNCTIONS (CONTINUED)
// ==========================================

let divisionDetails = {
    products: {
        title: 'Our Product and Services',
        intro: 'Large-format and branding services tailored for campaigns, events, stores, and fleet promotions.',
        items: [
            { name: 'Billboards', detail: 'High-impact outdoor visuals for major roads and commercial spaces.' },
            { name: 'Banners', detail: 'Durable banners for events, retail promos, and outdoor marketing.' },
            { name: 'Streamers', detail: 'Long-format prints ideal for announcements, festivals, and promos.' },
            { name: 'Front Lit Posters', detail: 'Vibrant poster prints optimized for direct lighting conditions.' },
            { name: 'Backlit Posters', detail: 'Translucent prints designed for lightbox and illuminated display use.' },
            { name: 'Stickers (Outdoor and Indoor)', detail: 'Weather-resistant and indoor variants for labels, walls, and branding.' },
            { name: 'Panaflex Signages', detail: 'Flexible, durable signage material suited for storefront and roadside ads.' },
            { name: 'Wall Murals', detail: 'Large wall graphics for offices, retail spaces, and feature walls.' },
            { name: 'Fleet Van Graphic', detail: 'Mobile branding wraps and decals for delivery and company vehicles.' },
            { name: 'Standees', detail: 'Portable display units for product launches, events, and booths.' },
            { name: 'Promo Booths', detail: 'Custom booth graphics and components for exhibitions and activations.' },
            { name: 'Display Modules and Banner Stands', detail: 'Modular display systems for trade shows and in-store promotions.' }
        ]
    },
    services: {
        title: 'Other Services',
        intro: 'Support services that complete your project from build quality to final on-site execution.',
        items: [
            { name: 'Fabrication Signages', detail: 'Custom-built signage structures and framing based on project specs.' },
            { name: 'Installation and Mounting', detail: 'Professional placement and secure installation for indoor and outdoor media.' }
        ]
    }
};

const divisionModalState = {
    type: 'products',
    items: [],
    filter: 'all',
    detailsLabel: 'View Details',
    observer: null,
    lenis: null,
    rafId: null
};

function normalizeDivisionCategory(rawValue) {
    const value = String(rawValue || '').toLowerCase();
    if (value.includes('outdoor')) return 'outdoor';
    if (value.includes('promo')) return 'promotions';
    return 'printing';
}

function inferDivisionCategory(item) {
    const text = `${item.name || ''} ${item.detail || ''}`.toLowerCase();
    if (text.includes('outdoor') || text.includes('billboard') || text.includes('road') || text.includes('fleet') || text.includes('vehicle')) {
        return 'outdoor';
    }
    if (text.includes('promo') || text.includes('booth') || text.includes('standee') || text.includes('display')) {
        return 'promotions';
    }
    return 'printing';
}

function categoryLabel(category) {
    const labels = {
        all: 'All',
        printing: 'Printing',
        outdoor: 'Outdoor Ads',
        promotions: 'Promotions'
    };
    return labels[category] || 'All';
}

function stopDivisionModalLenis() {
    if (divisionModalState.rafId) {
        cancelAnimationFrame(divisionModalState.rafId);
        divisionModalState.rafId = null;
    }

    if (divisionModalState.lenis && typeof divisionModalState.lenis.destroy === 'function') {
        divisionModalState.lenis.destroy();
    }

    divisionModalState.lenis = null;
}

function startDivisionModalLenis(wrapper) {
    stopDivisionModalLenis();

    if (!wrapper || typeof window.Lenis !== 'function') return;

    divisionModalState.lenis = new window.Lenis({
        wrapper,
        content: wrapper.firstElementChild || wrapper,
        duration: 0.95,
        smoothWheel: true,
        smoothTouch: false,
        wheelMultiplier: 0.9
    });

    const animate = time => {
        if (!divisionModalState.lenis) return;
        divisionModalState.lenis.raf(time);
        divisionModalState.rafId = requestAnimationFrame(animate);
    };

    divisionModalState.rafId = requestAnimationFrame(animate);
}

function updateDivisionScrollEffects() {
    const wrapper = document.getElementById('divisionModalListWrapper');
    const fill = document.getElementById('divisionScrollProgressFill');
    const hero = document.getElementById('divisionModalHero');

    if (!wrapper) return;

    const maxScroll = Math.max(1, wrapper.scrollHeight - wrapper.clientHeight);
    const ratio = Math.min(1, Math.max(0, wrapper.scrollTop / maxScroll));

    if (fill) {
        fill.style.width = `${(ratio * 100).toFixed(1)}%`;
    }

    if (hero) {
        const y = ratio * 12;
        hero.style.transform = `translate3d(0, ${y.toFixed(2)}px, 0)`;
    }
}

function renderDivisionModalItems() {
    const list = document.getElementById('divisionModalList');
    const wrapper = document.getElementById('divisionModalListWrapper');

    if (!list || !wrapper) return;

    const filteredItems = divisionModalState.filter === 'all'
        ? divisionModalState.items
        : divisionModalState.items.filter(item => item.category === divisionModalState.filter);

    if (!filteredItems.length) {
        list.innerHTML = '<article class="division-modal-item is-visible"><div class="division-modal-item-top"><span class="division-modal-item-icon" aria-hidden="true"><i class="fas fa-box-open"></i></span><h4>No items yet</h4></div><p>Add products from Admin Content Management to populate this list.</p></article>';
        wrapper.scrollTop = 0;
        updateDivisionScrollEffects();
        if (divisionModalState.observer) {
            divisionModalState.observer.disconnect();
            divisionModalState.observer = null;
        }
        return;
    }

    const iconClass = divisionModalState.type === 'services' ? 'fa-screwdriver-wrench' : 'fa-print';

    list.innerHTML = filteredItems
        .map((item, index) => {
            const safeName = escapeHtmlText(item.name);
            const safeDetail = escapeHtmlText(item.detail);

            return `
                <article class="division-modal-item is-visible" style="transition-delay:${Math.min(index, 10) * 70}ms;" data-item-index="${index}">
                    <div class="division-modal-item-top">
                        <span class="division-modal-item-icon" aria-hidden="true"><i class="fas ${iconClass}"></i></span>
                        <h4>${safeName}</h4>
                    </div>
                    <p>${safeDetail}</p>
                    <span class="division-modal-item-index">ITEM ${(index + 1).toString().padStart(2, '0')}</span>
                </article>
            `;
        })
        .join('');

    wrapper.scrollTop = 0;
    updateDivisionScrollEffects();

    // Keep cards visible by default to avoid missed reveals on mobile/embedded scrolling.
    if (divisionModalState.observer) {
        divisionModalState.observer.disconnect();
        divisionModalState.observer = null;
    }
}

function renderDivisionModalFilters() {
    const filters = document.getElementById('divisionModalFilters');
    if (!filters) return;

    const categories = ['all', ...new Set(divisionModalState.items.map(item => item.category))];
    filters.innerHTML = categories
        .map(category => `
            <button type="button" class="division-filter-btn ${category === divisionModalState.filter ? 'is-active' : ''}" data-filter="${category}">
                ${categoryLabel(category)}
            </button>
        `)
        .join('');

    filters.onclick = event => {
        const button = event.target.closest('[data-filter]');
        if (!button) return;
        const nextFilter = button.getAttribute('data-filter') || 'all';
        divisionModalState.filter = nextFilter;
        renderDivisionModalFilters();
        renderDivisionModalItems();
    };
}

function openDivisionModal(type) {
    const openModalWithCurrentData = () => {
        const data = divisionDetails[type];
        if (!data) return;

        const modal = document.getElementById('divisionModal');
        const title = document.getElementById('divisionModalTitle');
        const intro = document.getElementById('divisionModalIntro');
        const meta = document.getElementById('divisionModalMeta');
        const list = document.getElementById('divisionModalList');
        const wrapper = document.getElementById('divisionModalListWrapper');

        if (!modal || !title || !list) return;

        title.textContent = data.title;
        if (intro) {
            intro.textContent = data.intro;
        }

        divisionModalState.type = type;
        divisionModalState.filter = 'all';
        const sourceItems = Array.isArray(data.items) ? data.items : [];
        divisionModalState.items = sourceItems.map(item => ({
            ...item,
            category: normalizeDivisionCategory(item.category || inferDivisionCategory(item))
        }));

        if (meta) {
            const typeLabel = type === 'services' ? 'Support Services' : 'Print Solutions';
            meta.innerHTML = `
                <span class="division-modal-meta-pill"><i class="fas fa-layer-group" aria-hidden="true"></i>${typeLabel}</span>
                <span class="division-modal-meta-pill"><i class="fas fa-list-check" aria-hidden="true"></i>${divisionModalState.items.length} Items</span>
            `;
        }

        if (list) {
            list.onclick = null;
        }

        if (wrapper) {
            wrapper.onscroll = updateDivisionScrollEffects;
        }

        renderDivisionModalFilters();
        renderDivisionModalItems();
        startDivisionModalLenis(wrapper);

        animateOpenModal(modal);
    };

    if (type !== 'products') {
        openModalWithCurrentData();
        return;
    }

    fetch(`src/handlers/manage-content.php?action=get-content&section=products&_=${Date.now()}`, { cache: 'no-store' })
        .then(response => response.json())
        .then(payload => {
            if (!payload || !payload.success || !payload.data) {
                return;
            }

            const productsSection = payload.data;
            let customData = {};
            try {
                customData = productsSection.custom_data ? JSON.parse(productsSection.custom_data) : {};
            } catch {
                customData = {};
            }

            useCustomProductModalItems = false;
            if (customData.products_modal_title) {
                divisionDetails.products.title = customData.products_modal_title;
            }
            if (customData.products_intro) {
                divisionDetails.products.intro = customData.products_intro;
            }
            if (customData.products_modal_action_label) {
                divisionModalState.detailsLabel = customData.products_modal_action_label;
            }

            const productsItemsText = customData.products_modal_items || customData.products_items || '';
            const parsedItems = parseItemsFromPipeText(productsItemsText);
            if (parsedItems.length) {
                divisionDetails.products.items = parsedItems;
                useCustomProductModalItems = true;
            }
        })
        .catch(() => {
            // Keep existing in-memory config if request fails.
        })
        .finally(() => {
            openModalWithCurrentData();
        });
}

function closeDivisionModal() {
    const modal = document.getElementById('divisionModal');
    const wrapper = document.getElementById('divisionModalListWrapper');

    if (wrapper) {
        wrapper.onscroll = null;
    }

    if (divisionModalState.observer) {
        divisionModalState.observer.disconnect();
        divisionModalState.observer = null;
    }

    stopDivisionModalLenis();

    if (!modal) return;
    animateCloseModal(modal);
}

// Close modals when clicking outside - Consolidated function
window.addEventListener('click', function(event) {
    const modals = {
        'serviceModal': closeServiceModal,
        'quoteModal': closeQuoteModal,
        'divisionModal': closeDivisionModal,
        'contactModal': closeContactModal,
        'legalModal': closeLegalModal
    };
    
    for (const [modalId, closeFunc] of Object.entries(modals)) {
        const modal = document.getElementById(modalId);
        if (event.target === modal || (event.target && event.target.classList && event.target.classList.contains('contact-modal-overlay'))) {
            closeFunc();
        }
    }
});

// Contact modal functions - Using consistent animate pattern
function openContactModal() {
    const modal = document.getElementById('contactModal');
    animateOpenModal(modal);
}

function closeContactModal() {
    const modal = document.getElementById('contactModal');
    animateCloseModal(modal);
}

function openLegalModal(type = 'privacy') {
    const modal = document.getElementById('legalModal');
    const title = document.getElementById('legalModalTitle');
    const body = document.getElementById('legalModalBody');
    if (!modal || !title || !body) return;

    const content = {
        privacy: {
            title: 'Privacy Policy',
            body: `
                <p><strong>Effective Date:</strong> April 4, 2026</p>
                <p>Synergy Graphics Co. respects your privacy. This policy describes how we collect, use, and protect your information when you use our website and request our services.</p>
                <h3>Information We Collect</h3>
                <p>We may collect your name, email address, phone number, company details, and project requirements through contact and quote forms.</p>
                <h3>How We Use Your Information</h3>
                <p>We use your data to respond to inquiries, prepare quotations, provide customer support, and improve service quality.</p>
                <h3>Data Sharing</h3>
                <p>We do not sell your personal information. We only share data with trusted providers when required for service delivery or legal compliance.</p>
                <h3>Data Security</h3>
                <p>We apply reasonable technical and organizational safeguards to protect your data from unauthorized access, disclosure, or misuse.</p>
                <h3>Your Rights</h3>
                <p>You may request access, correction, or deletion of your personal information by contacting our team.</p>
            `
        },
        terms: {
            title: 'Terms of Service',
            body: `
                <p><strong>Effective Date:</strong> April 4, 2026</p>
                <p>By accessing this website and submitting requests, you agree to these terms.</p>
                <h3>Use of Website</h3>
                <p>You agree to use this site for lawful business inquiries only and provide accurate information in submitted forms.</p>
                <h3>Quotations and Orders</h3>
                <p>All quotes are subject to validation of specifications, material availability, and final project scope before confirmation.</p>
                <h3>Intellectual Property</h3>
                <p>Website content, branding, and design assets are owned by Synergy Graphics Co. and may not be reused without permission.</p>
                <h3>Limitation of Liability</h3>
                <p>We are not liable for indirect or consequential damages arising from use of the website or service delays beyond reasonable control.</p>
                <h3>Policy Updates</h3>
                <p>We may update these terms from time to time. Continued use of the website means you accept any updated terms.</p>
            `
        }
    };

    const selected = content[type] || content.privacy;
    title.textContent = selected.title;
    body.innerHTML = selected.body;
    animateOpenModal(modal);
}

function closeLegalModal() {
    const modal = document.getElementById('legalModal');
    animateCloseModal(modal);
}
