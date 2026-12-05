<?php
// api_company_login.php
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/india_geo.php';
require_once __DIR__ . '/backend/config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$captcha_code = trim($_POST['captcha_code'] ?? '');
$csrf_token = trim($_POST['csrf_token'] ?? '');

// 1. Check Brute-Force Lockout
if (sb_check_login_lockout('company_login', $email, $rem_secs)) {
    $mins = ceil($rem_secs / 60);
    echo json_encode([
        'success' => false, 
        'error'   => "Account locked due to multiple failed login attempts. Please wait {$mins} minute(s) before trying again."
    ]);
    exit;
}

// 2. IP Rate Limiting (Prevent credential-stuffing bot floods)
if (!sb_check_rate_limit('company_login_ip', 15, 300, $retry_after)) {
    echo json_encode([
        'success' => false, 
        'error'   => 'Too many login attempts from your network. Please wait a few minutes before trying again.'
    ]);
    exit;
}

// 3. Honeypot Verification
if (!sb_verify_honeypot()) {
    echo json_encode(['success' => false, 'error' => 'Automated bot traffic detected.']);
    exit;
}

// 4. CSRF Token Verification
if (!sb_verify_csrf_token('company_login', $csrf_token)) {
    echo json_encode(['success' => false, 'error' => 'Session security token expired. Please reload the page.']);
    exit;
}

// 5. CAPTCHA Verification
if (!sb_verify_captcha('company_login', $captcha_code)) {
    echo json_encode(['success' => false, 'error' => 'Invalid security CAPTCHA code. Please enter the characters shown.']);
    exit;
}

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'error' => 'Please provide both email and password.']);
    exit;
}

$email_val = sb_validate_email_strict($email, true);
if (!$email_val['valid']) {
    echo json_encode(['success' => false, 'error' => $email_val['error']]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, company_name, status, password FROM company_registrations WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($company && password_verify($password, $company['password'])) {
        if ($company['status'] === 'Rejected') {
            echo json_encode(['success' => false, 'error' => 'Your company registration was rejected. Please contact the administrator.']);
            exit;
        }

        // Reset failed login tracking on success
        sb_reset_login_failures('company_login', $email);

        // Regenerate session ID to prevent session fixation attacks
        session_regenerate_id(true);

        // Login successful
        $_SESSION['company_id'] = $company['id'];
        $_SESSION['company_name'] = $company['company_name'];
        $_SESSION['login_time'] = time();
        
        sb_log_security_event('COMPANY_LOGIN_SUCCESS', "Company ID: {$company['id']} ({$company['company_name']}) logged in.");

        echo json_encode(['success' => true]);
    } else {
        // Record failed attempt
        $fail = sb_record_login_failure('company_login', $email, 5, 15);
        if ($fail['locked_out']) {
            echo json_encode([
                'success' => false, 
                'error'   => 'Account locked out for 15 minutes due to 5 consecutive failed attempts.'
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'error'   => "Invalid email or password. ({$fail['remaining']} attempt(s) remaining before temporary lockout)."
            ]);
        }
    }
} catch (PDOException $e) {
    error_log("Company Login DB Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'A system error occurred. Please try again.']);
}
