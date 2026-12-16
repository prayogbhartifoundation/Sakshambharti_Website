<?php
// backend/api_company_admin.php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
session_start();

require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/jobfair_settings_helper.php';

header('Content-Type: application/json');

if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if (!isset($pdo) || !($pdo instanceof PDO)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'DB connection error']);
    exit;
}

$action = $_REQUEST['action'] ?? 'list';

function decode_company_field_array($val) {
    if ($val === null || $val === '') {
        return [];
    }
    $str = trim((string)$val);
    if ($str !== '' && $str[0] === '[') {
        $decoded = json_decode($str, true);
        if (is_array($decoded)) {
            return array_values(array_map(fn($x) => trim((string)$x), $decoded));
        }
    }
    return [$str];
}

function format_company_field_for_csv($val) {
    $arr = decode_company_field_array($val);
    $nonEmpty = array_values(array_filter($arr, fn($x) => $x !== ''));
    return implode(' | ', $nonEmpty);
}

if ($action === 'export_csv') {
    if (!has_module_permission('companies', 'read')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Permission denied. Read access for Companies is required.']);
        exit;
    }

    $q = trim($_GET['q'] ?? '');
    $sql = "
        SELECT cr.*, COALESCE(ci.interview_count, 0) AS interview_count
        FROM company_registrations cr
        LEFT JOIN (
            SELECT company_id, COUNT(*) AS interview_count
            FROM company_interviews
            GROUP BY company_id
        ) ci ON ci.company_id = cr.id
        WHERE 1=1
    ";
    $params = [];

    if ($q !== '') {
        $sql .= " AND (cr.company_name LIKE ? OR cr.email LIKE ? OR cr.phone LIKE ? OR cr.contact_person LIKE ?)";
        $like = "%$q%";
        $params = [$like, $like, $like, $like];
    }

    $sql .= " ORDER BY cr.created_at DESC, cr.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=company_registrations_export_' . date('Ymd_His') . '.csv');

    $out = fopen('php://output', 'w');
    // UTF-8 BOM for clean Excel rendering (including Rupee symbol)
    fwrite($out, "\xEF\xBB\xBF");

    fputcsv($out, [
        'ID',
        'Company Name',
        'Form of Company',
        'Net Worth',
        'No. of Employees',
        'Status',
        'Total Vacancies',
        'Category / Job Roles',
        'Nature of Job',
        'Type of Job',
        'Work Shift',
        'Vacancies Breakdown',
        'Educational Qualifications',
        'Salary Offered',
        'Hiring Location Address',
        'Job Descriptions',
        'Company Address / Location',
        'State',
        'City',
        'PIN Code',
        'Website',
        'Company Contact Number',
        'Company Email',
        'Company Profile',
        'Contact Person',
        'Designation',
        'Contact Email (Login)',
        'Contact Phone',
        'Interviews Logged',
        'Registered At',
    ]);

    foreach ($rows as $r) {
        $vacArr = decode_company_field_array($r['vacancies'] ?? '');
        $totalVacancies = 0;
        foreach ($vacArr as $v) {
            $totalVacancies += intval($v);
        }

        fputcsv($out, [
            $r['id'],
            $r['company_name'] ?? '',
            $r['company_form'] ?? '',
            $r['net_worth'] ?? '',
            $r['employee_count'] ?? '',
            $r['status'] ?? 'Pending',
            $totalVacancies,
            format_company_field_for_csv($r['job_roles'] ?? ''),
            format_company_field_for_csv($r['nature_of_job'] ?? ''),
            format_company_field_for_csv($r['job_type'] ?? ''),
            format_company_field_for_csv($r['job_shift'] ?? ''),
            format_company_field_for_csv($r['vacancies'] ?? ''),
            format_company_field_for_csv($r['edu_qualifications'] ?? ''),
            format_company_field_for_csv($r['salary_offered'] ?? ''),
            format_company_field_for_csv($r['hiring_location'] ?? ''),
            format_company_field_for_csv($r['job_descriptions'] ?? ''),
            $r['location'] ?? '',
            $r['state'] ?? '',
            $r['city'] ?? '',
            $r['pincode'] ?? '',
            $r['website'] ?? '',
            $r['company_contact_number'] ?? '',
            $r['company_email'] ?? '',
            $r['company_profile'] ?? '',
            $r['contact_person'] ?? '',
            $r['designation'] ?? '',
            $r['email'] ?? '',
            $r['phone'] ?? '',
            (int)($r['interview_count'] ?? 0),
            $r['created_at'] ?? '',
        ]);
    }

    fputcsv($out, []);
    fputcsv($out, [
        '# Attribution & Legal Notice: Developed & Maintained by Prayogbharti Foundation (https://prayogbharti.org/) - A Research, Development & Technology Organization. (c) ' . date('Y') . ' Prayogbharti Foundation. All Rights Reserved. Protected under Indian Copyright Act, 1957 & DPDP Act, 2023.'
    ]);

    fclose($out);
    exit;
}

if ($action === 'list') {
    $q = trim($_POST['q'] ?? '');
    
    $sql = "SELECT * FROM company_registrations WHERE 1=1";
    $params = [];
    
    if ($q !== '') {
        $sql .= " AND (company_name LIKE ? OR email LIKE ? OR phone LIKE ? OR contact_person LIKE ?)";
        $like = "%$q%";
        $params = [$like, $like, $like, $like];
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'rows' => $rows]);
    exit;
}

if ($action === 'update_status') {
    $id = intval($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    
    if ($id > 0 && $status !== '') {
        $stmt = $pdo->prepare("UPDATE company_registrations SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);

        // Trigger dynamic status notification email if configured
        try {
            $stmt = $pdo->prepare("SELECT company_name, contact_person, email, phone, location FROM company_registrations WHERE id = ?");
            $stmt->execute([$id]);
            $c = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($c && !empty($c['email'])) {
                $placeholders = [
                    'company_name' => $c['company_name'],
                    'contact_person' => $c['contact_person'],
                    'email' => $c['email'],
                    'phone' => $c['phone'],
                    'status' => $status
                ];
                if (strtolower($status) === 'approved') {
                    send_jobfair_template_email('company_status_approved_email', $c['email'], $c['contact_person'], $placeholders);
                } elseif (strtolower($status) === 'rejected') {
                    send_jobfair_template_email('company_status_rejected_email', $c['email'], $c['contact_person'], $placeholders);
                }
            }
        } catch (Exception $e) {
            error_log("Failed sending company status notification: " . $e->getMessage());
        }

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
    }
    exit;
}

if ($action === 'send_email') {
    $id = intval($_POST['id'] ?? 0);
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['body'] ?? '');
    
    if ($id <= 0 || empty($subject) || empty($body)) {
        echo json_encode(['success' => false, 'error' => 'Missing email parameters']);
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT email, contact_person FROM company_registrations WHERE id = ?");
    $stmt->execute([$id]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$company) {
        echo json_encode(['success' => false, 'error' => 'Company not found']);
        exit;
    }
    
    // Use the existing send_user_email function from includes/functions.php
    $body_html = nl2br(htmlspecialchars($body));
    send_user_email($company['email'], $company['contact_person'], $subject, $body_html);
    
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'send_invite') {
    $company = trim($_POST['company_name'] ?? '');
    $contact = trim($_POST['contact_person'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($company) || empty($contact) || empty($email)) {
        echo json_encode(['success' => false, 'error' => 'Missing invitation parameters']);
        exit;
    }
    
    $placeholders = [
        'contact_person' => $contact,
        'company_name' => $company,
        'email' => $email,
        'reg_link' => 'https://www.sakshambharti.org/company_registration.php'
    ];
    
    $res = send_jobfair_template_email('company_special_invite_email', $email, $contact, $placeholders);
    if (!empty($res['success'])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $res['error'] ?? $res['reason'] ?? 'Failed to send invitation email']);
    }
    exit;
}

if ($action === 'reset_password') {
    if (!has_module_permission('companies', 'edit') && !has_module_permission('user_management', 'edit')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Permission denied. Edit access for Companies is required.']);
        exit;
    }

    $id             = intval($_POST['id'] ?? 0);
    $new_password   = trim($_POST['new_password'] ?? '');
    $notify_company = !isset($_POST['notify_company']) || $_POST['notify_company'] === '1' || $_POST['notify_company'] === 'true';

    $res = reset_company_portal_password($pdo, $id, $new_password, $notify_company);
    echo json_encode($res);
    exit;
}

if ($action === 'update_company') {
    if (!has_module_permission('companies', 'edit')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Permission denied. Edit access for Companies is required.']);
        exit;
    }

    $id = intval($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid company ID.']);
        exit;
    }

    $existsStmt = $pdo->prepare("SELECT id FROM company_registrations WHERE id = ? LIMIT 1");
    $existsStmt->execute([$id]);
    if (!$existsStmt->fetchColumn()) {
        echo json_encode(['success' => false, 'error' => 'Company record not found.']);
        exit;
    }

    $company_name           = trim($_POST['company_name'] ?? '');
    $company_form           = trim($_POST['company_form'] ?? '');
    $net_worth              = trim($_POST['net_worth'] ?? '');
    $employee_count         = trim($_POST['employee_count'] ?? '');
    $contact_person         = trim($_POST['contact_person'] ?? '');
    $designation            = trim($_POST['designation'] ?? '');
    $email                  = trim($_POST['email'] ?? '');
    $phone                  = trim($_POST['phone'] ?? '');
    $website                = trim($_POST['website'] ?? '');
    $company_contact_number = trim($_POST['company_contact_number'] ?? '');
    $company_email          = trim($_POST['company_email'] ?? '');
    $location               = trim($_POST['location'] ?? '');
    $state                  = trim($_POST['state'] ?? '');
    $city                   = trim($_POST['city'] ?? '');
    $pincode                = trim($_POST['pincode'] ?? '');
    $company_profile        = trim($_POST['company_profile'] ?? '');
    $status                 = trim($_POST['status'] ?? 'Pending');

    $allowed_statuses = ['Pending', 'Approved', 'Rejected'];
    if (!in_array($status, $allowed_statuses, true)) {
        $status = 'Pending';
    }

    if ($company_name === '' || $contact_person === '' || $email === '' || $phone === '') {
        echo json_encode(['success' => false, 'error' => 'Company name, contact person, login email, and phone are required.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Please enter a valid contact person email address.']);
        exit;
    }

    if ($company_email !== '' && !filter_var($company_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Please enter a valid company email address.']);
        exit;
    }

    $dupStmt = $pdo->prepare("SELECT id FROM company_registrations WHERE email = ? AND id != ? LIMIT 1");
    $dupStmt->execute([$email, $id]);
    if ($dupStmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Another company already uses this login email address.']);
        exit;
    }

    $vacancies_raw       = $_POST['vacancies'] ?? [];
    $edu_raw             = $_POST['edu_qualifications'] ?? [];
    $salary_raw          = $_POST['salary_offered'] ?? [];
    $desc_raw            = $_POST['job_descriptions'] ?? [];
    $roles_raw           = $_POST['job_roles'] ?? [];
    $nature_raw          = $_POST['nature_of_job'] ?? [];
    $job_type_raw        = $_POST['job_type'] ?? [];
    $job_shift_raw       = $_POST['job_shift'] ?? [];
    $hiring_loc_raw      = $_POST['hiring_location'] ?? [];

    $vacancies_arr  = [];
    $edu_arr        = [];
    $salary_arr     = [];
    $desc_arr       = [];
    $roles_arr      = [];
    $nature_arr     = [];
    $job_type_arr   = [];
    $job_shift_arr  = [];
    $hiring_loc_arr = [];

    $row_count = max(
        count((array)$vacancies_raw),
        count((array)$edu_raw),
        count((array)$salary_raw),
        count((array)$desc_raw),
        count((array)$roles_raw),
        count((array)$nature_raw),
        count((array)$job_type_raw),
        count((array)$job_shift_raw),
        count((array)$hiring_loc_raw)
    );

    for ($i = 0; $i < $row_count; $i++) {
        $v  = intval($vacancies_raw[$i] ?? 0);
        $e  = trim($edu_raw[$i] ?? '');
        $s  = trim($salary_raw[$i] ?? '');
        $d  = trim($desc_raw[$i] ?? '');
        $r  = trim($roles_raw[$i] ?? '');
        $n  = trim($nature_raw[$i] ?? '');
        $jt = trim($job_type_raw[$i] ?? '');
        $js = trim($job_shift_raw[$i] ?? '');
        $hl = trim($hiring_loc_raw[$i] ?? '');
        if ($v === 0 && $e === '' && $s === '' && $d === '' && $r === '' && $n === '' && $jt === '' && $js === '' && $hl === '') {
            continue;
        }
        $vacancies_arr[]  = max(0, $v);
        $edu_arr[]        = $e;
        $salary_arr[]     = $s;
        $desc_arr[]       = $d;
        $roles_arr[]      = $r;
        $nature_arr[]     = $n;
        $job_type_arr[]   = $jt;
        $job_shift_arr[]  = $js;
        $hiring_loc_arr[] = $hl;
    }

    $vacancies_json  = json_encode($vacancies_arr);
    $edu_json        = json_encode($edu_arr);
    $salary_json     = json_encode($salary_arr);
    $desc_json       = json_encode($desc_arr);
    $roles_json      = json_encode($roles_arr);
    $nature_json     = json_encode($nature_arr);
    $job_type_json   = json_encode($job_type_arr);
    $job_shift_json  = json_encode($job_shift_arr);
    $hiring_loc_json = json_encode($hiring_loc_arr);

    try {
        $upd = $pdo->prepare("
            UPDATE company_registrations
            SET company_name = ?,
                company_form = ?,
                net_worth = ?,
                employee_count = ?,
                contact_person = ?,
                designation = ?,
                email = ?,
                phone = ?,
                website = ?,
                company_contact_number = ?,
                company_email = ?,
                location = ?,
                state = ?,
                city = ?,
                pincode = ?,
                company_profile = ?,
                vacancies = ?,
                edu_qualifications = ?,
                salary_offered = ?,
                job_descriptions = ?,
                job_roles = ?,
                nature_of_job = ?,
                job_type = ?,
                job_shift = ?,
                hiring_location = ?,
                status = ?
            WHERE id = ?
        ");
        $upd->execute([
            $company_name,
            $company_form,
            $net_worth,
            $employee_count,
            $contact_person,
            $designation,
            $email,
            $phone,
            $website,
            $company_contact_number,
            $company_email,
            $location,
            $state,
            $city,
            $pincode,
            $company_profile,
            $vacancies_json,
            $edu_json,
            $salary_json,
            $desc_json,
            $roles_json,
            $nature_json,
            $job_type_json,
            $job_shift_json,
            $hiring_loc_json,
            $status,
            $id
        ]);
        echo json_encode(['success' => true, 'message' => 'Company details updated successfully.']);
    } catch (Exception $e) {
        error_log("Company update error (ID {$id}): " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Failed to update company details.']);
    }
    exit;
}

if ($action === 'delete_company') {
    if (!has_module_permission('companies', 'delete')) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Permission denied. Delete access for Companies is required.']);
        exit;
    }

    $id = intval($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid company ID.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        $delInterviews = $pdo->prepare("DELETE FROM company_interviews WHERE company_id = ?");
        $delInterviews->execute([$id]);
        $removedInterviews = $delInterviews->rowCount();

        $delCompany = $pdo->prepare("DELETE FROM company_registrations WHERE id = ?");
        $delCompany->execute([$id]);

        if ($delCompany->rowCount() === 0) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'Company record not found.']);
            exit;
        }

        $pdo->commit();
        $msg = 'Company deleted successfully.';
        if ($removedInterviews > 0) {
            $msg .= " Removed {$removedInterviews} linked interview record(s).";
        }
        echo json_encode(['success' => true, 'message' => $msg, 'removed_interviews' => $removedInterviews]);
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Company delete error (ID {$id}): " . $e->getMessage());
        echo json_encode(['success' => false, 'error' => 'Failed to delete company record.']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);
