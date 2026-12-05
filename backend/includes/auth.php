<?php
// admin/includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Ensure session contains role, name, and permissions
if (!isset($_SESSION['admin_role']) || !isset($_SESSION['admin_permissions'])) {
    require_once __DIR__ . '/../config/db.php';
    if (isset($pdo)) {
        try {
            $stmt = $pdo->prepare("SELECT role, permissions, status, full_name, email FROM admins WHERE id = ?");
            $stmt->execute([$_SESSION['admin_id']]);
            $u = $stmt->fetch();
            if ($u) {
                if (isset($u['status']) && $u['status'] !== 'active') {
                    session_unset();
                    session_destroy();
                    header("Location: login.php?error=deactivated");
                    exit;
                }
                $_SESSION['admin_role'] = $u['role'] ?? 'super_admin';
                $_SESSION['admin_permissions'] = !empty($u['permissions']) ? json_decode($u['permissions'], true) : [];
                $_SESSION['admin_fullname'] = !empty($u['full_name']) ? $u['full_name'] : $_SESSION['admin_username'];
                $_SESSION['admin_email'] = $u['email'] ?? '';
            } else {
                $_SESSION['admin_role'] = 'super_admin';
                $_SESSION['admin_permissions'] = [];
            }
        } catch (Exception $e) {
            $_SESSION['admin_role'] = 'super_admin';
            $_SESSION['admin_permissions'] = [];
        }
    }
}
?>
