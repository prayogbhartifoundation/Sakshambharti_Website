<?php
// volunteer.php
$page_title       = 'Become a Volunteer | Saksham Bharti';
$page_description = 'Join 250+ volunteers at Saksham Bharti. Sign up to make a difference in the lives of underprivileged youth through teaching, mentoring, and community outreach in New Delhi.';
require_once __DIR__ . '/backend/config/db.php';
require_once __DIR__ . '/backend/includes/functions.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/india_geo.php';

// Handle Volunteer Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'volunteer') {
    $name     = sanitize_input($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $interest = sanitize_input($_POST['interest'] ?? '');

    // Preserve old input for user convenience in case of validation failure
    $_SESSION['volunteer_old_input'] = [
        'name'     => $name,
        'email'    => $email,
        'phone'    => $phone,
        'interest' => $interest
    ];

    // 1. IP & Action Rate Limiting (DoS / flood prevention: max 5 submissions per minute)
    if (!sb_check_rate_limit('volunteer', 5, 60)) {
        set_flash_message('volunteer_error', 'Too many requests. Please wait a minute before trying again.');
        header("Location: volunteer.php");
        exit;
    }

    // 2. Invisible Honeypot Anti-Bot Trap
    if (!sb_verify_honeypot()) {
        sb_log_security_event('BOT_BLOCKED', 'Bot caught in volunteer form honeypot');
        set_flash_message('volunteer_error', 'Automated submission detected and blocked by security guard.');
        header("Location: volunteer.php");
        exit;
    }

    // 3. Cryptographic CSRF Token Verification
    if (!sb_verify_csrf_token('volunteer', $_POST['csrf_token'] ?? '')) {
        set_flash_message('volunteer_error', 'Security session token expired or invalid. Please refresh and try again.');
        header("Location: volunteer.php");
        exit;
    }

    // 4. Form Submission Time-Gate (Bots submit instantaneously in < 2 seconds)
    if (!sb_verify_form_time('volunteer', 2, 7200)) {
        set_flash_message('volunteer_error', 'Form was submitted too quickly. Please take a moment to review and fill all details.');
        header("Location: volunteer.php");
        exit;
    }

    // 5. Dynamic Visual CAPTCHA Verification
    $captcha_code = trim($_POST['captcha_code'] ?? '');
    if (!sb_verify_captcha('volunteer', $captcha_code)) {
        set_flash_message('volunteer_error', 'Invalid security verification code. Please type the 5 characters shown in the CAPTCHA image.');
        header("Location: volunteer.php");
        exit;
    }

    // 6. Data Validation
    if (empty($name) || empty($email) || empty($phone) || empty($interest)) {
        set_flash_message('volunteer_error', 'Please fill all required volunteer fields.');
        header("Location: volunteer.php");
        exit;
    }

    if (!preg_match("/^[a-zA-Z\s\.\,\'\-]+$/", $name)) {
        set_flash_message('volunteer_error', 'Full Name should only contain letters and standard punctuation.');
        header("Location: volunteer.php");
        exit;
    }

    // Validate Email Address
    $email_val = sb_validate_email_strict($email, true);
    if (!$email_val['valid']) {
        set_flash_message('volunteer_error', $email_val['error']);
        header("Location: volunteer.php");
        exit;
    }

    // Validate Indian Phone Number (+91 prefill & 10-digit mobile)
    $phone_val = sb_validate_indian_phone($phone);
    if (!$phone_val['valid']) {
        set_flash_message('volunteer_error', $phone_val['error']);
        header("Location: volunteer.php");
        exit;
    }
    $formatted_phone = $phone_val['formatted'];

    try {
        $stmt = $pdo->prepare("INSERT INTO volunteers (name, email, phone, interest) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $formatted_phone, $interest]);
        
        // Clear preserved input on successful submission
        unset($_SESSION['volunteer_old_input']);

        // Send email notification to admin
        $subject = "New Volunteer Signup: " . htmlspecialchars($name);
        $body = "<strong>Name:</strong> " . htmlspecialchars($name) . "<br><strong>Email:</strong> " . htmlspecialchars($email) . "<br><strong>Phone:</strong> " . htmlspecialchars($formatted_phone) . "<br><strong>Interest:</strong> " . htmlspecialchars($interest);
        send_notification_email($subject, $body);

        // Send confirmation & Registration Desk portal credentials to the volunteer
        $volunteer_portal_password = get_active_volunteer_portal_password($pdo);
        $vol_mail_sent = send_volunteer_registration_email(
            $email,
            $name,
            $interest,
            $formatted_phone,
            $volunteer_portal_password
        );

        if ($vol_mail_sent) {
            set_flash_message('volunteer_success', 'Thank you for signing up to volunteer! Your registration and Volunteer Portal login credentials have been sent to ' . htmlspecialchars($email) . '.');
        } else {
            set_flash_message('volunteer_success', 'Thank you for signing up to volunteer! Your registration has been received successfully.');
        }
    } catch (PDOException $e) {
        sb_log_security_event('DB_ERROR', 'Volunteer insert failed: ' . $e->getMessage());
        set_flash_message('volunteer_error', 'Database error: ' . $e->getMessage());
    }

    header("Location: volunteer.php");
    exit;
}

// Handle Volunteer Forgot Password Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'volunteer_forgot') {
    $forgot_email = trim($_POST['forgot_email'] ?? '');
    $_SESSION['volunteer_forgot_old_email'] = $forgot_email;

    if (!sb_check_rate_limit('volunteer_forgot', 5, 60)) {
        set_flash_message('volunteer_forgot_error', 'Too many requests. Please wait a minute before trying again.');
        header("Location: volunteer.php?forgot=1#volunteerForgotPane");
        exit;
    }

    if (!sb_verify_honeypot()) {
        sb_log_security_event('BOT_BLOCKED', 'Bot caught in volunteer forgot password honeypot');
        set_flash_message('volunteer_forgot_error', 'Automated submission detected and blocked by security guard.');
        header("Location: volunteer.php?forgot=1#volunteerForgotPane");
        exit;
    }

    if (!sb_verify_csrf_token('volunteer_forgot', $_POST['csrf_token'] ?? '')) {
        set_flash_message('volunteer_forgot_error', 'Security session token expired or invalid. Please refresh and try again.');
        header("Location: volunteer.php?forgot=1#volunteerForgotPane");
        exit;
    }

    if (!sb_verify_form_time('volunteer_forgot', 2, 7200)) {
        set_flash_message('volunteer_forgot_error', 'Form was submitted too quickly. Please wait a moment and try again.');
        header("Location: volunteer.php?forgot=1#volunteerForgotPane");
        exit;
    }

    $captcha_code = trim($_POST['captcha_code'] ?? '');
    if (!sb_verify_captcha('volunteer_forgot', $captcha_code)) {
        set_flash_message('volunteer_forgot_error', 'Invalid security verification code. Please type the 5 characters shown in the CAPTCHA image.');
        header("Location: volunteer.php?forgot=1#volunteerForgotPane");
        exit;
    }

    $email_val = sb_validate_email_strict($forgot_email, false);
    if (!$email_val['valid']) {
        set_flash_message('volunteer_forgot_error', $email_val['error']);
        header("Location: volunteer.php?forgot=1#volunteerForgotPane");
        exit;
    }

    $res = volunteer_forgot_password($pdo, $forgot_email);
    if (!empty($res['success'])) {
        unset($_SESSION['volunteer_forgot_old_email']);
        set_flash_message('volunteer_forgot_success', $res['message']);
    } else {
        set_flash_message('volunteer_forgot_error', $res['error'] ?? 'Unable to reset password.');
    }

    header("Location: volunteer.php?forgot=1#volunteerForgotPane");
    exit;
}

require_once 'includes/header.php';

$vol_err     = get_flash_message('volunteer_error');
$vol_succ    = get_flash_message('volunteer_success');
$forgot_err  = get_flash_message('volunteer_forgot_error');
$forgot_succ = get_flash_message('volunteer_forgot_success');

$show_forgot = isset($_GET['forgot']) || !empty($forgot_err) || !empty($forgot_succ);

$old_input = $_SESSION['volunteer_old_input'] ?? [];
unset($_SESSION['volunteer_old_input']);

$old_forgot_email = $_SESSION['volunteer_forgot_old_email'] ?? '';
unset($_SESSION['volunteer_forgot_old_email']);

$old_name     = $old_input['name'] ?? '';
$old_email    = $old_input['email'] ?? '';
$old_phone    = !empty($old_input['phone']) ? $old_input['phone'] : '+91 ';
$old_interest = $old_input['interest'] ?? '';
?>

<!-- Hero Section -->
<section class="position-relative py-5 overflow-hidden" style="background: linear-gradient(135deg, #1f327f 0%, #0f1c4a 100%);">
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden" style="z-index:0; opacity:0.15;">
        <div class="position-absolute rounded-circle bg-white" style="width:400px;height:400px;top:-100px;right:-60px;filter:blur(65px);"></div>
        <div class="position-absolute rounded-circle bg-white" style="width:280px;height:280px;bottom:-50px;left:-60px;filter:blur(55px);"></div>
    </div>
    <div class="container text-center py-5 position-relative" style="z-index:1;">
        <div class="d-inline-flex align-items-center bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill mb-4 border border-white border-opacity-25" style="backdrop-filter:blur(10px);">
            <i class="fas fa-hands-helping me-2" style="color:#ffc107;"></i>
            <span class="small fw-semibold">JOIN 250+ CHANGEMAKERS — GET INVOLVED TODAY</span>
        </div>
        <h1 class="display-3 fw-bolder mb-3 text-white">Become a Volunteer</h1>
        <p class="lead text-light opacity-75 mx-auto" style="max-width:680px;">Give your time, share your skills, and help us transform the lives of underprivileged youth. Every hour you give creates a ripple of lasting change.</p>
    </div>
</section>

<div class="container py-5 mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold text-primary mb-4">Why Volunteer with Us?</h2>
                    <p class="mb-4">At Saksham Bharti, our volunteers are the backbone of our operations. By giving your time, you're directly contributing to the empowerment of underprivileged youth.</p>
                    
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0 me-3">
                            <i class="fas fa-graduation-cap fa-2x text-secondary"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Impact Lives</h5>
                            <p class="text-muted small mb-0">Help students transition from aksham (incompetent) to saksham (competent).</p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0 me-3">
                            <i class="fas fa-network-wired fa-2x text-secondary"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Professional Growth</h5>
                            <p class="text-muted small mb-0">Network with 250+ professionals from diverse backgrounds.</p>
                        </div>
                    </div>

                    <div class="d-flex">
                        <div class="flex-shrink-0 me-3">
                            <i class="fas fa-heart fa-2x text-secondary"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Personal Satisfaction</h5>
                            <p class="text-muted small mb-0">Experience the joy of selfless service and community building.</p>
                        </div>
                    </div>

                    <div class="card border-0 bg-light rounded-4 p-4 mt-4 shadow-sm border-start border-4 border-secondary">
                        <div class="d-flex align-items-start">
                            <div class="me-3 text-secondary">
                                <i class="fas fa-id-card fa-2x"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-primary mb-1">Lifetime Membership</h5>
                                <p class="small text-muted mb-0">Individuals who share our mission and wish to support our operational framework can become lifetime members of Saksham Bharti by paying a nominal one-time membership fee of <strong>₹1,000</strong>.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 border-top border-5 border-primary">
                        <h3 class="fw-bold text-primary mb-3 text-center">Join the Mission</h3>

                        <!-- Mode Switcher: New Volunteer Registration vs Forgot Password -->
                        <ul class="nav nav-pills nav-fill bg-light p-1 rounded-pill mb-4" id="volunteerPortalTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill fw-semibold <?= $show_forgot ? '' : 'active' ?>" id="tab-signup-btn"
                                        data-bs-toggle="pill" data-bs-target="#volunteerSignupPane" type="button" role="tab">
                                    <i class="fas fa-user-plus me-1"></i> New Signup
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill fw-semibold <?= $show_forgot ? 'active' : '' ?>" id="tab-forgot-btn"
                                        data-bs-toggle="pill" data-bs-target="#volunteerForgotPane" type="button" role="tab">
                                    <i class="fas fa-key me-1"></i> Forgot Password
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="volunteerPortalTabContent">
                            <!-- TAB 1: VOLUNTEER SIGNUP -->
                            <div class="tab-pane fade <?= $show_forgot ? '' : 'show active' ?>" id="volunteerSignupPane" role="tabpanel">
                                <?php if ($vol_err): ?>
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($vol_err) ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                <?php if ($vol_succ): ?>
                                    <div class="alert alert-success alert-dismissible fade show text-center">
                                        <i class="fas fa-check-circle fa-3x mb-3 d-block text-success"></i>
                                        <?= htmlspecialchars($vol_succ) ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <form method="POST" action="volunteer.php" id="volunteerForm" novalidate>
                                    <input type="hidden" name="action" value="volunteer">
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" for="name">Full Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
                                            <input type="text" name="name" id="name" class="form-control form-control-lg rounded-end-3" 
                                                   placeholder="e.g. Rahul Sharma" value="<?= htmlspecialchars($old_name) ?>" 
                                                   required pattern="[A-Za-z\s\.\,\'\-]+" title="Full Name should only contain alphabets and spaces">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" for="email">Email Address <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
                                            <input type="email" name="email" id="email" class="form-control form-control-lg rounded-end-3" 
                                                   placeholder="rahul@example.com" value="<?= htmlspecialchars($old_email) ?>" required>
                                        </div>
                                        <div id="emailFeedback" class="form-text mt-1"></div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold" for="phone">Mobile Number <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-phone-alt text-muted"></i></span>
                                            <input type="tel" name="phone" id="phone" class="form-control form-control-lg rounded-end-3" 
                                                   placeholder="+91 98XXXXXXXX" value="<?= htmlspecialchars($old_phone) ?>" 
                                                   required maxlength="15">
                                        </div>
                                        <div class="form-text text-muted" style="font-size:0.75rem;">Pre-filled with <code>+91</code>. Enter 10-digit Indian mobile number.</div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold" for="interest">Area of Interest <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-hands-helping text-muted"></i></span>
                                            <select name="interest" id="interest" class="form-select form-select-lg rounded-end-3" required>
                                                <option value="" <?= empty($old_interest) ? 'selected' : '' ?> disabled>Select an option</option>
                                                <?php
                                                $interest_options = [
                                                    'IT Training', 'Vocational Skills', 'Soft Skills', 'Mentorship',
                                                    'Job Placement', 'Fundraising', 'Event Management', 'Social Outreach',
                                                    'Green Initiatives', 'Admin Support'
                                                ];
                                                foreach ($interest_options as $opt):
                                                    $sel = ($old_interest === $opt) ? 'selected' : '';
                                                ?>
                                                    <option value="<?= htmlspecialchars($opt) ?>" <?= $sel ?>><?= htmlspecialchars($opt) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- SECURITY CAPTCHA & ANTI-BOT WIDGET -->
                                    <?php echo sb_render_captcha_widget('volunteer', ''); ?>

                                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm mt-3" id="submitVolunteerBtn">
                                        <i class="fas fa-paper-plane me-2"></i>Sign Up to Volunteer
                                    </button>
                                </form>

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3 border-top small">
                                    <a href="#volunteerForgotPane" class="text-decoration-none fw-semibold text-primary" onclick="switchToVolunteerForgot(event)">
                                        <i class="fas fa-key me-1"></i>Forgot Password?
                                    </a>
                                    <a href="frontdesk_login.php" class="text-decoration-none text-muted fw-semibold">
                                        Volunteer Portal Login <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- TAB 2: FORGOT PASSWORD -->
                            <div class="tab-pane fade <?= $show_forgot ? 'show active' : '' ?>" id="volunteerForgotPane" role="tabpanel">
                                <p class="text-muted small mb-3">
                                    Already registered as a volunteer? Enter your registered email address below and we will reset your Registration Desk (Volunteer Portal) password and email the new credentials to you.
                                </p>

                                <?php if ($forgot_err): ?>
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($forgot_err) ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                <?php if ($forgot_succ): ?>
                                    <div class="alert alert-success alert-dismissible fade show text-center">
                                        <i class="fas fa-check-circle fa-3x mb-3 d-block text-success"></i>
                                        <?= htmlspecialchars($forgot_succ) ?>
                                        <div class="mt-3">
                                            <a href="frontdesk_login.php" class="btn btn-sm btn-success rounded-pill px-4">
                                                <i class="fas fa-sign-in-alt me-1"></i> Go to Volunteer Portal Login
                                            </a>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>

                                <form method="POST" action="volunteer.php" id="volunteerForgotForm" novalidate>
                                    <input type="hidden" name="action" value="volunteer_forgot">

                                    <div class="mb-4">
                                        <label class="form-label fw-bold" for="forgot_email">Registered Email Address <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
                                            <input type="email" name="forgot_email" id="forgot_email" class="form-control form-control-lg rounded-end-3"
                                                   placeholder="your-registered-email@example.com" value="<?= htmlspecialchars($old_forgot_email) ?>" required>
                                        </div>
                                    </div>

                                    <!-- SECURITY CAPTCHA & ANTI-BOT WIDGET -->
                                    <?php echo sb_render_captcha_widget('volunteer_forgot', ''); ?>

                                    <button type="submit" class="btn btn-warning btn-lg w-100 rounded-pill shadow-sm mt-3 fw-bold text-dark" id="submitForgotBtn">
                                        <i class="fas fa-paper-plane me-2"></i>Reset &amp; Email New Password
                                    </button>
                                </form>

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3 border-top small">
                                    <a href="#volunteerSignupPane" class="text-decoration-none fw-semibold text-primary" onclick="switchToVolunteerSignup(event)">
                                        <i class="fas fa-arrow-left me-1"></i> Back to New Volunteer Signup
                                    </a>
                                    <a href="frontdesk_login.php" class="text-decoration-none text-muted fw-semibold">
                                        Volunteer Portal Login <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<!-- Phone & Email Validation Scripts -->
<script src="includes/india_geo.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Setup Indian phone input (+91 prefill & 10-digit mobile enforcement)
    if (typeof setupIndianPhoneInput === 'function') {
        setupIndianPhoneInput(document.getElementById('phone'));
    }

    // Setup strict email validation
    if (typeof setupEmailValidation === 'function') {
        setupEmailValidation(document.getElementById('email'), document.getElementById('emailFeedback'), true);
    }
});

// Client-side validation before submission
document.getElementById('volunteerForm').addEventListener('submit', function(e) {
    const nameInput = document.getElementById('name');
    if (nameInput && nameInput.value.trim().length === 0) {
        e.preventDefault();
        alert('Please enter your full name.');
        nameInput.focus();
        return false;
    }

    const emailInput = document.getElementById('email');
    if (emailInput) {
        const email = emailInput.value.trim();
        if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email)) {
            e.preventDefault();
            alert('Please enter a valid email address.');
            emailInput.focus();
            return false;
        }
    }

    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        const phone = phoneInput.value.trim();
        const digits = phone.replace(/\D/g, '');
        const validPhone = (digits.startsWith('91') && digits.length === 12 && /^[6-9]/.test(digits.substring(2)))
                        || (digits.length === 10 && /^[6-9]/.test(digits));
        if (!validPhone) {
            e.preventDefault();
            alert('Please enter a valid 10-digit Indian mobile number (+91 9XXXXXXXXX).');
            phoneInput.focus();
            return false;
        }
    }

    const interestSelect = document.getElementById('interest');
    if (interestSelect && !interestSelect.value) {
        e.preventDefault();
        alert('Please select an Area of Interest.');
        interestSelect.focus();
        return false;
    }

    const captchaInput = document.getElementById('sb_captcha_input_volunteer');
    if (captchaInput && captchaInput.value.trim().length === 0) {
        e.preventDefault();
        alert('Please enter the 5-character security CAPTCHA code shown in the image.');
        captchaInput.focus();
        return false;
    }

    // Disable submit button on valid submission to prevent duplicate clicks
    const btn = document.getElementById('submitVolunteerBtn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
    }
});

function switchToVolunteerForgot(e) {
    if (e) e.preventDefault();
    const tabBtn = document.getElementById('tab-forgot-btn');
    if (tabBtn && window.bootstrap && bootstrap.Tab) {
        new bootstrap.Tab(tabBtn).show();
    } else if (tabBtn) {
        tabBtn.click();
    }
    const emailEl = document.getElementById('forgot_email');
    if (emailEl) setTimeout(() => emailEl.focus(), 180);
}

function switchToVolunteerSignup(e) {
    if (e) e.preventDefault();
    const tabBtn = document.getElementById('tab-signup-btn');
    if (tabBtn && window.bootstrap && bootstrap.Tab) {
        new bootstrap.Tab(tabBtn).show();
    } else if (tabBtn) {
        tabBtn.click();
    }
}

const forgotForm = document.getElementById('volunteerForgotForm');
if (forgotForm) {
    forgotForm.addEventListener('submit', function(e) {
        const emailEl = document.getElementById('forgot_email');
        if (emailEl) {
            const email = emailEl.value.trim();
            if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email)) {
                e.preventDefault();
                alert('Please enter your registered email address.');
                emailEl.focus();
                return false;
            }
        }
        const captchaInput = document.getElementById('sb_captcha_input_volunteer_forgot');
        if (captchaInput && captchaInput.value.trim().length === 0) {
            e.preventDefault();
            alert('Please enter the 5-character security CAPTCHA code shown in the image.');
            captchaInput.focus();
            return false;
        }
        const btn = document.getElementById('submitForgotBtn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending Reset Email...';
        }
    });
}
</script>
