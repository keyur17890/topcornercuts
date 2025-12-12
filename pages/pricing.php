<?php
/**
 * TopCorner Cuts - Pricing Page
 * Detailed pricing comparison
 */

$page_title = 'Pricing - Football Highlight Video Packages | TopCorner Cuts';
$page_description = 'Transparent pricing for professional football highlight videos. Starting at ₹2,999. Choose from Starter, Pro, or Elite packages. No hidden fees.';
$canonical_url = SITE_URL . '/pages/pricing.php';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="section bg-gradient" style="padding-top: calc(var(--header-height) + var(--spacing-3xl));">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">Simple Pricing</span>
            <h1>Choose Your Package</h1>
            <p style="color: var(--color-gray-300);">No hidden fees. No surprises. Pick the package that fits your needs and budget.</p>
        </div>
    </div>
</section>

<!-- Pricing Cards -->
<section class="section">
    <div class="container">
        <div class="pricing-grid">
            <!-- Starter Package -->
            <div class="pricing-card reveal">
                <div class="pricing-header">
                    <div class="pricing-tier">Starter</div>
                    <div class="pricing-price"><?php echo format_price(PRICE_STARTER); ?><span>/video</span></div>
                    <p class="pricing-desc">Perfect for first-time players who want to test our service</p>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Up to 3 minutes final video
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Accept up to 30 min raw footage
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Basic color correction
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Licensed background music
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Player name & position text
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Simple transitions
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        2 revision rounds
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        72-hour delivery
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        MP4 format (1080p)
                    </li>
                    <li class="disabled">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        No custom intro/outro
                    </li>
                    <li class="disabled">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        No slow-motion effects
                    </li>
                    <li class="disabled">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        No Instagram Reel version
                    </li>
                </ul>
                <a href="/pages/contact.php?package=starter" class="btn btn-outline btn-block">Get Started</a>
            </div>

            <!-- Pro Package -->
            <div class="pricing-card featured reveal">
                <span class="pricing-badge">Most Popular</span>
                <div class="pricing-header">
                    <div class="pricing-tier">Pro</div>
                    <div class="pricing-price"><?php echo format_price(PRICE_PRO); ?><span>/video</span></div>
                    <p class="pricing-desc">Best value for serious players looking to get noticed</p>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Up to 5 minutes final video
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Accept up to 60 min raw footage
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Advanced color grading
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Premium music library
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
                        Player stats & bio overlay
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Smooth cinematic transitions
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        <strong>Unlimited revisions</strong>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        48-hour delivery
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        MP4 (1080p) + Instagram Reel
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        15-min consultation call
                    </li>
                </ul>
                <a href="/pages/contact.php?package=pro" class="btn btn-primary btn-block">Get Started</a>
            </div>

            <!-- Elite Package -->
            <div class="pricing-card reveal">
                <div class="pricing-header">
                    <div class="pricing-tier">Elite</div>
                    <div class="pricing-price"><?php echo format_price(PRICE_ELITE); ?><span>/video</span></div>
                    <p class="pricing-desc">Premium package for professional trials & college recruitment</p>
                </div>
                <ul class="pricing-features">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Up to 8 minutes final video
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Accept up to 120 min raw footage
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
                        Animated custom intro/outro
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Multi-angle synchronization
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Full player profile section
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        Advanced slow-mo & speed ramping
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        <strong>Unlimited revisions</strong>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        <strong>24-hour priority delivery</strong>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        All formats (YT, IG, Shorts, 4K)
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        30-min strategy consultation
                    </li>
                </ul>
                <a href="/pages/contact.php?package=elite" class="btn btn-outline btn-block">Get Started</a>
            </div>
        </div>
    </div>
</section>

<!-- Add-ons Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Enhance Your Package</span>
            <h2>Optional Add-ons</h2>
            <p>Customize your package with these additional services.</p>
        </div>

        <div class="features-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <div class="feature-card reveal">
                <h3>Rush Delivery</h3>
                <p>Need it faster? Get your video within 12-24 hours.</p>
                <p style="font-size: var(--font-size-xl); font-weight: 700; color: var(--color-primary); margin-bottom: 0;">+₹1,500</p>
            </div>

            <div class="feature-card reveal">
                <h3>Extra Revision Round</h3>
                <p>Additional revision rounds for Starter package.</p>
                <p style="font-size: var(--font-size-xl); font-weight: 700; color: var(--color-primary); margin-bottom: 0;">+₹500/round</p>
            </div>

            <div class="feature-card reveal">
                <h3>Extended Length</h3>
                <p>Add extra minutes to your highlight video.</p>
                <p style="font-size: var(--font-size-xl); font-weight: 700; color: var(--color-primary); margin-bottom: 0;">+₹800/min</p>
            </div>

            <div class="feature-card reveal">
                <h3>Second Language Subtitles</h3>
                <p>Add subtitles in a second language (Hindi/English).</p>
                <p style="font-size: var(--font-size-xl); font-weight: 700; color: var(--color-primary); margin-bottom: 0;">+₹1,000</p>
            </div>

            <div class="feature-card reveal">
                <h3>Voice-over Commentary</h3>
                <p>Professional voice-over describing your plays.</p>
                <p style="font-size: var(--font-size-xl); font-weight: 700; color: var(--color-primary); margin-bottom: 0;">+₹2,000</p>
            </div>

            <div class="feature-card reveal">
                <h3>4K Export</h3>
                <p>Get your video in ultra-high-definition 4K quality.</p>
                <p style="font-size: var(--font-size-xl); font-weight: 700; color: var(--color-primary); margin-bottom: 0;">+₹500</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Pricing Questions</span>
            <h2>Common Questions About Our Packages</h2>
        </div>

        <div class="faq-list">
            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    What's included in the price?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        Each package includes professional editing, color correction, music, text overlays, and the specified number of revisions. You'll receive the final video in high-quality MP4 format. Pro and Elite packages include additional formats for different platforms.
                    </div>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    How do I pay?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        We accept UPI (GPay, PhonePe, Paytm), bank transfer, and all major debit/credit cards. We require 50% advance to start work, and 50% before final delivery. Full payment upfront gets you a 5% discount!
                    </div>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    Can I upgrade my package later?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        Yes! You can upgrade anytime by paying the difference. If you start with Starter and want to upgrade to Pro, just pay the difference of ₹3,000 and we'll enhance your video with all Pro features.
                    </div>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    Do you offer bulk discounts for academies?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        Absolutely! Academies and coaches ordering videos for multiple players get special rates. Contact us for custom quotes - discounts start at 15% for 5+ videos and can go up to 30% for larger orders.
                    </div>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    What's your refund policy?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        We offer a 100% money-back guarantee if you're not satisfied after using all your revision rounds. We've never had to issue a refund because we work until you're happy - that's our promise!
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section bg-gradient">
    <div class="container">
        <div class="section-header reveal">
            <h2>Still Not Sure? Let's Talk!</h2>
            <p style="color: var(--color-gray-300);">Get a free consultation and we'll help you choose the right package for your goals.</p>
            <div class="cta-buttons" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Free Consultation</a>
                <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>?text=Hi!%20I%20have%20questions%20about%20your%20pricing." class="btn btn-white btn-lg" target="_blank" rel="noopener">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
