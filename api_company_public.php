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

$raw_count = max(
    count((array)$job_roles_raw),
    count((array)$nature_of_job_raw),
    count((array)$vacancies_raw),
    count((array)$job_type_raw),
    count((array)$job_shift_raw),
    count((array)$edu_qual_raw),
    count((array)$hiring_location_raw),
    count((array)$salary_min_raw),
    count((array)$salary_max_raw),
    count((array)$job_desc_raw)
);

$processed_edu = [];
$processed_roles = [];
$processed_salaries = [];
$clean_vacancies = [];
$clean_job_desc = [];
$clean_nature = [];
$clean_job_type = [];
$clean_job_shift = [];
$clean_hiring_loc = [];

for ($i = 0; $i < $raw_count; $i++) {
    $role_val = trim((string)($job_roles_raw[$i] ?? ''));
    $role_oth = trim((string)($job_roles_other[$i] ?? ''));
    $nat_val  = trim((string)($nature_of_job_raw[$i] ?? ''));
    $vac_val  = trim((string)($vacancies_raw[$i] ?? ''));
    $type_val = trim((string)($job_type_raw[$i] ?? ''));
    $shft_val = trim((string)($job_shift_raw[$i] ?? ''));
    $edu_val  = trim((string)($edu_qual_raw[$i] ?? ''));
    $edu_oth  = trim((string)($edu_other[$i] ?? ''));
    $loc_val  = trim((string)($hiring_location_raw[$i] ?? ''));
    $s_min    = trim((string)($salary_min_raw[$i] ?? ''));
    $s_max    = trim((string)($salary_max_raw[$i] ?? ''));
    $s_raw    = trim((string)($salary_raw[$i] ?? ''));
    $desc_val = trim((string)($job_desc_raw[$i] ?? ''));

    $has_any = ($role_val !== '' || $role_oth !== '' || $nat_val !== '' || $vac_val !== '' || $type_val !== '' || $shft_val !== '' || $edu_val !== '' || $edu_oth !== '' || $loc_val !== '' || $s_min !== '' || $s_max !== '' || $s_raw !== '' || $desc_val !== '');
    if ($i > 0 && !$has_any) {
        continue; // Skip un-filled optional requirement rows (#2, #3, etc.)
    }

    $resolved_role = ($role_val === 'Other') ? $role_oth : $role_val;
    if ($edu_val === 'Other') {
        $resolved_edu = $edu_oth;
    } elseif ($edu_val !== '' && $edu_oth !== '') {
        $resolved_edu = "{$edu_val} ({$edu_oth})";
    } else {
        $resolved_edu = $edu_val;
    }

    if ($resolved_role === '' || $nat_val === '' || (int)$vac_val < 1 || $type_val === '' || $shft_val === '' || $resolved_edu === '' || $loc_val === '') {
        $req_num = $i + 1;
        echo json_encode(['success' => false, 'error' => "Please fill in all mandatory fields for Hiring Requirement #{$req_num}, including education qualification and hiring location."]);
        exit;
    }

    if ($s_min !== '' && $s_max !== '') {
        $sal_str = "₹{$s_min} - ₹{$s_max}";
    } elseif ($s_min !== '') {
        $sal_str = "From ₹{$s_min}";
    } elseif ($s_max !== '') {
        $sal_str = "Up to ₹{$s_max}";
    } else {
        $sal_str = $s_raw;
    }

    $processed_roles[] = $resolved_role;
    $clean_nature[] = $nat_val;
    $clean_vacancies[] = (int)$vac_val;
    $clean_job_type[] = $type_val;
    $clean_job_shift[] = $shft_val;
    $processed_edu[] = $resolved_edu;
    $processed_salaries[] = $sal_str;
    $clean_hiring_loc[] = $loc_val;
    $clean_job_desc[] = $desc_val;
}

$vacancies_json = json_encode($clean_vacancies);
$edu_json = json_encode($processed_edu);
$salary_json = json_encode($processed_salaries);
$job_desc_json = json_encode($clean_job_desc);
$job_roles_json = json_encode($processed_roles);
$nature_of_job_json = json_encode($clean_nature);
$job_type_json = json_encode($clean_job_type);
$job_shift_json = json_encode($clean_job_shift);
$hiring_location_json = json_encode($clean_hiring_loc);

$password = trim($_POST['password'] ?? '');

if (empty($company_name) || empty($company_form) || empty($contact_person) || empty($email) || empty($phone) || empty($raw_address) || empty($processed_roles[0]) || empty($password)) {
    echo json_encode(['success' => false, 'error' => 'Please fill in all mandatory company, contact, Hiring Requirement #1, and password fields.']);
    exit;
}

if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[^A-Za-z0-9\s]).{8,}$/', $password)) {
    echo json_encode(['success' => false, 'error' => 'Please set a strong password: minimum 8 characters with letters, numbers, and at least one special character (e.g. Saksham@2027).']);
    exit;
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
