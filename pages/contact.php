<?php
/**
 * TopCorner Cuts - Contact Page
 * Contact form and business information
 */

$page_title = 'Contact Us - Get Your Football Highlight Video | TopCorner Cuts';
$page_description = 'Ready to get your professional football highlight video? Contact TopCorner Cuts via form, WhatsApp, email, or phone. Quick response guaranteed!';
$canonical_url = SITE_URL . '/pages/contact.php';

require_once __DIR__ . '/../includes/header.php';

// Get pre-selected package from URL
$selected_package = isset($_GET['package']) ? htmlspecialchars($_GET['package']) : '';
$selected_service = isset($_GET['service']) ? htmlspecialchars($_GET['service']) : '';

// Form submission handling
$form_submitted = false;
$form_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic validation
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $position = isset($_POST['position']) ? trim($_POST['position']) : '';
    $package = isset($_POST['package']) ? trim($_POST['package']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    if (empty($name) || empty($email) || empty($phone)) {
        $form_error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'Please enter a valid email address.';
    } else {
        // In production, you would send email here
        // mail(SITE_EMAIL, 'New Inquiry from ' . $name, $message, 'From: ' . $email);
        $form_submitted = true;
    }
}
?>

<!-- Page Header -->
<section class="section bg-gradient" style="padding-top: calc(var(--header-height) + var(--spacing-3xl));">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label" style="color: var(--color-primary-light);">Let's Talk</span>
            <h1>Get Your Highlight Video</h1>
            <p style="color: var(--color-gray-300);">Fill out the form below and we'll get back to you within 2 hours. Or reach us directly via WhatsApp!</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info reveal">
                <h3>Other Ways to Reach Us</h3>
                <p class="text-muted">Choose whichever method works best for you. We're here to help!</p>

                <div class="contact-list">
                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                        <div class="contact-item-content">
                            <h4>WhatsApp (Fastest!)</h4>
                            <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>?text=Hi!%20I%27m%20interested%20in%20getting%20a%20highlight%20video." target="_blank" rel="noopener"><?php echo SITE_PHONE; ?></a>
                            <p>Usually reply within 30 minutes</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        </div>
                        <div class="contact-item-content">
                            <h4>Phone Call</h4>
                            <a href="tel:<?php echo SITE_PHONE; ?>"><?php echo SITE_PHONE; ?></a>
                            <p>Mon-Sat, 10am - 8pm IST</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </div>
                        <div class="contact-item-content">
                            <h4>Email</h4>
                            <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a>
                            <p>Reply within 24 hours</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-item-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        </div>
                        <div class="contact-item-content">
                            <h4>Location</h4>
                            <p><?php echo BUSINESS_ADDRESS; ?></p>
                            <p>We serve players across India!</p>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div style="margin-top: var(--spacing-2xl);">
                    <h4 style="margin-bottom: var(--spacing-md);">Follow Us</h4>
                    <div class="social-links">
                        <a href="<?php echo SOCIAL_INSTAGRAM; ?>" target="_blank" rel="noopener noreferrer" class="social-link" style="background-color: var(--color-gray-100);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="<?php echo SOCIAL_YOUTUBE; ?>" target="_blank" rel="noopener noreferrer" class="social-link" style="background-color: var(--color-gray-100);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        </a>
                        <a href="<?php echo SOCIAL_TWITTER; ?>" target="_blank" rel="noopener noreferrer" class="social-link" style="background-color: var(--color-gray-100);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form reveal">
                <?php if ($form_submitted): ?>
                    <div class="form-success">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto var(--spacing-md);"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <h3>Thank You!</h3>
                        <p>Your message has been sent successfully. We'll get back to you within 2 hours!</p>
                        <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>?text=Hi!%20I%20just%20submitted%20a%20contact%20form%20and%20wanted%20to%20follow%20up." class="btn btn-primary" target="_blank" rel="noopener" style="margin-top: var(--spacing-lg);">
                            Chat on WhatsApp for Faster Response
                        </a>
                    </div>
                <?php else: ?>
                    <form method="POST" action="">
                        <?php if ($form_error): ?>
                            <div style="background-color: rgba(239, 68, 68, 0.1); border: 1px solid var(--color-error); color: var(--color-error); padding: var(--spacing-md); border-radius: var(--radius-lg); margin-bottom: var(--spacing-lg);">
                                <?php echo $form_error; ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="name">Your Name <span class="required">*</span></label>
                                <input type="text" id="name" name="name" class="form-input" placeholder="Enter your full name" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="phone">WhatsApp Number <span class="required">*</span></label>
                                <input type="tel" id="phone" name="phone" class="form-input" placeholder="+91 98765 43210" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="you@example.com" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="position">Player Position</label>
                                <select id="position" name="position" class="form-select">
                                    <option value="">Select Position</option>
                                    <option value="goalkeeper">Goalkeeper</option>
                                    <option value="defender">Defender</option>
                                    <option value="midfielder">Midfielder</option>
                                    <option value="forward">Forward</option>
                                    <option value="coach">Coach / Academy</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="package">Interested Package</label>
                                <select id="package" name="package" class="form-select">
                                    <option value="">Select Package</option>
                                    <option value="starter" <?php echo ($selected_package === 'starter') ? 'selected' : ''; ?>>Starter (₹2,999)</option>
                                    <option value="pro" <?php echo ($selected_package === 'pro') ? 'selected' : ''; ?>>Pro (₹5,999)</option>
                                    <option value="elite" <?php echo ($selected_package === 'elite') ? 'selected' : ''; ?>>Elite (₹9,999)</option>
                                    <option value="custom">Custom / Not Sure</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="message">Tell Us About Your Requirements</label>
                            <textarea id="message" name="message" class="form-textarea" placeholder="E.g., I'm a midfielder preparing for ISL trials next month. I have 3 match recordings from last season..."><?php echo $selected_service ? "I'm interested in: " . ucfirst(str_replace('-', ' ', $selected_service)) : ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            Send Message
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        </button>

                        <p style="text-align: center; color: var(--color-gray-500); font-size: var(--font-size-sm); margin-top: var(--spacing-lg);">
                            Or message us directly on
                            <a href="https://wa.me/<?php echo SITE_WHATSAPP; ?>?text=Hi!%20I%27m%20interested%20in%20getting%20a%20highlight%20video." target="_blank" rel="noopener" style="color: var(--color-primary);">WhatsApp</a>
                            for instant response!
                        </p>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Preview -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Before You Contact</span>
            <h2>Quick Answers</h2>
        </div>

        <div class="faq-list">
            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    How quickly will you respond?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        We typically respond within 2 hours during business hours (10am - 8pm IST). WhatsApp messages are usually answered within 30 minutes! For urgent inquiries, WhatsApp is the fastest way to reach us.
                    </div>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    What information should I include in my message?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        The more details you share, the better we can help! Include: your position, how much footage you have, any upcoming trials or deadlines, and what you're hoping to achieve with the video (academy trials, college recruitment, etc.).
                    </div>
                </div>
            </div>

            <div class="faq-item reveal">
                <button class="faq-question" aria-expanded="false">
                    Do I need to have footage ready before contacting?
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        Not at all! Feel free to reach out even if you don't have footage yet. We can discuss your requirements, give you tips on recording your matches, and be ready when you have the footage.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
