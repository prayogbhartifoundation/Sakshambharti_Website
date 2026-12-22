<?php
// api_company_public.php
ini_set('display_errors', 0);
ini_set('log_errors', 1);

require_once 'backend/config/db.php';
require_once 'backend/includes/functions.php';
require_once 'backend/includes/jobfair_settings_helper.php';
require_once 'includes/security.php';
require_once 'includes/india_geo.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// 1. Rate Limiting (max 5 company registrations per 10 mins per IP)
if (!sb_check_rate_limit('company_reg', 5, 600, $retry_after)) {
    echo json_encode(['success' => false, 'error' => 'Too many registration attempts. Please wait ' . ceil($retry_after / 60) . ' minute(s) before trying again.']);
    exit;
}

// 2. Honeypot Bot Trap
if (!sb_verify_honeypot()) {
    echo json_encode(['success' => false, 'error' => 'Automated bot submission detected.']);
    exit;
}

// 3. CSRF Verification
if (!sb_verify_csrf_token('company_reg', $_POST['csrf_token'] ?? '')) {
    echo json_encode(['success' => false, 'error' => 'Security token expired. Please reload the page and try again.']);
    exit;
}

// 4. CAPTCHA Verification
$captcha_code = trim($_POST['captcha_code'] ?? '');
if (!sb_verify_captcha('company_reg', $captcha_code)) {
    echo json_encode(['success' => false, 'error' => 'Invalid security CAPTCHA code. Please type the characters shown in the image.']);
    exit;
}

$company_name = trim($_POST['company_name'] ?? '');
$company_form = trim($_POST['company_form'] ?? '');
if ($company_form === 'Other' || $company_form === 'Others') {
    $cf_other = trim($_POST['company_form_other'] ?? '');
    if ($cf_other !== '') {
        $company_form = $cf_other;
    }
}
$net_worth = trim($_POST['net_worth'] ?? '');
$employee_count = trim($_POST['employee_count'] ?? '');
$website = trim($_POST['website'] ?? '');
$company_contact_number = trim($_POST['company_contact_number'] ?? '');
$company_email = trim($_POST['company_email'] ?? '');
$raw_address = trim($_POST['location'] ?? '');
$state = trim($_POST['state'] ?? '');
$city = trim($_POST['city'] ?? '');
$pincode = trim($_POST['pincode'] ?? '');
$company_profile = trim($_POST['company_profile'] ?? '');

$contact_person = trim($_POST['contact_person'] ?? '');
$designation = trim($_POST['designation'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

// 1. Phone validation
$phone_val = sb_validate_indian_phone($phone);
if (!$phone_val['valid']) {
    echo json_encode(['success' => false, 'error' => 'Contact person mobile number: ' . $phone_val['error']]);
    exit;
}
$phone = $phone_val['formatted'];

if (!empty($company_contact_number) && trim($company_contact_number) !== '+91') {
    $cphone_val = sb_validate_indian_phone($company_contact_number);
    if ($cphone_val['valid']) {
        $company_contact_number = $cphone_val['formatted'];
    }
} else {
    $company_contact_number = '';
}

// 2. Email validation
$email_val = sb_validate_email_strict($email, true);
if (!$email_val['valid']) {
    echo json_encode(['success' => false, 'error' => 'Contact person email: ' . $email_val['error']]);
    exit;
}

if (!empty($company_email)) {
    $cemail_val = sb_validate_email_strict($company_email, false);
    if (!$cemail_val['valid']) {
        echo json_encode(['success' => false, 'error' => 'Company email: ' . $cemail_val['error']]);
        exit;
    }
}

// 3. State & PIN Code validation
if (empty($state)) {
    echo json_encode(['success' => false, 'error' => 'Please select State / Union Territory.']);
    exit;
}
$pin_val = sb_validate_indian_pincode($pincode, $state);
if (!$pin_val['valid']) {
    echo json_encode(['success' => false, 'error' => $pin_val['error']]);
    exit;
}

$location = trim(implode(', ', array_filter([$raw_address, $city, $state])) . ($pincode ? " - {$pincode}" : ''), " ,-");

$vacancies_raw = $_POST['vacancies'] ?? [];
$edu_qual_raw = $_POST['edu_qualifications'] ?? [];
$edu_other = $_POST['edu_qualifications_other'] ?? [];
$salary_raw = $_POST['salary_offered'] ?? [];
$salary_min_raw = $_POST['salary_min'] ?? [];
$salary_max_raw = $_POST['salary_max'] ?? [];
$job_desc_raw = $_POST['job_descriptions'] ?? [];
$job_roles_raw = $_POST['job_roles'] ?? [];
$job_roles_other = $_POST['job_roles_other'] ?? [];
$nature_of_job_raw = $_POST['nature_of_job'] ?? [];
$job_type_raw = $_POST['job_type'] ?? [];
$job_shift_raw = $_POST['job_shift'] ?? [];
$hiring_location_raw = $_POST['hiring_location'] ?? [];

// Process "Other" fields for dropdowns
$processed_edu = [];
foreach ($edu_qual_raw as $i => $val) {
    $v = trim($val);
    $detail = trim($edu_other[$i] ?? '');
    if ($v === 'Other') {
        $processed_edu[] = $detail;
    } elseif ($v !== '' && $detail !== '') {
        $processed_edu[] = "{$v} ({$detail})";
    } else {
        $processed_edu[] = $v;
    }
}

$processed_roles = [];
foreach ($job_roles_raw as $i => $val) {
    if ($val === 'Other') {
        $processed_roles[] = trim($job_roles_other[$i] ?? '');
    } else {
        $processed_roles[] = trim($val);
    }
}

// Build Salary Range array cleanly (compatible with legacy salary_offered[])
$processed_salaries = [];
$req_count = max(count((array)$job_roles_raw), count((array)$vacancies_raw), count((array)$salary_raw), count((array)$salary_min_raw), count((array)$salary_max_raw));
for ($i = 0; $i < $req_count; $i++) {
    $s_min = trim((string)($salary_min_raw[$i] ?? ''));
    $s_max = trim((string)($salary_max_raw[$i] ?? ''));
    $s_raw = trim((string)($salary_raw[$i] ?? ''));
    if ($s_min !== '' && $s_max !== '') {
        $processed_salaries[] = "₹{$s_min} - ₹{$s_max}";
    } elseif ($s_min !== '') {
        $processed_salaries[] = "From ₹{$s_min}";
    } elseif ($s_max !== '') {
        $processed_salaries[] = "Up to ₹{$s_max}";
    } else {
        $processed_salaries[] = $s_raw;
    }
}

$vacancies_json = json_encode(array_map('intval', (array)$vacancies_raw));
$edu_json = json_encode($processed_edu);
$salary_json = json_encode($processed_salaries);
$job_desc_json = json_encode(array_map('trim', (array)$job_desc_raw));
$job_roles_json = json_encode($processed_roles);
$nature_of_job_json = json_encode(array_map('trim', (array)$nature_of_job_raw));
$job_type_json = json_encode(array_map('trim', (array)$job_type_raw));
$job_shift_json = json_encode(array_map('trim', (array)$job_shift_raw));
$hiring_location_json = json_encode(array_map('trim', (array)$hiring_location_raw));

$password = trim($_POST['password'] ?? '');

if (empty($company_name) || empty($company_form) || empty($contact_person) || empty($email) || empty($phone) || empty($raw_address) || empty($processed_roles[0]) || empty(trim((string)($nature_of_job_raw[0] ?? ''))) || empty(trim((string)($job_type_raw[0] ?? ''))) || empty(trim((string)($job_shift_raw[0] ?? ''))) || empty(trim((string)($processed_edu[0] ?? ''))) || empty(trim((string)($hiring_location_raw[0] ?? ''))) || empty($password)) {
    echo json_encode(['success' => false, 'error' => 'Please fill in all mandatory fields, including form of company, education qualification, hiring location, and password.']);
    exit;
}

foreach ((array)$job_roles_raw as $idx => $roleVal) {
    if (empty(trim((string)($processed_edu[$idx] ?? ''))) || empty(trim((string)($hiring_location_raw[$idx] ?? '')))) {
        echo json_encode(['success' => false, 'error' => 'Education qualification and hiring location address are mandatory for every hiring requirement.']);
        exit;
    }
}

// Check for duplicate company email
$dup_check = $pdo->prepare("SELECT id FROM company_registrations WHERE email = ? LIMIT 1");
$dup_check->execute([$email]);
if ($dup_check->fetch()) {
    echo json_encode(['success' => false, 'error' => 'A company with this email address is already registered. Please log in or contact the coordinator.']);
    exit;
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("
        INSERT INTO company_registrations 
        (company_name, company_form, net_worth, employee_count, contact_person, email, phone, website, job_roles, nature_of_job, job_type, job_shift, hiring_location, vacancies, location, state, city, pincode, status, company_contact_number, company_email, designation, company_profile, edu_qualifications, salary_offered, job_descriptions, password) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $company_name,
        $company_form,
        $net_worth,
        $employee_count,
        $contact_person,
        $email,
        $phone,
        $website,
        $job_roles_json,
        $nature_of_job_json,
        $job_type_json,
        $job_shift_json,
        $hiring_location_json,
        $vacancies_json,
        $location,
        $state,
        $city,
        $pincode,
        $company_contact_number,
        $company_email,
        $designation,
        $company_profile,
        $edu_json,
        $salary_json,
        $job_desc_json,
        $hashed_password
    ]);
    // Send auto-responder invitation to company via dynamic Job Fair template system
    $jf_settings = get_jobfair_settings();
    $company_placeholders = [
        'contact_person' => $contact_person,
        'company_name' => $company_name,
        'email' => $email,
        'phone' => $phone,
        'location' => $location,
        'state' => $state,
        'city' => $city,
        'pincode' => $pincode,
        'event_name' => !empty($jf_settings['event_name']) ? $jf_settings['event_name'] : 'Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027',
        'event_date' => !empty($jf_settings['event_date_formatted']) ? $jf_settings['event_date_formatted'] : '21 January 2027 (Thursday)',
        'event_time' => !empty($jf_settings['event_time']) ? $jf_settings['event_time'] : '10:00 AM – 3:00 PM',
        'event_venue' => 'Jamia Millia Islamia University Centenary Gate, Fountain Park, Gate No. 13, Okhla, New Delhi 110025',
        'nearest_metro' => 'Jamia Millia Islamia & Sukhdev Vihar',
        'event_collaboration' => 'A collaborative initiative by Saksham Bharti Foundation in association with Jamia National Foundation',
        'contact_coordinators' => 'Shweta: +91 8368924988 | Farhat Ansari: +91 9716505478'
    ];

    send_jobfair_template_email('company_registration_email', $email, $contact_person, $company_placeholders);
    if (!empty($company_email) && $company_email !== $email) {
        send_jobfair_template_email('company_registration_email', $company_email, $company_name, $company_placeholders);
    }

    // Dispatch company registration alert to admin (if template is active)
    send_jobfair_template_email('company_admin_alert_email', $jf_settings['default_from_email'] ?? 'updates@sakshambharti.org', 'Job Fair Admin', $company_placeholders);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    error_log("Company Registration Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database error. Please try again later.']);
}
?>
