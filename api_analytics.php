<?php
// api_analytics.php — Secure Analytics API
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/backend/config/db.php';

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate');

// 1. IP Rate Limiting (Prevent automated scrapers & DoS)
if (!sb_check_rate_limit('analytics_api', 60, 60, $retry_after)) {
    http_response_code(429);
    echo json_encode(['success' => false, 'error' => "Rate limit exceeded. Please wait {$retry_after}s before refreshing."]);
    exit;
}

// 2. Security Verification & Anti-Scraping Token Check
$token = $_REQUEST['token'] ?? '';
$session_token = $_SESSION['sb_analytics_token'] ?? '';
$is_authorized = isset($_SESSION['admin_id']) 
    || isset($_SESSION['company_id']) 
    || isset($_SESSION['frontdesk_logged_in']) 
    || (!empty($_SESSION['sb_analytics_verified']) && !empty($token) && hash_equals($session_token, $token));

if (!$is_authorized) {
    http_response_code(403);
    echo json_encode([
        'success' => false, 
        'error'   => 'Security verification required to access live job fair analytics.'
    ]);
    exit;
}

try {
    // ── KPI Counts ──────────────────────────────────────────────
    $kpi = $pdo->query("
        SELECT
            COUNT(*)                            AS total,
            SUM(attendance_status = 1)          AS attended,
            SUM(experienced = 'yes')            AS experienced,
            SUM(gender = 'Male')                AS male,
            SUM(gender = 'Female')              AS female,
            SUM(gender NOT IN ('Male','Female') OR gender IS NULL) AS other_gender,
            SUM(COALESCE(status,'') = 'Selected')    AS selected,
            SUM(COALESCE(status,'') = 'Shortlisted') AS shortlisted,
            SUM(COALESCE(status,'') = 'Rejected')    AS rejected,
            SUM(COALESCE(status,'') = '')            AS pending
        FROM jobfair_registrations
    ")->fetch(PDO::FETCH_ASSOC);

    // ── By Center ────────────────────────────────────────────────
    $centers = $pdo->query("
        SELECT COALESCE(NULLIF(center,''),'Unknown') AS label, COUNT(*) AS value
        FROM jobfair_registrations
        GROUP BY label ORDER BY value DESC LIMIT 12
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── By Education ─────────────────────────────────────────────
    $education = $pdo->query("
        SELECT COALESCE(NULLIF(education,''),'Unknown') AS label, COUNT(*) AS value
        FROM jobfair_registrations
        GROUP BY label ORDER BY value DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── By Category ──────────────────────────────────────────────
    $categories = $pdo->query("
        SELECT COALESCE(NULLIF(category,''),'General') AS label, COUNT(*) AS value
        FROM jobfair_registrations
        GROUP BY label ORDER BY value DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── By District (top 15) ─────────────────────────────────────
    $districts = $pdo->query("
        SELECT COALESCE(NULLIF(district,''),'Unknown') AS label, COUNT(*) AS value
        FROM jobfair_registrations
        GROUP BY label ORDER BY value DESC LIMIT 15
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── By Status ────────────────────────────────────────────────
    $status = $pdo->query("
        SELECT COALESCE(NULLIF(status,''),'Pending') AS label, COUNT(*) AS value
        FROM jobfair_registrations
        GROUP BY label ORDER BY value DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── By Job Preference 1 ──────────────────────────────────────
    $job_prefs = $pdo->query("
        SELECT COALESCE(NULLIF(job_pref_1,''),'Not Specified') AS label, COUNT(*) AS value
        FROM jobfair_registrations
        GROUP BY label ORDER BY value DESC LIMIT 15
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── Daily Registrations (last 30 days) ───────────────────────
    $daily = $pdo->query("
        SELECT DATE_FORMAT(created_at,'%d %b') AS label, COUNT(*) AS value
        FROM jobfair_registrations
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY DATE(created_at) ORDER BY DATE(created_at) ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── Hourly registrations today ───────────────────────────────
    $hourly = $pdo->query("
        SELECT DATE_FORMAT(created_at,'%H:00') AS label, COUNT(*) AS value
        FROM jobfair_registrations
        WHERE DATE(created_at) = CURDATE()
        GROUP BY HOUR(created_at) ORDER BY HOUR(created_at) ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── Gender × Education cross-tab ─────────────────────────────
    $gender_edu = $pdo->query("
        SELECT 
            COALESCE(NULLIF(gender,''),'Unknown') AS gender,
            COALESCE(NULLIF(education,''),'Unknown') AS education,
            COUNT(*) AS value
        FROM jobfair_registrations
        GROUP BY gender, education ORDER BY gender, value DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── Experience breakdown ─────────────────────────────────────
    $experience = $pdo->query("
        SELECT COALESCE(NULLIF(experienced,''),'Not Specified') AS label, COUNT(*) AS value
        FROM jobfair_registrations
        GROUP BY label ORDER BY value DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── Attendance by Center ──────────────────────────────────────
    $attendance_center = $pdo->query("
        SELECT COALESCE(NULLIF(center,''),'Unknown') AS label,
               COUNT(*) AS total,
               SUM(attendance_status=1) AS attended
        FROM jobfair_registrations
        GROUP BY label ORDER BY total DESC LIMIT 10
    ")->fetchAll(PDO::FETCH_ASSOC);

    // ── Recent registrations (last 10) with privacy data masking ──
    $recent_raw = $pdo->query("
        SELECT registration_id AS reg_id, name, education, gender, center,
               DATE_FORMAT(created_at,'%d %b %H:%i') AS registered_at
        FROM jobfair_registrations
        ORDER BY id DESC LIMIT 10
    ")->fetchAll(PDO::FETCH_ASSOC);

    $recent = [];
    foreach ($recent_raw as $r) {
        $recent[] = [
            'reg_id'        => $r['reg_id'] ? htmlspecialchars($r['reg_id']) : '—',
            'name'          => htmlspecialchars(sb_mask_name($r['name'])), // Masked to protect from scraping
            'education'     => htmlspecialchars($r['education'] ?? '—'),
            'gender'        => htmlspecialchars($r['gender'] ?? '—'),
            'center'        => htmlspecialchars($r['center'] ?? '—'),
            'registered_at' => $r['registered_at'],
        ];
    }

    // ── Last updated timestamp ───────────────────────────────────
    $last_reg = $pdo->query("SELECT MAX(created_at) FROM jobfair_registrations")->fetchColumn();

    echo json_encode([
        'success'           => true,
        'generated_at'      => date('d M Y, H:i:s'),
        'kpi'               => $kpi,
        'centers'           => $centers,
        'education'         => $education,
        'categories'        => $categories,
        'districts'         => $districts,
        'status'            => $status,
        'job_prefs'         => $job_prefs,
        'daily'             => $daily,
        'hourly'            => $hourly,
        'gender_edu'        => $gender_edu,
        'experience'        => $experience,
        'attendance_center' => $attendance_center,
        'recent'            => $recent,
        'last_registration' => $last_reg,
    ]);

} catch (PDOException $e) {
    error_log('Analytics API error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error.']);
}
