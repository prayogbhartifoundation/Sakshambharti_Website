<?php
// contact.php
$page_title       = 'Contact Us | Saksham Bharti';
$page_description = 'Get in touch with Saksham Bharti. Visit our 5 training centers across New Delhi or send us a message. We are here to answer your questions about volunteering, donations, and programs.';
require_once __DIR__ . '/backend/config/db.php';
require_once __DIR__ . '/backend/includes/functions.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/india_geo.php';

// Fetch dynamic site settings for contact info
$site = get_all_site_settings();
if (empty($site)) {
    $site = [
        'contact_email'    => 'info@sakshambharti.org',
        'contact_phone'    => '+91 98765 43210',
        'address'          => 'E-36/13, UG Floor, Rajouri Garden, New Delhi-110027',
        'facebook_url'     => 'https://www.facebook.com/ngosakshambharti/',
        'twitter_url'      => 'https://x.com/bhartisaksham',
        'instagram_url'    => 'https://www.instagram.com/ngosakshambharti/',
    ];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Rate Limiting: Max 3 requests per minute
    if (!sb_check_rate_limit('contact', 3, 60)) {
        set_flash_message('error', 'Too many requests. Please wait a minute before trying again.');
        header("Location: contact.php");
        exit;
    }

    // 2. Honeypot anti-spam check
    if (!sb_verify_honeypot()) {
        sb_log_security_event('BOT_BLOCKED', 'Bot caught in contact form honeypot');
        set_flash_message('error', 'Spam activity detected.');
        header("Location: contact.php");
        exit;
    }

    // 3. Cryptographic CSRF Token Verification
    if (!sb_verify_csrf_token('contact', $_POST['csrf_token'] ?? '')) {
        set_flash_message('error', 'Security session token expired or invalid. Please refresh and try again.');
        header("Location: contact.php");
        exit;
    }

    // 4. Form Submission Time-Gate
    if (!sb_verify_form_time('contact', 2, 7200)) {
        set_flash_message('error', 'Form was submitted too quickly. Please review your message and try again.');
        header("Location: contact.php");
        exit;
    }

    // 5. Visual CAPTCHA Verification
    $captcha_code = trim($_POST['captcha_code'] ?? '');
    if (!sb_verify_captcha('contact', $captcha_code)) {
        set_flash_message('error', 'Invalid security verification code. Please type the 5 characters shown in the CAPTCHA image.');
        header("Location: contact.php");
        exit;
    }

    $name = sanitize_input($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    $email_val = sb_validate_email_strict($email, true);
    if (empty($name) || empty($email) || empty($message)) {
        set_flash_message('error', 'All fields are required.');
    } elseif (!preg_match("/^[a-zA-Z\s\.\,\'\-]+$/", $name)) {
        set_flash_message('error', 'Full Name should only contain alphabets and spaces.');
    } elseif (!$email_val['valid']) {
        set_flash_message('error', $email_val['error']);
    } elseif (preg_match('/(https?:\/\/|www\.|earn\s*\$|BARCODE ID:)/i', $message)) {
        sb_log_security_event('BOT_BLOCKED', 'Spam link/content blocked in contact form');
        set_flash_message('error', 'Your message could not be accepted because it contains disallowed promotional links.');
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
            
            // Send email notification to admin
            $subject = "New Contact Message from $name";
            $body = "<strong>Name:</strong> $name<br><strong>Email:</strong> " . htmlspecialchars($email) . "<br><strong>Message:</strong><br>" . nl2br($message);
            send_notification_email($subject, $body);

            // Send clean confirmation to user (without echoing back raw message content to avoid spam backscatter)
            $user_subject = "We received your message - Saksham Bharti";
            $user_body = "<p>Thank you for reaching out to us. We have received your inquiry and our team will get back to you shortly.</p>";
            send_user_email($email, $name, $user_subject, $user_body);

            set_flash_message('success', 'Message sent successfully!');
        } catch (PDOException $e) {
            set_flash_message('error', 'Error sending message.');
        }
    }
    header("Location: contact.php");
    exit;
}

require_once 'includes/header.php';

$error = get_flash_message('error');
$success = get_flash_message('success');
?>

<!-- Hero Section -->
<section class="position-relative py-5 overflow-hidden" style="background: linear-gradient(135deg, #1f327f 0%, #0f1c4a 100%);">
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden" style="z-index:0; opacity:0.15;">
        <div class="position-absolute rounded-circle bg-white" style="width:400px;height:400px;top:-100px;right:-60px;filter:blur(65px);"></div>
        <div class="position-absolute rounded-circle bg-white" style="width:280px;height:280px;bottom:-50px;left:-60px;filter:blur(55px);"></div>
    </div>
    <div class="container text-center py-5 position-relative" style="z-index:1;">
        <div class="d-inline-flex align-items-center bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill mb-4 border border-white border-opacity-25" style="backdrop-filter:blur(10px);">
            <i class="fas fa-envelope-open-text me-2" style="color:#f4a020;"></i>
            <span class="small fw-semibold">REACH OUT — WE'RE HERE TO HELP</span>
        </div>
        <h1 class="display-3 fw-bolder mb-3 text-white">Get in Touch</h1>
        <p class="lead text-light opacity-75 mx-auto" style="max-width:680px;">Have questions about our programs, volunteering, or donations? Our team is available Monday–Saturday, 10 AM to 6 PM across all our Delhi centers.</p>
    </div>
</section>


<div class="container py-5 mt-4">
    <div class="row g-5">
        <!-- Contact Information -->
        <div class="col-lg-5">
            <h2 class="fw-bold text-primary mb-4">Contact Information</h2>
            <p class="text-muted mb-5">Reach out to us through any of these channels or visit our registered office.</p>

            <div class="d-flex mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                    <i class="fas fa-map-marker-alt fa-fw fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Registered Office</h5>
                    <p class="text-muted small mb-0"><?= htmlspecialchars($site['address'] ?: 'E-36/13, UG Floor, Rajouri Garden, New Delhi-110027') ?></p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                    <i class="fas fa-phone-alt fa-fw fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Phone</h5>
                    <p class="text-muted small mb-0"><?= htmlspecialchars($site['contact_phone'] ?: '+91 98765 43210') ?></p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                    <i class="fas fa-envelope fa-fw fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Email</h5>
                    <p class="text-muted small mb-0"><a href="mailto:<?= htmlspecialchars($site['contact_email']) ?>" class="text-muted text-decoration-none"><?= htmlspecialchars($site['contact_email'] ?: 'info@sakshambharti.org') ?></a></p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                    <i class="fas fa-clock fa-fw fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Office Hours</h5>
                    <p class="text-muted small mb-0">Mon - Sat: 10:00 AM - 06:00 PM<br>Sunday: Closed</p>
                </div>
            </div>

            <div class="d-flex mb-5">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                    <i class="fas fa-share-alt fa-fw fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-2">Follow Us</h5>
                    <div class="d-flex gap-3">
                        <?php if (!empty($site['facebook_url'])): ?>
                        <a href="<?= htmlspecialchars($site['facebook_url']) ?>" target="_blank" class="text-primary fs-5"><i class="fab fa-facebook"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($site['twitter_url'])): ?>
                        <a href="<?= htmlspecialchars($site['twitter_url']) ?>" target="_blank" class="text-primary fs-5"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($site['instagram_url'])): ?>
                        <a href="<?= htmlspecialchars($site['instagram_url']) ?>" target="_blank" class="text-primary fs-5"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($site['linkedin_url'])): ?>
                        <a href="<?= htmlspecialchars($site['linkedin_url']) ?>" target="_blank" class="text-primary fs-5"><i class="fab fa-linkedin"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <hr class="mb-5">

            <h4 class="fw-bold text-primary mb-4">Frequently Asked Questions</h4>
            <div class="accordion accordion-flush" id="faqAccordion">
                <div class="accordion-item bg-transparent">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent fw-bold px-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            How can I join as a student?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body px-0 text-muted small">
                            You can visit any of our centers directly or fill out the contact form. We focus on youth aged 17-23 from marginalized backgrounds.
                        </div>
                    </div>
                </div>
                <div class="accordion-item bg-transparent">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent fw-bold px-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            Is there any fee for the courses?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body px-0 text-muted small">
                            Our primary mission is to empower the underprivileged. While most courses are free, some have a nominal registration fee to ensure commitment.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">
                <h3 class="fw-bold text-primary mb-4">Send us a Message</h3>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?= $success ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="contact.php" id="contactForm">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-4">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-3 border-0 shadow-sm" placeholder="John Doe" required pattern="[A-Za-z\s]+" title="Full Name should only contain alphabets and spaces">
                        </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg rounded-3 border-light bg-light shadow-none focus-primary" placeholder="name@example.com" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Message</label>
                        <textarea name="message" class="form-control rounded-3 border-light bg-light shadow-none focus-primary" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>

                    <!-- Security Challenge / CAPTCHA -->
                    <?php echo sb_render_captcha_widget('contact', 'Security Challenge'); ?>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">Send Message <i class="fas fa-paper-plane ms-2"></i></button>
                </form>
            </div>
        </div>
    </div>

    <!-- Map and Center Locations -->
    <div class="mt-5 pt-5">
        <h2 class="fw-bold text-primary mb-4 text-center">Our Training Centers</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-primary mb-2">Raghubir Nagar Center</h6>
                        <p class="small text-muted mb-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i>Basti Vikas Kender, R-block, Raghubir Nagar, New Delhi-110027</p>
                        <a href="https://www.google.com/maps/search/?api=1&query=Saksham+Bharti+Raghubir+Nagar" target="_blank" class="btn btn-link p-0 text-decoration-none small fw-bold">View on Maps <i class="fas fa-external-link-alt ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-primary mb-2">Vikas Nagar Center</h6>
                        <p class="small text-muted mb-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i>B-21/22, Vikas Kunj (extn), Vikas Nagar, New Delhi-110059</p>
                        <a href="https://www.google.com/maps/search/?api=1&query=Saksham+Bharti+Vikas+Nagar" target="_blank" class="btn btn-link p-0 text-decoration-none small fw-bold">View on Maps <i class="fas fa-external-link-alt ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-primary mb-2">Dwarka Center</h6>
                        <p class="small text-muted mb-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i>Plot No. 1, Dwarka Sector 2, New Delhi-110075</p>
                        <a href="https://www.google.com/maps/search/?api=1&query=Saksham+Pratibha+Kendra+Dwarka" target="_blank" class="btn btn-link p-0 text-decoration-none small fw-bold">View on Maps <i class="fas fa-external-link-alt ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-primary mb-2">Aya Nagar Center</h6>
                        <p class="small text-muted mb-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i>B-27, phase 2, Aya Nagar, New Delhi-110047</p>
                        <a href="https://www.google.com/maps/search/?api=1&query=Saksham+Bharti+Aya+Nagar" target="_blank" class="btn btn-link p-0 text-decoration-none small fw-bold">View on Maps <i class="fas fa-external-link-alt ms-1"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-lift">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-primary mb-2">Nangloi Center</h6>
                        <p class="small text-muted mb-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i>Nangloi, New Delhi (Recently Opened Training Center)</p>
                        <a href="https://www.google.com/maps/search/?api=1&query=Saksham+Bharti+Nangloi" target="_blank" class="btn btn-link p-0 text-decoration-none small fw-bold">View on Maps <i class="fas fa-external-link-alt ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .focus-primary:focus {
        border-color: var(--primary-color) !important;
        background-color: #fff !important;
        box-shadow: 0 0 0 0.25rem rgba(31, 50, 127, 0.1) !important;
    }
</style>

<?php require_once 'includes/footer.php'; ?>


