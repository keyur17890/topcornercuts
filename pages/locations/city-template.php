<?php
/**
 * TopCorner Cuts - City Landing Page Template
 * This is a template file - copy and customize for each city
 *
 * Variables to customize:
 * - $city_name: City name (e.g., "Mumbai")
 * - $city_slug: URL-friendly name (e.g., "mumbai")
 * - $state_name: State name (e.g., "Maharashtra")
 * - $local_clubs: Array of local football clubs/academies
 * - $local_stats: Local statistics
 */

// Example: For Mumbai
$city_name = "Mumbai";
$city_slug = "mumbai";
$state_name = "Maharashtra";
$region = "Western India";

// Local clubs and academies
$local_clubs = [
    "Mumbai City FC Youth",
    "AIFF Elite Academy",
    "DSK Shivajians Academy",
    "Mumbai FC Youth",
    "Kenkre FC Academy",
    "Air India FC"
];

// Local statistics
$local_players_helped = 85;
$local_success_stories = 28;

// Page meta
$page_title = "Football Highlight Videos in {$city_name} | TopCorner Cuts";
$page_description = "Professional football highlight videos for players in {$city_name}, {$state_name}. Get noticed by scouts at {$local_clubs[0]}, {$local_clubs[1]} and more. Starting at ₹2,999.";
$page_keywords = "football highlights {$city_name}, soccer highlights {$city_name}, player recruitment video {$city_name}, football trial video {$state_name}";
$canonical_url = SITE_URL . "/pages/locations/{$city_slug}.php";

require_once __DIR__ . '/../../includes/header.php';
?>

<!-- Schema.org LocalBusiness Markup -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "TopCorner Cuts - <?php echo $city_name; ?>",
    "description": "Professional football highlight video services in <?php echo $city_name; ?>",
    "url": "<?php echo $canonical_url; ?>",
    "telephone": "<?php echo SITE_PHONE; ?>",
    "areaServed": {
        "@type": "City",
        "name": "<?php echo $city_name; ?>"
    },
    "priceRange": "₹₹"
}
</script>

<!-- Hero Section -->
<section class="section bg-gradient" style="padding-top: calc(var(--header-height) + var(--spacing-3xl));">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">📍 Serving <?php echo $city_name; ?></span>
            <h1>Football Highlight Videos in <?php echo $city_name; ?></h1>
            <p style="color: var(--color-gray-300);">Professional highlight videos that help <?php echo $city_name; ?> players get noticed by scouts, academies, and college recruiters. We've helped <?php echo $local_players_helped; ?>+ players from <?php echo $city_name; ?> achieve their football dreams.</p>
            <div class="hero-cta" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Your Highlight Video</a>
                <a href="/pages/portfolio.php" class="btn btn-white btn-lg">View Sample Videos</a>
            </div>
        </div>
    </div>
</section>

<!-- Local Stats -->
<section class="section">
    <div class="container">
        <div class="hero-stats reveal" style="max-width: 600px; margin: 0 auto; border-top: none;">
            <div class="stat-item">
                <span class="stat-number"><?php echo $local_players_helped; ?>+</span>
                <span class="stat-label"><?php echo $city_name; ?> Players Helped</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo $local_success_stories; ?>+</span>
                <span class="stat-label">Academy Selections</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">4.9★</span>
                <span class="stat-label">Average Rating</span>
            </div>
        </div>
    </div>
</section>

<!-- Why Players in [City] Choose Us -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Why <?php echo $city_name; ?> Players Choose Us</span>
            <h2>We Know the <?php echo $region; ?> Football Scene</h2>
            <p>Our team understands what local clubs and academies look for in player highlight videos.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <h3>Local Knowledge</h3>
                <p>We know what <?php echo $city_name; ?> clubs like <?php echo $local_clubs[0]; ?> and <?php echo $local_clubs[1]; ?> look for in players.</p>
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
                <h3>Proven Results</h3>
                <p><?php echo $local_success_stories; ?>+ <?php echo $city_name; ?> players have secured academy spots using our videos.</p>
            </div>
        </div>
    </div>
</section>

<!-- Local Clubs Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Target Opportunities</span>
            <h2>Popular Clubs & Academies in <?php echo $city_name; ?></h2>
            <p>Our highlight videos are formatted to match what these clubs look for.</p>
        </div>

        <div class="pricing-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <?php foreach ($local_clubs as $club): ?>
            <div class="feature-card reveal" style="text-align: center; padding: var(--spacing-lg);">
                <h4 style="margin-bottom: 0;"><?php echo $club; ?></h4>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Local Success Story -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Success Story</span>
            <h2>From <?php echo $city_name; ?> to Academy Selection</h2>
        </div>

        <div class="testimonial-card reveal" style="max-width: 700px; margin: 0 auto;">
            <div class="star-rating">
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            </div>
            <p class="testimonial-quote">I was playing local leagues in <?php echo $city_name; ?> with no visibility. TopCorner Cuts created a highlight video from my MDFA matches. Within 2 weeks, I got calls from 3 academies. Now I'm training with <?php echo $local_clubs[0]; ?>!</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">
                    <img src="<?php echo asset_url('images/testimonial-local.jpg'); ?>" alt="Local Player" loading="lazy">
                </div>
                <div class="testimonial-info">
                    <h4>Aryan S.</h4>
                    <p>Midfielder, Age 16 • <?php echo $city_name; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Affordable Pricing</span>
            <h2>Packages for <?php echo $city_name; ?> Players</h2>
            <p>Same professional quality, no matter where you play in <?php echo $state_name; ?>.</p>
        </div>

        <div class="pricing-grid">
            <div class="pricing-card reveal">
                <div class="pricing-header">
                    <div class="pricing-tier">Starter</div>
                    <div class="pricing-price"><?php echo format_price(PRICE_STARTER); ?></div>
                    <p class="pricing-desc">Perfect for beginners</p>
                </div>
                <ul class="pricing-features">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Up to 3 min video</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Basic editing</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> 72hr delivery</li>
                </ul>
                <a href="/pages/contact.php?package=starter" class="btn btn-outline btn-block">Get Started</a>
            </div>

            <div class="pricing-card featured reveal">
                <span class="pricing-badge">Most Popular</span>
                <div class="pricing-header">
                    <div class="pricing-tier">Pro</div>
                    <div class="pricing-price"><?php echo format_price(PRICE_PRO); ?></div>
                    <p class="pricing-desc">Best for academy trials</p>
                </div>
                <ul class="pricing-features">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Up to 5 min video</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Advanced editing</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> 48hr delivery</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Unlimited revisions</li>
                </ul>
                <a href="/pages/contact.php?package=pro" class="btn btn-primary btn-block">Get Started</a>
            </div>

            <div class="pricing-card reveal">
                <div class="pricing-header">
                    <div class="pricing-tier">Elite</div>
                    <div class="pricing-price"><?php echo format_price(PRICE_ELITE); ?></div>
                    <p class="pricing-desc">For serious players</p>
                </div>
                <ul class="pricing-features">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Up to 8 min video</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Premium editing</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> 24hr delivery</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> All formats</li>
                </ul>
                <a href="/pages/contact.php?package=elite" class="btn btn-outline btn-block">Get Started</a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section bg-gradient">
    <div class="container">
        <div class="section-header reveal">
            <h2>Ready to Get Noticed in <?php echo $city_name; ?>?</h2>
            <p style="color: var(--color-gray-300);">Join <?php echo $local_players_helped; ?>+ <?php echo $city_name; ?> players who've showcased their talent with TopCorner Cuts.</p>
            <div class="cta-buttons" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Your Highlight Video</a>
                <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>?text=Hi!%20I%27m%20a%20player%20from%20<?php echo urlencode($city_name); ?>%20and%20I%27m%20interested%20in%20a%20highlight%20video." class="btn btn-white btn-lg" target="_blank" rel="noopener">
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Other Cities -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <h3>We Also Serve Players In</h3>
        </div>
        <div class="trust-grid reveal">
            <a href="/pages/locations/delhi.php" class="trust-item" style="color: var(--color-primary);">Delhi NCR</a>
            <a href="/pages/locations/bangalore.php" class="trust-item" style="color: var(--color-primary);">Bangalore</a>
            <a href="/pages/locations/kolkata.php" class="trust-item" style="color: var(--color-primary);">Kolkata</a>
            <a href="/pages/locations/pune.php" class="trust-item" style="color: var(--color-primary);">Pune</a>
            <a href="/pages/locations/goa.php" class="trust-item" style="color: var(--color-primary);">Goa</a>
            <a href="/pages/locations/chennai.php" class="trust-item" style="color: var(--color-primary);">Chennai</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
