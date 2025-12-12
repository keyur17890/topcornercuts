<?php
/**
 * TopCorner Cuts - Delhi NCR Landing Page
 */

$city_name = "Delhi NCR";
$city_slug = "delhi";
$state_name = "Delhi";
$region = "Northern India";

$local_clubs = [
    "Delhi Dynamos Academy",
    "Hindustan FC",
    "Delhi United FC",
    "Sudeva Delhi FC",
    "Garhwal FC",
    "Delhi Soccer Association"
];

$local_players_helped = 72;
$local_success_stories = 24;

$page_title = "Football Highlight Videos in Delhi NCR | TopCorner Cuts";
$page_description = "Professional football highlight videos for players in Delhi, Noida, Gurgaon. Get noticed by scouts at Delhi academies. Starting at ₹2,999.";
$page_keywords = "football highlights delhi, soccer highlights delhi ncr, player recruitment video delhi, football trial video noida gurgaon";
$canonical_url = SITE_URL . "/pages/locations/{$city_slug}.php";

require_once __DIR__ . '/../../includes/header.php';
?>

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "TopCorner Cuts - Delhi NCR",
    "description": "Professional football highlight video services in Delhi NCR",
    "url": "<?php echo $canonical_url; ?>",
    "telephone": "<?php echo SITE_PHONE; ?>",
    "areaServed": ["Delhi", "Noida", "Gurgaon", "Faridabad", "Ghaziabad"]
}
</script>

<section class="section bg-gradient" style="padding-top: calc(var(--header-height) + var(--spacing-3xl));">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">📍 Serving Delhi NCR</span>
            <h1>Football Highlight Videos in Delhi NCR</h1>
            <p style="color: var(--color-gray-300);">Professional highlight videos for Delhi, Noida, Gurgaon, and NCR players. From Delhi League to I-League aspirations - we've got you covered.</p>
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
                <span class="stat-label">NCR Players Helped</span>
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
            <span class="section-label">Why Delhi Players Choose Us</span>
            <h2>We Know NCR Football</h2>
            <p>From Delhi League to corporate tournaments - we understand the NCR football landscape.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <h3>NCR Coverage</h3>
                <p>We serve players from Delhi, Noida, Gurgaon, Faridabad, and Ghaziabad.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h3>Fast Turnaround</h3>
                <p>Get your highlight video within 48-72 hours. Rush delivery available.</p>
            </div>

            <div class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
                <h3>Proven Results</h3>
                <p><?php echo $local_success_stories; ?>+ NCR players selected to professional academies.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <h2>Top Clubs & Academies in Delhi NCR</h2>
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

<section class="section bg-gradient">
    <div class="container">
        <div class="section-header reveal">
            <h2>Ready to Get Noticed in Delhi NCR?</h2>
            <p style="color: var(--color-gray-300);">Join <?php echo $local_players_helped; ?>+ NCR players who've showcased their talent with TopCorner Cuts.</p>
            <div class="cta-buttons" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Your Highlight Video</a>
                <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>?text=Hi!%20I%27m%20a%20player%20from%20Delhi%20NCR%20interested%20in%20a%20highlight%20video." class="btn btn-white btn-lg" target="_blank" rel="noopener">WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
