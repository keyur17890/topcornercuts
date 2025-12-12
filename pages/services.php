<?php
/**
 * TopCorner Cuts - Services Page
 * Detailed service offerings
 */

$page_title = 'Our Services - Football Highlight Videos | TopCorner Cuts';
$page_description = 'Professional football highlight video services - match highlights, recruitment videos, trial tapes, social media reels, and coaching analysis. Perfect for players at all levels.';
$canonical_url = SITE_URL . '/pages/services.php';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="section bg-gradient" style="padding-top: calc(var(--header-height) + var(--spacing-3xl));">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">What We Offer</span>
            <h1>Professional Video Services for Every Player</h1>
            <p style="color: var(--color-gray-300);">From match highlights to recruitment videos - we've got everything you need to showcase your talent.</p>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="section" id="highlights">
    <div class="container">
        <div class="contact-grid">
            <div class="reveal">
                <span class="section-label">Most Popular</span>
                <h2>Match Highlight Videos</h2>
                <p>Our signature service. We take your raw match footage and transform it into a professional highlight reel that showcases your best moments, skills, and game intelligence.</p>
                <ul style="margin: var(--spacing-lg) 0;">
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Best plays & key moments extracted
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Professional color grading
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Smooth transitions & effects
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Background music selection
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Player info overlay
                    </li>
                </ul>
                <a href="/pages/pricing.php" class="btn btn-primary">View Pricing</a>
            </div>
            <div class="reveal">
                <img src="<?php echo asset_url('images/service-highlights.jpg'); ?>" alt="Match Highlight Video Service" style="border-radius: var(--radius-xl); width: 100%;" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Recruitment Videos -->
<section class="section bg-light" id="recruitment">
    <div class="container">
        <div class="contact-grid" style="direction: rtl;">
            <div class="reveal" style="direction: ltr;">
                <span class="section-label">For Serious Players</span>
                <h2>Recruitment & Trial Videos</h2>
                <p>Specifically formatted for scout evaluation and college recruitment. We know exactly what decision-makers look for and structure your video accordingly.</p>
                <ul style="margin: var(--spacing-lg) 0;">
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Scout-preferred format
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Full player bio & stats
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Position-specific highlights
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        US college format available
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Contact info integration
                    </li>
                </ul>
                <a href="/pages/contact.php?service=recruitment" class="btn btn-primary">Enquire Now</a>
            </div>
            <div class="reveal" style="direction: ltr;">
                <img src="<?php echo asset_url('images/service-recruitment.jpg'); ?>" alt="Recruitment Video Service" style="border-radius: var(--radius-xl); width: 100%;" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Trial Tapes -->
<section class="section" id="trial">
    <div class="container">
        <div class="contact-grid">
            <div class="reveal">
                <span class="section-label">Quick Turnaround</span>
                <h2>Trial Tapes</h2>
                <p>Got a trial coming up? We create concise, impactful videos that coaches can quickly review. Perfect for last-minute trial preparations.</p>
                <ul style="margin: var(--spacing-lg) 0;">
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        2-3 minute focused edit
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        24-hour rush delivery available
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Easy to share via WhatsApp/email
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Academy-specific formatting
                    </li>
                </ul>
                <a href="/pages/contact.php?service=trial" class="btn btn-primary">Get Trial Tape</a>
            </div>
            <div class="reveal">
                <img src="<?php echo asset_url('images/service-trial.jpg'); ?>" alt="Trial Tape Service" style="border-radius: var(--radius-xl); width: 100%;" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Social Media Reels -->
<section class="section bg-light" id="social">
    <div class="container">
        <div class="contact-grid" style="direction: rtl;">
            <div class="reveal" style="direction: ltr;">
                <span class="section-label">Build Your Brand</span>
                <h2>Social Media Reels</h2>
                <p>Vertical format videos optimized for Instagram Reels, YouTube Shorts, and TikTok. Build your online presence and attract scouts through social media.</p>
                <ul style="margin: var(--spacing-lg) 0;">
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        9:16 vertical format
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Trending music & effects
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Platform-optimized
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Viral-ready editing style
                    </li>
                </ul>
                <a href="/pages/contact.php?service=social" class="btn btn-primary">Order Reels</a>
            </div>
            <div class="reveal" style="direction: ltr;">
                <img src="<?php echo asset_url('images/service-social.jpg'); ?>" alt="Social Media Reels Service" style="border-radius: var(--radius-xl); width: 100%;" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Coaching Analysis -->
<section class="section" id="coaching">
    <div class="container">
        <div class="contact-grid">
            <div class="reveal">
                <span class="section-label">For Coaches & Academies</span>
                <h2>Match Analysis Videos</h2>
                <p>Detailed tactical breakdowns for coaches and academies. Help your players improve by analyzing their performance with professional video analysis.</p>
                <ul style="margin: var(--spacing-lg) 0;">
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Tactical movement tracking
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Annotations & drawings
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Slow-motion breakdowns
                    </li>
                    <li style="display: flex; align-items: center; gap: var(--spacing-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Team & individual analysis
                    </li>
                </ul>
                <a href="/pages/contact.php?service=analysis" class="btn btn-primary">Contact for Quote</a>
            </div>
            <div class="reveal">
                <img src="<?php echo asset_url('images/service-analysis.jpg'); ?>" alt="Match Analysis Service" style="border-radius: var(--radius-xl); width: 100%;" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Position-Specific Section -->
<section class="section bg-dark">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">Specialized Editing</span>
            <h2>We Know Every Position</h2>
            <p style="color: var(--color-gray-300);">Different positions require different highlights. We edit your video to showcase exactly what scouts look for.</p>
        </div>

        <div class="features-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
            <div class="feature-card reveal">
                <div class="feature-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
                </div>
                <h3>Goalkeepers</h3>
                <p>Shot-stopping, distribution, commanding area, communication, one-on-ones, reflexes, positioning.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Defenders</h3>
                <p>Tackling, interceptions, aerial duels, positioning, passing range, leadership, recovery runs.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                </div>
                <h3>Midfielders</h3>
                <p>Vision, passing, ball control, pressing, creativity, set-pieces, work rate, game intelligence.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </div>
                <h3>Forwards</h3>
                <p>Goals, assists, movement, finishing, dribbling, pace, hold-up play, pressing from front.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <h2>Not Sure Which Service You Need?</h2>
            <p>No problem! Contact us and we'll recommend the best option based on your goals.</p>
            <div class="cta-buttons" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Free Consultation</a>
                <a href="/pages/pricing.php" class="btn btn-outline btn-lg">View Pricing</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
