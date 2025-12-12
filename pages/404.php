<?php
/**
 * TopCorner Cuts - 404 Error Page
 */

http_response_code(404);

$page_title = 'Page Not Found - TopCorner Cuts';
$page_description = 'The page you are looking for could not be found.';

require_once __DIR__ . '/../includes/header.php';
?>

<section class="section" style="padding-top: calc(var(--header-height) + var(--spacing-4xl)); min-height: 60vh; display: flex; align-items: center;">
    <div class="container">
        <div class="section-header" style="max-width: 500px; margin: 0 auto;">
            <div style="font-size: 120px; font-weight: 800; color: var(--color-primary); line-height: 1; margin-bottom: var(--spacing-lg);">404</div>
            <h1>Page Not Found</h1>
            <p>Oops! The page you're looking for doesn't exist or has been moved.</p>
            <div class="cta-buttons" style="margin-top: var(--spacing-xl);">
                <a href="/" class="btn btn-primary btn-lg">Go Home</a>
                <a href="/pages/contact.php" class="btn btn-outline btn-lg">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
