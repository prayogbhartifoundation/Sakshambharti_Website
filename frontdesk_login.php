<?php
// frontdesk_login.php
session_start();
if (isset($_SESSION['frontdesk_logged_in'])) {
    header("Location: frontdesk.php");
    exit;
}

require_once __DIR__ . '/backend/config/db.php';
require_once __DIR__ . '/backend/includes/functions.php';

$error = '';
$entered_email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered_email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $is_valid = false;
    $matched_volunteer = null;

    // 1. Check per-volunteer personal password first if an email was entered
    try {
        if (isset($pdo) && $pdo instanceof PDO) {
            ensure_volunteer_password_columns($pdo);

            if ($entered_email !== '') {
                $v_stmt = $pdo->prepare("SELECT id, name, email, password FROM volunteers WHERE LOWER(email) = LOWER(?) ORDER BY id DESC LIMIT 1");
                $v_stmt->execute([$entered_email]);
                $vol_row = $v_stmt->fetch(PDO::FETCH_ASSOC);
                if ($vol_row && !empty($vol_row['password']) && password_verify($password, $vol_row['password'])) {
                    $is_valid = true;
                    $matched_volunteer = $vol_row;
                }
            }

            // 2. Check dynamic hashed shared portal password in jobfair_settings (or legacy fallback)
            if (!$is_valid) {
                $stmt = $pdo->prepare("SELECT setting_value FROM jobfair_settings WHERE setting_key = 'frontdesk_password_hash' LIMIT 1");
                $stmt->execute();
                $stored_hash = $stmt->fetchColumn();
                if ($stored_hash !== false && $stored_hash !== '') {
                    $is_valid = password_verify($password, $stored_hash);
                } else {
                    $is_valid = ($password === 'FrontDesk2026');
                }
            }

            // 3. Fallback: if email was left blank, allow login with any individual volunteer reset password
            if (!$is_valid && $entered_email === '') {
                $v_all = $pdo->query("SELECT id, name, email, password FROM volunteers WHERE password IS NOT NULL ORDER BY password_updated_at DESC, id DESC LIMIT 50");
                while ($vol_row = $v_all->fetch(PDO::FETCH_ASSOC)) {
                    if (!empty($vol_row['password']) && password_verify($password, $vol_row['password'])) {
                        $is_valid = true;
                        $matched_volunteer = $vol_row;
                        break;
                    }
                }
            }
        } else {
            $is_valid = ($password === 'FrontDesk2026');
        }
    } catch (Exception $e) {
        $is_valid = ($password === 'FrontDesk2026');
    }

    if ($is_valid) {
        session_regenerate_id(true);
        $_SESSION['frontdesk_logged_in'] = true;
        if ($matched_volunteer) {
            $_SESSION['frontdesk_volunteer_name']  = $matched_volunteer['name'];
            $_SESSION['frontdesk_volunteer_email'] = $matched_volunteer['email'];
        }
        header("Location: frontdesk.php");
        exit;
    } else {
        $error = 'Invalid credentials. Please check your password or use Forgot Password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Desk - Saksham Bharti</title>
    <link rel="icon" type="image/png" href="assets/images/image.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-bg: #1a2242;
            --primary-dark: #121933;
            --accent-color: #f4a020;
            --accent-hover: #e59410;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px 0;
        }
        .login-card {
            border-radius: 16px;
            border: none;
            box-shadow: 0 12px 35px rgba(26, 34, 66, 0.12);
            overflow: hidden;
            background: #ffffff;
        }
        .login-header {
            background: linear-gradient(135deg, var(--primary-bg) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 35px 25px;
            text-align: center;
            border-bottom: 3px solid var(--accent-color);
        }
        .brand-logo {
            height: 60px;
            object-fit: contain;
            margin-bottom: 12px;
        }
        .brand-subtitle {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.7);
        }
        .btn-login {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: #ffffff;
            font-weight: 700;
            transition: all 0.25s ease;
        }
        .btn-login:hover {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(244, 160, 32, 0.35);
        }
        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(244, 160, 32, 0.25);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card login-card">
                <div class="login-header">
                    <img src="assets/images/image.png" alt="Saksham Bharti Logo" class="brand-logo">
                    <div class="fw-bold fs-5 text-white mb-1">Saksham Bharti</div>
                    <div class="brand-subtitle mb-3">AKSHAM SE SAKSHAM</div>
                    <h3 class="mb-1 text-white fw-bold">Registration Desk</h3>
                    <p class="mb-0 text-white-50 small fw-semibold" style="white-space:nowrap;">Swami Vivekanand Ajeevika Mahotsav</p>
                    <p class="mb-0 text-warning small fw-bold">Job Fair 2027 &bull; 21 January 2027 (Thursday)</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <?php if($error): ?>
                        <div class="alert alert-danger py-2 text-center text-sm"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">Registered Email <span class="fw-normal small">(Optional)</span></label>
                            <input type="email" name="email" class="form-control form-control-lg rounded-3" value="<?= htmlspecialchars($entered_email) ?>" placeholder="Enter email if using personal reset password">
                            <div class="form-text text-muted" style="font-size: 0.76rem;">Leave blank if signing in with the shared Registration Desk password.</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold">Volunteer Password</label>
                            <input type="password" name="password" class="form-control form-control-lg rounded-3" required placeholder="Enter Volunteer Password">
                        </div>
                        <button type="submit" class="btn btn-login w-100 btn-lg rounded-pill shadow-sm">Log In</button>
                    </form>
                    
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
                        <a href="index.php" class="text-decoration-none text-muted small">&larr; Back to Home</a>
                        <a href="volunteer.php?forgot=1#volunteerForgotPane" class="text-decoration-none fw-semibold small" style="color: var(--primary-bg);">
                            <i class="fas fa-key me-1"></i> Forgot Password?
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-4 text-center">
                <?php
                if (file_exists(__DIR__ . '/includes/organization_config.php')) {
                    require_once __DIR__ . '/includes/organization_config.php';
                    echo render_prayogbharti_attribution('compact', 'light');
                }
                ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
