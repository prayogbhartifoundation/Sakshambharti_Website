<?php
/**
 * Saksham Bharti — Unified Security Guard
 * Provides comprehensive protections:
 * - Session hardening & security headers
 * - Malicious bot / crawler detection & blocking
 * - SQL injection & dangerous payload inspection
 * - IP & Action rate limiting (DoS / brute-force protection)
 * - Login attempt tracking & automatic IP lockout
 * - Cryptographic CSRF token generation & validation
 * - Dynamic SVG / GD visual CAPTCHA generation & verification
 * - Invisible honeypot traps for bot form spam
 * - Form submission time-gate analysis
 * - Data anonymization & privacy masking
 */

if (!defined('SB_SECURITY_LOADED')) {
    define('SB_SECURITY_LOADED', true);

    // Ensure timezone is consistently set
    if (!ini_get('date.timezone')) {
        date_default_timezone_set('Asia/Kolkata');
    }

    // Storage path for security state (rate limits, lockouts, logs)
    define('SB_SEC_LOG_DIR', __DIR__ . '/../logs');
    define('SB_SEC_SALT', getenv('SB_SEC_SALT') ?: 'SB_Sec_Salt_2026_LocalDevOnly');

    // Initialize session with hardened security settings
    sb_init_secure_session();

    // Send foundational security headers
    sb_send_security_headers();

    // Check and block aggressive scanners / bad bots
    sb_block_malicious_bots();

    // Inspect incoming GET and POST data for obvious SQLi / exploit patterns
    sb_inspect_request_payloads();
}

/**
 * Hardened Session Initialization
 */
function sb_init_secure_session() {
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
            || (!empty($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        @ini_set('session.use_only_cookies', '1');
        @ini_set('session.use_strict_mode', '1');

        session_start();
    }
}

/**
 * Standard Security Headers
 */
function sb_send_security_headers() {
    if (!headers_sent()) {
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    }
}

/**
 * Reliable Client IP Resolver (Supports Cloudflare & Proxy Forwarding)
 */
function sb_get_client_ip() {
    $headers = [
        'HTTP_CF_CONNECTING_IP', // Cloudflare
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_REAL_IP',
        'REMOTE_ADDR'
    ];

    foreach ($headers as $h) {
        if (!empty($_SERVER[$h])) {
            $ips = explode(',', $_SERVER[$h]);
            foreach ($ips as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
    }

    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Block aggressive vulnerability scanners & malicious automated bots
 */
function sb_block_malicious_bots() {
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    // Check known attack scanners and scraper patterns
    $bad_bot_patterns = [
        'sqlmap', 'nikto', 'wpscan', 'masscan', 'zgrab', 'acunetix', 
        'nessus', 'nmap', 'dirbuster', 'gobuster', 'havij', 'pangolin',
        'semrushbot', 'ahrefsbot', 'mj12bot', 'dotbot'
    ];

    $ua_lower = strtolower($ua);
    foreach ($bad_bot_patterns as $pattern) {
        if (strpos($ua_lower, $pattern) !== false) {
            sb_log_security_event('BAD_BOT_BLOCKED', "Scanner blocked: $pattern. UA: $ua");
            http_response_code(403);
            exit('Access Denied: Malicious scanner or unauthorized crawler signature detected.');
        }
    }
}

/**
 * Deep inspection of incoming GET and POST parameters for SQL injection and exploits
 */
function sb_inspect_request_payloads() {
    $dangerous_patterns = [
        '/union\s+select/i',
        '/information_schema/i',
        '/benchmark\s*\(/i',
        '/sleep\s*\(\s*[0-9]+\s*\)/i',
        '/waitfor\s+delay/i',
        '/load_file\s*\(/i',
        '/into\s+outfile/i',
        '/\/\*!/i',
        '/<script\b[^>]*>(.*?)<\/script>/is'
    ];

    $check_array = function($arr) use (&$check_array, $dangerous_patterns) {
        foreach ($arr as $key => $val) {
            if (is_array($val)) {
                $check_array($val);
            } elseif (is_string($val)) {
                foreach ($dangerous_patterns as $pattern) {
                    if (preg_match($pattern, $val)) {
                        $ip = sb_get_client_ip();
                        sb_log_security_event('SQLI_OR_XSS_ATTEMPT', "Payload pattern: $pattern | Key: $key | IP: $ip");
                        http_response_code(400);
                        exit('Bad Request: Malicious payload pattern detected. Your IP has been logged.');
                    }
                }
            }
        }
    };

    if (!empty($_GET))  $check_array($_GET);
    if (!empty($_POST)) $check_array($_POST);
}

/**
 * Rate Limiter (File-based, Atomic, IP & Action Specific)
 */
function sb_check_rate_limit($action, $max_requests, $window_seconds, &$retry_after = 0) {
    $ip = sb_get_client_ip();
    $ip_hash = md5($ip . '_' . $action);
    $dir = SB_SEC_LOG_DIR . '/rate_limits';
    
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }

    $file = $dir . "/rl_{$action}_{$ip_hash}.json";
    $now = time();
    $timestamps = [];

    if (file_exists($file)) {
        $content = @file_get_contents($file);
        if ($content) {
            $data = json_decode($content, true);
            if (is_array($data)) {
                // Filter out timestamps older than the sliding window
                $cutoff = $now - $window_seconds;
                foreach ($data as $ts) {
                    if ($ts > $cutoff) {
                        $timestamps[] = $ts;
                    }
                }
            }
        }
    }

    if (count($timestamps) >= $max_requests) {
        $oldest = reset($timestamps);
        $retry_after = max(1, ($oldest + $window_seconds) - $now);
        sb_log_security_event('RATE_LIMIT_EXCEEDED', "Action: $action | IP: $ip | Requests: " . count($timestamps));
        return false;
    }

    $timestamps[] = $now;
    @file_put_contents($file, json_encode($timestamps), LOCK_EX);
    return true;
}

/**
 * Brute-Force Login Tracker & Lockout
 */
function sb_check_login_lockout($action, $identifier, &$remaining_lockout_seconds = 0) {
    $ip = sb_get_client_ip();
    $key = md5($action . '_' . $ip . '_' . strtolower($identifier));
    $dir = SB_SEC_LOG_DIR . '/lockouts';
    
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }

    $file = $dir . "/lock_{$key}.json";
    if (file_exists($file)) {
        $data = json_decode(@file_get_contents($file), true);
        if ($data && isset($data['locked_until']) && $data['locked_until'] > time()) {
            $remaining_lockout_seconds = $data['locked_until'] - time();
            return true; // Is locked out
        }
    }
    return false;
}

function sb_record_login_failure($action, $identifier, $max_attempts = 5, $lockout_minutes = 15) {
    $ip = sb_get_client_ip();
    $key = md5($action . '_' . $ip . '_' . strtolower($identifier));
    $dir = SB_SEC_LOG_DIR . '/lockouts';
    
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }

    $file = $dir . "/lock_{$key}.json";
    $attempts = 0;
    $now = time();

    if (file_exists($file)) {
        $data = json_decode(@file_get_contents($file), true);
        if ($data && isset($data['attempts']) && ($now - ($data['last_attempt'] ?? 0)) < ($lockout_minutes * 60)) {
            $attempts = (int)$data['attempts'];
        }
    }

    $attempts++;
    $locked_until = 0;
    if ($attempts >= $max_attempts) {
        $locked_until = $now + ($lockout_minutes * 60);
        sb_log_security_event('LOGIN_LOCKED_OUT', "Action: $action | User: $identifier | IP: $ip for $lockout_minutes mins");
    }

    @file_put_contents($file, json_encode([
        'attempts'     => $attempts,
        'last_attempt' => $now,
        'locked_until' => $locked_until
    ]), LOCK_EX);

    return [
        'attempts'     => $attempts,
        'locked_out'   => ($locked_until > 0),
        'remaining'    => max(0, $max_attempts - $attempts),
        'lockout_secs' => ($locked_until > 0 ? $lockout_minutes * 60 : 0)
    ];
}

function sb_reset_login_failures($action, $identifier) {
    $ip = sb_get_client_ip();
    $key = md5($action . '_' . $ip . '_' . strtolower($identifier));
    $file = SB_SEC_LOG_DIR . "/lockouts/lock_{$key}.json";
    if (file_exists($file)) {
        @unlink($file);
    }
}

/**
 * CSRF Token Generator & Verifier
 */
function sb_get_csrf_token($form_name = 'default') {
    if (empty($_SESSION['sb_csrf'][$form_name])) {
        $_SESSION['sb_csrf'][$form_name] = bin2hex(random_bytes(32));
    }
    return $_SESSION['sb_csrf'][$form_name];
}

function sb_verify_csrf_token($form_name, $token) {
    if (empty($token) || empty($_SESSION['sb_csrf'][$form_name])) {
        return false;
    }
    return hash_equals($_SESSION['sb_csrf'][$form_name], (string)$token);
}

/**
 * Honeypot Anti-Bot Field Generator & Verifier
 */
function sb_render_honeypot($field_name = 'website_security_hp') {
    return '<div style="display:none !important; position:absolute !important; left:-9999px !important; visibility:hidden !important;" aria-hidden="true">'
         . '<label for="' . htmlspecialchars($field_name) . '">Leave empty</label>'
         . '<input type="text" name="' . htmlspecialchars($field_name) . '" id="' . htmlspecialchars($field_name) . '" value="" tabindex="-1" autocomplete="off">'
         . '</div>';
}

function sb_verify_honeypot($field_name = 'website_security_hp') {
    if (!empty($_POST[$field_name])) {
        sb_log_security_event('BOT_HONEYPOT_TRIGGERED', "Bot filled honeypot field: $field_name");
        return false; // Trapped!
    }
    return true;
}

/**
 * Form Submission Time-Gate (Bots submit instantaneously in < 2 seconds)
 */
function sb_get_form_time_token($form_name = 'default') {
    $ts = time();
    $sig = hash_hmac('sha256', "time_{$form_name}_{$ts}", SB_SEC_SALT);
    $_SESSION['sb_form_time'][$form_name] = $ts;
    return base64_encode("{$ts}:{$sig}");
}

function sb_verify_form_time($form_name, $min_seconds = 2, $max_seconds = 7200) {
    if (empty($_SESSION['sb_form_time'][$form_name])) {
        return true; // Fallback if session expired
    }
    $rendered_time = (int)$_SESSION['sb_form_time'][$form_name];
    $elapsed = time() - $rendered_time;

    if ($elapsed < $min_seconds) {
        sb_log_security_event('BOT_TIMEGATE_FAILED', "Submitted in {$elapsed}s (min: {$min_seconds}s) for $form_name");
        return false;
    }

    if ($elapsed > $max_seconds) {
        return false; // Stale form
    }

    return true;
}

/**
 * CAPTCHA Generator & Verifier
 */
function sb_generate_captcha($form_name = 'default') {
    // Generate clean 5-character alphanumeric code avoiding ambiguous glyphs (0, O, 1, I, l)
    $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
    $code = '';
    $len = strlen($chars);
    for ($i = 0; $i < 5; $i++) {
        $code .= $chars[random_int(0, $len - 1)];
    }

    $_SESSION['sb_captcha'][$form_name] = [
        'code' => $code,
        'hash' => password_hash(strtoupper($code), PASSWORD_DEFAULT),
        'time' => time()
    ];

    return $code;
}

function sb_verify_captcha($form_name, $user_input) {
    if (empty($_SESSION['sb_captcha'][$form_name]) || empty($user_input)) {
        return false;
    }

    $entry = $_SESSION['sb_captcha'][$form_name];
    
    // Check expiry (10 minutes)
    if ((time() - ($entry['time'] ?? 0)) > 600) {
        unset($_SESSION['sb_captcha'][$form_name]);
        return false;
    }

    $valid = password_verify(strtoupper(trim($user_input)), $entry['hash']);
    
    // Clear captcha so it cannot be re-used
    unset($_SESSION['sb_captcha'][$form_name]);

    return $valid;
}

/**
 * Render visual CAPTCHA UI snippet
 */
function sb_render_captcha_widget($form_name, $label = '') {
    $token = time();
    $csrf = sb_get_csrf_token($form_name);
    $honeypot = sb_render_honeypot();
    $timeToken = sb_get_form_time_token($form_name);

    $label_html = '';
    if (!empty($label)) {
        $label_html = <<<LABEL
        <label class="form-label fw-semibold text-dark mb-2 d-flex align-items-center justify-content-between">
            <span><i class="fas fa-shield-alt text-primary me-2"></i>{$label} <span class="text-danger">*</span></span>
            <small class="text-muted fw-normal" style="font-size:0.75rem;">Protects against automated bots</small>
        </label>
LABEL;
    }

    return <<<HTML
    <!-- Security Module Components -->
    {$honeypot}
    <input type="hidden" name="csrf_token" value="{$csrf}">
    <input type="hidden" name="form_time_token" value="{$timeToken}">
    
    <div class="mb-3 p-3 rounded-3 border" style="background:#f8fafc; border-color:#e2e8f0 !important;">
        {$label_html}
        
        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
            <div class="position-relative bg-white border rounded shadow-sm overflow-hidden" style="display:inline-block; line-height:0;">
                <img src="captcha_image.php?form={$form_name}&v={$token}" 
                     id="sb_captcha_img_{$form_name}" 
                     alt="Security CAPTCHA" 
                     style="height:48px; width:150px; display:block; cursor:pointer;" 
                     onclick="sb_refresh_captcha('{$form_name}')"
                     title="Click to refresh CAPTCHA">
            </div>
            <button type="button" 
                    class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-1 shadow-sm"
                    onclick="sb_refresh_captcha('{$form_name}')"
                    title="Get a new challenge">
                <i class="fas fa-sync-alt" id="sb_captcha_icon_{$form_name}"></i>
                <span>Refresh</span>
            </button>
        </div>
        
        <div class="form-floating">
            <input type="text" 
                   name="captcha_code" 
                   id="sb_captcha_input_{$form_name}" 
                   class="form-control form-control-sm text-uppercase fw-bold" 
                   placeholder="Enter code" 
                   maxlength="6" 
                   required 
                   autocomplete="off"
                   style="letter-spacing:3px;">
            <label for="sb_captcha_input_{$form_name}">Type the 5 characters shown above</label>
        </div>
        <div class="form-text text-muted" style="font-size:0.75rem;">Letters are not case-sensitive.</div>
    </div>

    <script>
    if (typeof sb_refresh_captcha === 'undefined') {
        function sb_refresh_captcha(formName) {
            const img = document.getElementById('sb_captcha_img_' + formName);
            const icon = document.getElementById('sb_captcha_icon_' + formName);
            const input = document.getElementById('sb_captcha_input_' + formName);
            if (icon) icon.classList.add('fa-spin');
            if (img) {
                img.src = 'captcha_image.php?form=' + formName + '&v=' + Date.now();
                img.onload = () => { if (icon) icon.classList.remove('fa-spin'); };
            }
            if (input) {
                input.value = '';
                input.focus();
            }
        }
    }
    </script>
HTML;
}

/**
 * Data Masking / Privacy Helper (Protects personal data from being scraped)
 */
function sb_mask_name($name) {
    $parts = explode(' ', trim($name));
    $masked = [];
    foreach ($parts as $p) {
        $len = mb_strlen($p);
        if ($len <= 2) {
            $masked[] = $p[0] . '*';
        } else {
            $first = mb_substr($p, 0, 1);
            $last = mb_substr($p, -1);
            $masked[] = $first . str_repeat('*', max(1, $len - 2)) . $last;
        }
    }
    return implode(' ', $masked);
}

function sb_mask_phone($phone) {
    $clean = preg_replace('/[^\d]/', '', $phone);
    if (strlen($clean) >= 10) {
        return substr($clean, 0, 2) . '******' . substr($clean, -2);
    }
    return '******';
}

/**
 * Internal Security Event Logger
 */
function sb_log_security_event($type, $details) {
    $dir = SB_SEC_LOG_DIR;
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    $file = $dir . '/security_events.log';
    $ip = sb_get_client_ip();
    $time = date('Y-m-d H:i:s');
    $line = "[$time] [IP: $ip] [$type] $details" . PHP_EOL;
    @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}
