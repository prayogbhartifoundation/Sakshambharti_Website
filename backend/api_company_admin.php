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

echo json_encode(['success' => false, 'error' => 'Invalid action']);
