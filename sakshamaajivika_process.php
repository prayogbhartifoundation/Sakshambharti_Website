<?php
// process.php - Inserts record, generates server-side QR PNG, embeds QR inline in confirmation email (CID),
// and shows the same QR on the thank-you page. Make sure lib/phpqrcode.php is uploaded.

require_once __DIR__ . '/backend/config/db.php'; // Main DB connection
require_once __DIR__ . '/includes/security.php'; // Security Guard
require_once __DIR__ . '/includes/india_geo.php'; // India Geo & Phone Validation
date_default_timezone_set('Asia/Kolkata');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// -----------------------------------------
// 1. Bot & Rate Limiting Checks
// -----------------------------------------
if (!sb_check_rate_limit('candidate_reg', 6, 600, $retry_after)) {
    http_response_code(429);
    echo "<div style='font-family:sans-serif;max-width:500px;margin:50px auto;padding:24px;border:1px solid #f87171;border-radius:12px;background:#fef2f2;text-align:center;'>";
    echo "<h2 style='color:#dc2626;margin-top:0;'>⚠️ Rate Limit Exceeded</h2>";
    echo "<p style='color:#4b5563;'>Too many registration attempts detected from your IP. To prevent spam, please wait <strong>" . ceil($retry_after / 60) . " minute(s)</strong> before submitting again.</p>";
    echo "</div>";
    exit;
}

// -----------------------------------------
// 2. Honeypot Bot Trap
// -----------------------------------------
if (!sb_verify_honeypot()) {
    http_response_code(400);
    exit('Automated bot submission detected.');
}

// -----------------------------------------
// 3. Form Submission Time-Gate (Min 2 seconds)
// -----------------------------------------
if (!sb_verify_form_time('candidate', 2)) {
    http_response_code(400);
    echo "<div style='font-family:sans-serif;max-width:500px;margin:50px auto;padding:24px;border:1px solid #f87171;border-radius:12px;background:#fef2f2;text-align:center;'>";
    echo "<h2 style='color:#dc2626;margin-top:0;'>⚠️ Form Submission Too Fast</h2>";
    echo "<p style='color:#4b5563;'>Submissions completed too quickly are blocked to prevent automated spam. Please take a moment to review and submit again.</p>";
    echo "<a href='javascript:history.back()' style='display:inline-block;padding:10px 20px;background:#2346a6;color:#fff;border-radius:20px;text-decoration:none;'>Go Back</a>";
    echo "</div>";
    exit;
}

// -----------------------------------------
// 4. CSRF Token Validation
// -----------------------------------------
if (!sb_verify_csrf_token('candidate', $_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo "<div style='font-family:sans-serif;max-width:500px;margin:50px auto;padding:24px;border:1px solid #f87171;border-radius:12px;background:#fef2f2;text-align:center;'>";
    echo "<h2 style='color:#dc2626;margin-top:0;'>⚠️ Security Session Expired</h2>";
    echo "<p style='color:#4b5563;'>Your security token has expired. Please refresh the page and try again.</p>";
    echo "<a href='sakshamaajivika.php' style='display:inline-block;padding:10px 20px;background:#2346a6;color:#fff;border-radius:20px;text-decoration:none;'>Reload Form</a>";
    echo "</div>";
    exit;
}

// -----------------------------------------
// 5. CAPTCHA Verification
// -----------------------------------------
$captcha_code = trim($_POST['captcha_code'] ?? '');
if (!sb_verify_captcha('candidate', $captcha_code)) {
    http_response_code(400);
    echo "<div style='font-family:sans-serif;max-width:500px;margin:50px auto;padding:24px;border:1px solid #f87171;border-radius:12px;background:#fef2f2;text-align:center;'>";
    echo "<h2 style='color:#dc2626;margin-top:0;'>❌ Invalid Security CAPTCHA</h2>";
    echo "<p style='color:#4b5563;font-size:16px;'>The 5 security characters entered do not match the image. Please go back, type the characters shown, and submit again.</p>";
    echo "<a href='javascript:history.back()' style='display:inline-block;padding:10px 24px;background:#2346a6;color:#fff;border-radius:20px;text-decoration:none;font-weight:bold;'>Go Back & Try Again</a>";
    echo "</div>";
    exit;
}

if (!isset($pdo) || !($pdo instanceof PDO)) {
    error_log("process.php: Missing or invalid DB connection.");
    http_response_code(500);
    exit('Server configuration error.');
}

require_once __DIR__ . '/backend/includes/jobfair_settings_helper.php';
$jf_settings = get_jobfair_settings();
$jobfair_date_only = !empty($jf_settings['event_date_formatted']) ? $jf_settings['event_date_formatted'] : (!empty($jf_settings['event_date']) ? $jf_settings['event_date'] : '21 January 2027 (Thursday)');
if ($jobfair_date_only === '21 January 2027' || $jobfair_date_only === '21 Jan 2027') {
    $jobfair_date_only .= ' (Thursday)';
}
$jobfair_time_only = !empty($jf_settings['event_time']) ? $jf_settings['event_time'] : '10:00 AM – 3:00 PM';
$jobfair_event_name = !empty($jf_settings['event_name']) ? $jf_settings['event_name'] : 'Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027';
$jobfair_date = $jobfair_date_only . ($jobfair_time_only ? ', ' . $jobfair_time_only : '');

function clean_text($v) {
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

function normalize_hindi_student_value($val) {
    $v = trim((string)$val);
    if ($v === '') return '';
    static $map = [
        // Centers
        'रघुबीर नगर' => 'Raghubir Nagar',
        'रघुवीर नगर' => 'Raghubir Nagar',
        'रणजीत विहार' => 'Ranjeet Vihar',
        'रंजीत विहार' => 'Ranjeet Vihar',
        'विकास नगर' => 'Vikas Nagar',
        'आया नगर' => 'Aya Nagar',
        'नांगलोई' => 'Nangloi',
        'द्वारका' => 'Dwarka',
        'नोएडा' => 'Noida',
        'सुखदेव विहार मेट्रो स्टेशन' => 'Jamia Millia Islamia',
        'जामिया मिलिया इस्लामिया' => 'Jamia Millia Islamia',
        'अन्य' => 'Others',
        // Job Preferences
        'आईटी और कंप्यूटर सेवाएं' => 'IT & Computer Services',
        'बीपीओ' => 'BPO (Telemarketing)',
        'बीपीओ (टेलीमार्केटिंग)' => 'BPO (Telemarketing)',
        'सेल्स एंड मार्केटिंग' => 'Sales & Marketing',
        'ग्राहक सहायता' => 'Customer Support',
        'फ्रंट ऑफिस' => 'Front Office',
        'फाइनेंस और अकाउंट्स' => 'Accounts',
        'अकाउंट्स' => 'Accounts',
        'प्रशिक्षण और कोचिंग' => 'Training & Coaching',
        'स्वास्थ्य एवं आतिथ्य' => 'Health & Hospitality',
        'सौंदर्य एवं फैशन' => 'Beauty',
        'सौंदर्य और फैशन' => 'Beauty',
        'सिलाई और कढ़ाई' => 'Stitching & Tailoring',
        'हाउसकीपिंग' => 'Housekeeping',
        // Education / Stream / Gender / Experienced
        '10 वीं' => '10th',
        '12 वीं' => '12th',
        '8 वीं' => '8th',
        'आर्ट्स' => 'Arts',
        'आर्ट्स एक' => 'Arts',
        'कॉमर्स' => 'Commerce',
        'मेडिकल' => 'Medical',
        'नॉन मेडिकल' => 'Non Medical',
        'वोकेशनल' => 'Vocational',
        'स्नातक' => 'Graduation',
        'स्नातकोत्तर' => 'Post Graduation',
        'डिप्लोमा' => 'Diploma',
        'महिला' => 'Female',
        'पुरुष' => 'Male',
        'हाँ' => 'Yes',
        'नहीं' => 'No',
    ];
    return $map[$v] ?? $v;
}

function resolve_other_option($value, $otherValue, $appendDetailOnNonOther = false) {
    $val = normalize_hindi_student_value($value);
    $other = trim((string)$otherValue);
    if ($val === 'Other' || $val === 'Others') {
        if ($other !== '') {
            return clean_text($other);
        }
    } elseif ($appendDetailOnNonOther && $val !== '' && $other !== '') {
        return clean_text($val . ' (' . $other . ')');
    }
    return clean_text($val);
}

// collect POST safely
$name  = clean_text($_POST['name'] ?? '');
$email = clean_text($_POST['email'] ?? '');
$phone_raw = trim($_POST['phone'] ?? '');
$pin_code = trim($_POST['pin_code'] ?? '');
$aadhar_number = trim($_POST['aadhar_number'] ?? '');
$father_name = clean_text($_POST['father_name'] ?? '');
$dob = $_POST['dob'] ?? '';
$gender = clean_text(normalize_hindi_student_value($_POST['gender'] ?? ''));
$category = clean_text($_POST['category'] ?? 'General');
$res_address = clean_text($_POST['res_address'] ?? '');
$permanent_address = clean_text($_POST['permanent_address'] ?? '');
$state = clean_text($_POST['state'] ?? '');
$district = clean_text($_POST['district'] ?? '');
$center = clean_text(normalize_hindi_student_value($_POST['center'] ?? ''));
$education = resolve_other_option($_POST['education'] ?? '', $_POST['education_other'] ?? '', true);
$education_stream_raw = clean_text($_POST['education_stream'] ?? '');
$education_stream = resolve_other_option($education_stream_raw, $_POST['education_stream_other'] ?? '', true);
$additional_qualification = clean_text($_POST['additional_qualification'] ?? '');
$experienced = clean_text($_POST['experienced'] ?? '');
$experience_details = clean_text($_POST['experience_details'] ?? '');
$job_pref_1 = resolve_other_option($_POST['job_pref_1'] ?? '', $_POST['job_pref_1_other'] ?? '');
$job_pref_2 = resolve_other_option($_POST['job_pref_2'] ?? '', $_POST['job_pref_2_other'] ?? '');
$job_pref_3 = resolve_other_option($_POST['job_pref_3'] ?? '', $_POST['job_pref_3_other'] ?? '');
$reference_by = resolve_other_option($_POST['reference_by'] ?? '', $_POST['reference_by_other'] ?? '');
$other_notes = clean_text($_POST['other_notes'] ?? '');
$decl_date = $_POST['decl_date'] ?? '';
$decl_place = clean_text($_POST['decl_place'] ?? '');
$amount = isset($_POST['amount']) ? intval($_POST['amount']) : 0;
$age = 0;

// Enforce English-only location/address fields on student submission
if (
    preg_match('/\p{Devanagari}/u', $res_address)
    || preg_match('/\p{Devanagari}/u', $permanent_address)
    || preg_match('/\p{Devanagari}/u', $decl_place)
    || preg_match('/\p{Devanagari}/u', $center)
    || preg_match('/\p{Devanagari}/u', $state)
    || preg_match('/\p{Devanagari}/u', $additional_qualification)
) {
    http_response_code(400);
    exit('Error: Location, centre, and address fields must be submitted in English only.');
}

// -----------------------------------------
// 1. Phone Validation (+91 pre-filled / Indian Mobile)
// -----------------------------------------
$phone_val = sb_validate_indian_phone($phone_raw);
if (!$phone_val['valid']) {
    http_response_code(400);
    exit('Error: ' . $phone_val['error']);
}
$phone = $phone_val['formatted'];

// -----------------------------------------
// 2. Email Validation (if provided)
// -----------------------------------------
if (!empty($email)) {
    $email_val = sb_validate_email_strict($email, false);
    if (!$email_val['valid']) {
        http_response_code(400);
        exit('Error: ' . $email_val['error']);
    }
}

// -----------------------------------------
// 3. PIN Code & State Validation
// -----------------------------------------
$pin_val = sb_validate_indian_pincode($pin_code, $state);
if (!$pin_val['valid']) {
    http_response_code(400);
    exit('Error: ' . $pin_val['error']);
}
if (empty($state) && !empty($pin_val['detected_state'])) {
    $state = $pin_val['detected_state'];
}

// -----------------------------------------
// 4. Prevent Duplicate Registration
// -----------------------------------------
$dupQuery = $pdo->prepare("SELECT id FROM jobfair_registrations WHERE phone = ? OR phone = ? OR phone = ? OR aadhar_number = ?");
$dupQuery->execute([$phone, $phone_val['normalized'], $phone_raw, $aadhar_number]);

if ($dupQuery->rowCount() > 0) {
    echo "<h2 style='color:red;text-align:center;margin-top:40px;'>❌ Duplicate Entry Found</h2>";
    echo "<p style='text-align:center;font-size:18px;'>This Aadhar number or Phone number is already registered.</p>";
    echo "<p style='text-align:center;'>If you think this is a mistake, contact the helpdesk: Shweta (+91 8368924988) or Farhat Ansari (+91 9716505478).</p>";
    exit;
}

// Check if DOB is valid and calculate age
if ($dob) {
    $dobDate = date_create($dob);
    if ($dobDate === false) {
        die("Error: Invalid date format.");
    }
    $age = date_diff($dobDate, date_create('today'))->y;
}

// Check age
if ($age < 17) {
    die("Error: You must be at least 17 years old to submit this form.");
}

if ($aadhar_number === '' || !preg_match('/^\d{12}$/', $aadhar_number)) {
    http_response_code(400);
    exit('Error: Aadhar Number missing or invalid (12 digits required).');
}

// ---- improved validation with detailed missing-field output ----
$required = [
    'name' => $name,
    'phone' => $phone,
    'pin_code' => $pin_code,
    'aadhar_number' => $aadhar_number,
    'father_name' => $father_name,
    'dob' => $dob,
    'res_address' => $res_address,
    'permanent_address' => $permanent_address,
    'education' => $education,
    'education_stream' => $education_stream_raw
];

$missing = [];
foreach ($required as $k => $v) {
    if (!isset($v) || trim((string)$v) === '') $missing[] = $k;
}

if (!empty($missing)) {
    error_log("process.php: missing required fields: " . implode(',', $missing));
    error_log("process.php: POST payload: " . substr(print_r($_POST, true), 0, 8000));
    http_response_code(400);
    exit('Required fields missing: ' . implode(', ', $missing) . '.');
}

// insert record
$insert_sql = "INSERT INTO jobfair_registrations
    (name, email, phone, pin_code, aadhar_number, father_name, dob, gender, category, res_address, permanent_address, district, state, center, education, education_stream, additional_qualification, experienced, experience_details, job_pref_1, job_pref_2, job_pref_3, other_notes, reference_by, decl_date, decl_place, amount)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($insert_sql);
if (!$stmt) {
    error_log("Prepare failed.");
    http_response_code(500);
    exit('Server error (prepare).');
}
try {
    $stmt->execute([
        $name, $email, $phone, $pin_code, $aadhar_number, $father_name, $dob, $gender, $category,
        $res_address, $permanent_address, $district, $state, $center, $education, $education_stream, $additional_qualification, $experienced, $experience_details,
        $job_pref_1, $job_pref_2, $job_pref_3, $other_notes, $reference_by, $decl_date, $decl_place, $amount
    ]);
    $inserted_id = $pdo->lastInsertId();
    $registration_id = str_pad($inserted_id, 4, '0', STR_PAD_LEFT);
} catch (PDOException $e) {
    error_log("Insert execute failed: " . $e->getMessage());
    http_response_code(500);
    exit('Server error (execute).');
}

// Build plain text payload for QR (Key: Value lines)
$text_lines = [
    "Registration ID: {$inserted_id}",
    "Name: {$name}",
    "Email: {$email}",
    "Phone: {$phone}",
    "PIN Code: {$pin_code}",
    "Aadhar Number: {$aadhar_number}",
    "Father Name: {$father_name}",
    "DOB: {$dob}",
    "Gender: {$gender}",
    "Category: {$category}",
    "Residential Address: {$res_address}",
    "Permanent Address (Aadhaar): {$permanent_address}",
    "State: {$state}",
    "District: {$district}",
    "Center: {$center}",
    "Academic Qualification: {$education}",
    "Education Stream: {$education_stream}",
    "Additional Qualification: {$additional_qualification}",
    "Experienced: {$experienced}",
    "Experience Details: {$experience_details}",
    "Job Preference 1: {$job_pref_1}",
    "Job Preference 2: {$job_pref_2}",
    "Job Preference 3: {$job_pref_3}",
    "Other Notes: {$other_notes}",
    "Reference Given By: {$reference_by}",
    "Declaration Date: {$decl_date}",
    "Declaration Place: {$decl_place}",
    #"Amount: {$amount}",
    "Submission Date: " . date('Y-m-d H:i:s'),
    "Job Fair Date: " . $jobfair_date
];
$qr_payload = implode("\n", $text_lines);

// create a temporary path for the QR png
$tmp_dir = __DIR__ . '/tmp';
if (!is_dir($tmp_dir)) @mkdir($tmp_dir, 0755, true);
$qr_file = $tmp_dir . "/qr_{$inserted_id}_" . time() . ".png";

// Try server-side QR generation using phpqrcode library if available
$qr_generated = false;
$phpqrcode_path = __DIR__ . '/lib/phpqrcode.php';
if (file_exists($phpqrcode_path)) {
    require_once $phpqrcode_path;
    // QRcode::png($data, $outfile, $level, $size, $margin);
    try {
        // size param tuned for clarity
        QRcode::png($qr_payload, $qr_file, 'L', 4, 2);
        $qr_generated = file_exists($qr_file);
    } catch (Exception $e) {
        error_log("phpqrcode generation failed: " . $e->getMessage());
        $qr_generated = false;
    }
}

// Fallback: try Google Chart API and save the returned image (only if server allows outbound)
if (!$qr_generated) {
    $qr_payload_url = rawurlencode($qr_payload);
    $qr_size = '400x400';
    $chart_url = "https://chart.googleapis.com/chart?cht=qr&chs={$qr_size}&chl={$qr_payload_url}&chld=L|0";
    // attempt to fetch remote image
    $img = @file_get_contents($chart_url);
    if ($img !== false) {
        @file_put_contents($qr_file, $img);
        $qr_generated = file_exists($qr_file);
    } else {
        error_log("Fallback Google Chart fetch failed or blocked.");
    }
}

// If still not created, create a simple PNG with text (last resort)
if (!$qr_generated) {
    // create a small placeholder PNG with the plain text (so email still shows something)
    $im = imagecreatetruecolor(600, 400);
    $bg = imagecolorallocate($im, 255, 255, 255);
    $textc = imagecolorallocate($im, 34, 34, 34);
    imagefilledrectangle($im, 0, 0, 600, 400, $bg);
    // write payload (may wrap)
    imagestring($im, 3, 10, 10, "QR generation failed. Data below:\n" . $qr_payload, $textc);
    imagepng($im, $qr_file);
    imagedestroy($im);
}

// read the binary for email attachment
$qr_bin = @file_get_contents($qr_file);
if ($qr_bin === false) {
    error_log("Failed to read QR file: {$qr_file}");
    $qr_bin = ''; // will still send email without image
}

// Send confirmation email via dynamic Job Fair template system
$email_placeholders = [
    'registration_id' => (int)$inserted_id,
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'pin_code' => $pin_code,
    'aadhar_number' => $aadhar_number,
    'dob' => $dob,
    'gender' => $gender,
    'category' => $category,
    'state' => $state,
    'district' => $district,
    'center' => $center,
    'res_address' => $res_address,
    'permanent_address' => $permanent_address,
    'education' => $education,
    'education_stream' => $education_stream,
    'additional_qualification' => $additional_qualification,
    'job_preferences' => implode(' / ', array_filter([$job_pref_1, $job_pref_2, $job_pref_3])),
    'submission_date' => date('Y-m-d H:i:s'),
    'event_name' => $jobfair_event_name,
    'event_date' => $jobfair_date_only,
    'event_time' => $jobfair_time_only,
    'event_venue' => 'Jamia Millia Islamia University Centenary Gate, Fountain Park, Gate No. 13, Okhla, New Delhi 110025',
    'nearest_metro' => 'Jamia Millia Islamia & Sukhdev Vihar',
    'event_collaboration' => 'A collaborative initiative by Saksham Bharti Foundation in association with Jamia National Foundation',
    'contact_coordinators' => 'Shweta: +91 8368924988 | Farhat Ansari: +91 9716505478',
    'qr_code' => "<img src='cid:qrimagecid' alt='Registration QR' style='width:240px;height:240px;border:1px solid #ddd;padding:6px;background:#fff;'>"
];

$inline_attachments = [];
if (!empty($qr_file) && file_exists($qr_file)) {
    $inline_attachments['qrimagecid'] = $qr_file;
} elseif (!empty($qr_bin)) {
    $inline_attachments['qrimagecid'] = [
        'binary' => $qr_bin,
        'name' => "qr_{$inserted_id}.png",
        'mime' => 'image/png'
    ];
}

$mail_result = send_jobfair_template_email('candidate_registration_email', $email, $name, $email_placeholders, $inline_attachments);
$mail_sent = !empty($mail_result['success']);
if (!$mail_sent && empty($mail_result['skipped'])) {
    error_log("Dynamic candidate confirmation email failed to send to {$email}: " . ($mail_result['error'] ?? 'Unknown error'));
}

// Dispatch candidate registration alert to admin (if template is active)
send_jobfair_template_email('candidate_admin_alert_email', $jf_settings['default_from_email'] ?? 'updates@sakshambharti.org', 'Job Fair Admin', $email_placeholders);

// --- Show thank-you page with QR embedded (same image) ---
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Registration Successful</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body { font-family: "Segoe UI", Arial, sans-serif; background:#f4f7fa; color:#333; margin:0; padding:40px 15px; }
    .card { max-width:720px; margin:30px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 6px 20px rgba(0,0,0,0.08); }
    h1 { color:#2d4c9d; margin:0 0 8px; }
    p { line-height:1.6; }
    .info { background:#f1f8ff; padding:12px; border-radius:6px; margin-top:12px; }
    .btn { display:inline-block; margin-top:18px; padding:10px 16px; background:#2d4c9d; color:#fff; text-decoration:none; border-radius:6px; }
    .small { color:#666; font-size:13px; margin-top:10px; }
    .qr { margin-top:12px; text-align:center; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Registration Submitted</h1>
    <p>Thank you, <strong><?php echo htmlentities($name); ?></strong> — your registration has been successfully submitted for:</p>
    <div style="font-weight:700;color:#121933;font-size:1.15rem;white-space:nowrap;overflow-x:auto;">Swami Vivekanand Ajeevika Mahotsav</div>
    <div style="font-weight:700;color:#f4a020;font-size:1rem;margin-bottom:8px;">Job Fair 2027</div>
    <p style="font-size:13px;color:#475569;margin-top:4px;"><em>A collaborative initiative by <strong>Saksham Bharti Foundation</strong> in association with <strong>Jamia National Foundation</strong>.</em></p>

    <div class="info">
      <p><strong>Registration ID:</strong> <?php echo (int)$inserted_id; ?></p>
      <p><strong>Submitted Email:</strong> <?php echo htmlentities($email); ?></p>
      <p><strong>Phone:</strong> <?php echo htmlentities($phone); ?></p>
      <p><strong>Pin Code:</strong> <?php echo htmlentities($pin_code); ?></p>
      <p><strong>Aadhar Number:</strong> <?php echo htmlentities($aadhar_number); ?></p>
      <p><strong>Residential Address:</strong> <?php echo htmlentities($res_address); ?></p>
      <p><strong>Permanent Address (Aadhaar):</strong> <?php echo htmlentities($permanent_address); ?></p>
      <p><strong>Academic Qualification:</strong> <?php echo htmlentities($education); ?></p>
      <p><strong>Education Stream:</strong> <?php echo htmlentities($education_stream); ?></p>
      <?php if ($additional_qualification !== ''): ?>
      <p><strong>Additional Qualification:</strong> <?php echo htmlentities($additional_qualification); ?></p>
      <?php endif; ?>
      <p><strong>Centre:</strong> <?php echo htmlentities($center); ?></p>
      <p><strong>Date:</strong> <?php echo htmlentities($jobfair_date_only); ?></p>
      <p><strong>Time:</strong> <?php echo htmlentities($jobfair_time_only); ?></p>
      <p><strong>Venue:</strong> Jamia Millia Islamia University Centenary Gate, Fountain Park, Gate No. 13, Okhla, New Delhi 110025<br><small><strong>Nearest Metro Station:</strong> Jamia Millia Islamia &amp; Sukhdev Vihar</small></p>
      <p><strong>Coordinators:</strong> Shweta (+91 8368924988) &bull; Farhat Ansari (+91 9716505478)</p>
      <p><strong>Submission Date:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
    </div>

    <div class="qr">
      <p><strong>Scan this QR to view the submitted details as text:</strong></p>
      <?php if (file_exists($qr_file)): ?>
        <img src="<?php echo htmlspecialchars('tmp/' . basename($qr_file)); ?>" alt="QR code with registration data" style="width:240px;height:240px;border:1px solid #ddd;padding:6px;background:#fff;">
      <?php else: ?>
        <p class="small">QR image not available on server.</p>
      <?php endif; ?>
    </div>

    <div class="small">
      <p>A confirmation email with the QR has been <?php echo $mail_sent ? '<strong>sent</strong>' : '<strong>attempted</strong>'; ?> to <strong><?php echo htmlentities($email); ?></strong>.</p>
    </div>

    <a class="btn" href="sakshamaajivika.php">Submit another response</a>
    <a class="btn" style="background:#6c757d;margin-left:8px;" href="index.php">Back to website</a>

    <div style="margin-top:24px;padding-top:14px;border-top:1px solid #e2e8f0;text-align:center;font-size:12px;color:#64748b;line-height:1.6;">
      &copy; <?php echo date('Y'); ?> <a href="index.php" style="color:#1e293b;text-decoration:none;font-weight:600;">Saksham Bharti</a>. All Rights Reserved.<br>
      Powered by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" style="color:#2d4c9d;text-decoration:none;font-weight:600;">Prayogbharti</a> | Research &amp; Development Partner.
    </div>
  </div>
</body>
</html>
