<?php
/**
 * TopCorner Cuts - Mumbai Landing Page
 */

$city_name = "Mumbai";
$city_slug = "mumbai";
$state_name = "Maharashtra";
$region = "Western India";

$local_clubs = [
    "Mumbai City FC Youth",
    "AIFF Elite Academy",
    "DSK Shivajians Academy",
    "Mumbai FC Youth",
    "Kenkre FC Academy",
    "Air India FC"
];

$local_players_helped = 85;
$local_success_stories = 28;

$page_title = "Football Highlight Videos in {$city_name} | TopCorner Cuts";
$page_description = "Professional football highlight videos for players in {$city_name}, {$state_name}. Get noticed by scouts at Mumbai City FC, AIFF Academy and more. Starting at ₹2,999.";
$page_keywords = "football highlights mumbai, soccer highlights mumbai, player recruitment video mumbai, football trial video maharashtra, MDFA highlights";
$canonical_url = SITE_URL . "/pages/locations/{$city_slug}.php";

require_once __DIR__ . '/../../includes/header.php';
?>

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

<section class="section bg-gradient" style="padding-top: calc(var(--header-height) + var(--spacing-3xl));">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">📍 Serving <?php echo $city_name; ?></span>
            <h1>Football Highlight Videos in <?php echo $city_name; ?></h1>
            <p style="color: var(--color-gray-300);">Professional highlight videos for Mumbai's talented footballers. From MDFA league players to ISL academy aspirants - we help you get noticed by the right people.</p>
            <div class="hero-cta" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Your Highlight Video</a>
                <a href="/pages/portfolio.php" class="btn btn-white btn-lg">View Sample Videos</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="hero-stats reveal" style="max-width: 600px; margin: 0 auto; border-top: none;">
            <div class="stat-item">
                <span class="stat-number"><?php echo $local_players_helped; ?>+</span>
                <span class="stat-label">Mumbai Players Helped</span>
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

<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Why Mumbai Players Choose Us</span>
            <h2>We Know Mumbai Football</h2>
            <p>From Cooperage to local MDFA grounds - we understand what Mumbai's football ecosystem needs.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <h3>Local Expertise</h3>
                <p>We know what Mumbai City FC, AIFF Academy, and local clubs look for in player highlights.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h3>MDFA League Ready</h3>
                <p>We've edited highlights from countless MDFA matches. We know how to work with local ground footage.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Proven Track Record</h3>
                <p><?php echo $local_success_stories; ?>+ Mumbai players selected to ISL academies using our highlight videos.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Target Opportunities</span>
            <h2>Top Clubs & Academies in Mumbai</h2>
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

<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Success Story</span>
            <h2>From MDFA to Mumbai City FC Youth</h2>
        </div>

        <div class="testimonial-card reveal" style="max-width: 700px; margin: 0 auto;">
            <div class="star-rating">
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
                <svg viewBox="0 0 24 24"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            </div>
            <p class="testimonial-quote">Playing MDFA Super Division wasn't enough to get noticed. TopCorner created a highlight video from my matches at Cooperage. Shared it with Mumbai City FC and got a trial call within a week. Now I'm training with their U-18 squad!</p>
            <div class="testimonial-author">
                <div class="testimonial-avatar">
                    <img src="<?php echo asset_url('images/testimonial-mumbai.jpg'); ?>" alt="Mumbai Player" loading="lazy">
                </div>
                <div class="testimonial-info">
                    <h4>Rohan M.</h4>
                    <p>Midfielder, Age 17 • Andheri, Mumbai</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-gradient">
    <div class="container">
        <div class="section-header reveal">
            <h2>Ready to Get Noticed in Mumbai?</h2>
            <p style="color: var(--color-gray-300);">Join <?php echo $local_players_helped; ?>+ Mumbai players who've showcased their talent with TopCorner Cuts.</p>
            <div class="cta-buttons" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Your Highlight Video</a>
                <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>?text=Hi!%20I%27m%20a%20player%20from%20Mumbai%20interested%20in%20a%20highlight%20video." class="btn btn-white btn-lg" target="_blank" rel="noopener">WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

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
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
