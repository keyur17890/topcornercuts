<?php
/**
 * TopCorner Cuts - About Page
 * Company story, mission, and team
 */

$page_title = 'About Us - TopCorner Cuts | Our Story & Mission';
$page_description = 'Learn about TopCorner Cuts - India\'s leading football highlight video service. Discover our story, mission, and the team behind 500+ successful player videos.';
$canonical_url = SITE_URL . '/pages/about.php';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="section bg-gradient" style="padding-top: calc(var(--header-height) + var(--spacing-3xl));">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">Our Story</span>
            <h1>We're on a Mission to Help Every Talented Player Get Noticed</h1>
            <p style="color: var(--color-gray-300);">From passionate footballers to professional video editors - here's how TopCorner Cuts was born.</p>
        </div>
    </div>
</section>

<!-- Story Section -->
<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div class="reveal">
                <h2>The Problem We Saw</h2>
                <p>In India, thousands of talented footballers never get the opportunity they deserve. Not because they lack skills, but because they lack visibility. Scouts can't watch every local match. Coaches can't travel to every tournament.</p>
                <p>We saw players with incredible talent struggle to get noticed simply because they didn't have a professional way to showcase their abilities. Meanwhile, players with access to expensive video production had a massive advantage.</p>
                <p><strong>That didn't seem fair to us.</strong></p>
            </div>
            <div class="reveal">
                <img src="<?php echo asset_url('images/about-story.jpg'); ?>" alt="Football players training" style="border-radius: var(--radius-xl); width: 100%;" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Solution Section -->
<section class="section bg-light">
    <div class="container">
        <div class="contact-grid" style="direction: rtl;">
            <div class="reveal" style="direction: ltr;">
                <h2>Our Solution</h2>
                <p>TopCorner Cuts was founded in 2022 by a team of football enthusiasts and video professionals. Our goal was simple: make professional highlight videos accessible and affordable for every aspiring footballer in India.</p>
                <p>We studied what scouts actually look for. We learned the formats that colleges abroad prefer. We developed editing techniques that highlight player strengths effectively.</p>
                <p>Today, we've helped <strong>500+ players</strong> create highlight videos that have led to academy trials, club signings, and college scholarships - both in India and internationally.</p>
            </div>
            <div class="reveal" style="direction: ltr;">
                <img src="<?php echo asset_url('images/about-solution.jpg'); ?>" alt="Video editing process" style="border-radius: var(--radius-xl); width: 100%;" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Our Impact</span>
            <h2>Numbers That Matter</h2>
        </div>

        <div class="hero-stats" style="max-width: 800px; margin: 0 auto; border-top: none; padding-top: 0;">
            <div class="stat-item reveal">
                <span class="stat-number">500+</span>
                <span class="stat-label">Videos Created</span>
            </div>
            <div class="stat-item reveal">
                <span class="stat-number">150+</span>
                <span class="stat-label">Players Signed</span>
            </div>
            <div class="stat-item reveal">
                <span class="stat-number">25+</span>
                <span class="stat-label">Cities Served</span>
            </div>
            <div class="stat-item reveal">
                <span class="stat-number">4.9★</span>
                <span class="stat-label">Average Rating</span>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">What We Stand For</span>
            <h2>Our Core Values</h2>
        </div>

        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <h3>Quality First</h3>
                <p>Every video we create meets professional standards. We never compromise on quality, regardless of the package you choose.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <h3>Honesty Always</h3>
                <p>Transparent pricing, realistic expectations, and honest feedback. We'll tell you what works and what doesn't.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Player-Centric</h3>
                <p>Your success is our success. We genuinely care about helping you achieve your football dreams.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Meet The Team</span>
            <h2>The People Behind TopCorner Cuts</h2>
            <p>Football lovers + Video experts = Your perfect highlight video</p>
        </div>

        <div class="pricing-grid">
            <div class="testimonial-card reveal" style="text-align: center;">
                <div class="testimonial-avatar" style="width: 100px; height: 100px; margin: 0 auto var(--spacing-lg);">
                    <img src="<?php echo asset_url('images/team-1.jpg'); ?>" alt="Rohan Kapoor" loading="lazy">
                </div>
                <h3 style="margin-bottom: var(--spacing-xs);">Rohan Kapoor</h3>
                <p class="text-muted" style="margin-bottom: var(--spacing-md);">Founder & Head Editor</p>
                <p style="font-size: var(--font-size-sm);">Former academy player turned video editor. 8+ years of experience in sports video production.</p>
            </div>

            <div class="testimonial-card reveal" style="text-align: center;">
                <div class="testimonial-avatar" style="width: 100px; height: 100px; margin: 0 auto var(--spacing-lg);">
                    <img src="<?php echo asset_url('images/team-2.jpg'); ?>" alt="Sneha Reddy" loading="lazy">
                </div>
                <h3 style="margin-bottom: var(--spacing-xs);">Sneha Reddy</h3>
                <p class="text-muted" style="margin-bottom: var(--spacing-md);">Creative Director</p>
                <p style="font-size: var(--font-size-sm);">Award-winning motion graphics designer with a passion for making players shine.</p>
            </div>

            <div class="testimonial-card reveal" style="text-align: center;">
                <div class="testimonial-avatar" style="width: 100px; height: 100px; margin: 0 auto var(--spacing-lg);">
                    <img src="<?php echo asset_url('images/team-3.jpg'); ?>" alt="Amit Singh" loading="lazy">
                </div>
                <h3 style="margin-bottom: var(--spacing-xs);">Amit Singh</h3>
                <p class="text-muted" style="margin-bottom: var(--spacing-md);">Player Relations</p>
                <p style="font-size: var(--font-size-sm);">Licensed football coach who understands what scouts and academies look for in players.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section bg-gradient">
    <div class="container">
        <div class="section-header reveal">
            <h2>Ready to Work With Us?</h2>
            <p style="color: var(--color-gray-300);">Let's create a highlight video that gets you noticed.</p>
            <div class="cta-buttons" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Started</a>
                <a href="/pages/portfolio.php" class="btn btn-white btn-lg">See Our Work</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
