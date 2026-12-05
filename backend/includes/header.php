<?php
// admin/includes/header.php
require_once 'auth.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Saksham Bharti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f4f6f9;
            font-size: 0.835rem;
            color: #344054;
            line-height: 1.45;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Standardized Heading Hierarchy ── */
        h1, .h1 { font-size: 1.45rem !important; font-weight: 700; letter-spacing: -0.3px; color: #1a2242; }
        h2, .h2 { font-size: 1.3rem !important; font-weight: 700; letter-spacing: -0.2px; color: #1a2242; }
        h3, .h3 { font-size: 1.12rem !important; font-weight: 600; color: #1a2242; }
        h4, .h4 { font-size: 0.95rem !important; font-weight: 600; color: #1a2242; }
        h5, .h5 { font-size: 0.88rem !important; font-weight: 600; color: #1a2242; }
        h6, .h6 { font-size: 0.82rem !important; font-weight: 600; color: #475467; }
        .page-header-title { font-size: 1.3rem !important; letter-spacing: -0.2px; }

        p, .p {
            font-size: 0.835rem;
            line-height: 1.45;
        }

        /* ── Form Controls & Form Sizing ── */
        .form-label {
            font-size: 0.77rem;
            font-weight: 600;
            color: #344054;
            margin-bottom: 0.25rem;
        }
        .form-control,
        .form-select {
            font-size: 0.81rem;
            padding: 0.36rem 0.65rem;
            border-radius: 6px;
            border: 1px solid #d0d5dd;
            color: #101828;
            line-height: 1.4;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #2f3e7a;
            box-shadow: 0 0 0 3px rgba(47, 62, 122, 0.12);
        }
        .form-control-sm,
        .form-select-sm {
            font-size: 0.76rem;
            padding: 0.24rem 0.55rem;
            border-radius: 5px;
        }
        .form-control-lg,
        .form-select-lg {
            font-size: 0.88rem;
            padding: 0.45rem 0.8rem;
            border-radius: 6px;
        }
        .form-text,
        .text-muted,
        small, .small {
            font-size: 0.73rem;
            line-height: 1.35;
        }

        /* ── Standardized Enterprise Cards ── */
        .card {
            border-radius: 10px;
            border: 1px solid #eaecf0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            margin-bottom: 1.2rem;
            background: #ffffff;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .card:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, .06) !important;
        }
        .card-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #eaecf0;
            padding: 10px 16px;
            font-weight: 600;
            font-size: 0.86rem;
            color: #1a2242;
        }
        .card-body {
            padding: 16px;
            font-size: 0.835rem;
        }
        .card-footer {
            background-color: #f8fafc;
            border-top: 1px solid #eaecf0;
            padding: 10px 16px;
            font-size: 0.81rem;
        }

        /* ── Standardized Tables across All Admin Modules ── */
        .table {
            font-size: 0.80rem;
            margin-bottom: 0;
        }
        .table th,
        .table thead th {
            font-size: 0.73rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #475467;
            background: #f8fafc;
            padding: 8px 10px;
            border-bottom: 1px solid #eaecf0;
            vertical-align: middle;
        }
        .table td {
            font-size: 0.79rem;
            padding: 8px 10px;
            vertical-align: middle;
            border-bottom: 1px solid #f2f4f7;
            color: #344054;
        }
        .table-hover tbody tr:hover {
            background-color: #f9fafb;
        }

        /* ── Badges ── */
        .badge {
            font-size: 0.69rem;
            font-weight: 600;
            padding: 2.5px 7px;
            border-radius: 5px;
            letter-spacing: 0.2px;
        }
        .badge.rounded-pill {
            padding-left: 8px;
            padding-right: 8px;
        }

        /* ── Nav Tabs & Pills ── */
        .nav-tabs .nav-link {
            font-weight: 600;
            font-size: 0.81rem;
            color: #64748b;
            border: none;
            border-bottom: 2.5px solid transparent;
            padding: 8px 15px;
        }
        .nav-tabs .nav-link.active {
            color: #1a2242;
            border-bottom-color: #2f3e7a;
            background: transparent;
        }

        /* ── Modals ── */
        .modal-header {
            padding: 11px 16px;
            background: #f8fafc;
            border-bottom: 1px solid #eaecf0;
        }
        .modal-title {
            font-size: 0.98rem;
            font-weight: 600;
            color: #1a2242;
        }
        .modal-body {
            font-size: 0.81rem;
            padding: 16px;
            color: #344054;
        }
        .modal-footer {
            padding: 10px 16px;
            background: #f8fafc;
            border-top: 1px solid #eaecf0;
        }

        /* ── Alerts ── */
        .alert {
            font-size: 0.81rem;
            padding: 0.65rem 1rem;
            border-radius: 8px;
        }

        /* ── Dropdowns ── */
        .dropdown-menu {
            font-size: 0.81rem;
            border-radius: 8px;
            border: 1px solid #eaecf0;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            padding: 5px 0;
        }
        .dropdown-item {
            padding: 6px 14px;
            font-size: 0.80rem;
            color: #344054;
        }
        .dropdown-item:hover {
            background-color: #f1f5f9;
            color: #1a2242;
        }

        /* ── Sidebar Navigation ── */
        .sidebar {
            min-height: 100vh;
            background-color: #1a2242;
            position: sticky;
            top: 0;
            width: 250px !important;
            font-size: 0.82rem;
        }
        .sidebar h4 {
            font-size: 1.05rem !important;
            letter-spacing: -0.2px;
        }
        .sidebar a {
            color: #aeb4d1;
            text-decoration: none;
            padding: 8.5px 14px;
            display: block;
            border-radius: 6px;
            margin-bottom: 3.5px;
            transition: 0.2s;
            font-weight: 500;
            font-size: 0.81rem;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #2f3e7a;
            color: white;
        }
        .sidebar a i {
            font-size: 0.85rem;
            width: 18px;
            text-align: center;
        }

        .hover-lift {
            transition: transform 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-4px);
        }

        /* ── Modern Compact Button Styling System ── */
        .btn {
            font-weight: 500;
            font-size: 0.79rem;
            border-radius: 6px;
            padding: 0.36rem 0.78rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            transition: all 0.18s ease-in-out;
            text-decoration: none;
            line-height: 1.35;
        }
        .btn:hover {
            transform: translateY(-1px);
        }
        .btn:active {
            transform: translateY(0);
        }

        /* Primary Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #1a2242 0%, #2f3e7a 100%) !important;
            border: 1px solid #1a2242 !important;
            color: #ffffff !important;
            box-shadow: 0 1px 4px rgba(26, 34, 66, 0.12);
        }
        .btn-primary:hover,
        .btn-primary:focus {
            background: linear-gradient(135deg, #121933 0%, #253366 100%) !important;
            border-color: #121933 !important;
            box-shadow: 0 3px 8px rgba(26, 34, 66, 0.2);
            color: #ffffff !important;
        }

        /* Outline Secondary Buttons */
        .btn-outline-secondary {
            background-color: #ffffff !important;
            border: 1px solid #d0d5dd !important;
            color: #344054 !important;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        }
        .btn-outline-secondary:hover,
        .btn-outline-secondary:focus,
        .btn-outline-secondary.active {
            background-color: #f1f3f9 !important;
            border-color: #1a2242 !important;
            color: #1a2242 !important;
            box-shadow: 0 2px 6px rgba(26, 34, 66, 0.1);
        }

        /* Outline Primary Buttons */
        .btn-outline-primary {
            background-color: #ffffff !important;
            border: 1px solid #2f3e7a !important;
            color: #2f3e7a !important;
            box-shadow: 0 1px 2px rgba(47, 62, 122, 0.06);
        }
        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-primary.active {
            background-color: #2f3e7a !important;
            border-color: #2f3e7a !important;
            color: #ffffff !important;
            box-shadow: 0 3px 8px rgba(47, 62, 122, 0.18);
        }

        /* Success Buttons */
        .btn-success {
            background: linear-gradient(135deg, #0d7042 0%, #159c5b 100%) !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 1px 4px rgba(13, 112, 66, 0.12);
        }
        .btn-success:hover,
        .btn-success:focus {
            background: linear-gradient(135deg, #095230 0%, #10854d 100%) !important;
            box-shadow: 0 3px 8px rgba(13, 112, 66, 0.2);
            color: #ffffff !important;
        }

        /* Danger Buttons */
        .btn-danger {
            background: linear-gradient(135deg, #c62828 0%, #e53935 100%) !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 1px 4px rgba(198, 40, 40, 0.12);
        }
        .btn-danger:hover,
        .btn-danger:focus {
            background: linear-gradient(135deg, #b71c1c 0%, #d32f2f 100%) !important;
            box-shadow: 0 3px 8px rgba(198, 40, 40, 0.2);
            color: #ffffff !important;
        }

        /* Small Buttons */
        .btn-sm {
            padding: 0.24rem 0.55rem;
            font-size: 0.73rem;
            border-radius: 5px;
        }

        /* Large Buttons */
        .btn-lg {
            padding: 0.45rem 1rem;
            font-size: 0.85rem;
            border-radius: 7px;
        }

        /* Rounded Pill Modifier */
        .btn.rounded-pill {
            border-radius: 50rem !important;
            padding-left: 1.1rem !important;
            padding-right: 1.1rem !important;
        }

        /* Batch Quick Filter Buttons */
        .batch-btn {
            font-size: 0.75rem;
            padding: 0.28rem 0.7rem;
            border-radius: 50rem !important;
        }

        /* Input Group Button Alignment */
        .input-group .btn {
            border-radius: 0 6px 6px 0 !important;
        }
        .input-group .form-control,
        .input-group .form-select {
            border-radius: 6px 0 0 6px !important;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3 text-white d-flex flex-column" style="width: 250px;">
            <h4 class="fw-bold mb-4 text-center mt-3">Admin Panel</h4>
            <div class="mb-4 text-center px-2">
                <div class="small opacity-50 mb-1">Signed in as</div>
                <div class="fw-bold text-truncate" title="<?= htmlspecialchars($_SESSION['admin_fullname'] ?? $_SESSION['admin_username']) ?>">
                    <?= htmlspecialchars($_SESSION['admin_fullname'] ?? $_SESSION['admin_username']) ?>
                </div>
                <div class="mt-1">
                    <span class="badge rounded-pill" style="font-size:0.68rem; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; background: rgba(244, 160, 32, 0.2); color: #f4a020; border: 1px solid rgba(244, 160, 32, 0.4);">
                        <?= htmlspecialchars(str_replace('_', ' ', $_SESSION['admin_role'] ?? 'Super Admin')) ?>
                    </span>
                </div>
            </div>
            <?php if (has_module_permission('dashboard')): ?>
                <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
            <?php endif; ?>
            <?php if (has_module_permission('jobfair')): ?>
                <a href="jobfair.php" class="<?= basename($_SERVER['PHP_SELF']) == 'jobfair.php' ? 'active' : '' ?>"><i class="fas fa-briefcase me-2"></i> Job Fair</a>
            <?php endif; ?>
            <?php if (has_module_permission('companies')): ?>
                <a href="company_list.php" class="<?= basename($_SERVER['PHP_SELF']) == 'company_list.php' ? 'active' : '' ?>"><i class="fas fa-building me-2"></i> Job Fair Companies</a>
            <?php endif; ?>
            <?php if (has_module_permission('jobfair')): ?>
                <a href="jobfair_settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'jobfair_settings.php' ? 'active' : '' ?>"><i class="fas fa-sliders-h me-2"></i> Job Fair Settings</a>
            <?php endif; ?>
            <?php if (has_module_permission('programs')): ?>
                <a href="programs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'programs.php' ? 'active' : '' ?>"><i class="fas fa-graduation-cap me-2"></i> Programs</a>
            <?php endif; ?>
            <?php if (has_module_permission('gallery')): ?>
                <a href="gallery.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : '' ?>"><i class="fas fa-images me-2"></i> Gallery</a>
            <?php endif; ?>
            <?php if (has_module_permission('blogs')): ?>
                <a href="blogs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'blogs.php' ? 'active' : '' ?>"><i class="fas fa-blog me-2"></i> Blogs</a>
            <?php endif; ?>
            <?php if (has_module_permission('activities')): ?>
                <a href="activities.php" class="<?= basename($_SERVER['PHP_SELF']) == 'activities.php' ? 'active' : '' ?>"><i class="fas fa-newspaper me-2"></i> Activities</a>
            <?php endif; ?>
            <?php if (has_module_permission('donations')): ?>
                <a href="donations.php" class="<?= basename($_SERVER['PHP_SELF']) == 'donations.php' ? 'active' : '' ?>"><i class="fas fa-hand-holding-heart me-2"></i> Donations</a>
            <?php endif; ?>
            <?php if (has_module_permission('volunteers')): ?>
                <a href="volunteers.php" class="<?= basename($_SERVER['PHP_SELF']) == 'volunteers.php' ? 'active' : '' ?>"><i class="fas fa-users me-2"></i> Volunteers</a>
            <?php endif; ?>
            <?php if (has_module_permission('contacts')): ?>
                <a href="contacts.php" class="<?= basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active' : '' ?>"><i class="fas fa-envelope me-2"></i> Messages</a>
            <?php endif; ?>
            <?php if (has_module_permission('site_settings')): ?>
                <a href="site_settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'site_settings.php' ? 'active' : '' ?>"><i class="fas fa-globe me-2"></i> Site Settings</a>
            <?php endif; ?>
            <a href="settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>"><i class="fas fa-user-shield me-2"></i> Account &amp; Users</a>

            <a href="logout.php" class="text-danger mt-auto mb-3 border-top pt-3"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>
        <!-- Main Content -->
        <div class="flex-grow-1 p-3 p-md-4 w-100 overflow-auto" style="height: 100vh;">