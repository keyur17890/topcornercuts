<?php
/**
 * TopCorner Cuts - Portfolio Page
 * Showcase of work with filtering by position
 */

$page_title = 'Portfolio - Football Highlight Video Samples | TopCorner Cuts';
$page_description = 'View our football highlight video portfolio. Filter by position - Goalkeeper, Defender, Midfielder, Forward. See the quality of our work before ordering.';
$canonical_url = SITE_URL . '/pages/portfolio.php';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Page Header -->
<section class="section bg-gradient" style="padding-top: calc(var(--header-height) + var(--spacing-3xl));">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">Our Work</span>
            <h1>See What We Create</h1>
            <p style="color: var(--color-gray-300);">Real highlight videos for real players. Filter by position to see work similar to what you need.</p>
        </div>
    </div>
</section>

<!-- Portfolio Section -->
<section class="section">
    <div class="container">
        <!-- Filter Buttons -->
        <div class="portfolio-filters reveal">
            <button class="filter-btn active" data-filter="all">All Positions</button>
            <button class="filter-btn" data-filter="gk">Goalkeepers</button>
            <button class="filter-btn" data-filter="def">Defenders</button>
            <button class="filter-btn" data-filter="mid">Midfielders</button>
            <button class="filter-btn" data-filter="fw">Forwards</button>
        </div>

        <!-- Portfolio Grid -->
        <div class="portfolio-grid">
            <!-- Midfielder 1 -->
            <div class="portfolio-item reveal" data-category="mid" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/mid-1.jpg'); ?>" alt="Vikram S. - Central Midfielder Highlights" loading="lazy">
                <span class="portfolio-tag">MID</span>
                <div class="portfolio-overlay">
                    <h3>Vikram S. - Central Midfielder</h3>
                    <p>Elite Package • Selected for I-League Academy</p>
                </div>
            </div>

            <!-- Forward 1 -->
            <div class="portfolio-item reveal" data-category="fw" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/fw-1.jpg'); ?>" alt="Ananya R. - Striker Highlights" loading="lazy">
                <span class="portfolio-tag">FW</span>
                <div class="portfolio-overlay">
                    <h3>Ananya R. - Striker</h3>
                    <p>Pro Package • US College Scholarship</p>
                </div>
            </div>

            <!-- Goalkeeper 1 -->
            <div class="portfolio-item reveal" data-category="gk" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/gk-1.jpg'); ?>" alt="Deepak M. - Goalkeeper Highlights" loading="lazy">
                <span class="portfolio-tag">GK</span>
                <div class="portfolio-overlay">
                    <h3>Deepak M. - Goalkeeper</h3>
                    <p>Pro Package • ISL Youth Team</p>
                </div>
            </div>

            <!-- Defender 1 -->
            <div class="portfolio-item reveal" data-category="def" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/def-1.jpg'); ?>" alt="Karan T. - Center Back Highlights" loading="lazy">
                <span class="portfolio-tag">DEF</span>
                <div class="portfolio-overlay">
                    <h3>Karan T. - Center Back</h3>
                    <p>Elite Package • Signed to Mumbai City FC Youth</p>
                </div>
            </div>

            <!-- Forward 2 -->
            <div class="portfolio-item reveal" data-category="fw" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/fw-2.jpg'); ?>" alt="Rahul P. - Winger Highlights" loading="lazy">
                <span class="portfolio-tag">FW</span>
                <div class="portfolio-overlay">
                    <h3>Rahul P. - Right Winger</h3>
                    <p>Pro Package • Bengaluru FC Trials</p>
                </div>
            </div>

            <!-- Midfielder 2 -->
            <div class="portfolio-item reveal" data-category="mid" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/mid-2.jpg'); ?>" alt="Priya K. - Attacking Midfielder Highlights" loading="lazy">
                <span class="portfolio-tag">MID</span>
                <div class="portfolio-overlay">
                    <h3>Priya K. - Attacking Midfielder</h3>
                    <p>Elite Package • Indian Women's League</p>
                </div>
            </div>

            <!-- Goalkeeper 2 -->
            <div class="portfolio-item reveal" data-category="gk" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/gk-2.jpg'); ?>" alt="Amit S. - Goalkeeper Highlights" loading="lazy">
                <span class="portfolio-tag">GK</span>
                <div class="portfolio-overlay">
                    <h3>Amit S. - Goalkeeper</h3>
                    <p>Starter Package • Academy Trials</p>
                </div>
            </div>

            <!-- Defender 2 -->
            <div class="portfolio-item reveal" data-category="def" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/def-2.jpg'); ?>" alt="Shreya N. - Full Back Highlights" loading="lazy">
                <span class="portfolio-tag">DEF</span>
                <div class="portfolio-overlay">
                    <h3>Shreya N. - Left Back</h3>
                    <p>Pro Package • State Team Selection</p>
                </div>
            </div>

            <!-- Midfielder 3 -->
            <div class="portfolio-item reveal" data-category="mid" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/mid-3.jpg'); ?>" alt="Aditya G. - Defensive Midfielder Highlights" loading="lazy">
                <span class="portfolio-tag">MID</span>
                <div class="portfolio-overlay">
                    <h3>Aditya G. - Defensive Midfielder</h3>
                    <p>Pro Package • FC Goa Youth Academy</p>
                </div>
            </div>

            <!-- Forward 3 -->
            <div class="portfolio-item reveal" data-category="fw" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/fw-3.jpg'); ?>" alt="Nisha M. - Forward Highlights" loading="lazy">
                <span class="portfolio-tag">FW</span>
                <div class="portfolio-overlay">
                    <h3>Nisha M. - Center Forward</h3>
                    <p>Elite Package • International Trial Invite</p>
                </div>
            </div>

            <!-- Defender 3 -->
            <div class="portfolio-item reveal" data-category="def" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/def-3.jpg'); ?>" alt="Rohan B. - Center Back Highlights" loading="lazy">
                <span class="portfolio-tag">DEF</span>
                <div class="portfolio-overlay">
                    <h3>Rohan B. - Center Back</h3>
                    <p>Starter Package • Club Trials Success</p>
                </div>
            </div>

            <!-- Goalkeeper 3 -->
            <div class="portfolio-item reveal" data-category="gk" data-video-id="dQw4w9WgXcQ">
                <img src="<?php echo asset_url('images/portfolio/gk-3.jpg'); ?>" alt="Kavya R. - Goalkeeper Highlights" loading="lazy">
                <span class="portfolio-tag">GK</span>
                <div class="portfolio-overlay">
                    <h3>Kavya R. - Goalkeeper</h3>
                    <p>Elite Package • Women's National Camp</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Video Overlay (for playing portfolio videos) -->
<div class="video-overlay" id="video-overlay">
    <div class="video-container" id="video-container"></div>
    <button class="video-close" id="video-close" aria-label="Close video">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6L6 18M6 6l12 12"/></svg>
    </button>
</div>

<!-- Results Stats -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Real Results</span>
            <h2>Where Our Players Are Now</h2>
            <p>Our highlight videos have helped players achieve their dreams.</p>
        </div>

        <div class="features-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="feature-card reveal" style="text-align: center;">
                <h3 style="font-size: var(--font-size-4xl); color: var(--color-primary); margin-bottom: var(--spacing-sm);">45+</h3>
                <p style="margin-bottom: 0;">ISL & I-League Academy Signings</p>
            </div>

            <div class="feature-card reveal" style="text-align: center;">
                <h3 style="font-size: var(--font-size-4xl); color: var(--color-primary); margin-bottom: var(--spacing-sm);">28+</h3>
                <p style="margin-bottom: 0;">US College Scholarships</p>
            </div>

            <div class="feature-card reveal" style="text-align: center;">
                <h3 style="font-size: var(--font-size-4xl); color: var(--color-primary); margin-bottom: var(--spacing-sm);">60+</h3>
                <p style="margin-bottom: 0;">State Team Selections</p>
            </div>

            <div class="feature-card reveal" style="text-align: center;">
                <h3 style="font-size: var(--font-size-4xl); color: var(--color-primary); margin-bottom: var(--spacing-sm);">15+</h3>
                <p style="margin-bottom: 0;">International Trial Invites</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonial Section -->
<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Player Stories</span>
            <h2>Success Stories From Our Clients</h2>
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
                <p class="testimonial-quote">Sent my highlight video to 5 clubs and got callbacks from 3! Now training with East Bengal's youth setup. Worth every rupee!</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">
                        <img src="<?php echo asset_url('images/testimonial-4.jpg'); ?>" alt="Saurav D." loading="lazy">
                    </div>
                    <div class="testimonial-info">
                        <h4>Saurav D.</h4>
                        <p>Defender, Age 18 • Kolkata</p>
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
                <p class="testimonial-quote">As a goalkeeper, it's hard to stand out. TopCorner highlighted my saves perfectly. The coach at my trial specifically mentioned the video quality!</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">
                        <img src="<?php echo asset_url('images/testimonial-5.jpg'); ?>" alt="Meera J." loading="lazy">
                    </div>
                    <div class="testimonial-info">
                        <h4>Meera J.</h4>
                        <p>Goalkeeper, Age 16 • Pune</p>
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
                <p class="testimonial-quote">My son's highlight video helped him get into Reliance Foundation Academy. The investment was nothing compared to the opportunity it created.</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">
                        <img src="<?php echo asset_url('images/testimonial-6.jpg'); ?>" alt="Mr. Sharma" loading="lazy">
                    </div>
                    <div class="testimonial-info">
                        <h4>Mr. Sharma</h4>
                        <p>Parent of U-15 Midfielder</p>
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
            <h2>Ready to Create Your Highlight Video?</h2>
            <p style="color: var(--color-gray-300);">Join 500+ players who've showcased their talent with TopCorner Cuts.</p>
            <div class="cta-buttons" style="margin-top: var(--spacing-xl);">
                <a href="/pages/contact.php" class="btn btn-primary btn-lg">Get Started</a>
                <a href="/pages/pricing.php" class="btn btn-white btn-lg">View Pricing</a>
            </div>
        </div>
    </div>
</section>

<script>
    // Make portfolio items clickable to play video
    document.querySelectorAll('.portfolio-item[data-video-id]').forEach(function(item) {
        item.addEventListener('click', function() {
            const videoId = this.dataset.videoId;
            const overlay = document.getElementById('video-overlay');
            const container = document.getElementById('video-container');

            if (videoId && overlay && container) {
                const iframe = document.createElement('iframe');
                iframe.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1&rel=0';
                iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                iframe.allowFullscreen = true;

                container.innerHTML = '';
                container.appendChild(iframe);
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
