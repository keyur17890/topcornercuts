<?php
/**
 * TopCorner Cuts - Header Component
 * Includes navigation, meta tags, and critical CSS preloads
 */

require_once __DIR__ . '/config.php';

// Default page meta (can be overridden before including header)
$page_title = $page_title ?? SITE_NAME . ' - ' . SITE_TAGLINE;
$page_description = $page_description ?? 'Get professional football highlight videos that showcase your skills. Perfect for trials, scouts & college recruitment. Trusted by 500+ players across India.';
$page_keywords = $page_keywords ?? 'football highlights, soccer highlights, player recruitment video, football trial video, sports video editing';
$canonical_url = $canonical_url ?? SITE_URL;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Primary Meta Tags -->
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
    <meta name="author" content="<?php echo SITE_NAME; ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta property="og:image" content="<?php echo SITE_URL; ?>/assets/images/og-image.jpg">
    <meta property="og:site_name" content="<?php echo SITE_NAME; ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
    <meta property="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta property="twitter:image" content="<?php echo SITE_URL; ?>/assets/images/og-image.jpg">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo asset_url('images/favicon-32x32.png'); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo asset_url('images/favicon-16x16.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo asset_url('images/apple-touch-icon.png'); ?>">

    <!-- Preload Critical Assets -->
    <link rel="preload" href="<?php echo asset_url('css/style.css'); ?>" as="style">
    <link rel="preload" href="<?php echo asset_url('images/logo.svg'); ?>" as="image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts - Inter (Clean, Modern) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">

    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "<?php echo SITE_NAME; ?>",
        "description": "<?php echo htmlspecialchars($page_description); ?>",
        "url": "<?php echo SITE_URL; ?>",
        "telephone": "<?php echo SITE_PHONE; ?>",
        "email": "<?php echo SITE_EMAIL; ?>",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "<?php echo BUSINESS_CITY; ?>",
            "addressRegion": "<?php echo BUSINESS_STATE; ?>",
            "addressCountry": "<?php echo BUSINESS_COUNTRY; ?>"
        },
        "priceRange": "₹₹",
        "image": "<?php echo SITE_URL; ?>/assets/images/og-image.jpg",
        "sameAs": [
            "<?php echo SOCIAL_INSTAGRAM; ?>",
            "<?php echo SOCIAL_YOUTUBE; ?>",
            "<?php echo SOCIAL_TWITTER; ?>",
            "<?php echo SOCIAL_FACEBOOK; ?>"
        ]
    }
    </script>
</head>
<body>
    <!-- Skip to Main Content (Accessibility) -->
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- Header -->
    <header class="site-header" id="site-header">
        <div class="container">
            <div class="header-inner">
                <!-- Logo -->
                <a href="/" class="logo" aria-label="<?php echo SITE_NAME; ?> - Home">
                    <img src="<?php echo asset_url('images/logo.svg'); ?>" alt="<?php echo SITE_NAME; ?> Logo" width="180" height="40">
                </a>

                <!-- Main Navigation -->
                <nav class="main-nav" id="main-nav" aria-label="Main navigation">
                    <ul class="nav-list">
                        <li><a href="/" class="nav-link <?php echo is_active('index'); ?>">Home</a></li>
                        <li><a href="/pages/about.php" class="nav-link <?php echo is_active('about'); ?>">About</a></li>
                        <li><a href="/pages/services.php" class="nav-link <?php echo is_active('services'); ?>">Services</a></li>
                        <li><a href="/pages/pricing.php" class="nav-link <?php echo is_active('pricing'); ?>">Pricing</a></li>
                        <li><a href="/pages/portfolio.php" class="nav-link <?php echo is_active('portfolio'); ?>">Portfolio</a></li>
                        <li><a href="/pages/faq.php" class="nav-link <?php echo is_active('faq'); ?>">FAQs</a></li>
                        <li><a href="/pages/contact.php" class="nav-link <?php echo is_active('contact'); ?>">Contact</a></li>
                    </ul>
                </nav>

                <!-- CTA Button (Desktop) -->
                <a href="/pages/contact.php" class="btn btn-primary header-cta">Get Started</a>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="main-nav">
                    <span class="hamburger">
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                    </span>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Overlay -->
        <div class="mobile-nav-overlay" id="mobile-nav-overlay">
            <nav class="mobile-nav" aria-label="Mobile navigation">
                <ul class="mobile-nav-list">
                    <li><a href="/" class="mobile-nav-link <?php echo is_active('index'); ?>">Home</a></li>
                    <li><a href="/pages/about.php" class="mobile-nav-link <?php echo is_active('about'); ?>">About</a></li>
                    <li><a href="/pages/services.php" class="mobile-nav-link <?php echo is_active('services'); ?>">Services</a></li>
                    <li><a href="/pages/pricing.php" class="mobile-nav-link <?php echo is_active('pricing'); ?>">Pricing</a></li>
                    <li><a href="/pages/portfolio.php" class="mobile-nav-link <?php echo is_active('portfolio'); ?>">Portfolio</a></li>
                    <li><a href="/pages/faq.php" class="mobile-nav-link <?php echo is_active('faq'); ?>">FAQs</a></li>
                    <li><a href="/pages/contact.php" class="mobile-nav-link <?php echo is_active('contact'); ?>">Contact</a></li>
                </ul>
                <a href="/pages/contact.php" class="btn btn-primary btn-block mobile-cta">Get Your Highlight Video</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main id="main-content">
