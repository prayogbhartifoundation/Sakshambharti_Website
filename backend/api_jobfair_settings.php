<?php
// backend/api_jobfair_settings.php
// REST API for Job Fair Dynamic Settings and Message Templates

header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure admin authentication
if (empty($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Authentication required']);
    exit;
}

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/jobfair_settings_helper.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {

        // ── 1. Fetch All Settings ───────────────────────────────
        case 'get_settings':
            $settings = get_jobfair_settings();
            // Parse venues JSON for client side
            $venues = json_decode($settings['event_venues'] ?? '[]', true);
            if (!is_array($venues)) $venues = [];
            $settings['venues_parsed'] = $venues;

            echo json_encode(['success' => true, 'settings' => $settings]);
            break;

        // ── 2. Save General Settings ────────────────────────────
        case 'save_settings':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) {
                $input = $_POST;
            }

            $allowed_keys = [
                'event_name',
                'event_date',
                'event_date_formatted',
                'event_time',
                'default_from_name',
                'default_from_email',
                'default_reply_to',
                'global_cc_emails',
                'global_bcc_emails',
                'enable_candidate_emails',
                'enable_company_emails',
                'enable_whatsapp_links',
                'event_venues'
            ];

            $stmt = $pdo->prepare("INSERT INTO jobfair_settings (setting_key, setting_value) 
                                    VALUES (?, ?) 
                                    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()");

            foreach ($allowed_keys as $key) {
                if (isset($input[$key])) {
                    $val = is_array($input[$key]) ? json_encode($input[$key], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : trim((string)$input[$key]);
                    $stmt->execute([$key, $val]);
                }
            }

            echo json_encode(['success' => true, 'message' => 'Job fair settings updated successfully']);
            break;

        // ── 3. List All Message Templates ───────────────────────
        case 'get_templates':
            $stmt = $pdo->query("SELECT * FROM jobfair_message_templates ORDER BY category ASC, id ASC");
            $templates = $stmt->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['success' => true, 'templates' => $templates]);
            break;

        // ── 4. Get Single Template ──────────────────────────────
        case 'get_template':
            $id = (int)($_GET['id'] ?? 0);
            $key = trim($_GET['key'] ?? '');

            if ($id > 0) {
                $stmt = $pdo->prepare("SELECT * FROM jobfair_message_templates WHERE id = ?");
                $stmt->execute([$id]);
            } else {
                $stmt = $pdo->prepare("SELECT * FROM jobfair_message_templates WHERE template_key = ?");
                $stmt->execute([$key]);
            }

            $template = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$template) {
                echo json_encode(['success' => false, 'error' => 'Template not found']);
                exit;
            }

            echo json_encode(['success' => true, 'template' => $template]);
            break;

        // ── 5. Save/Update Existing Template ────────────────────
        case 'save_template':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) $input = $_POST;

            $id = (int)($input['id'] ?? 0);
            if ($id <= 0) {
                echo json_encode(['success' => false, 'error' => 'Invalid template ID']);
                exit;
            }

            $title = trim($input['title'] ?? '');
            $category = trim($input['category'] ?? 'Candidate');
            $message_type = trim($input['message_type'] ?? 'email');
            $subject = trim($input['subject'] ?? '');
            $from_name = trim($input['from_name'] ?? '');
            $from_email = trim($input['from_email'] ?? '');
            $reply_to = trim($input['reply_to'] ?? '');
            $cc_emails = trim($input['cc_emails'] ?? '');
            $bcc_emails = trim($input['bcc_emails'] ?? '');
            $body_content = trim($input['body_content'] ?? '');
            $is_active = !empty($input['is_active']) ? 1 : 0;

            if ($title === '' || $body_content === '') {
                echo json_encode(['success' => false, 'error' => 'Title and Body Content are required.']);
                exit;
            }

            $stmt = $pdo->prepare("
                UPDATE jobfair_message_templates 
                SET title = ?, category = ?, message_type = ?, subject = ?, 
                    from_name = ?, from_email = ?, reply_to = ?, 
                    cc_emails = ?, bcc_emails = ?, body_content = ?, is_active = ?,
                    updated_at = NOW()
                WHERE id = ?
            ");

            $stmt->execute([
                $title, $category, $message_type, $subject,
                $from_name, $from_email, $reply_to,
                $cc_emails, $bcc_emails, $body_content, $is_active,
                $id
            ]);

            echo json_encode(['success' => true, 'message' => 'Template saved successfully']);
            break;

        // ── 6. Toggle Active Status ─────────────────────────────
        case 'toggle_template':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) $input = $_POST;

            $id = (int)($input['id'] ?? 0);
            $is_active = !empty($input['is_active']) ? 1 : 0;

            if ($id <= 0) {
                echo json_encode(['success' => false, 'error' => 'Invalid template ID']);
                exit;
            }

            $stmt = $pdo->prepare("UPDATE jobfair_message_templates SET is_active = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$is_active, $id]);

            echo json_encode(['success' => true, 'message' => 'Template status updated', 'is_active' => $is_active]);
            break;

        // ── 7. Add New Custom Event Message Template ─────────────
        case 'add_template':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) $input = $_POST;

            $title = trim($input['title'] ?? '');
            $key = trim($input['template_key'] ?? '');
            $category = trim($input['category'] ?? 'General');
            $message_type = trim($input['message_type'] ?? 'email');
            $subject = trim($input['subject'] ?? '');
            $from_name = trim($input['from_name'] ?? '');
            $from_email = trim($input['from_email'] ?? '');
            $reply_to = trim($input['reply_to'] ?? '');
            $cc_emails = trim($input['cc_emails'] ?? '');
            $bcc_emails = trim($input['bcc_emails'] ?? '');
            $body_content = trim($input['body_content'] ?? '');
            $placeholders = trim($input['available_placeholders'] ?? '{name}, {event_name}, {event_date}, {event_time}, {center}');
            $is_active = isset($input['is_active']) && empty($input['is_active']) ? 0 : 1;

            if ($title === '' || $body_content === '') {
                echo json_encode(['success' => false, 'error' => 'Title and Body Content are required.']);
                exit;
            }

            // Generate clean key if empty
            if ($key === '') {
                $key = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $title)) . '_' . time();
            } else {
                $key = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '', str_replace([' ', '-'], '_', $key)));
            }

            // Check duplicate key
            $chk = $pdo->prepare("SELECT COUNT(*) FROM jobfair_message_templates WHERE template_key = ?");
            $chk->execute([$key]);
            if ($chk->fetchColumn() > 0) {
                echo json_encode(['success' => false, 'error' => "A template with key '{$key}' already exists. Please choose a unique key."]);
                exit;
            }

            $stmt = $pdo->prepare("
                INSERT INTO jobfair_message_templates 
                (template_key, title, category, message_type, subject, from_name, from_email, reply_to, cc_emails, bcc_emails, body_content, available_placeholders, is_active, is_system)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
            ");

            $stmt->execute([
                $key, $title, $category, $message_type, $subject,
                $from_name, $from_email, $reply_to,
                $cc_emails, $bcc_emails, $body_content, $placeholders,
                $is_active
            ]);

            echo json_encode([
                'success' => true, 
                'message' => 'New event message template added successfully',
                'new_id' => $pdo->lastInsertId(),
                'template_key' => $key
            ]);
            break;

        // ── 8. Remove/Delete Custom Event Template ──────────────
        case 'delete_template':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) $input = $_POST;

            $id = (int)($input['id'] ?? 0);
            if ($id <= 0) {
                echo json_encode(['success' => false, 'error' => 'Invalid template ID']);
                exit;
            }

            // Check if is_system
            $chk = $pdo->prepare("SELECT is_system, title FROM jobfair_message_templates WHERE id = ?");
            $chk->execute([$id]);
            $row = $chk->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                echo json_encode(['success' => false, 'error' => 'Template not found']);
                exit;
            }

            if (!empty($row['is_system'])) {
                echo json_encode(['success' => false, 'error' => 'System templates cannot be deleted, but you can toggle them disabled.']);
                exit;
            }

            $del = $pdo->prepare("DELETE FROM jobfair_message_templates WHERE id = ?");
            $del->execute([$id]);

            echo json_encode(['success' => true, 'message' => "Event message template '{$row['title']}' deleted successfully."]);
            break;

        // ── 9. Test Send Email ──────────────────────────────────
        case 'test_send_email':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) $input = $_POST;

            $test_email = trim($input['test_email'] ?? '');
            $template_key = trim($input['template_key'] ?? 'candidate_registration_email');

            if (!filter_var($test_email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['success' => false, 'error' => 'Please provide a valid test recipient email address.']);
                exit;
            }

            $test_placeholders = [
                'name' => 'Demo Candidate',
                'registration_id' => '9999',
                'email' => $test_email,
                'phone' => '+91 9876543210',
                'state' => 'Delhi',
                'district' => 'New Delhi',
                'pin_code' => '110001',
                'category' => 'General',
                'gender' => 'Male',
                'dob' => '2000-01-15',
                'aadhar_number' => '123456789012',
                'center' => 'Sukhdev Vihar Metro Station',
                'job_preferences' => 'IT & Computer Services / Sales',
                'contact_person' => 'Demo HR Manager',
                'company_name' => 'Demo Enterprises Pvt Ltd',
                'status' => 'Shortlisted',
                'submission_date' => date('Y-m-d H:i:s'),
                'qr_code' => '<div style="display:inline-block;padding:12px;background:#1a2242;color:#fff;font-weight:bold;border-radius:6px;">[ DEMO QR CODE ]</div>'
            ];

            $res = send_jobfair_template_email($template_key, $test_email, 'Test Recipient', $test_placeholders);
            if (!empty($res['success'])) {
                echo json_encode(['success' => true, 'message' => "Test email successfully dispatched to {$test_email} (via {$res['transport']})!"]);
            } else {
                echo json_encode(['success' => false, 'error' => $res['error'] ?? $res['reason'] ?? 'Failed to send test email.']);
            }
            break;

        // ── 10. Get Volunteer Portal Password Status ────────────
        case 'get_volunteer_password_status':
            echo json_encode([
                'success' => true,
                'status'  => get_volunteer_portal_password_status($pdo)
            ]);
            break;

        // ── 11. Reset Volunteer (Registration Desk) Password ────
        case 'reset_volunteer_password':
            $can_reset = is_super_admin()
                || has_module_permission('volunteers', 'edit')
                || has_module_permission('jobfair', 'edit')
                || has_module_permission('user_management', 'edit');

            if (!$can_reset) {
                http_response_code(403);
                echo json_encode(['success' => false, 'error' => 'Permission denied. Edit permission is required.']);
                exit;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) $input = $_POST;

            $new_password  = trim($input['new_password'] ?? '');
            $notify_emails = trim($input['notify_emails'] ?? '');
            $updated_by    = $_SESSION['admin_fullname'] ?? $_SESSION['admin_username'] ?? 'Admin';

            $res = reset_volunteer_portal_password($pdo, $new_password, $notify_emails, $updated_by);
            echo json_encode($res);
            break;

        // ── 12. Reset Password for Selected Volunteer(s) ────────
        case 'reset_selected_volunteer_passwords':
            $can_reset = is_super_admin()
                || has_module_permission('volunteers', 'edit')
                || has_module_permission('jobfair', 'edit')
                || has_module_permission('user_management', 'edit');

            if (!$can_reset) {
                http_response_code(403);
                echo json_encode(['success' => false, 'error' => 'Permission denied. Edit permission is required.']);
                exit;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input) $input = $_POST;

            $raw_ids = $input['volunteer_ids'] ?? '';
            if (is_string($raw_ids)) {
                $volunteer_ids = array_filter(array_map('intval', explode(',', $raw_ids)));
            } elseif (is_array($raw_ids)) {
                $volunteer_ids = array_filter(array_map('intval', $raw_ids));
            } else {
                $volunteer_ids = [];
            }

            $new_password = trim($input['new_password'] ?? '');
            $notify       = !isset($input['notify_volunteers']) || $input['notify_volunteers'] === '1' || $input['notify_volunteers'] === true || $input['notify_volunteers'] === 'true';
            $updated_by   = $_SESSION['admin_fullname'] ?? $_SESSION['admin_username'] ?? 'Admin';

            $res = reset_selected_volunteers_password($pdo, $volunteer_ids, $new_password, $notify, $updated_by);
            echo json_encode($res);
            break;

        default:
            echo json_encode(['success' => false, 'error' => "Unknown action '{$action}'"]);
            break;
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server Error: ' . $e->getMessage()]);
}
