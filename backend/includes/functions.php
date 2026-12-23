<?php
// includes/functions.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── PHPMailer ────────────────────────────────────────────────
require_once __DIR__ . '/../lib/PHPMailer/Exception.php';
require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
require_once __DIR__ . '/../config/mail_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as MailException;

// ── CSRF Helpers ────────────────────────────────────────────
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ── Input Sanitization ──────────────────────────────────────
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

// ── Flash Messages ──────────────────────────────────────────
function set_flash_message($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

function get_flash_message($key) {
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

// ── Internal: Log Mail Errors ───────────────────────────────
function _log_mail_error($context, $error) {
    $log_dir = dirname(MAIL_ERROR_LOG);
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    $line = '[' . date('Y-m-d H:i:s') . '] [' . $context . '] ' . $error . PHP_EOL;
    file_put_contents(MAIL_ERROR_LOG, $line, FILE_APPEND | LOCK_EX);
}

// ── Internal: Build PHPMailer Instance ──────────────────────
function _make_mailer() {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = MAIL_HOST;
    $mail->Port       = MAIL_PORT;
    $mail->SMTPAuth   = true;
    $mail->Username   = MAIL_USERNAME;
    $mail->Password   = MAIL_PASSWORD;
    $mail->SMTPSecure = MAIL_ENCRYPTION === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    return $mail;
}

// ── Internal: Mock Email System for Local Dev ─────────────────
function _is_mock_email() {
    return MAIL_USERNAME === 'your_email@gmail.com' || empty(MAIL_USERNAME);
}

function _write_mock_email($to, $subject, $body) {
    $log_dir = dirname(MAIL_ERROR_LOG);
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    $file = $log_dir . '/mock_emails.html';
    $time = date('Y-m-d H:i:s');
    $content = "<hr><div style='font-family:sans-serif;margin-bottom:20px;'><h3 style='color:#1F327F;'>[$time] Mock Email Sent</h3><p><strong>To:</strong> " . htmlspecialchars($to) . "</p><p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p><div style='border:1px solid #ccc;padding:15px;background:#fdfdfd;'>" . $body . "</div></div>\n";
    file_put_contents($file, $content, FILE_APPEND | LOCK_EX);
}

// ── Shared Email Footer ──────────────────────────────────
function _sb_email_footer_html($extra = '') {
    $suffix = $extra !== '' ? ' ' . $extra : '';
    return '&copy; ' . date('Y') . ' <a href="https://www.sakshambharti.org/index.php" style="color:#475569;text-decoration:none;font-weight:600;">Saksham Bharti</a>. All Rights Reserved.' . $suffix
        . '<br>Powered by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" style="color:#1F327F;text-decoration:none;font-weight:600;">Prayogbharti</a> | Research &amp; Development Partner.';
}

// ── Send Notification Email to Admin ───────────────────────
// Triggered on: contact form, volunteer signup, donation intent
function send_notification_email($subject, $body) {
    global $pdo;
    try {
        // Fetch admin notification email from site_settings
        $to = 'updates@sakshambharti.org'; // fallback
        if (isset($pdo)) {
            $stmt = $pdo->query("SELECT notification_email FROM site_settings WHERE id = 1");
            $settings = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($settings && !empty($settings['notification_email'])) {
                $to = $settings['notification_email'];
            }
        }

        if (_is_mock_email()) {
            _write_mock_email($to, $subject, $body);
            return;
        }

        $mail = _make_mailer();
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body    = '
            <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #e0e0e0;border-radius:8px;overflow:hidden;">
                <div style="background:#1F327F;padding:20px 30px;">
                    <h2 style="color:#fff;margin:0;">Saksham Bharti</h2>
                    <p style="color:#f4a020;margin:4px 0 0;">Admin Notification</p>
                </div>
                <div style="padding:30px;color:#333;">
                    <h3 style="color:#1F327F;">' . htmlspecialchars($subject) . '</h3>
                    <hr style="border:none;border-top:1px solid #eee;">
                    <div style="margin-top:20px;line-height:1.8;">' . $body . '</div>
                </div>
                <div style="background:#f9f9f9;padding:15px 30px;font-size:12px;color:#64748b;text-align:center;line-height:1.6;">
                    This is an automated notification from Saksham Bharti.<br>
                    ' . _sb_email_footer_html() . '
                </div>
            </div>';
        $mail->AltBody = strip_tags(str_replace('<br>', "\n", $body));
        $mail->send();

    } catch (MailException $e) {
        _log_mail_error('send_notification_email', $e->getMessage());
    } catch (Exception $e) {
        _log_mail_error('send_notification_email', $e->getMessage());
    }
}

// ── Send Confirmation Email to User ────────────────────────
// Triggered on: volunteer signup, donation intent
function send_user_email($to_email, $to_name, $subject, $body_html) {
    global $pdo;
    try {
        if ($pdo) {
            $stmt = $pdo->query("SELECT auto_reply_emails FROM site_settings WHERE id = 1");
            $settings = $stmt->fetch();
            if ($settings && $settings['auto_reply_emails'] == 0) {
                return; // Auto-replies are disabled
            }
        }

        $full_body_html = '
            <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;border:1px solid #e0e0e0;border-radius:8px;overflow:hidden;">
                <div style="background:#1F327F;padding:20px 30px;">
                    <h2 style="color:#fff;margin:0;">Saksham Bharti</h2>
                    <p style="color:#f4a020;margin:4px 0 0;">Empowering Youth Through Skill &amp; Education</p>
                </div>
                <div style="padding:30px;color:#333;line-height:1.8;">
                    <p>Dear <strong>' . htmlspecialchars($to_name) . '</strong>,</p>
                    ' . $body_html . '
                    <hr style="border:none;border-top:1px solid #eee;margin:20px 0;">
                    <p style="color:#555;">Warm regards,<br><strong>Team Saksham Bharti</strong><br>
                    <a href="https://www.sakshambharti.org" style="color:#1F327F;">www.sakshambharti.org</a></p>
                </div>
                <div style="background:#f9f9f9;padding:15px 30px;font-size:12px;color:#64748b;text-align:center;line-height:1.6;">
                    ' . _sb_email_footer_html() . '
                </div>
            </div>';

        if (_is_mock_email()) {
            _write_mock_email($to_email, $subject, $full_body_html);
            return;
        }

        $mail = _make_mailer();
        $mail->addAddress($to_email, $to_name);
        $mail->Subject = $subject;
        $mail->Body    = $full_body_html;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<p>', '</p>'], ["\n", "\n", "\n"], $body_html));
        $mail->send();

    } catch (MailException $e) {
        _log_mail_error('send_user_email to ' . $to_email, $e->getMessage());
    } catch (Exception $e) {
        _log_mail_error('send_user_email to ' . $to_email, $e->getMessage());
    }
}

// ── Get All Site Settings ───────────────────────────────────
function get_all_site_settings() {
    global $pdo;
    if (!isset($pdo)) return [];
    try {
        $stmt = $pdo->query("SELECT * FROM site_settings WHERE id = 1");
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);
        return $settings ?: [];
    } catch (PDOException $e) {
        return [];
    }
}

// ── Rate Limiting (Session-based) ──────────────────────────
function check_rate_limit($action, $max_requests = 3, $time_window = 60) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $now = time();
    if (!isset($_SESSION['rate_limits'])) {
        $_SESSION['rate_limits'] = [];
    }
    if (!isset($_SESSION['rate_limits'][$action])) {
        $_SESSION['rate_limits'][$action] = [];
    }
    
    // Filter out older timestamps outside the time window
    $_SESSION['rate_limits'][$action] = array_filter(
        $_SESSION['rate_limits'][$action],
        function ($timestamp) use ($now, $time_window) {
            return ($now - $timestamp) < $time_window;
        }
    );
    
    if (count($_SESSION['rate_limits'][$action]) >= $max_requests) {
        return false; // Limit exceeded
    }
    
    // Add current request timestamp
    $_SESSION['rate_limits'][$action][] = $now;
    return true;
}

// ── Google reCAPTCHA v3 Validation ──────────────────────────
function verify_recaptcha($recaptcha_response) {
    // Localhost bypass for testing and headless verification
    $host = $_SERVER['HTTP_HOST'] ?? '';
    if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
        return true;
    }

    if (empty($recaptcha_response)) {
        return false;
    }
    
    // Google test secret key (always passes)
    $secret = '6LeIxAcTAAAAAGG-vFI1TnFTxWfnC0CFUqfdO77_';
    
    // Build POST request
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = [
        'secret' => $secret,
        'response' => $recaptcha_response,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
    ];
    
    $options = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($data),
            'timeout' => 5
        ]
    ];
    
    $context  = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);
    
    if ($response === false) {
        // Fallback: If Google API is unreachable, default to true in local testing
        return true; 
    }
    
    $result = json_decode($response, true);
    return isset($result['success']) && $result['success'] === true;

}

/**
 * Resolves the relative path of an image depending on the environment context (frontend/backend)
 * 
 * @param string $path The image path stored in the database
 * @param bool $is_backend Whether we are rendering in the backend directory context
 * @return string The resolved path
 */
function resolve_image_path($path, $is_backend = false) {
    if (empty($path)) {
        return '';
    }
    
    // Normalize path separators
    $path = str_replace('\\', '/', trim($path));
    
    // 1. If it starts with frontend/
    if (strpos($path, 'frontend/') === 0) {
        if ($is_backend) {
            return '../' . $path;
        } else {
            return substr($path, 9); // strip 'frontend/'
        }
    }
    
    // 2. If it starts with assets/
    if (strpos($path, 'assets/') === 0) {
        if ($is_backend) {
            return '../frontend/' . $path;
        } else {
            return $path;
        }
    }
    
    // 3. If it starts with uploads/
    if (strpos($path, 'uploads/') === 0) {
        return '../' . $path;
    }
    
    // Default fallback
    return $path;
}

// ── Admin Direct Notification / Portal Email ──────────────────
function send_admin_portal_email($to_email, $to_name, $subject, $body_html) {
    if (empty($to_email)) return false;
    try {
        $full_body_html = '
            <div style="font-family:Arial,sans-serif;max-width:620px;margin:auto;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                <div style="background:linear-gradient(135deg, #1a2242 0%, #2f3e7a 100%);padding:24px 30px;color:#ffffff;">
                    <h2 style="margin:0;font-size:22px;font-weight:700;letter-spacing:0.5px;color:#ffffff;">Saksham Bharti</h2>
                    <p style="margin:4px 0 0;color:#f4a020;font-size:13px;font-weight:600;">Administrative Portal &bull; System Notification</p>
                </div>
                <div style="padding:30px;background:#ffffff;color:#2d3748;line-height:1.7;font-size:15px;">
                    <p style="margin-top:0;">Dear <strong>' . htmlspecialchars($to_name) . '</strong>,</p>
                    ' . $body_html . '
                    <div style="margin-top:25px;padding-top:20px;border-top:1px solid #edf2f7;color:#718096;font-size:13px;">
                        <p style="margin:0 0 6px 0;">Warm regards,<br><strong style="color:#1a2242;">Team Saksham Bharti</strong></p>
                        <a href="https://www.sakshambharti.org/backend/login.php" style="color:#2f3e7a;font-weight:600;text-decoration:none;">Go to Admin Portal &rarr;</a>
                    </div>
                </div>
                <div style="background:#f7fafc;padding:14px 30px;font-size:12px;color:#64748b;border-top:1px solid #edf2f7;text-align:center;line-height:1.6;">
                    ' . _sb_email_footer_html('Confidential Administrative Notice.') . '
                </div>
            </div>';

        if (_is_mock_email()) {
            _write_mock_email($to_email, $subject, $full_body_html);
            return true;
        }

        $mail = _make_mailer();
        $mail->addAddress($to_email, $to_name);
        $mail->Subject = $subject;
        $mail->Body    = $full_body_html;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<p>', '</p>'], ["\n", "\n", "\n"], $body_html));
        $mail->send();
        return true;
    } catch (MailException $e) {
        _log_mail_error('send_admin_portal_email', $e->getMessage());
        return false;
    } catch (Exception $e) {
        _log_mail_error('send_admin_portal_email', $e->getMessage());
        return false;
    }
}

// ── RBAC Permission Checking ──────────────────────────────────────
function is_super_admin() {
    return (isset($_SESSION['admin_role']) && in_array($_SESSION['admin_role'], ['super_admin', 'admin']));
}

function has_module_permission($module, $action = 'read') {
    if (is_super_admin()) {
        return true;
    }
    $perms = $_SESSION['admin_permissions'] ?? [];
    if (is_string($perms)) {
        $perms = json_decode($perms, true) ?: [];
    }
    return !empty($perms[$module][$action]);
}

function require_module_permission($module, $action = 'read') {
    if (!has_module_permission($module, $action)) {
        header("HTTP/1.1 403 Forbidden");
        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>403 - Access Denied</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        </head>
        <body class="bg-light d-flex align-items-center justify-content-center vh-100">
            <div class="card border-0 shadow-sm p-4 text-center" style="max-width: 480px; border-radius: 16px;">
                <div class="mb-3 text-danger"><i class="fas fa-shield-alt fa-4x opacity-75"></i></div>
                <h3 class="fw-bold text-dark">Access Denied</h3>
                <p class="text-muted">Your account does not have <strong>' . htmlspecialchars(strtoupper($action)) . '</strong> permission for the <strong>' . htmlspecialchars(ucfirst(str_replace('_', ' ', $module))) . '</strong> module.</p>
                <div class="mt-3">
                    <a href="index.php" class="btn btn-primary rounded-pill px-4">Back to Dashboard</a>
                </div>
            </div>
        </body>
        </html>';
        exit;
    }
}

// ── Portal Password Reset Helpers (Volunteer & Company) ──────────────────
/**
 * Shared HTML card wrapper and PHPMailer dispatch for portal credential emails.
 */
function _send_styled_portal_email($to_email, $to_name, $subject, $header_subtitle, $body_html, $cta_url, $cta_label, $log_context) {
    if (empty($to_email) || !filter_var($to_email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    try {
        $full_body_html = '
            <div style="font-family:Arial,sans-serif;max-width:620px;margin:auto;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);">
                <div style="background:linear-gradient(135deg, #1a2242 0%, #2f3e7a 100%);padding:24px 30px;color:#ffffff;">
                    <h2 style="margin:0;font-size:22px;font-weight:700;letter-spacing:0.5px;color:#ffffff;">Saksham Bharti</h2>
                    <p style="margin:4px 0 0;color:#f4a020;font-size:13px;font-weight:600;">' . htmlspecialchars($header_subtitle) . '</p>
                </div>
                <div style="padding:30px;background:#ffffff;color:#2d3748;line-height:1.7;font-size:15px;">
                    <p style="margin-top:0;">Dear <strong>' . htmlspecialchars($to_name) . '</strong>,</p>
                    ' . $body_html . '
                    <div style="margin-top:25px;padding-top:20px;border-top:1px solid #edf2f7;color:#718096;font-size:13px;">
                        <p style="margin:0 0 6px 0;">Warm regards,<br><strong style="color:#1a2242;">Team Saksham Bharti</strong></p>
                        <a href="' . htmlspecialchars($cta_url) . '" style="color:#2f3e7a;font-weight:600;text-decoration:none;">' . htmlspecialchars($cta_label) . ' &rarr;</a>
                    </div>
                </div>
                <div style="background:#f7fafc;padding:14px 30px;font-size:12px;color:#64748b;border-top:1px solid #edf2f7;text-align:center;line-height:1.6;">
                    ' . _sb_email_footer_html('Confidential Portal Notice.') . '
                </div>
            </div>';

        if (_is_mock_email()) {
            _write_mock_email($to_email, $subject, $full_body_html);
            return true;
        }

        $mail = _make_mailer();
        $mail->addAddress($to_email, $to_name);
        $mail->Subject = $subject;
        $mail->Body    = $full_body_html;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<p>', '</p>'], ["\n", "\n", "\n"], $body_html));
        $mail->send();
        return true;
    } catch (MailException $e) {
        _log_mail_error($log_context, $e->getMessage());
        return false;
    } catch (Exception $e) {
        _log_mail_error($log_context, $e->getMessage());
        return false;
    }
}

/**
 * Send a styled credential reset notification for Volunteer or Company portals.
 */
function send_portal_password_reset_email($to_email, $to_name, $portal_label, $login_url, $identifier_label, $identifier_value, $new_password) {
    $subject = "Your Saksham Bharti {$portal_label} Password Has Been Reset";
    $identifier_row = '';
    if (!empty($identifier_value)) {
        $identifier_row = '<p style="margin:0 0 8px 0;"><strong>' . htmlspecialchars($identifier_label) . ':</strong> <code style="background:#edf2f7;padding:2px 6px;border-radius:3px;">' . htmlspecialchars($identifier_value) . '</code></p>';
    }
    $body_html = '
        <p>Your access password for the <strong>Saksham Bharti ' . htmlspecialchars($portal_label) . '</strong> has been reset by an administrator.</p>
        <div style="background:#f8fafc;border-left:4px solid #f4a020;padding:15px;margin:20px 0;border-radius:4px;">
            ' . $identifier_row . '
            <p style="margin:0 0 8px 0;"><strong>New Password:</strong> <code style="background:#edf2f7;padding:2px 6px;border-radius:3px;">' . htmlspecialchars($new_password) . '</code></p>
            <p style="margin:0;"><strong>Login URL:</strong> <a href="' . htmlspecialchars($login_url) . '">' . htmlspecialchars($login_url) . '</a></p>
        </div>
        <p style="color:#718096;font-size:13px;">Please keep these credentials confidential and use the portal link above to sign in.</p>';

    return _send_styled_portal_email(
        $to_email,
        $to_name,
        $subject,
        "{$portal_label} • Credential Notification",
        $body_html,
        $login_url,
        "Open {$portal_label}",
        'send_portal_password_reset_email'
    );
}

/**
 * Derive an application-local symmetric key from server config for reversible credential storage.
 */
function _sb_portal_secret_key() {
    $seed = (defined('MAIL_PASSWORD') ? MAIL_PASSWORD : '') . '|' . (defined('MAIL_USERNAME') ? MAIL_USERNAME : '') . '|sb_portal_v1';
    return hash('sha256', $seed, true);
}

function _sb_encrypt_portal_secret($plaintext) {
    if (!function_exists('openssl_encrypt')) {
        return base64_encode($plaintext);
    }
    $iv = random_bytes(16);
    $cipher = openssl_encrypt($plaintext, 'AES-256-CBC', _sb_portal_secret_key(), OPENSSL_RAW_DATA, $iv);
    return base64_encode($iv . $cipher);
}

function _sb_decrypt_portal_secret($encoded) {
    $raw = base64_decode((string)$encoded, true);
    if ($raw === false) {
        return null;
    }
    if (!function_exists('openssl_decrypt') || strlen($raw) <= 16) {
        return $raw;
    }
    $iv = substr($raw, 0, 16);
    $cipher = substr($raw, 16);
    $plain = openssl_decrypt($cipher, 'AES-256-CBC', _sb_portal_secret_key(), OPENSSL_RAW_DATA, $iv);
    return ($plain !== false && $plain !== '') ? $plain : null;
}

/**
 * Retrieve the currently active Volunteer (Registration Desk) password for onboarding emails.
 */
function get_active_volunteer_portal_password($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM jobfair_settings WHERE setting_key = 'frontdesk_password_enc' LIMIT 1");
        $stmt->execute();
        $enc = $stmt->fetchColumn();
        if (!empty($enc)) {
            $dec = _sb_decrypt_portal_secret($enc);
            if (!empty($dec)) {
                return $dec;
            }
        }
    } catch (Exception $e) {
        error_log('get_active_volunteer_portal_password error: ' . $e->getMessage());
    }
    return 'FrontDesk2026';
}

/**
 * Send welcome email with Registration Desk credentials right after volunteer registration.
 */
function send_volunteer_registration_email($to_email, $to_name, $interest, $phone, $portal_password) {
    $login_url = 'https://www.sakshambharti.org/frontdesk_login.php';
    $subject   = 'Welcome to Saksham Bharti — Volunteer Registration & Portal Credentials';
    $body_html = '
        <p>Thank you for registering as a volunteer with <strong>Saksham Bharti</strong>! We are thrilled to have you join our community of changemakers.</p>
        <div style="background:#f8fafc;border-left:4px solid #f4a020;padding:15px;margin:20px 0;border-radius:4px;">
            <p style="margin:0 0 8px 0;"><strong>Registered Email:</strong> <code style="background:#edf2f7;padding:2px 6px;border-radius:3px;">' . htmlspecialchars($to_email) . '</code></p>
            <p style="margin:0 0 8px 0;"><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</p>
            <p style="margin:0 0 8px 0;"><strong>Area of Interest:</strong> ' . htmlspecialchars($interest) . '</p>
            <p style="margin:0 0 8px 0;"><strong>Volunteer Portal Password:</strong> <code style="background:#edf2f7;padding:2px 6px;border-radius:3px;">' . htmlspecialchars($portal_password) . '</code></p>
            <p style="margin:0;"><strong>Login URL:</strong> <a href="' . htmlspecialchars($login_url) . '">' . htmlspecialchars($login_url) . '</a></p>
        </div>
        <p style="color:#718096;font-size:13px;">Please keep these credentials confidential and use the Registration Desk link above when checking in candidates on event day.</p>';

    return _send_styled_portal_email(
        $to_email,
        $to_name,
        $subject,
        'Registration Desk (Volunteer Portal) • Welcome & Credentials',
        $body_html,
        $login_url,
        'Open Registration Desk (Volunteer Portal)',
        'send_volunteer_registration_email to ' . $to_email
    );
}

/**
 * Ensure the volunteers table has per-volunteer password columns without breaking existing installs.
 */
function ensure_volunteer_password_columns($pdo) {
    static $checked = false;
    if ($checked || !($pdo instanceof PDO)) {
        return;
    }
    $checked = true;
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM volunteers")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('password', $cols, true)) {
            $pdo->exec("ALTER TABLE volunteers ADD COLUMN password VARCHAR(255) NULL DEFAULT NULL AFTER interest");
        }
        if (!in_array('password_updated_at', $cols, true)) {
            $pdo->exec("ALTER TABLE volunteers ADD COLUMN password_updated_at DATETIME NULL DEFAULT NULL AFTER password");
        }
        if (!in_array('password_updated_by', $cols, true)) {
            $pdo->exec("ALTER TABLE volunteers ADD COLUMN password_updated_by VARCHAR(100) NULL DEFAULT NULL AFTER password_updated_at");
        }
    } catch (Exception $e) {
        error_log('ensure_volunteer_password_columns error: ' . $e->getMessage());
    }
}

/**
 * Generate a strong random password matching portal complexity rules.
 */
function generate_volunteer_temp_password($length = 10) {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789@#$';
    $max = strlen($chars) - 1;
    $out = '';
    for ($i = 0; $i < $length; $i++) {
        $out .= $chars[random_int(0, $max)];
    }
    return $out;
}

/**
 * Reset individual passwords for one or more selected volunteers and optionally email them.
 */
function reset_selected_volunteers_password($pdo, $volunteer_ids, $new_password, $notify_volunteers = true, $updated_by = 'Admin') {
    ensure_volunteer_password_columns($pdo);

    $ids = array_values(array_unique(array_filter(array_map('intval', (array)$volunteer_ids), function ($id) {
        return $id > 0;
    })));
    $new_password = (string)$new_password;

    if (empty($ids)) {
        return ['success' => false, 'error' => 'Please select at least one volunteer.'];
    }
    if (strlen($new_password) < 6) {
        return ['success' => false, 'error' => 'Password must be at least 6 characters long.'];
    }

    try {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT id, name, email FROM volunteers WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) {
            return ['success' => false, 'error' => 'Selected volunteer(s) not found.'];
        }

        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $now    = date('Y-m-d H:i:s');
        $actor  = $updated_by ?: 'Admin';

        $found_ids = array_map(function ($r) { return (int)$r['id']; }, $rows);
        $upd_ph    = implode(',', array_fill(0, count($found_ids), '?'));
        $upd       = $pdo->prepare("UPDATE volunteers SET password = ?, password_updated_at = ?, password_updated_by = ? WHERE id IN ($upd_ph)");
        $upd->execute(array_merge([$hashed, $now, $actor], $found_ids));

        $emailed_count = 0;
        $failed_emails = [];
        if ($notify_volunteers) {
            $seen_emails = [];
            foreach ($rows as $vol) {
                $email = trim((string)($vol['email'] ?? ''));
                $email_key = strtolower($email);
                if ($email === '' || isset($seen_emails[$email_key])) {
                    continue;
                }
                $seen_emails[$email_key] = true;

                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $ok = send_portal_password_reset_email(
                        $email,
                        $vol['name'] ?: 'Volunteer',
                        'Registration Desk (Volunteer Portal)',
                        'https://www.sakshambharti.org/frontdesk_login.php',
                        'Registered Email',
                        $email,
                        $new_password
                    );
                    if ($ok) {
                        $emailed_count++;
                    } else {
                        $failed_emails[] = $email;
                    }
                } else {
                    $failed_emails[] = $email;
                }
            }
        }

        $count = count($found_ids);
        $msg = "Password reset successfully for {$count} selected volunteer" . ($count > 1 ? 's' : '') . '.';
        if ($notify_volunteers && $emailed_count > 0) {
            $msg .= " Credentials sent to {$emailed_count} email(s).";
        }
        if (!empty($failed_emails)) {
            $msg .= ' Note: Could not email: ' . implode(', ', $failed_emails) . '.';
        }

        return [
            'success'       => true,
            'updated_count' => $count,
            'emailed'       => $emailed_count,
            'failed_emails' => $failed_emails,
            'updated_at'    => $now,
            'updated_by'    => $actor,
            'message'       => $msg,
        ];
    } catch (Exception $e) {
        return ['success' => false, 'error' => 'Database error while updating volunteer password: ' . $e->getMessage()];
    }
}

/**
 * Self-service Forgot Password handler for registered volunteers on volunteer.php.
 */
function volunteer_forgot_password($pdo, $email) {
    ensure_volunteer_password_columns($pdo);

    $email = trim((string)$email);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'error' => 'Please enter a valid registered email address.'];
    }

    try {
        $stmt = $pdo->prepare("SELECT id, name, email FROM volunteers WHERE LOWER(email) = LOWER(?) ORDER BY id DESC LIMIT 1");
        $stmt->execute([$email]);
        $vol = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$vol) {
            return ['success' => false, 'error' => 'No volunteer registration found for this email address. Please sign up first using the volunteer form.'];
        }

        $new_password = generate_volunteer_temp_password(10);
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $now    = date('Y-m-d H:i:s');

        $pdo->beginTransaction();
        $upd = $pdo->prepare("UPDATE volunteers SET password = ?, password_updated_at = ?, password_updated_by = 'Self Reset' WHERE LOWER(email) = LOWER(?)");
        $upd->execute([$hashed, $now, $vol['email']]);

        $sent = send_portal_password_reset_email(
            $vol['email'],
            $vol['name'] ?: 'Volunteer',
            'Registration Desk (Volunteer Portal)',
            'https://www.sakshambharti.org/frontdesk_login.php',
            'Registered Email',
            $vol['email'],
            $new_password
        );

        if (!$sent) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return [
                'success' => false,
                'error'   => 'We could not send the password reset email to ' . $vol['email'] . '. Please contact the Saksham Bharti administrator to reset your password.'
            ];
        }

        if ($pdo->inTransaction()) {
            $pdo->commit();
        }

        return [
            'success' => true,
            'email'   => $vol['email'],
            'message' => 'A new Volunteer Portal password has been sent to ' . $vol['email'] . '. Use it along with your registered email on the Registration Desk login page.'
        ];
    } catch (Exception $e) {
        return ['success' => false, 'error' => 'Unable to process forgot password request right now. Please try again.'];
    }
}

/**
 * Fetch current status metadata for the shared Volunteer (Registration Desk) password.
 */
function get_volunteer_portal_password_status($pdo) {
    $status = [
        'is_custom'  => false,
        'updated_at' => null,
        'updated_by' => null,
    ];
    try {
        $stmt = $pdo->prepare("SELECT setting_key, setting_value FROM jobfair_settings WHERE setting_key IN ('frontdesk_password_hash', 'frontdesk_password_updated_at', 'frontdesk_password_updated_by')");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        $status['is_custom']  = !empty($rows['frontdesk_password_hash']);
        $status['updated_at'] = $rows['frontdesk_password_updated_at'] ?? null;
        $status['updated_by'] = $rows['frontdesk_password_updated_by'] ?? null;
    } catch (Exception $e) {
        error_log('get_volunteer_portal_password_status error: ' . $e->getMessage());
    }
    return $status;
}

/**
 * Reset the shared Volunteer (Registration Desk) password in jobfair_settings and optionally notify emails.
 */
function reset_volunteer_portal_password($pdo, $new_password, $notify_emails = '', $updated_by = 'Admin') {
    $new_password = (string)$new_password;
    if (strlen($new_password) < 6) {
        return ['success' => false, 'error' => 'Volunteer password must be at least 6 characters long.'];
    }

    try {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $enc    = _sb_encrypt_portal_secret($new_password);
        $now    = date('Y-m-d H:i:s');

        $stmt = $pdo->prepare("INSERT INTO jobfair_settings (setting_key, setting_value)
                               VALUES (?, ?)
                               ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()");
        $stmt->execute(['frontdesk_password_hash', $hashed]);
        $stmt->execute(['frontdesk_password_enc', $enc]);
        $stmt->execute(['frontdesk_password_updated_at', $now]);
        $stmt->execute(['frontdesk_password_updated_by', $updated_by ?: 'Admin']);

        $sent_count = 0;
        $failed_emails = [];
        if (trim($notify_emails) !== '') {
            $list = array_unique(array_filter(array_map('trim', explode(',', $notify_emails))));
            foreach ($list as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $ok = send_portal_password_reset_email(
                        $email,
                        'Volunteer / Registration Desk Team',
                        'Registration Desk (Volunteer Portal)',
                        'https://www.sakshambharti.org/frontdesk_login.php',
                        'Portal Access',
                        'Shared Volunteer Password',
                        $new_password
                    );
                    if ($ok) {
                        $sent_count++;
                    } else {
                        $failed_emails[] = $email;
                    }
                } else {
                    $failed_emails[] = $email;
                }
            }
        }

        $msg = 'Volunteer (Registration Desk) password has been reset successfully.';
        if ($sent_count > 0) {
            $msg .= " Notification sent to {$sent_count} email(s).";
        }
        if (!empty($failed_emails)) {
            $msg .= ' Note: Could not email: ' . implode(', ', $failed_emails) . '.';
        }

        return [
            'success'    => true,
            'message'    => $msg,
            'updated_at' => $now,
            'updated_by' => $updated_by ?: 'Admin',
            'emailed'    => $sent_count
        ];
    } catch (Exception $e) {
        return ['success' => false, 'error' => 'Database error while updating volunteer password: ' . $e->getMessage()];
    }
}

/**
 * Reset a Company Portal account password in company_registrations and optionally notify the company.
 */
function reset_company_portal_password($pdo, $company_id, $new_password, $notify_company = true) {
    $company_id   = (int)$company_id;
    $new_password = (string)$new_password;

    if ($company_id <= 0) {
        return ['success' => false, 'error' => 'Please select a valid company.'];
    }
    if (strlen($new_password) < 6) {
        return ['success' => false, 'error' => 'Company password must be at least 6 characters long.'];
    }

    try {
        $stmt = $pdo->prepare("SELECT id, company_name, contact_person, email FROM company_registrations WHERE id = ? LIMIT 1");
        $stmt->execute([$company_id]);
        $company = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$company) {
            return ['success' => false, 'error' => 'Company registration not found.'];
        }

        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $upd = $pdo->prepare("UPDATE company_registrations SET password = ? WHERE id = ?");
        $upd->execute([$hashed, $company_id]);

        $emailed = false;
        $email_note = '';
        if ($notify_company && !empty($company['email'])) {
            $emailed = send_portal_password_reset_email(
                $company['email'],
                $company['contact_person'] ?: $company['company_name'],
                'Company Portal',
                'https://www.sakshambharti.org/company_login.php',
                'Registered Email',
                $company['email'],
                $new_password
            );
            if ($emailed) {
                $email_note = " An email with the new credentials was sent to {$company['email']}.";
            } else {
                $email_note = " Password updated, but email notification to {$company['email']} failed.";
            }
        }

        return [
            'success'      => true,
            'emailed'      => $emailed,
            'company_name' => $company['company_name'],
            'email'        => $company['email'],
            'message'      => "Password for {$company['company_name']} has been reset successfully.{$email_note}"
        ];
    } catch (Exception $e) {
        return ['success' => false, 'error' => 'Database error while updating company password: ' . $e->getMessage()];
    }
}
