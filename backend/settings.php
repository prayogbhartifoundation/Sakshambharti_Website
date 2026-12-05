<?php
// admin/settings.php — Comprehensive Account & User Management (RBAC)
ob_start();
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// Available System Modules
$AVAILABLE_MODULES = [
    'dashboard'       => ['label' => 'Dashboard Overview', 'icon' => 'fas fa-chart-line', 'desc' => 'Overview statistics & quick cards'],
    'jobfair'         => ['label' => 'Job Fair Candidates', 'icon' => 'fas fa-briefcase', 'desc' => 'Candidate registrations & interview records'],
    'companies'       => ['label' => 'Job Fair Companies', 'icon' => 'fas fa-building', 'desc' => 'Company registrations & vacancy allocation'],
    'programs'        => ['label' => 'Programs & Training', 'icon' => 'fas fa-graduation-cap', 'desc' => 'Educational & skill training programs'],
    'gallery'         => ['label' => 'Media & Gallery', 'icon' => 'fas fa-images', 'desc' => 'Photo gallery & albums'],
    'blogs'           => ['label' => 'Blogs & News', 'icon' => 'fas fa-blog', 'desc' => 'News publications & blog articles'],
    'activities'      => ['label' => 'Activities & Events', 'icon' => 'fas fa-newspaper', 'desc' => 'Initiatives, drives, and press coverage'],
    'donations'       => ['label' => 'Donations Ledger', 'icon' => 'fas fa-hand-holding-heart', 'desc' => 'Donor receipts & donation tracking'],
    'volunteers'      => ['label' => 'Volunteers & Applications', 'icon' => 'fas fa-users', 'desc' => 'Volunteer registrations & recruitment'],
    'contacts'        => ['label' => 'Contact Inquiries', 'icon' => 'fas fa-envelope', 'desc' => 'Website contact form messages & feedback'],
    'site_settings'   => ['label' => 'Site Settings', 'icon' => 'fas fa-globe', 'desc' => 'Global website configuration & mail options'],
    'user_management' => ['label' => 'User Management & Roles', 'icon' => 'fas fa-user-shield', 'desc' => 'Administrative staff accounts & permissions'],
];

$ROLE_PRESETS = [
    'super_admin' => [
        'name' => 'Super Administrator',
        'badge' => 'bg-dark text-warning border border-warning',
        'desc' => 'Full unrestricted access to all modules, settings, and staff accounts'
    ],
    'jobfair_manager' => [
        'name' => 'Job Fair Manager',
        'badge' => 'bg-primary text-white',
        'desc' => 'Manage candidates, companies, attendance, statuses, and exports'
    ],
    'content_editor' => [
        'name' => 'Content Editor',
        'badge' => 'bg-info text-dark',
        'desc' => 'Manage website programs, photo gallery, blogs, and activities'
    ],
    'operations_staff' => [
        'name' => 'Operations & Inquiries Staff',
        'badge' => 'bg-success text-white',
        'desc' => 'Handle volunteer applications, incoming messages, and donations'
    ],
    'auditor' => [
        'name' => 'Auditor / Viewer',
        'badge' => 'bg-secondary text-white',
        'desc' => 'Read-only access across all modules without edit or delete privileges'
    ],
    'custom' => [
        'name' => 'Custom Permissions',
        'badge' => 'bg-warning text-dark border',
        'desc' => 'Custom granular permissions configured individually per module'
    ]
];

$current_admin_id = $_SESSION['admin_id'] ?? 0;
$can_manage_users = is_super_admin() || has_module_permission('user_management', 'read');
$can_edit_users   = is_super_admin() || has_module_permission('user_management', 'edit');
$can_reset_volunteer = is_super_admin() || has_module_permission('user_management', 'edit') || has_module_permission('volunteers', 'edit') || has_module_permission('jobfair', 'edit');
$can_reset_company   = is_super_admin() || has_module_permission('user_management', 'edit') || has_module_permission('companies', 'edit');
$can_portal_passwords = $can_reset_volunteer || $can_reset_company;

$success_msg = get_flash_message('success');
$error_msg   = get_flash_message('error');

// Active tab determination
$active_tab = $_GET['tab'] ?? ($can_manage_users && isset($_GET['manage']) ? 'users' : 'account');

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // ─────────────────────────────────────────────────────────────
    // ACTION: Update Current Admin Profile
    // ─────────────────────────────────────────────────────────────
    if ($action === 'update_profile') {
        $full_name = sanitize_input($_POST['full_name'] ?? '');
        $email     = sanitize_input($_POST['email'] ?? '');
        $phone     = sanitize_input($_POST['phone'] ?? '');

        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash_message('error', 'Please enter a valid email address.');
        } else {
            $stmt = $pdo->prepare("UPDATE admins SET full_name = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->execute([$full_name, $email, $phone, $current_admin_id]);
            $_SESSION['admin_fullname'] = $full_name ?: $_SESSION['admin_username'];
            $_SESSION['admin_email']    = $email;
            set_flash_message('success', 'Profile details updated successfully.');
        }
        header("Location: settings.php?tab=account");
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // ACTION: Change Current Admin Password
    // ─────────────────────────────────────────────────────────────
    elseif ($action === 'change_password') {
        $current_pass = $_POST['current_password'] ?? '';
        $new_pass     = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';

        $stmt = $pdo->prepare("SELECT password FROM admins WHERE id = ?");
        $stmt->execute([$current_admin_id]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($current_pass, $row['password'])) {
            set_flash_message('error', 'Current password is incorrect.');
        } elseif ($new_pass !== $confirm_pass) {
            set_flash_message('error', 'New passwords do not match.');
        } elseif (strlen($new_pass) < 6) {
            set_flash_message('error', 'New password must be at least 6 characters long.');
        } else {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
            $stmt->execute([$hashed, $current_admin_id]);
            set_flash_message('success', 'Password updated successfully.');
        }
        header("Location: settings.php?tab=account");
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // ACTION: Add New User
    // ─────────────────────────────────────────────────────────────
    elseif ($action === 'add_user') {
        if (!$can_edit_users) {
            set_flash_message('error', 'You do not have permission to add new users.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $username   = trim(strtolower($_POST['username'] ?? ''));
        $full_name  = sanitize_input($_POST['full_name'] ?? '');
        $email      = sanitize_input($_POST['email'] ?? '');
        $phone      = sanitize_input($_POST['phone'] ?? '');
        $password   = $_POST['password'] ?? '';
        $role       = $_POST['role'] ?? 'custom';
        $status     = in_array($_POST['status'] ?? '', ['active', 'inactive']) ? $_POST['status'] : 'active';
        $send_email = !empty($_POST['send_welcome_email']);

        // Basic validation
        if (empty($username) || empty($password)) {
            set_flash_message('error', 'Username and password are required.');
            header("Location: settings.php?tab=users");
            exit;
        }

        if (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) {
            set_flash_message('error', 'Username must be 3-30 characters and contain only letters, numbers, dots, hyphens, or underscores.');
            header("Location: settings.php?tab=users");
            exit;
        }

        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash_message('error', 'Invalid email address.');
            header("Location: settings.php?tab=users");
            exit;
        }

        // Check uniqueness
        $check = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            set_flash_message('error', "Username '{$username}' is already taken. Please choose another.");
            header("Location: settings.php?tab=users");
            exit;
        }

        // Parse permissions
        $perms = [];
        if ($role === 'super_admin') {
            // Super Admin has all permissions
            foreach ($AVAILABLE_MODULES as $mod_key => $mod_data) {
                $perms[$mod_key] = ['read' => true, 'edit' => true, 'delete' => true];
            }
        } else {
            $raw_perms = $_POST['permissions'] ?? [];
            foreach ($AVAILABLE_MODULES as $mod_key => $mod_data) {
                $perms[$mod_key] = [
                    'read'   => !empty($raw_perms[$mod_key]['read']),
                    'edit'   => !empty($raw_perms[$mod_key]['edit']),
                    'delete' => !empty($raw_perms[$mod_key]['delete']),
                ];
            }
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $perms_json      = json_encode($perms);

        $ins = $pdo->prepare("INSERT INTO admins (username, full_name, email, phone, password, role, permissions, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $ins->execute([$username, $full_name, $email, $phone, $hashed_password, $role, $perms_json, $status]);

        // Send welcome email if requested and email provided
        $email_sent_note = '';
        if ($send_email && $email) {
            $role_name = $ROLE_PRESETS[$role]['name'] ?? ucfirst($role);
            $subject = "Welcome to Saksham Bharti Administrative Portal";
            $body = '
                <p>An administrative account has been created for you on the <strong>Saksham Bharti Admin Portal</strong>.</p>
                <div style="background:#f8fafc;border-left:4px solid #1F327F;padding:15px;margin:20px 0;border-radius:4px;">
                    <p style="margin:0 0 8px 0;"><strong>Login URL:</strong> <a href="https://www.sakshambharti.org/backend/login.php" style="color:#1F327F;">https://www.sakshambharti.org/backend/login.php</a></p>
                    <p style="margin:0 0 8px 0;"><strong>Username:</strong> <code style="background:#edf2f7;padding:2px 6px;border-radius:3px;">' . htmlspecialchars($username) . '</code></p>
                    <p style="margin:0 0 8px 0;"><strong>Temporary Password:</strong> <code style="background:#edf2f7;padding:2px 6px;border-radius:3px;">' . htmlspecialchars($password) . '</code></p>
                    <p style="margin:0;"><strong>Assigned Role:</strong> ' . htmlspecialchars($role_name) . '</p>
                </div>
                <p style="color:#e53e3e;font-size:13px;"><strong>Security Notice:</strong> Please log in and immediately change your temporary password under "Account Settings".</p>';

            if (send_admin_portal_email($email, $full_name ?: $username, $subject, $body)) {
                $email_sent_note = " An email with login credentials was sent to {$email}.";
            } else {
                $email_sent_note = " Note: Failed to send welcome email.";
            }
        }

        set_flash_message('success', "User '{$username}' created successfully.{$email_sent_note}");
        header("Location: settings.php?tab=users");
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // ACTION: Edit User & Permissions
    // ─────────────────────────────────────────────────────────────
    elseif ($action === 'edit_user') {
        if (!$can_edit_users) {
            set_flash_message('error', 'You do not have permission to edit users.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $user_id   = (int)($_POST['user_id'] ?? 0);
        $full_name = sanitize_input($_POST['full_name'] ?? '');
        $email     = sanitize_input($_POST['email'] ?? '');
        $phone     = sanitize_input($_POST['phone'] ?? '');
        $role      = $_POST['role'] ?? 'custom';
        $status    = in_array($_POST['status'] ?? '', ['active', 'inactive']) ? $_POST['status'] : 'active';

        // Protection: Primary admin (id=1) cannot be demoted or deactivated
        if ($user_id === 1) {
            $role   = 'super_admin';
            $status = 'active';
        }

        // Protection: Cannot deactivate yourself
        if ($user_id === $current_admin_id) {
            $status = 'active';
        }

        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash_message('error', 'Invalid email address.');
            header("Location: settings.php?tab=users");
            exit;
        }

        // Parse permissions
        $perms = [];
        if ($role === 'super_admin') {
            foreach ($AVAILABLE_MODULES as $mod_key => $mod_data) {
                $perms[$mod_key] = ['read' => true, 'edit' => true, 'delete' => true];
            }
        } else {
            $raw_perms = $_POST['permissions'] ?? [];
            foreach ($AVAILABLE_MODULES as $mod_key => $mod_data) {
                $perms[$mod_key] = [
                    'read'   => !empty($raw_perms[$mod_key]['read']),
                    'edit'   => !empty($raw_perms[$mod_key]['edit']),
                    'delete' => !empty($raw_perms[$mod_key]['delete']),
                ];
            }
        }

        $perms_json = json_encode($perms);

        $upd = $pdo->prepare("UPDATE admins SET full_name = ?, email = ?, phone = ?, role = ?, permissions = ?, status = ? WHERE id = ?");
        $upd->execute([$full_name, $email, $phone, $role, $perms_json, $status, $user_id]);

        // If editing self, sync session immediately
        if ($user_id === $current_admin_id) {
            $_SESSION['admin_fullname']    = $full_name ?: $_SESSION['admin_username'];
            $_SESSION['admin_email']       = $email;
            $_SESSION['admin_role']        = $role;
            $_SESSION['admin_permissions'] = $perms;
        }

        set_flash_message('success', "User details and permissions updated successfully.");
        header("Location: settings.php?tab=users");
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // ACTION: Reset User Password
    // ─────────────────────────────────────────────────────────────
    elseif ($action === 'reset_password') {
        if (!$can_edit_users) {
            set_flash_message('error', 'Permission denied.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $user_id      = (int)($_POST['user_id'] ?? 0);
        $new_password = $_POST['new_password'] ?? '';
        $notify_user  = !empty($_POST['notify_user']);

        if (strlen($new_password) < 6) {
            set_flash_message('error', 'New password must be at least 6 characters long.');
            header("Location: settings.php?tab=users");
            exit;
        }

        // Fetch user
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
        $stmt->execute([$user_id]);
        $target_user = $stmt->fetch();

        if (!$target_user) {
            set_flash_message('error', 'User not found.');
            header("Location: settings.php?tab=users");
            exit;
        }

        // Non-super admin cannot reset Super Admin password
        if ($target_user['role'] === 'super_admin' && !is_super_admin()) {
            set_flash_message('error', 'Only Super Administrators can reset another Super Admin password.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $upd = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
        $upd->execute([$hashed, $user_id]);

        $email_note = '';
        if ($notify_user && !empty($target_user['email'])) {
            $subject = "Your Saksham Bharti Admin Password Has Been Reset";
            $body = '
                <p>Your password for the <strong>Saksham Bharti Admin Portal</strong> has been reset by an administrator.</p>
                <div style="background:#f8fafc;border-left:4px solid #f4a020;padding:15px;margin:20px 0;border-radius:4px;">
                    <p style="margin:0 0 8px 0;"><strong>Username:</strong> <code style="background:#edf2f7;padding:2px 6px;border-radius:3px;">' . htmlspecialchars($target_user['username']) . '</code></p>
                    <p style="margin:0 0 8px 0;"><strong>New Password:</strong> <code style="background:#edf2f7;padding:2px 6px;border-radius:3px;">' . htmlspecialchars($new_password) . '</code></p>
                    <p style="margin:0;"><strong>Login URL:</strong> <a href="https://www.sakshambharti.org/backend/login.php">https://www.sakshambharti.org/backend/login.php</a></p>
                </div>
                <p style="color:#718096;font-size:13px;">For security, please log in and change your password immediately.</p>';

            if (send_admin_portal_email($target_user['email'], $target_user['full_name'] ?: $target_user['username'], $subject, $body)) {
                $email_note = " An email notification with the new password was sent to {$target_user['email']}.";
            }
        }

        set_flash_message('success', "Password for @{$target_user['username']} has been reset successfully.{$email_note}");
        header("Location: settings.php?tab=users");
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // ACTION: Send Notification Email to User
    // ─────────────────────────────────────────────────────────────
    elseif ($action === 'send_notification') {
        if (!$can_edit_users) {
            set_flash_message('error', 'Permission denied.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $user_id = (int)($_POST['user_id'] ?? 0);
        $subject = sanitize_input($_POST['subject'] ?? 'Notice from Saksham Bharti Administration');
        $message = trim($_POST['message'] ?? '');

        if (empty($message)) {
            set_flash_message('error', 'Message body cannot be empty.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
        $stmt->execute([$user_id]);
        $target_user = $stmt->fetch();

        if (!$target_user || empty($target_user['email'])) {
            set_flash_message('error', 'Target user does not have an active email address.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $html_body = '<div style="background:#f8fafc;padding:18px;border-radius:6px;border-left:4px solid #2f3e7a;margin:15px 0;">' 
                   . nl2br(htmlspecialchars($message)) 
                   . '</div>';

        if (send_admin_portal_email($target_user['email'], $target_user['full_name'] ?: $target_user['username'], $subject, $html_body)) {
            set_flash_message('success', "Notification sent successfully to {$target_user['email']}.");
        } else {
            set_flash_message('error', "Failed to send email. Please verify SMTP mail configuration.");
        }
        header("Location: settings.php?tab=users");
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // ACTION: Toggle User Status (Activate / Deactivate)
    // ─────────────────────────────────────────────────────────────
    elseif ($action === 'toggle_status') {
        if (!$can_edit_users) {
            set_flash_message('error', 'Permission denied.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $user_id = (int)($_POST['user_id'] ?? 0);

        if ($user_id === 1) {
            set_flash_message('error', 'The primary Super Administrator cannot be deactivated.');
            header("Location: settings.php?tab=users");
            exit;
        }

        if ($user_id === $current_admin_id) {
            set_flash_message('error', 'You cannot deactivate your own account.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $stmt = $pdo->prepare("SELECT status, username FROM admins WHERE id = ?");
        $stmt->execute([$user_id]);
        $target = $stmt->fetch();

        if ($target) {
            $new_status = ($target['status'] === 'active') ? 'inactive' : 'active';
            $upd = $pdo->prepare("UPDATE admins SET status = ? WHERE id = ?");
            $upd->execute([$new_status, $user_id]);
            set_flash_message('success', "User @{$target['username']} status set to {$new_status}.");
        }
        header("Location: settings.php?tab=users");
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // ACTION: Delete User
    // ─────────────────────────────────────────────────────────────
    elseif ($action === 'delete_user') {
        if (!$can_edit_users) {
            set_flash_message('error', 'Permission denied.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $user_id = (int)($_POST['user_id'] ?? 0);

        if ($user_id === 1) {
            set_flash_message('error', 'The primary Super Administrator cannot be deleted.');
            header("Location: settings.php?tab=users");
            exit;
        }

        if ($user_id === $current_admin_id) {
            set_flash_message('error', 'You cannot delete your own account.');
            header("Location: settings.php?tab=users");
            exit;
        }

        $stmt = $pdo->prepare("SELECT username FROM admins WHERE id = ?");
        $stmt->execute([$user_id]);
        $target = $stmt->fetch();

        if ($target) {
            $del = $pdo->prepare("DELETE FROM admins WHERE id = ?");
            $del->execute([$user_id]);
            set_flash_message('success', "User @{$target['username']} has been permanently deleted.");
        }
        header("Location: settings.php?tab=users");
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // ACTION: Reset Volunteer (Registration Desk) Portal Password
    // ─────────────────────────────────────────────────────────────
    elseif ($action === 'reset_volunteer_password') {
        if (!$can_reset_volunteer) {
            set_flash_message('error', 'Permission denied. You cannot reset the Volunteer portal password.');
            header("Location: settings.php?tab=portals");
            exit;
        }

        $new_password  = trim($_POST['new_password'] ?? '');
        $notify_emails = trim($_POST['notify_emails'] ?? '');
        $updated_by    = $_SESSION['admin_fullname'] ?? $_SESSION['admin_username'] ?? 'Admin';

        $res = reset_volunteer_portal_password($pdo, $new_password, $notify_emails, $updated_by);
        set_flash_message(!empty($res['success']) ? 'success' : 'error', $res['success'] ? $res['message'] : $res['error']);
        header("Location: settings.php?tab=portals");
        exit;
    }

    // ─────────────────────────────────────────────────────────────
    // ACTION: Reset Company Portal Account Password
    // ─────────────────────────────────────────────────────────────
    elseif ($action === 'reset_company_password') {
        if (!$can_reset_company) {
            set_flash_message('error', 'Permission denied. You cannot reset Company passwords.');
            header("Location: settings.php?tab=portals");
            exit;
        }

        $company_id     = (int)($_POST['company_id'] ?? 0);
        $new_password   = trim($_POST['new_password'] ?? '');
        $notify_company = !empty($_POST['notify_company']);

        $res = reset_company_portal_password($pdo, $company_id, $new_password, $notify_company);
        set_flash_message(!empty($res['success']) ? 'success' : 'error', $res['success'] ? $res['message'] : $res['error']);
        header("Location: settings.php?tab=portals");
        exit;
    }
}

// Fetch current admin profile info
$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$current_admin_id]);
$current_admin = $stmt->fetch();

// Fetch Volunteer & Company password reset context
$volunteer_pass_status = $can_reset_volunteer ? get_volunteer_portal_password_status($pdo) : ['is_custom' => false, 'updated_at' => null, 'updated_by' => null];
$portal_companies = [];
if ($can_reset_company) {
    try {
        $portal_companies = $pdo->query("SELECT id, company_name, contact_person, email, status FROM company_registrations ORDER BY company_name ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $portal_companies = [];
    }
}

// Fetch all users for user management tab
$all_users = [];
$stats = [
    'total'       => 0,
    'active'      => 0,
    'super_admin' => 0,
    'staff'       => 0
];

if ($can_manage_users) {
    $stmt = $pdo->query("SELECT * FROM admins ORDER BY id ASC");
    $all_users = $stmt->fetchAll();

    foreach ($all_users as $u) {
        $stats['total']++;
        if ($u['status'] === 'active') $stats['active']++;
        if ($u['role'] === 'super_admin') $stats['super_admin']++;
        else $stats['staff']++;
    }
}
?>

<div class="container-fluid px-0">
    <!-- Header Title Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold text-primary mb-1">
                <i class="fas fa-user-shield me-2"></i> Account &amp; User Settings
            </h2>
            <p class="text-muted mb-0">Manage your administrative credentials, team accounts, and role-based module permissions.</p>
        </div>
        <?php if ($can_manage_users && $can_edit_users): ?>
            <div>
                <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="fas fa-user-plus me-2"></i> Add New User
                </button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Flash Notifications -->
    <?php if ($success_msg): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-check-circle fs-4 me-3 text-success"></i>
            <div><?= htmlspecialchars($success_msg) ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($error_msg): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
            <i class="fas fa-exclamation-triangle fs-4 me-3 text-danger"></i>
            <div><?= htmlspecialchars($error_msg) ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Navigation Tabs -->
    <ul class="nav nav-pills mb-4 gap-2 bg-white p-2 rounded-4 shadow-sm border" id="settingsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-semibold px-4 <?= $active_tab === 'account' ? 'active' : '' ?>" 
                    id="account-tab" data-bs-toggle="pill" data-bs-target="#tab-account" type="button" role="tab">
                <i class="fas fa-user-circle me-2"></i> My Account &amp; Security
            </button>
        </li>
        <?php if ($can_manage_users): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-semibold px-4 <?= $active_tab === 'users' ? 'active' : '' ?>" 
                        id="users-tab" data-bs-toggle="pill" data-bs-target="#tab-users" type="button" role="tab">
                    <i class="fas fa-users-cog me-2"></i> User Management &amp; Permissions
                    <span class="badge bg-primary ms-2 rounded-pill"><?= count($all_users) ?></span>
                </button>
            </li>
        <?php endif; ?>
        <?php if ($can_portal_passwords): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-semibold px-4 <?= $active_tab === 'portals' ? 'active' : '' ?>" 
                        id="portals-tab" data-bs-toggle="pill" data-bs-target="#tab-portals" type="button" role="tab">
                    <i class="fas fa-key me-2"></i> Volunteer &amp; Company Passwords
                </button>
            </li>
        <?php endif; ?>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="settingsTabsContent">
        
        <!-- ══════════════════════════════════════════════════════════
             TAB 1: MY ACCOUNT & SECURITY
        ══════════════════════════════════════════════════════════ -->
        <div class="tab-pane fade <?= $active_tab === 'account' ? 'show active' : '' ?>" id="tab-account" role="tabpanel">
            <div class="row g-4">
                
                <!-- Left: Profile Details & Password Update -->
                <div class="col-lg-7">
                    <!-- Profile Information Card -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                                    <i class="fas fa-id-card fa-lg"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0">Profile Information</h5>
                                    <small class="text-muted">Update your contact details and administrative identity</small>
                                </div>
                            </div>

                            <form method="POST">
                                <input type="hidden" name="action" value="update_profile">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-muted">Username</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0"><i class="fas fa-at text-muted"></i></span>
                                            <input type="text" class="form-control bg-light border-0 rounded-end-3" value="<?= htmlspecialchars($current_admin['username'] ?? '') ?>" disabled>
                                        </div>
                                        <small class="text-muted fst-italic" style="font-size:0.75rem;">Username cannot be changed</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-muted">Full Name</label>
                                        <input type="text" name="full_name" class="form-control rounded-3" value="<?= htmlspecialchars($current_admin['full_name'] ?? '') ?>" placeholder="e.g. Administrator">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-muted">Email Address</label>
                                        <input type="email" name="email" class="form-control rounded-3" value="<?= htmlspecialchars($current_admin['email'] ?? '') ?>" placeholder="admin@sakshambharti.org">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-muted">Phone Number</label>
                                        <input type="text" name="phone" class="form-control rounded-3" value="<?= htmlspecialchars($current_admin['phone'] ?? '') ?>" placeholder="+91 98765 43210">
                                    </div>
                                </div>
                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                                        <i class="fas fa-save me-1"></i> Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Change Password Card -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                                    <i class="fas fa-key fa-lg"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0">Change Password</h5>
                                    <small class="text-muted">Ensure your account uses a strong, secure passphrase</small>
                                </div>
                            </div>

                            <form method="POST">
                                <input type="hidden" name="action" value="change_password">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-muted">Current Password</label>
                                    <input type="password" name="current_password" class="form-control rounded-3" placeholder="Enter existing password" required>
                                </div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-muted">New Password</label>
                                        <input type="password" name="new_password" class="form-control rounded-3" minlength="6" placeholder="At least 6 characters" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-muted">Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="form-control rounded-3" minlength="6" placeholder="Re-type new password" required>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                                        <i class="fas fa-shield-alt me-1"></i> Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right: Active Role & Security Summary -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(135deg, #1a2242 0%, #2f3e7a 100%); color:#fff;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle bg-white bg-opacity-20 p-3 me-3 text-warning">
                                    <i class="fas fa-shield-alt fa-2x"></i>
                                </div>
                                <div>
                                    <div class="text-uppercase small text-warning fw-bold tracking-wider" style="letter-spacing:1px;">Active Role</div>
                                    <h4 class="fw-bold mb-0 text-white">
                                        <?= htmlspecialchars($ROLE_PRESETS[$current_admin['role']]['name'] ?? ucfirst($current_admin['role'])) ?>
                                    </h4>
                                </div>
                            </div>
                            <p class="text-white-50 small mb-3">
                                <?= htmlspecialchars($ROLE_PRESETS[$current_admin['role']]['desc'] ?? 'Custom permissions configured.') ?>
                            </p>
                            <div class="border-top border-white border-opacity-10 pt-3">
                                <div class="d-flex justify-content-between small text-white-50 mb-1">
                                    <span>Account Status:</span>
                                    <span class="badge bg-success">Active</span>
                                </div>
                                <div class="d-flex justify-content-between small text-white-50 mb-1">
                                    <span>User ID:</span>
                                    <span class="text-white">#<?= $current_admin['id'] ?></span>
                                </div>
                                <div class="d-flex justify-content-between small text-white-50 mb-1">
                                    <span>Member Since:</span>
                                    <span class="text-white"><?= !empty($current_admin['created_at']) ? date('M d, Y', strtotime($current_admin['created_at'])) : 'N/A' ?></span>
                                </div>
                                <div class="d-flex justify-content-between small text-white-50">
                                    <span>Last Login:</span>
                                    <span class="text-white"><?= !empty($current_admin['last_login']) ? date('M d, Y H:i', strtotime($current_admin['last_login'])) : 'Current session' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Tips Card -->
                    <div class="card border-0 shadow-sm rounded-4 bg-light">
                        <div class="card-body p-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-lock text-primary me-2"></i> Best Security Practices</h6>
                            <ul class="text-muted small ps-3 mb-0" style="line-height: 1.8;">
                                <li>Never share your credentials with colleagues or outside staff.</li>
                                <li>Assign only the minimum required module permissions (least privilege principle).</li>
                                <li>Deactivate inactive team members immediately upon project completion.</li>
                                <li>Use the built-in password reset and email dispatch tools for secure credential handoffs.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <?php if ($can_manage_users): ?>
        <!-- ══════════════════════════════════════════════════════════
             TAB 2: USER MANAGEMENT & ROLE-BASED ACCESS CONTROL
        ══════════════════════════════════════════════════════════ -->
        <div class="tab-pane fade <?= $active_tab === 'users' ? 'show active' : '' ?>" id="tab-users" role="tabpanel">
            
            <!-- Quick Stats Row -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3 me-3">
                                <i class="fas fa-users fa-lg"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 text-dark"><?= $stats['total'] ?></h3>
                                <small class="text-muted fw-semibold">Total Accounts</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 bg-success bg-opacity-10 text-success p-3 me-3">
                                <i class="fas fa-user-check fa-lg"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 text-success"><?= $stats['active'] ?></h3>
                                <small class="text-muted fw-semibold">Active Accounts</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3 me-3">
                                <i class="fas fa-crown fa-lg"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 text-dark"><?= $stats['super_admin'] ?></h3>
                                <small class="text-muted fw-semibold">Super Admins</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex align-items-center">
                            <div class="rounded-3 bg-info bg-opacity-10 text-info p-3 me-3">
                                <i class="fas fa-user-tag fa-lg"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0 text-dark"><?= $stats['staff'] ?></h3>
                                <small class="text-muted fw-semibold">Role-Restricted Staff</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Management Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom p-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" id="userSearchInput" class="form-control bg-light border-0" placeholder="Search name, username, email...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select id="roleFilterSelect" class="form-select bg-light border-0">
                                <option value="">All Roles</option>
                                <?php foreach ($ROLE_PRESETS as $r_key => $r_val): ?>
                                    <option value="<?= $r_key ?>"><?= htmlspecialchars($r_val['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select id="statusFilterSelect" class="form-select bg-light border-0">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3 text-md-end text-muted small">
                            Showing <span id="visibleUserCount" class="fw-bold text-dark"><?= count($all_users) ?></span> staff accounts
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="usersTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 250px;">User</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th>Allowed Modules</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th class="text-end" style="width: 170px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_users as $user): ?>
                                <?php 
                                    $user_perms = !empty($user['permissions']) ? json_decode($user['permissions'], true) : [];
                                    $role_info = $ROLE_PRESETS[$user['role']] ?? [
                                        'name' => ucfirst($user['role']),
                                        'badge' => 'bg-secondary',
                                        'desc' => ''
                                    ];

                                    // Count allowed modules
                                    $allowed_modules_count = 0;
                                    $allowed_modules_labels = [];
                                    if ($user['role'] === 'super_admin') {
                                        $allowed_modules_count = count($AVAILABLE_MODULES);
                                    } elseif (is_array($user_perms)) {
                                        foreach ($user_perms as $m_key => $m_p) {
                                            if (!empty($m_p['read'])) {
                                                $allowed_modules_count++;
                                                $action_tags = [];
                                                if (!empty($m_p['read'])) $action_tags[] = 'R';
                                                if (!empty($m_p['edit'])) $action_tags[] = 'E';
                                                if (!empty($m_p['delete'])) $action_tags[] = 'D';
                                                $mod_name = $AVAILABLE_MODULES[$m_key]['label'] ?? ucfirst($m_key);
                                                $allowed_modules_labels[] = $mod_name . ' (' . implode('/', $action_tags) . ')';
                                            }
                                        }
                                    }
                                    $perms_tooltip = htmlspecialchars(implode(', ', $allowed_modules_labels));
                                ?>
                                <tr class="user-row" 
                                    data-username="<?= strtolower(htmlspecialchars($user['username'])) ?>" 
                                    data-fullname="<?= strtolower(htmlspecialchars($user['full_name'] ?? '')) ?>" 
                                    data-email="<?= strtolower(htmlspecialchars($user['email'] ?? '')) ?>"
                                    data-role="<?= htmlspecialchars($user['role']) ?>"
                                    data-status="<?= htmlspecialchars($user['status']) ?>">
                                    
                                    <!-- User Name / Username -->
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center me-3 shadow-sm" 
                                                 style="width: 42px; height: 42px; background: <?= $user['role'] === 'super_admin' ? '#1a2242' : '#2f3e7a' ?>; font-size: 1rem;">
                                                <?= strtoupper(substr($user['full_name'] ?: $user['username'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">
                                                    <?= htmlspecialchars($user['full_name'] ?: $user['username']) ?>
                                                    <?php if ($user['id'] === $current_admin_id): ?>
                                                        <span class="badge bg-secondary-subtle text-secondary small ms-1" style="font-size:0.65rem;">You</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-muted small">@<?= htmlspecialchars($user['username']) ?></div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Contact Info -->
                                    <td>
                                        <div class="small">
                                            <?php if ($user['email']): ?>
                                                <a href="mailto:<?= htmlspecialchars($user['email']) ?>" class="text-decoration-none text-dark d-block">
                                                    <i class="fas fa-envelope text-muted me-1"></i> <?= htmlspecialchars($user['email']) ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted fst-italic">No email</span>
                                            <?php endif; ?>
                                            <?php if (!empty($user['phone'])): ?>
                                                <span class="text-muted d-block mt-1">
                                                    <i class="fas fa-phone text-muted me-1"></i> <?= htmlspecialchars($user['phone']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <!-- Role -->
                                    <td>
                                        <span class="badge <?= $role_info['badge'] ?> rounded-pill px-3 py-1 fw-semibold" style="font-size:0.75rem;">
                                            <?= htmlspecialchars($role_info['name']) ?>
                                        </span>
                                    </td>

                                    <!-- Allowed Modules -->
                                    <td>
                                        <?php if ($user['role'] === 'super_admin'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3 py-1">
                                                <i class="fas fa-check-double me-1"></i> Full Access (All Modules)
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-dark border rounded-pill px-3 py-1" 
                                                  data-bs-toggle="tooltip" data-bs-placement="top" title="<?= $perms_tooltip ?: 'No modules allowed' ?>">
                                                <i class="fas fa-layer-group text-primary me-1"></i> <?= $allowed_modules_count ?> of <?= count($AVAILABLE_MODULES) ?> Modules
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Status -->
                                    <td>
                                        <?php if ($user['status'] === 'active'): ?>
                                            <span class="badge bg-success rounded-pill px-2 py-1"><i class="fas fa-check me-1"></i> Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger rounded-pill px-2 py-1"><i class="fas fa-ban me-1"></i> Inactive</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Last Login -->
                                    <td>
                                        <div class="small text-muted">
                                            <?= !empty($user['last_login']) ? date('M d, Y H:i', strtotime($user['last_login'])) : '<span class="fst-italic text-secondary">Never</span>' ?>
                                        </div>
                                    </td>

                                    <!-- Action Buttons -->
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <!-- Edit User & Permissions Button -->
                                            <button type="button" class="btn btn-outline-secondary" title="Edit User & Permissions" 
                                                    onclick='openEditUserModal(<?= json_encode($user) ?>)'>
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <!-- Reset Password Button -->
                                            <button type="button" class="btn btn-outline-secondary" title="Reset Password"
                                                    onclick='openResetPasswordModal(<?= $user["id"] ?>, <?= json_encode($user["username"]) ?>, <?= json_encode($user["email"] ?? "") ?>)'>
                                                <i class="fas fa-key"></i>
                                            </button>

                                            <!-- Send Notification Email Button -->
                                            <button type="button" class="btn btn-outline-secondary" title="Send Notification Email"
                                                    onclick='openNotifyModal(<?= $user["id"] ?>, <?= json_encode($user["full_name"] ?: $user["username"]) ?>, <?= json_encode($user["email"] ?? "") ?>)'>
                                                <i class="fas fa-paper-plane"></i>
                                            </button>

                                            <!-- Toggle Status Button -->
                                            <?php if ($user['id'] !== 1 && $user['id'] !== $current_admin_id): ?>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Change status for @<?= htmlspecialchars($user['username']) ?>?');">
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                    <button type="submit" class="btn btn-outline-secondary" title="<?= $user['status'] === 'active' ? 'Deactivate Account' : 'Activate Account' ?>">
                                                        <i class="fas <?= $user['status'] === 'active' ? 'fa-user-slash text-warning' : 'fa-user-check text-success' ?>"></i>
                                                    </button>
                                                </form>

                                                <!-- Delete Button -->
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete user @<?= htmlspecialchars($user['username']) ?>? This cannot be undone.');">
                                                    <input type="hidden" name="action" value="delete_user">
                                                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                    <button type="submit" class="btn btn-outline-danger" title="Delete User">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <?php endif; ?>

        <?php if ($can_portal_passwords): ?>
        <!-- ══════════════════════════════════════════════════════════
             TAB 3: VOLUNTEER & COMPANY PORTAL PASSWORDS
        ══════════════════════════════════════════════════════════ -->
        <div class="tab-pane fade <?= $active_tab === 'portals' ? 'show active' : '' ?>" id="tab-portals" role="tabpanel">
            <div class="row g-4">

                <?php if ($can_reset_volunteer): ?>
                <!-- Left: Volunteer (Registration Desk) Password -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 me-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                    <i class="fas fa-user-check fa-lg"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0">Volunteer (Registration Desk) Password</h5>
                                    <small class="text-muted">Shared volunteer access for <code>frontdesk_login.php</code></small>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 bg-light border mb-3 small">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                                    <span class="fw-semibold text-dark">Current Password Status:</span>
                                    <span class="badge <?= $volunteer_pass_status['is_custom'] ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= $volunteer_pass_status['is_custom'] ? 'Custom Password Active' : 'Default Legacy Password' ?>
                                    </span>
                                </div>
                                <?php if (!empty($volunteer_pass_status['updated_at'])): ?>
                                    <div class="text-muted mt-1">
                                        Last reset on <strong><?= htmlspecialchars($volunteer_pass_status['updated_at']) ?></strong>
                                        <?php if (!empty($volunteer_pass_status['updated_by'])): ?>
                                            by <strong><?= htmlspecialchars($volunteer_pass_status['updated_by']) ?></strong>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="mt-2">
                                    <a href="../frontdesk_login.php" target="_blank" class="text-decoration-none fw-semibold">
                                        <i class="fas fa-external-link-alt me-1"></i> Open Volunteer Registration Desk Login
                                    </a>
                                </div>
                            </div>

                            <form method="POST" class="mt-auto">
                                <input type="hidden" name="action" value="reset_volunteer_password">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-muted">New Volunteer Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" name="new_password" id="portal_vol_password" class="form-control font-monospace" minlength="6" placeholder="Enter or generate password (min 6 chars)" required>
                                        <button type="button" class="btn btn-outline-secondary" onclick="generateRandomPass('portal_vol_password')" title="Generate Strong Password">
                                            <i class="fas fa-random me-1"></i> Generate
                                        </button>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-semibold small text-muted">Send Updated Password to Emails (Optional)</label>
                                    <input type="text" name="notify_emails" class="form-control rounded-3" placeholder="volunteer@example.com, desklead@example.com">
                                    <small class="text-muted">Comma-separated addresses to notify of the new shared Volunteer password.</small>
                                </div>
                                <button type="submit" class="btn btn-warning rounded-pill px-4 fw-semibold shadow-sm w-100">
                                    <i class="fas fa-key me-2"></i> Reset Volunteer Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($can_reset_company): ?>
                <!-- Right: Company Portal Password -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 me-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                        <i class="fas fa-building fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-0">Company Portal Password Reset</h5>
                                        <small class="text-muted">Reset credentials for any registered company</small>
                                    </div>
                                </div>
                                <a href="company_list.php" class="btn btn-sm btn-outline-primary rounded-pill px-3 text-nowrap">
                                    <i class="fas fa-list me-1"></i> All Companies
                                </a>
                            </div>

                            <form method="POST" class="mt-auto">
                                <input type="hidden" name="action" value="reset_company_password">
                                <div class="mb-2">
                                    <label class="form-label fw-semibold small text-muted">Filter Companies</label>
                                    <input type="text" id="portalCompanyFilter" class="form-control form-control-sm rounded-3" placeholder="Type company name or email to filter..." oninput="filterPortalCompanies()">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-muted">Select Company Account <span class="text-danger">*</span></label>
                                    <select name="company_id" id="portal_company_id" class="form-select rounded-3" required>
                                        <option value="">-- Choose Registered Company (<?= count($portal_companies) ?>) --</option>
                                        <?php foreach ($portal_companies as $pc): ?>
                                            <option value="<?= (int)$pc['id'] ?>" data-search="<?= htmlspecialchars(strtolower($pc['company_name'] . ' ' . $pc['email'] . ' ' . $pc['contact_person'])) ?>">
                                                <?= htmlspecialchars($pc['company_name']) ?> — <?= htmlspecialchars($pc['email']) ?> (<?= htmlspecialchars($pc['status']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-muted">New Company Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="text" name="new_password" id="portal_company_password" class="form-control font-monospace" minlength="6" placeholder="Enter or generate password (min 6 chars)" required>
                                        <button type="button" class="btn btn-outline-secondary" onclick="generateRandomPass('portal_company_password')" title="Generate Strong Password">
                                            <i class="fas fa-random me-1"></i> Generate
                                        </button>
                                    </div>
                                </div>
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" name="notify_company" id="portal_notify_company" value="1" checked>
                                    <label class="form-check-label small text-muted" for="portal_notify_company">
                                        <i class="fas fa-envelope text-primary me-1"></i> Email new login credentials to the company's registered email address
                                    </label>
                                </div>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm w-100">
                                    <i class="fas fa-key me-2"></i> Reset Company Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<style>
/* Responsive & Scrollable Modal Styles */
.modal-dialog-scrollable {
    max-height: calc(100vh - 3rem) !important;
}
.modal-dialog-scrollable .modal-content {
    max-height: calc(100vh - 3rem) !important;
    display: flex !important;
    flex-direction: column !important;
    overflow: hidden !important;
}
.modal-dialog-scrollable .modal-header,
.modal-dialog-scrollable .modal-footer {
    flex-shrink: 0 !important;
}
.modal-dialog-scrollable .modal-body {
    overflow-y: auto !important;
    flex: 1 1 auto !important;
    max-height: calc(100vh - 180px) !important;
    overscroll-behavior: contain;
}
.permission-table-wrapper {
    max-height: 240px;
    overflow-y: auto;
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    position: relative;
}
.permission-table-wrapper thead th {
    position: sticky !important;
    top: 0 !important;
    z-index: 10 !important;
    background-color: #f8f9fa !important;
    box-shadow: inset 0 -1px 0 #dee2e6;
}
/* Smooth scrollbars */
.modal-body::-webkit-scrollbar,
.permission-table-wrapper::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
.modal-body::-webkit-scrollbar-track,
.permission-table-wrapper::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}
.modal-body::-webkit-scrollbar-thumb,
.permission-table-wrapper::-webkit-scrollbar-thumb {
    background: #c2c9d1;
    border-radius: 4px;
}
.modal-body::-webkit-scrollbar-thumb:hover,
.permission-table-wrapper::-webkit-scrollbar-thumb:hover {
    background: #9aa5b1;
}
</style>

<!-- ══════════════════════════════════════════════════════════
     MODAL 1: ADD NEW USER
══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content border-0 shadow-lg rounded-4" method="POST" id="addUserForm">
            <input type="hidden" name="action" value="add_user">
            
            <div class="modal-header border-bottom px-4 py-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-user-plus fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="addUserModalLabel">Add New Portal User</h5>
                        <small class="text-muted">Create administrative credentials and assign module access rights</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <!-- Basic User Details -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control rounded-3" placeholder="e.g. Ramesh Sharma" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-at text-muted"></i></span>
                            <input type="text" name="username" class="form-control rounded-end-3" placeholder="e.g. ramesh_sharma" required pattern="[a-zA-Z0-9_.-]{3,30}" title="Letters, numbers, underscores (3-30 chars)">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Email Address <span class="text-muted fst-italic">(for notifications)</span></label>
                        <input type="email" name="email" class="form-control rounded-3" placeholder="ramesh@example.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Phone Number</label>
                        <input type="text" name="phone" class="form-control rounded-3" placeholder="+91 98765 43210">
                    </div>
                </div>

                <!-- Password Setting -->
                <div class="p-3 bg-light rounded-3 mb-4 border">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold small text-muted mb-1">Initial Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" name="password" id="add_user_password" class="form-control font-monospace" minlength="6" placeholder="Enter or generate password" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="generateRandomPass('add_user_password')" title="Generate Strong Password">
                                    <i class="fas fa-random me-1"></i> Generate
                                </button>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small text-muted mb-1">Status</label>
                            <select name="status" class="form-select rounded-3">
                                <option value="active" selected>Active (Can login)</option>
                                <option value="inactive">Inactive (Disabled)</option>
                            </select>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="send_welcome_email" id="send_welcome_email" value="1" checked>
                                <label class="form-check-label small text-muted" for="send_welcome_email">
                                    <i class="fas fa-envelope text-primary me-1"></i> Send welcome email with login credentials to user's registered email address
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Role Preset Dropdown -->
                <div class="mb-3">
                    <label class="form-label fw-semibold small text-muted">Role Preset</label>
                    <select name="role" id="add_user_role" class="form-select rounded-3 fw-bold" onchange="handleRolePresetChange('add')">
                        <?php foreach ($ROLE_PRESETS as $r_key => $r_val): ?>
                            <option value="<?= $r_key ?>" <?= $r_key === 'jobfair_manager' ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r_val['name']) ?> — <?= htmlspecialchars($r_val['desc']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Granular Permission Matrix -->
                <div class="border rounded-3 p-3 bg-light bg-opacity-25">
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-lock me-1 text-primary"></i> Module Permissions Matrix</h6>
                            <small class="text-muted">Define granular read, edit, and delete permissions per module</small>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" onclick="setAllPerms('add', true, true, true)">Select All</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setAllPerms('add', true, false, false)">Read Only</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setAllPerms('add', false, false, false)">Clear All</button>
                        </div>
                    </div>

                    <div class="permission-table-wrapper table-responsive bg-white">
                        <table class="table table-sm table-hover table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Module</th>
                                    <th class="text-center" style="width: 85px;">Read</th>
                                    <th class="text-center" style="width: 85px;">Edit</th>
                                    <th class="text-center" style="width: 85px;">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($AVAILABLE_MODULES as $mod_key => $mod_data): ?>
                                    <tr>
                                        <td class="ps-3">
                                            <i class="<?= $mod_data['icon'] ?> text-primary me-2"></i>
                                            <strong><?= htmlspecialchars($mod_data['label']) ?></strong>
                                            <div class="text-muted" style="font-size:0.72rem;"><?= htmlspecialchars($mod_data['desc']) ?></div>
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" name="permissions[<?= $mod_key ?>][read]" class="form-check-input perm-add-read perm-add-<?= $mod_key ?>" value="1">
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" name="permissions[<?= $mod_key ?>][edit]" class="form-check-input perm-add-edit perm-add-<?= $mod_key ?>" value="1">
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" name="permissions[<?= $mod_key ?>][delete]" class="form-check-input perm-add-delete perm-add-<?= $mod_key ?>" value="1">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            
            <div class="modal-footer border-top px-4 py-3 bg-light">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-check me-1"></i> Create User
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     MODAL 2: EDIT USER & PERMISSIONS
══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content border-0 shadow-lg rounded-4" method="POST" id="editUserForm">
            <input type="hidden" name="action" value="edit_user">
            <input type="hidden" name="user_id" id="edit_user_id">
            
            <div class="modal-header border-bottom px-4 py-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-user-edit fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="editUserModalLabel">Edit User &amp; Permissions</h5>
                        <small class="text-muted">Modify account details and module-level access</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <!-- Basic User Details -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Username</label>
                        <input type="text" id="edit_user_username" class="form-control bg-light border-0 rounded-3 font-monospace" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Full Name</label>
                        <input type="text" name="full_name" id="edit_user_fullname" class="form-control rounded-3" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Email Address</label>
                        <input type="email" name="email" id="edit_user_email" class="form-control rounded-3">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Phone Number</label>
                        <input type="text" name="phone" id="edit_user_phone" class="form-control rounded-3">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Role Preset</label>
                        <select name="role" id="edit_user_role" class="form-select rounded-3 fw-bold" onchange="handleRolePresetChange('edit')">
                            <?php foreach ($ROLE_PRESETS as $r_key => $r_val): ?>
                                <option value="<?= $r_key ?>">
                                    <?= htmlspecialchars($r_val['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">Status</label>
                        <select name="status" id="edit_user_status" class="form-select rounded-3">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Granular Permission Matrix -->
                <div class="border rounded-3 p-3 bg-light bg-opacity-25">
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-lock me-1 text-primary"></i> Module Permissions Matrix</h6>
                            <small class="text-muted">Configure granular permissions for this account</small>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" onclick="setAllPerms('edit', true, true, true)">Select All</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setAllPerms('edit', true, false, false)">Read Only</button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setAllPerms('edit', false, false, false)">Clear All</button>
                        </div>
                    </div>

                    <div class="permission-table-wrapper table-responsive bg-white">
                        <table class="table table-sm table-hover table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Module</th>
                                    <th class="text-center" style="width: 85px;">Read</th>
                                    <th class="text-center" style="width: 85px;">Edit</th>
                                    <th class="text-center" style="width: 85px;">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($AVAILABLE_MODULES as $mod_key => $mod_data): ?>
                                    <tr>
                                        <td class="ps-3">
                                            <i class="<?= $mod_data['icon'] ?> text-primary me-2"></i>
                                            <strong><?= htmlspecialchars($mod_data['label']) ?></strong>
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" name="permissions[<?= $mod_key ?>][read]" id="edit_perm_<?= $mod_key ?>_read" class="form-check-input perm-edit-read perm-edit-<?= $mod_key ?>" value="1">
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" name="permissions[<?= $mod_key ?>][edit]" id="edit_perm_<?= $mod_key ?>_edit" class="form-check-input perm-edit-edit perm-edit-<?= $mod_key ?>" value="1">
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" name="permissions[<?= $mod_key ?>][delete]" id="edit_perm_<?= $mod_key ?>_delete" class="form-check-input perm-edit-delete perm-edit-<?= $mod_key ?>" value="1">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            
            <div class="modal-footer border-top px-4 py-3 bg-light">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-save me-1"></i> Update User
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     MODAL 3: RESET PASSWORD
══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow-lg rounded-4" method="POST">
            <input type="hidden" name="action" value="reset_password">
            <input type="hidden" name="user_id" id="reset_user_id">
            
            <div class="modal-header border-bottom px-4 py-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-key fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="resetPasswordModalLabel">Reset User Password</h5>
                        <small class="text-muted">Set a new temporary password for this user</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Target User</label>
                    <div class="p-2 bg-light rounded-3 d-flex align-items-center">
                        <i class="fas fa-user-circle text-primary me-2 fs-5"></i>
                        <strong id="reset_user_display" class="text-dark"></strong>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">New Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" name="new_password" id="reset_user_password" class="form-control font-monospace" minlength="6" placeholder="Enter or generate password" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="generateRandomPass('reset_user_password')">
                            <i class="fas fa-random me-1"></i> Generate
                        </button>
                    </div>
                </div>
                <div class="form-check mt-3" id="reset_email_box">
                    <input class="form-check-input" type="checkbox" name="notify_user" id="reset_notify_user" value="1" checked>
                    <label class="form-check-label small text-muted" for="reset_notify_user">
                        <i class="fas fa-envelope text-primary me-1"></i> Send new password to user via email (<span id="reset_user_email_display"></span>)
                    </label>
                </div>
            </div>
            
            <div class="modal-footer border-top px-4 py-3 bg-light">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-key me-1"></i> Reset Password
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     MODAL 4: SEND NOTIFICATION EMAIL
══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="notifyUserModal" tabindex="-1" aria-labelledby="notifyUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow-lg rounded-4" method="POST">
            <input type="hidden" name="action" value="send_notification">
            <input type="hidden" name="user_id" id="notify_user_id">
            
            <div class="modal-header border-bottom px-4 py-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-info bg-opacity-10 text-info p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="fas fa-paper-plane fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="notifyUserModalLabel">Send Email Notification</h5>
                        <small class="text-muted">Dispatch a direct administrative email to this staff member</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Recipient</label>
                    <div class="p-2 bg-light rounded-3 d-flex align-items-center">
                        <i class="fas fa-envelope text-primary me-2"></i>
                        <span id="notify_user_display" class="fw-bold text-dark"></span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Quick Subject Template</label>
                    <select class="form-select form-select-sm" onchange="document.getElementById('notify_subject').value = this.value">
                        <option value="Important Notice: Saksham Bharti Admin Portal">System Notification</option>
                        <option value="Job Fair Assignment &amp; Briefing">Job Fair Assignment &amp; Briefing</option>
                        <option value="Action Required: Portal Task Update">Action Required: Portal Task Update</option>
                        <option value="Security Reminder: Admin Account Credentials">Security Reminder</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Subject Line <span class="text-danger">*</span></label>
                    <input type="text" name="subject" id="notify_subject" class="form-control rounded-3" value="Important Notice: Saksham Bharti Admin Portal" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Message Body <span class="text-danger">*</span></label>
                    <textarea name="message" class="form-control rounded-3" rows="5" placeholder="Type your message here..." required></textarea>
                </div>
            </div>
            
            <div class="modal-footer border-top px-4 py-3 bg-light">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-paper-plane me-1"></i> Send Email
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// ── Role Presets Definition for Dynamic Checkbox Management ────────────────
const ROLE_DEFINITIONS = {
    super_admin: {
        all: true
    },
    jobfair_manager: {
        jobfair: { read: true, edit: true, delete: true },
        companies: { read: true, edit: true, delete: true },
        dashboard: { read: true, edit: false, delete: false },
        volunteers: { read: true, edit: true, delete: false },
        contacts: { read: true, edit: false, delete: false },
        user_management: { read: false, edit: false, delete: false },
    },
    content_editor: {
        dashboard: { read: true, edit: false, delete: false },
        programs: { read: true, edit: true, delete: true },
        gallery: { read: true, edit: true, delete: true },
        blogs: { read: true, edit: true, delete: true },
        activities: { read: true, edit: true, delete: true },
        user_management: { read: false, edit: false, delete: false },
    },
    operations_staff: {
        dashboard: { read: true, edit: false, delete: false },
        volunteers: { read: true, edit: true, delete: false },
        donations: { read: true, edit: true, delete: false },
        contacts: { read: true, edit: true, delete: false },
        user_management: { read: false, edit: false, delete: false },
    },
    auditor: {
        all_read: true
    },
    custom: null
};

// Generate random strong password
function generateRandomPass(targetInputId) {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#$%&*';
    let pass = '';
    for (let i = 0; i < 10; i++) {
        pass += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    const input = document.getElementById(targetInputId);
    if (input) {
        input.value = pass;
    }
}

// Set all checkboxes in form (read, edit, delete)
function setAllPerms(formPrefix, read, edit, del) {
    document.querySelectorAll(`.perm-${formPrefix}-read`).forEach(cb => cb.checked = read);
    document.querySelectorAll(`.perm-${formPrefix}-edit`).forEach(cb => cb.checked = edit);
    document.querySelectorAll(`.perm-${formPrefix}-delete`).forEach(cb => cb.checked = del);
}

// Handle role dropdown change
function handleRolePresetChange(formPrefix) {
    const role = document.getElementById(`${formPrefix}_user_role`).value;
    const def = ROLE_DEFINITIONS[role];
    if (!def) return; // custom, keep current selection

    if (def.all) {
        setAllPerms(formPrefix, true, true, true);
    } else if (def.all_read) {
        setAllPerms(formPrefix, true, false, false);
    } else {
        // Clear all first
        setAllPerms(formPrefix, false, false, false);
        // Set specific permissions
        for (const [mod, p] of Object.entries(def)) {
            const rCb = document.querySelector(`input[name="permissions[${mod}][read]"].perm-${formPrefix}-read`);
            const eCb = document.querySelector(`input[name="permissions[${mod}][edit]"].perm-${formPrefix}-edit`);
            const dCb = document.querySelector(`input[name="permissions[${mod}][delete]"].perm-${formPrefix}-delete`);
            if (rCb && p.read) rCb.checked = true;
            if (eCb && p.edit) eCb.checked = true;
            if (dCb && p.delete) dCb.checked = true;
        }
    }
}

// Open Edit User Modal and prefill data
function openEditUserModal(user) {
    document.getElementById('edit_user_id').value = user.id;
    document.getElementById('edit_user_username').value = user.username;
    document.getElementById('edit_user_fullname').value = user.full_name || '';
    document.getElementById('edit_user_email').value = user.email || '';
    document.getElementById('edit_user_phone').value = user.phone || '';
    document.getElementById('edit_user_role').value = user.role || 'custom';
    document.getElementById('edit_user_status').value = user.status || 'active';

    // Clear all edit checkboxes first
    setAllPerms('edit', false, false, false);

    // Parse user permissions
    let perms = {};
    if (user.permissions) {
        try {
            perms = typeof user.permissions === 'string' ? JSON.parse(user.permissions) : user.permissions;
        } catch(e) {}
    }

    if (user.role === 'super_admin') {
        setAllPerms('edit', true, true, true);
    } else if (perms && typeof perms === 'object') {
        for (const [mod, p] of Object.entries(perms)) {
            const rCb = document.getElementById(`edit_perm_${mod}_read`);
            const eCb = document.getElementById(`edit_perm_${mod}_edit`);
            const dCb = document.getElementById(`edit_perm_${mod}_delete`);
            if (rCb && p.read) rCb.checked = true;
            if (eCb && p.edit) eCb.checked = true;
            if (dCb && p.delete) dCb.checked = true;
        }
    }

    const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
    modal.show();
}

// Open Reset Password Modal
function openResetPasswordModal(userId, username, email) {
    document.getElementById('reset_user_id').value = userId;
    document.getElementById('reset_user_display').textContent = `@${username} (${email || 'No email'})`;
    document.getElementById('reset_user_password').value = '';
    generateRandomPass('reset_user_password');

    const emailBox = document.getElementById('reset_email_box');
    const emailDisplay = document.getElementById('reset_user_email_display');
    if (email) {
        emailBox.style.display = 'block';
        emailDisplay.textContent = email;
    } else {
        emailBox.style.display = 'none';
    }

    const modal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
    modal.show();
}

// Open Send Notification Modal
function openNotifyModal(userId, displayName, email) {
    document.getElementById('notify_user_id').value = userId;
    document.getElementById('notify_user_display').textContent = `${displayName} <${email || 'No email registered'}>`;

    if (!email) {
        alert('This user does not have a registered email address. Please add an email address in the user settings first.');
        return;
    }

    const modal = new bootstrap.Modal(document.getElementById('notifyUserModal'));
    modal.show();
}

// Table live search & filtering
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize Add User form with Job Fair Manager preset
    handleRolePresetChange('add');

    const searchInput = document.getElementById('userSearchInput');
    const roleSelect = document.getElementById('roleFilterSelect');
    const statusSelect = document.getElementById('statusFilterSelect');
    const countDisplay = document.getElementById('visibleUserCount');

    function filterUsers() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const role = roleSelect ? roleSelect.value : '';
        const status = statusSelect ? statusSelect.value : '';

        let visible = 0;
        document.querySelectorAll('.user-row').forEach(row => {
            const rowUsername = row.dataset.username || '';
            const rowFullname = row.dataset.fullname || '';
            const rowEmail = row.dataset.email || '';
            const rowRole = row.dataset.role || '';
            const rowStatus = row.dataset.status || '';

            const matchesQuery = !query || rowUsername.includes(query) || rowFullname.includes(query) || rowEmail.includes(query);
            const matchesRole = !role || rowRole === role;
            const matchesStatus = !status || rowStatus === status;

            if (matchesQuery && matchesRole && matchesStatus) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        if (countDisplay) {
            countDisplay.textContent = visible;
        }
    }

    if (searchInput) searchInput.addEventListener('input', filterUsers);
    if (roleSelect) roleSelect.addEventListener('change', filterUsers);
    if (statusSelect) statusSelect.addEventListener('change', filterUsers);
});

function filterPortalCompanies() {
    const q = (document.getElementById('portalCompanyFilter')?.value || '').toLowerCase().trim();
    const sel = document.getElementById('portal_company_id');
    if (!sel) return;
    Array.from(sel.options).forEach((opt, idx) => {
        if (idx === 0) return;
        const hay = opt.dataset.search || opt.textContent.toLowerCase();
        opt.hidden = q !== '' && !hay.includes(q);
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>
