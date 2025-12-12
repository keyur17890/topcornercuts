<?php
/**
 * TopCorner Cuts - Home Page
 * Main landing page with hero, features, pricing preview, testimonials
 */

$page_title = 'TopCorner Cuts - Professional Football Highlight Videos for Players & Coaches';
$page_description = 'Get professional football highlight videos that showcase your skills. Perfect for trials, scouts & college recruitment. Trusted by 500+ players across India. Starting at ₹2,999.';
$page_keywords = 'football highlights, soccer highlights, player recruitment video, football trial video, sports video editing, highlight reel, football scouts';

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                Trusted by 500+ Players Across India
            </span>
            <h1 class="hero-title">
                Your Skills Deserve to Be <span class="highlight">Seen</span>
            </h1>
            <p class="hero-subtitle">
                Professional highlight videos that help you get noticed by scouts, coaches, and college recruiters. Stand out from the crowd with cinematic edits.
            </p>
            <div class="hero-cta">
                <a href="/pages/pricing.php" class="btn btn-primary btn-lg">
                    View Packages
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="/pages/portfolio.php" class="btn btn-white btn-lg">Watch Samples</a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number" data-count="500">500+</span>
                    <span class="stat-label">Videos Created</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="150">150+</span>
                    <span class="stat-label">Players Signed</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number" data-count="48">48hr</span>
                    <span class="stat-label">Fast Delivery</span>
                </div>
            </div>
        </div>

        <!-- Video Preview -->
        <div class="hero-video-wrapper reveal">
            <div class="video-thumbnail" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/video-thumbnail.jpg'); ?>" alt="Watch our sample highlight video" loading="lazy">
                <button class="play-button" aria-label="Play video">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Video Overlay -->
<div class="video-overlay" id="video-overlay">
    <div class="video-container" id="video-container"></div>
    <button class="video-close" id="video-close" aria-label="Close video">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
    </button>
</div>

<!-- Trust Section -->
<section class="trust-section">
    <div class="container">
        <div class="trust-grid">
            <div class="trust-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>100% Secure Payments</span>
            </div>
            <div class="trust-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                <span>48-Hour Delivery</span>
            </div>
            <div class="trust-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span>Unlimited Revisions</span>
            </div>
            <div class="trust-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span>Money Back Guarantee</span>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Why TopCorner Cuts?</span>
            <h2>We Help Players Get Noticed</h2>
            <p>Our highlight videos have helped 150+ players get signed to academies, clubs, and college teams across India and abroad.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                </div>
                <h3>Cinematic Quality</h3>
                <p>Professional-grade editing with smooth transitions, color grading, and effects that make your skills pop.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h3>Fast Turnaround</h3>
                <p>Get your highlight video within 48-72 hours. Rush delivery available for urgent trials.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Scout-Ready Format</h3>
                <p>Videos formatted exactly how scouts and coaches want to see them - clear, concise, and impactful.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                </div>
                <h3>Multi-Platform Ready</h3>
                <p>Get your video in formats perfect for YouTube, Instagram, WhatsApp, and email - all included.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <h3>Personal Consultation</h3>
                <p>We discuss your goals, target clubs, and playing style before editing to create the perfect video.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Privacy Protected</h3>
                <p>Your footage stays confidential. We never share or use your videos without explicit permission.</p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Simple Process</span>
            <h2>How It Works</h2>
            <p>Getting your professional highlight video is easy. Just follow these 4 simple steps.</p>
        </div>

        <div class="steps-grid">
            <div class="step-card reveal">
                <h3>Send Your Footage</h3>
                <p>Upload your match recordings via Google Drive, WeTransfer, or WhatsApp. Any quality works!</p>
            </div>

            <div class="step-card reveal">
                <h3>Quick Consultation</h3>
                <p>We'll discuss your position, strengths, and which clips to highlight. 15-min call or chat.</p>
            </div>

            <div class="step-card reveal">
                <h3>We Edit Magic</h3>
                <p>Our editors create a cinematic highlight reel showcasing your best moments and skills.</p>
            </div>

            <div class="step-card reveal">
                <h3>Get Your Video</h3>
                <p>Receive your polished video in 48-72 hours. Request unlimited revisions until perfect!</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Preview Section -->
<section class="section bg-gradient">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">Transparent Pricing</span>
            <h2>Choose Your Package</h2>
            <p style="color: var(--color-gray-300);">No hidden fees. Pick the package that fits your needs and budget.</p>
        </div>

        <div class="pricing-grid">
            <!-- Starter Package -->
            <div class="pricing-card reveal">
                <div class="pricing-header">
                    <div class="pricing-tier">Starter</div>
                    <div class="pricing-price"><?php echo format_price(PRICE_STARTER); ?></div>
                    <p class="pricing-desc">Perfect for beginners</p>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Up to 3 minutes video
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Basic color correction
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Background music
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Player name & position overlay
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        2 revision rounds
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        72-hour delivery
                    </li>
                </ul>
                <a href="/pages/contact.php?package=starter" class="btn btn-outline btn-block">Get Started</a>
            </div>

            <!-- Pro Package -->
            <div class="pricing-card featured reveal">
                <span class="pricing-badge">Most Popular</span>
                <div class="pricing-header">
                    <div class="pricing-tier">Pro</div>
                    <div class="pricing-price"><?php echo format_price(PRICE_PRO); ?></div>
                    <p class="pricing-desc">Best for serious players</p>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Up to 5 minutes video
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Advanced color grading
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Custom intro & outro
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Slow-motion highlights
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Stats & bio overlay
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Unlimited revisions
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        48-hour delivery
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Instagram Reel version
                    </li>
                </ul>
                <a href="/pages/contact.php?package=pro" class="btn btn-primary btn-block">Get Started</a>
            </div>

            <!-- Elite Package -->
            <div class="pricing-card reveal">
                <div class="pricing-header">
                    <div class="pricing-tier">Elite</div>
                    <div class="pricing-price"><?php echo format_price(PRICE_ELITE); ?></div>
                    <p class="pricing-desc">For professional trials</p>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Up to 8 minutes video
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Cinematic color grading
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Premium motion graphics
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Multiple angle edits
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Full player profile video
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        24-hour priority delivery
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        All social media formats
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        1-on-1 strategy call
                    </li>
                </ul>
                <a href="/pages/contact.php?package=elite" class="btn btn-outline btn-block">Get Started</a>
            </div>
        </div>

        <p class="text-center mt-xl" style="color: var(--color-gray-400);">
            <a href="/pages/pricing.php" style="color: var(--color-primary-light);">View detailed comparison →</a>
        </p>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Success Stories</span>
            <h2>What Players Say About Us</h2>
            <p>Real feedback from real players who got results with our highlight videos.</p>
        </div>

        <div class="pricing-grid">
            <div class="testimonial-card reveal">
                <div class="star-rating">
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                </div>
                <p class="testimonial-quote">The video helped me get selected for Bengaluru FC youth trials. The editing was exactly what the scouts wanted to see. Best investment for my football career!</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">
                        <img src="<?php echo asset_url('images/testimonial-1.jpg'); ?>" alt="Arjun M." loading="lazy">
                    </div>
                    <div class="testimonial-info">
                        <h4>Arjun M.</h4>
                        <p>Midfielder, Age 17 • Bangalore</p>
                    </div>
                </div>
            </div>

            <div class="testimonial-card reveal">
                <div class="star-rating">
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                </div>
                <p class="testimonial-quote">Sent my video to a college in USA and got a scholarship offer! TopCorner understood exactly what American coaches look for. Highly recommend!</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">
                        <img src="<?php echo asset_url('images/testimonial-2.jpg'); ?>" alt="Priya S." loading="lazy">
                    </div>
                    <div class="testimonial-info">
                        <h4>Priya S.</h4>
                        <p>Forward, Age 19 • Mumbai</p>
                    </div>
                </div>
            </div>

            <div class="testimonial-card reveal">
                <div class="star-rating">
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                    <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                </div>
                <p class="testimonial-quote">As a goalkeeper, I needed specific saves highlighted. They nailed it! Clean edits, professional look, and delivered in just 2 days. Worth every rupee.</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">
                        <img src="<?php echo asset_url('images/testimonial-3.jpg'); ?>" alt="Rahul K." loading="lazy">
                    </div>
                    <div class="testimonial-info">
                        <h4>Rahul K.</h4>
                        <p>Goalkeeper, Age 16 • Delhi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Preview Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Our Work</span>
            <h2>Recent Highlight Videos</h2>
            <p>Check out some of our latest work across different positions.</p>
        </div>

        <div class="portfolio-grid">
            <div class="portfolio-item reveal" data-category="mid">
                <img src="<?php echo asset_url('images/portfolio-1.jpg'); ?>" alt="Midfielder Highlight Video" loading="lazy">
                <span class="portfolio-tag">MID</span>
                <div class="portfolio-overlay">
                    <h3>Vikram S. - Central Midfielder</h3>
                    <p>Elite Package • I-League Academy</p>
                </div>
            </div>

            <div class="portfolio-item reveal" data-category="fw">
                <img src="<?php echo asset_url('images/portfolio-2.jpg'); ?>" alt="Forward Highlight Video" loading="lazy">
                <span class="portfolio-tag">FW</span>
                <div class="portfolio-overlay">
                    <h3>Ananya R. - Striker</h3>
                    <p>Pro Package • College Recruitment</p>
                </div>
            </div>

            <div class="portfolio-item reveal" data-category="gk">
                <img src="<?php echo asset_url('images/portfolio-3.jpg'); ?>" alt="Goalkeeper Highlight Video" loading="lazy">
                <span class="portfolio-tag">GK</span>
                <div class="portfolio-overlay">
                    <h3>Deepak M. - Goalkeeper</h3>
                    <p>Pro Package • ISL Youth Team</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-xl">
            <a href="/pages/portfolio.php" class="btn btn-primary btn-lg">View All Work</a>
        </div>
    </div>
</section>

<!-- FAQ Preview Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Got Questions?</span>
            <h2>Frequently Asked Questions</h2>
        </div>

        <div class="faq-list">
            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    What video format should I send my footage in?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        We accept any format - MP4, MOV, MKV, even phone recordings! The quality of your footage doesn't need to be perfect. As long as we can see your plays clearly, we can work with it. Upload via Google Drive, WeTransfer, or WhatsApp.
                    </div>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    How long does it take to get my video?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        Standard delivery is 48-72 hours depending on your package. Elite package gets 24-hour priority delivery. Need it faster? Let us know - we offer rush delivery for urgent trials at an additional cost.
                    </div>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    Can I request changes after receiving the video?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        Absolutely! Starter package includes 2 revision rounds. Pro and Elite packages include unlimited revisions until you're 100% satisfied. We want your video to be perfect.
                    </div>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    Do you work with goalkeepers and defenders too?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        Yes! We create specialized highlight videos for all positions - Goalkeepers, Defenders, Midfielders, and Forwards. Each position requires different highlights, and we know exactly what scouts look for in each role.
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-xl">
            <a href="/pages/faq.php" class="btn btn-outline">View All FAQs</a>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="section bg-dark">
    <div class="container">
        <div class="section-header reveal">
            <h2>Ready to Take Your Career to the Next Level?</h2>
            <p style="color: var(--color-gray-300);">Join 500+ players who got noticed with professional highlight videos.</p>
            <div class="hero-cta" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Started Now</a>
                <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>?text=Hi!%20I%27m%20interested%20in%20getting%20a%20highlight%20video." class="btn btn-white btn-lg" target="_blank" rel="noopener">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<script>
    // Initialize counter animation on page load
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof animateCounters === 'function') {
            animateCounters();
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>
