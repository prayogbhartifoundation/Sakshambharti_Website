<?php
// frontdesk.php
session_start();
// Allow access if logged into frontdesk OR if logged in as admin
$isAdmin = isset($_SESSION['admin_id']);
$isFrontDesk = isset($_SESSION['frontdesk_logged_in']);

if (!$isAdmin && !$isFrontDesk) {
    header("Location: frontdesk_login.php");
    exit;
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
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        :root {
            --primary-bg: #1a2242;
            --primary-dark: #121933;
            --accent-color: #f4a020;
            --accent-hover: #e59410;
        }
        body { font-family: 'Inter', sans-serif; background-color: #f4f6fa; }
        .navbar { background-color: var(--primary-bg); border-bottom: 2px solid var(--accent-color); }
        .dashboard-card { border-radius: 14px; border: none; box-shadow: 0 4px 20px rgba(26, 34, 66, 0.06); }
        .reader-container { width: 100%; max-width: 500px; margin: 0 auto; overflow: hidden; border-radius: 12px; }
        .btn-primary { background-color: var(--primary-bg); border-color: var(--primary-bg); }
        .btn-primary:hover { background-color: var(--primary-dark); border-color: var(--primary-dark); }
        .stat-card { border-radius: 14px; color: white; padding: 22px; }
        .brand-text { font-size: 1.1rem; letter-spacing: -0.3px; line-height: 1.1; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-expand-lg py-2 shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets/images/image.png" alt="Saksham Bharti Logo" style="height: 44px;" class="me-3">
            <div class="brand-text text-white">
                <span class="fw-bold">Registration Desk</span><br>
                <span class="fw-normal d-block" style="font-size: 0.58rem; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,0.75); white-space:nowrap;">Swami Vivekanand Ajeevika Mahotsav</span>
                <span class="fw-semibold d-block" style="font-size: 0.56rem; letter-spacing: 0.8px; color: #f4a020;">Job Fair 2027 &bull; 21 January 2027 (Thursday)</span>
            </div>
        </a>
        <div class="d-flex text-white align-items-center gap-2">
            <?php if($isAdmin): ?>
                <a href="backend/index.php" class="btn btn-sm btn-outline-light rounded-pill px-3"><i class="fas fa-cog me-1"></i> Admin Panel</a>
            <?php endif; ?>
            <a href="frontdesk_logout.php" class="btn btn-sm btn-outline-warning rounded-pill px-3"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="stat-card shadow-sm" style="background: linear-gradient(135deg, #1a2242 0%, #2f3e7a 100%); border-left: 4px solid var(--accent-color);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-semibold mb-1">Total Registered</h6>
                        <h2 id="statRegistered" class="mb-0 fw-bold">...</h2>
                    </div>
                    <i class="fas fa-users fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="stat-card shadow-sm" style="background: linear-gradient(135deg, #0d7042 0%, #159c5b 100%); border-left: 4px solid #6ee7b7;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-semibold mb-1">Total Attended</h6>
                        <h2 id="statAttended" class="mb-0 fw-bold">...</h2>
                    </div>
                    <i class="fas fa-user-check fa-2x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Scanning / Searching Section -->
        <div class="col-lg-6 mb-4">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="fas fa-qrcode text-warning me-2"></i>Mark Candidate Attendance</h5>
                </div>
                <div class="card-body p-4">
                    
                    <ul class="nav nav-tabs mb-3" id="searchTabs" role="tablist">
                      <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold" id="scan-tab-btn" data-bs-toggle="tab" data-bs-target="#scan" type="button" role="tab"><i class="fas fa-camera me-1"></i> Scan QR Code</button>
                      </li>
                      <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="manual-tab-btn" data-bs-toggle="tab" data-bs-target="#manual" type="button" role="tab"><i class="fas fa-search me-1"></i> Search Candidate / Manual</button>
                      </li>
                    </ul>
                    
                    <div class="tab-content">
                      <div class="tab-pane fade show active text-center" id="scan" role="tabpanel">
                          <p class="text-muted small">Point your camera at the candidate's QR code on their badge or registration pass.</p>
                          <div class="reader-container shadow-sm border" id="reader"></div>
                          <button class="btn btn-outline-secondary rounded-pill px-4 mt-3" id="btnStartScan"><i class="fas fa-play me-1"></i> Start Scanner</button>
                          <button class="btn btn-outline-danger rounded-pill px-4 mt-3 d-none" id="btnStopScan"><i class="fas fa-stop me-1"></i> Stop Scanner</button>
                      </div>
                      
                      <div class="tab-pane fade" id="manual" role="tabpanel">
                          <p class="text-muted small mb-2">Search by Candidate <strong>Name</strong>, <strong>Phone</strong> (10-digit or +91), <strong>Aadhaar</strong>, <strong>Email</strong>, or <strong>Registration ID</strong>.</p>
                          <form id="manualSearchForm">
                              <div class="input-group mb-3">
                                  <input type="text" class="form-control form-control-lg rounded-start" id="searchQuery" placeholder="e.g. Rahul, 9876543210, 2685, or Aadhaar" autocomplete="off" required>
                                  <button class="btn btn-primary px-4 fw-bold" type="submit"><i class="fas fa-search me-1"></i> Search</button>
                              </div>
                          </form>
                          <div id="searchResultsBox" class="mt-2" style="max-height: 360px; overflow-y: auto;"></div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Results Section -->
        <div class="col-lg-6 mb-4">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="fas fa-history text-primary me-2"></i>Recent Action</h5>
                </div>
                <div class="card-body p-4">
                    <div id="resultAlert" class="alert d-none"></div>
                    
                    <div id="candidateDetails" class="d-none mt-3">
                        <h4 id="cName" class="text-primary mb-1 fw-bold"></h4>
                        <p id="cRegId" class="text-muted mb-3"></p>
                        <table class="table table-bordered align-middle">
                            <tr><th style="width:130px;" class="table-light">Phone</th><td id="cPhone"></td></tr>
                            <tr><th class="table-light">Education</th><td id="cEducation"></td></tr>
                            <tr><th class="table-light">Center</th><td id="cCenter"></td></tr>
                            <tr><th class="table-light">Status</th><td id="cAttBadge"><span class="badge bg-success px-3 py-2"><i class="fas fa-check-circle me-1"></i> Marked Present</span></td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let html5QrcodeScanner = null;

function loadStats() {
    fetch('api_frontdesk.php?action=stats')
    .then(r => r.json())
    .then(data => {
        if(data.success) {
            document.getElementById('statRegistered').textContent = data.total;
            document.getElementById('statAttended').textContent = data.attended;
        }
    });
}

function startScanner() {
    document.getElementById('btnStartScan').classList.add('d-none');
    document.getElementById('btnStopScan').classList.remove('d-none');
    
    html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: {width: 250, height: 250} }, false);
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
}

function stopScanner() {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear().then(() => {
            document.getElementById('btnStartScan').classList.remove('d-none');
            document.getElementById('btnStopScan').classList.add('d-none');
        });
    }
}

document.getElementById('btnStartScan').addEventListener('click', startScanner);
document.getElementById('btnStopScan').addEventListener('click', stopScanner);

function onScanSuccess(decodedText, decodedResult) {
    stopScanner(); // Stop immediately
    markAttendance(decodedText);
}

function onScanFailure(error) { }

let searchDebounceTimer = null;
const searchInputEl = document.getElementById('searchQuery');

searchInputEl.addEventListener('input', function() {
    clearTimeout(searchDebounceTimer);
    const val = this.value.trim();
    if (val.length < 2) {
        document.getElementById('searchResultsBox').innerHTML = '';
        return;
    }
    searchDebounceTimer = setTimeout(() => searchCandidates(val), 280);
});

document.getElementById('manualSearchForm').addEventListener('submit', function(e){
    e.preventDefault();
    const val = searchInputEl.value.trim();
    if (val) searchCandidates(val);
});

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function searchCandidates(query) {
    const box = document.getElementById('searchResultsBox');
    box.innerHTML = '<div class="text-center text-muted py-3 small"><span class="spinner-border spinner-border-sm me-2"></span>Searching candidates...</div>';

    fetch('api_frontdesk.php?action=search&query=' + encodeURIComponent(query))
    .then(r => r.json())
    .then(res => {
        if (!res.success) {
            box.innerHTML = `<div class="alert alert-danger py-2 small mb-0">${escapeHtml(res.error || 'Search failed.')}</div>`;
            return;
        }
        renderCandidateResults(res.candidates || []);
    })
    .catch(() => {
        box.innerHTML = '<div class="alert alert-danger py-2 small mb-0">Network error while searching.</div>';
    });
}

function renderCandidateResults(candidates) {
    const box = document.getElementById('searchResultsBox');
    if (!candidates.length) {
        box.innerHTML = '<div class="alert alert-light border text-muted text-center py-3 small mb-0">No matching candidates found.</div>';
        return;
    }

    let html = '<div class="list-group shadow-sm">';
    candidates.forEach(c => {
        const badgeHtml = c.is_attended
            ? '<span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check-circle me-1"></i> Present</span>'
            : `<button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" onclick="markAttendanceById(${c.id}, this)"><i class="fas fa-check me-1"></i> Mark Present</button>`;

        html += `
        <div class="list-group-item d-flex justify-content-between align-items-center gap-2 py-2 px-3">
            <div class="text-start">
                <div class="fw-bold text-dark">${escapeHtml(c.name)} <span class="badge bg-light text-primary border ms-1">#${escapeHtml(c.registration_id)}</span></div>
                <div class="small text-muted">
                    <i class="fas fa-phone me-1"></i>${escapeHtml(c.phone || 'N/A')}
                    ${c.father_name ? ` &bull; S/D/W of ${escapeHtml(c.father_name)}` : ''}
                    ${c.center ? ` &bull; ${escapeHtml(c.center)}` : ''}
                </div>
            </div>
            <div class="flex-shrink-0">${badgeHtml}</div>
        </div>`;
    });
    html += '</div>';
    box.innerHTML = html;
}

function showCandidateActionResult(c, type, messageHtml) {
    const alertBox = document.getElementById('resultAlert');
    const details = document.getElementById('candidateDetails');

    alertBox.className = 'alert ' + (type === 'success' ? 'alert-success' : (type === 'warning' ? 'alert-warning' : 'alert-danger'));
    alertBox.innerHTML = messageHtml;
    alertBox.classList.remove('d-none');

    if (c) {
        document.getElementById('cName').textContent = c.name || '';
        document.getElementById('cRegId').textContent = 'Registration ID: ' + (c.registration_id || c.id);
        document.getElementById('cPhone').textContent = c.phone || 'N/A';
        document.getElementById('cEducation').textContent = c.education || 'N/A';
        document.getElementById('cCenter').textContent = c.center || 'N/A';
        document.getElementById('cAttBadge').innerHTML = c.is_attended
            ? '<span class="badge bg-success px-3 py-2"><i class="fas fa-check-circle me-1"></i> Marked Present</span>'
            : '<span class="badge bg-secondary px-3 py-2">Not Marked Yet</span>';
        details.classList.remove('d-none');
    } else {
        details.classList.add('d-none');
    }
}

function markAttendanceById(id, btnEl) {
    if (btnEl) {
        btnEl.disabled = true;
        btnEl.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    }
    const formData = new FormData();
    formData.append('action', 'mark');
    formData.append('id', id);

    fetch('api_frontdesk.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(res => handleMarkResponse(res, btnEl))
    .catch(() => {
        if (btnEl) {
            btnEl.disabled = false;
            btnEl.innerHTML = '<i class="fas fa-check me-1"></i> Mark Present';
        }
        showCandidateActionResult(null, 'danger', '<i class="fas fa-wifi me-1"></i> Network error occurred.');
    });
}

function markAttendance(query) {
    const formData = new FormData();
    formData.append('action', 'mark');
    formData.append('query', query);

    fetch('api_frontdesk.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(res => handleMarkResponse(res, null))
    .catch(() => {
        showCandidateActionResult(null, 'danger', '<i class="fas fa-wifi me-1"></i> Network error occurred.');
    });
}

function handleMarkResponse(res, btnEl) {
    if (res.success) {
        showCandidateActionResult(res.candidate, 'success', '<i class="fas fa-check-circle me-1"></i> <strong>Success!</strong> Attendance marked successfully.');
        if (btnEl) {
            btnEl.outerHTML = '<span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check-circle me-1"></i> Present</span>';
        } else if (searchInputEl.value.trim().length >= 2) {
            searchCandidates(searchInputEl.value.trim());
        }
        loadStats();
    } else if (res.already_attended && res.candidate) {
        showCandidateActionResult(res.candidate, 'warning', '<i class="fas fa-info-circle me-1"></i> <strong>Already Attended:</strong> This candidate is already marked present.');
        if (btnEl) {
            btnEl.outerHTML = '<span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check-circle me-1"></i> Present</span>';
        }
    } else if (res.multiple && Array.isArray(res.candidates)) {
        const manualBtn = document.getElementById('manual-tab-btn');
        if (manualBtn) bootstrap.Tab.getOrCreateInstance(manualBtn).show();
        renderCandidateResults(res.candidates);
        showCandidateActionResult(null, 'warning', '<i class="fas fa-users me-1"></i> Multiple matching candidates found. Select the right candidate from the list.');
    } else {
        if (btnEl) {
            btnEl.disabled = false;
            btnEl.innerHTML = '<i class="fas fa-check me-1"></i> Mark Present';
        }
        showCandidateActionResult(null, 'danger', '<i class="fas fa-exclamation-triangle me-1"></i> <strong>Error:</strong> ' + escapeHtml(res.error || 'Failed to mark attendance.'));
    }
}

// Load stats initially
document.addEventListener('DOMContentLoaded', loadStats);
</script>

<footer class="mt-5 py-3 border-top bg-white">
    <div class="container text-center">
        <?php
        if (file_exists(__DIR__ . '/includes/organization_config.php')) {
            require_once __DIR__ . '/includes/organization_config.php';
            echo render_prayogbharti_attribution('compact', 'light');
        }
        ?>
    </div>
</footer>

</body>
</html>
