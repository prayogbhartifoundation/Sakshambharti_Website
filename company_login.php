<?php
// company_login.php
require_once __DIR__ . '/includes/security.php';
if (isset($_SESSION['company_id'])) {
    header("Location: company_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Portal Login - Saksham Bharti</title>
    <link rel="icon" type="image/png" href="assets/images/image.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .login-card { border-radius: 12px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .login-header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; border-radius: 12px 12px 0 0; padding: 30px; text-align: center; }
        .btn-primary { background-color: #f36b21; border: none; }
        .btn-primary:hover { background-color: #e55a10; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card login-card">
                <div class="login-header">
                    <img src="images/logo.png" alt="Saksham Bharti" style="max-height:60px; filter: brightness(0) invert(1);" class="mb-3">
                    <h3 class="mb-0">Company Portal</h3>
                    <p class="mb-0 text-white-50 fw-semibold" style="white-space:nowrap; font-size:clamp(0.85rem, 2.5vw, 1rem);">Swami Vivekanand Ajeevika Mahotsav</p>
                    <p class="mb-0 text-warning small fw-bold">Job Fair 2027 &bull; 21 January 2027 (Thursday)</p>
                </div>
                <div class="card-body p-4">
                    <div id="loginAlert" class="alert alert-danger d-none"></div>
                    
                    <form id="loginForm">
                        <div class="mb-3">
                            <label class="form-label text-muted">Registered Email Address</label>
                            <input type="email" class="form-control form-control-lg" id="email" required placeholder="name@company.com">
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted">Password</label>
                            <input type="password" class="form-control form-control-lg" id="password" required placeholder="Enter Password">
                        </div>

                        <!-- CAPTCHA Verification -->
                        <?php echo sb_render_captcha_widget('company_login', 'Security Verification'); ?>

                        <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill shadow-sm" id="btnLogin">Log In</button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="index.php" class="text-decoration-none text-muted">&larr; Back to Home</a>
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

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('btnLogin');
    const alertBox = document.getElementById('loginAlert');
    const emailVal = document.getElementById('email').value.trim();
    if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(emailVal)) {
        alertBox.textContent = 'Please enter a valid registered email address (e.g. name@company.com).';
        alertBox.classList.remove('d-none');
        document.getElementById('email').focus();
        return;
    }
    
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Logging in...';
    btn.disabled = true;
    alertBox.classList.add('d-none');
    
    const formData = new FormData(this);
    formData.append('email', document.getElementById('email').value.trim());
    formData.append('password', document.getElementById('password').value);
    
    fetch('api_company_login.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            window.location.href = 'company_dashboard.php';
        } else {
            alertBox.textContent = data.error || 'Login failed';
            alertBox.classList.remove('d-none');
            if (typeof sb_refresh_captcha === 'function') sb_refresh_captcha('company_login');
            document.getElementById('password').value = '';
            btn.innerHTML = 'Log In';
            btn.disabled = false;
        }
    })
    .catch(err => {
        console.error(err);
        alertBox.textContent = 'A network error occurred. Please try again.';
        alertBox.classList.remove('d-none');
        if (typeof sb_refresh_captcha === 'function') sb_refresh_captcha('company_login');
        btn.innerHTML = 'Log In';
        btn.disabled = false;
    });
});
</script>
</body>
</html>
