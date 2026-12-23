<?php
// company_dashboard.php
session_start();
if (!isset($_SESSION['company_id'])) {
    header("Location: company_login.php");
    exit;
}

$company_name = $_SESSION['company_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard - Saksham Bharti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
        .navbar { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }
        .dashboard-card { border-radius: 12px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .reader-container { width: 100%; max-width: 500px; margin: 0 auto; overflow: hidden; border-radius: 10px; }
        .btn-primary { background-color: #f36b21; border: none; }
        .btn-primary:hover { background-color: #e55a10; }
        .status-badge { font-size: 0.9rem; padding: 5px 10px; border-radius: 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="images/logo.png" alt="Saksham Bharti" style="height:40px; filter: brightness(0) invert(1);" class="me-2">
            <span>Company Portal</span>
        </a>
        <div class="d-flex text-white align-items-center">
            <span class="me-3 d-none d-md-inline">Welcome, <strong><?= htmlspecialchars($company_name) ?></strong></span>
            <a href="company_logout.php" class="btn btn-sm btn-outline-light">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    
    <div class="row">
        <!-- Scanning / Searching Section -->
        <div class="col-lg-6 mb-4">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0">Search Candidate</h5>
                </div>
                <div class="card-body">
                    
                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-3" id="searchTabs" role="tablist">
                      <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="scan-tab" data-bs-toggle="tab" data-bs-target="#scan" type="button" role="tab">Scan QR Code</button>
                      </li>
                      <li class="nav-item" role="presentation">
                        <button class="nav-link" id="manual-tab" data-bs-toggle="tab" data-bs-target="#manual" type="button" role="tab">Manual Entry</button>
                      </li>
                    </ul>
                    
                    <div class="tab-content" id="searchTabsContent">
                      <!-- Scanner Tab -->
                      <div class="tab-pane fade show active text-center" id="scan" role="tabpanel">
                          <p class="text-muted small">Point your camera at the candidate's QR code on their badge.</p>
                          <div class="reader-container shadow-sm border" id="reader"></div>
                          <button class="btn btn-outline-secondary mt-3" id="btnStartScan">Start Scanner</button>
                          <button class="btn btn-outline-danger mt-3 d-none" id="btnStopScan">Stop Scanner</button>
                      </div>
                      
                      <!-- Manual Tab -->
                      <div class="tab-pane fade" id="manual" role="tabpanel">
                          <p class="text-muted small mb-2">Search by Candidate <strong>Name</strong>, <strong>Phone</strong> (10-digit or +91), <strong>Aadhaar</strong>, <strong>Email</strong>, or <strong>Registration ID</strong>.</p>
                          <form id="manualSearchForm">
                              <div class="input-group mb-3">
                                  <input type="text" class="form-control form-control-lg" id="searchQuery" placeholder="e.g. Rahul, 9876543210, 2685, or Aadhaar" autocomplete="off" required>
                                  <button class="btn btn-primary px-4" type="submit">Search</button>
                              </div>
                          </form>
                          <div id="searchResultsBox" class="mt-2" style="max-height: 320px; overflow-y: auto;"></div>
                      </div>
                    </div>
                    
                    <div id="searchAlert" class="alert alert-danger mt-3 d-none"></div>
                </div>
            </div>
        </div>
        
        <!-- Candidate Details & Status Section -->
        <div class="col-lg-6 mb-4">
            <div class="card dashboard-card h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0">Candidate Details & Interview</h5>
                </div>
                <div class="card-body position-relative">
                    
                    <!-- Overlay if no candidate selected -->
                    <div id="emptyState" class="d-flex flex-column justify-content-center align-items-center h-100 text-muted" style="min-height:300px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="bi bi-person-bounding-box mb-3 opacity-50" viewBox="0 0 16 16">
                          <path d="M1.5 1a.5.5 0 0 0-.5.5v3a.5.5 0 0 1-1 0v-3A1.5 1.5 0 0 1 1.5 0h3a.5.5 0 0 1 0 1h-3zM11 .5a.5.5 0 0 1 .5-.5h3A1.5 1.5 0 0 1 16 1.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 1-.5-.5zM.5 11a.5.5 0 0 1 .5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 1 0 1h-3A1.5 1.5 0 0 1 0 14.5v-3a.5.5 0 0 1 .5-.5zm15 0a.5.5 0 0 1 .5.5v3a1.5 1.5 0 0 1-1.5 1.5h-3a.5.5 0 0 1 0-1h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 1 .5-.5z"/>
                          <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                        </svg>
                        <p>Scan or search a candidate to begin.</p>
                    </div>
                    
                    <!-- Candidate Info (Hidden by default) -->
                    <div id="candidateState" class="d-none">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h4 id="cName" class="mb-1 text-primary"></h4>
                                <div class="text-muted small" id="cRegId"></div>
                            </div>
                            <span id="cCurrentStatus" class="badge bg-secondary status-badge">Not Interviewed</span>
                        </div>
                        
                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <div class="p-2 bg-light rounded border h-100">
                                    <small class="text-muted d-block">Phone</small>
                                    <strong id="cPhone"></strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded border h-100">
                                    <small class="text-muted d-block">Education</small>
                                    <strong id="cEducation"></strong>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-2 bg-light rounded border">
                                    <small class="text-muted d-block">Job Preferences</small>
                                    <strong id="cJobPrefs"></strong>
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        <h6 class="mb-3">Update Interview Status</h6>
                        
                        <div id="updateAlert" class="alert d-none"></div>
                        
                        <form id="interviewForm">
                            <input type="hidden" id="candidateId">
                            <div class="mb-3">
                                <label class="form-label text-muted">Status</label>
                                <select class="form-select form-select-lg" id="interviewStatus" required>
                                    <option value="" disabled selected>Select Status...</option>
                                    <option value="Shortlisted">Shortlisted</option>
                                    <option value="Selected">Selected</option>
                                    <option value="Rejected">Rejected</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted">Interview Notes (Optional)</label>
                                <textarea class="form-control" id="interviewNotes" rows="2" placeholder="Feedback or next steps..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100 btn-lg" id="btnUpdateStatus">Save & Notify Candidate</button>
                        </form>
                        
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ── Stats Row ── -->
    <div class="row mb-4" id="statsRow" style="display:none;">
        <div class="col-6 col-md-3 mb-3">
            <div class="card dashboard-card text-center py-3">
                <div class="fs-2 fw-bold text-dark" id="statTotal">—</div>
                <div class="text-muted small">Total Interviewed</div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="card dashboard-card text-center py-3" style="border-top:4px solid #198754;">
                <div class="fs-2 fw-bold text-success" id="statSelected">—</div>
                <div class="text-muted small">Selected</div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="card dashboard-card text-center py-3" style="border-top:4px solid #f36b21;">
                <div class="fs-2 fw-bold" style="color:#f36b21;" id="statShortlisted">—</div>
                <div class="text-muted small">Shortlisted</div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="card dashboard-card text-center py-3" style="border-top:4px solid #dc3545;">
                <div class="fs-2 fw-bold text-danger" id="statRejected">—</div>
                <div class="text-muted small">Rejected</div>
            </div>
        </div>
    </div>

    <!-- ── Candidate List ── -->
    <div class="card dashboard-card mb-5" id="candidateListCard" style="display:none;">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Interviewed Candidates</h5>
            <a href="api_company_interview.php?action=report" class="btn btn-sm btn-success" id="btnDownloadReport">
                ⬇ Download CSV Report
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle" id="interviewedTable">
                    <thead class="table-light">
                        <tr>
                            <th>Reg. ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Education</th>
                            <th>Job Preferences</th>
                            <th>Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody id="interviewedTbody">
                        <tr><td colspan="7" class="text-center text-muted py-4">Loading…</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ---------- Scanner Logic ----------
let html5QrcodeScanner = null;

function startScanner() {
    document.getElementById('btnStartScan').classList.add('d-none');
    document.getElementById('btnStopScan').classList.remove('d-none');
    document.getElementById('searchAlert').classList.add('d-none');
    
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
    stopScanner(); // Stop immediately on success
    fetchCandidate(decodedText);
}

function onScanFailure(error) {
    // ignore background errors
}

// ---------- API Calls ----------

let companySearchTimer = null;
const companySearchInput = document.getElementById('searchQuery');

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

companySearchInput.addEventListener('input', function() {
    clearTimeout(companySearchTimer);
    const val = this.value.trim();
    if (val.length < 2) {
        document.getElementById('searchResultsBox').innerHTML = '';
        return;
    }
    companySearchTimer = setTimeout(() => fetchCandidate(val, 'list'), 280);
});

document.getElementById('manualSearchForm').addEventListener('submit', function(e){
    e.preventDefault();
    const val = companySearchInput.value.trim();
    if (val) fetchCandidate(val);
});

function selectCandidateById(id) {
    const alertBox = document.getElementById('searchAlert');
    alertBox.classList.add('d-none');

    const formData = new FormData();
    formData.append('action', 'search');
    formData.append('id', id);

    fetch('api_company_interview.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(res => {
        if (res.success && res.candidate) {
            displayCandidate(res.candidate, res.interview);
        } else {
            alertBox.textContent = res.error || 'Candidate not found.';
            alertBox.classList.remove('d-none');
            hideCandidate();
        }
    })
    .catch(() => {
        alertBox.textContent = 'Network error fetching candidate.';
        alertBox.classList.remove('d-none');
    });
}

function renderSearchResults(candidates) {
    const box = document.getElementById('searchResultsBox');
    if (!candidates || !candidates.length) {
        box.innerHTML = '<div class="alert alert-light border text-muted text-center py-3 small mb-0">No matching candidates found.</div>';
        return;
    }

    let html = '<div class="list-group shadow-sm">';
    candidates.forEach(c => {
        const statusBadge = c.interview_status
            ? `<span class="badge ${getBadgeClass(c.interview_status)} me-2">${escapeHtml(c.interview_status)}</span>`
            : '';
        html += `
        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2 py-2 px-3" onclick="selectCandidateById(${c.id})">
            <div class="text-start">
                <div class="fw-bold text-dark">${escapeHtml(c.name)} <span class="badge bg-light text-primary border ms-1">#${escapeHtml(c.registration_id)}</span></div>
                <div class="small text-muted">
                    ${escapeHtml(c.phone || 'N/A')}
                    ${c.father_name ? ` &bull; S/D/W of ${escapeHtml(c.father_name)}` : ''}
                    ${c.center ? ` &bull; ${escapeHtml(c.center)}` : ''}
                </div>
            </div>
            <div class="flex-shrink-0 text-end">
                ${statusBadge}
                <span class="btn btn-sm btn-outline-primary rounded-pill px-3">Select</span>
            </div>
        </button>`;
    });
    html += '</div>';
    box.innerHTML = html;
}

function fetchCandidate(query, mode = '') {
    const alertBox = document.getElementById('searchAlert');
    const resultsBox = document.getElementById('searchResultsBox');
    alertBox.classList.add('d-none');

    if (mode === 'list') {
        resultsBox.innerHTML = '<div class="text-center text-muted py-3 small"><span class="spinner-border spinner-border-sm me-2"></span>Searching candidates...</div>';
    }

    const formData = new FormData();
    formData.append('action', 'search');
    formData.append('query', query);
    if (mode) formData.append('mode', mode);
    
    fetch('api_company_interview.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(res => {
        if (res.success && res.multiple && Array.isArray(res.candidates)) {
            const manualBtn = document.getElementById('manual-tab');
            if (manualBtn) bootstrap.Tab.getOrCreateInstance(manualBtn).show();
            renderSearchResults(res.candidates);
        } else if (res.success && res.candidate) {
            if (mode === 'list') {
                renderSearchResults([res.candidate]);
            }
            displayCandidate(res.candidate, res.interview);
        } else {
            if (mode === 'list') {
                resultsBox.innerHTML = '<div class="alert alert-light border text-muted text-center py-3 small mb-0">No matching candidates found.</div>';
            } else {
                alertBox.textContent = res.error || 'Candidate not found.';
                alertBox.classList.remove('d-none');
                hideCandidate();
            }
        }
    })
    .catch(err => {
        if (mode === 'list') {
            resultsBox.innerHTML = '<div class="alert alert-danger py-2 small mb-0">Network error while searching.</div>';
        } else {
            alertBox.textContent = 'Network error fetching candidate.';
            alertBox.classList.remove('d-none');
            hideCandidate();
        }
    });
}

function displayCandidate(c, i) {
    document.getElementById('emptyState').classList.add('d-none');
    document.getElementById('candidateState').classList.remove('d-none');
    document.getElementById('updateAlert').classList.add('d-none');
    
    // Set text
    document.getElementById('cName').textContent = c.name;
    document.getElementById('cRegId').textContent = 'ID: ' + c.registration_id;
    document.getElementById('cPhone').textContent = c.phone;
    document.getElementById('cEducation').textContent = c.education || 'N/A';
    
    // combine preferences
    let prefs = [];
    if(c.job_preference_1) prefs.push(c.job_preference_1);
    if(c.job_preference_2) prefs.push(c.job_preference_2);
    if(c.job_preference_3) prefs.push(c.job_preference_3);
    document.getElementById('cJobPrefs').textContent = prefs.join(', ') || 'None';
    
    // Set Form
    document.getElementById('candidateId').value = c.id;
    
    // Status Badge & Presets
    const badge = document.getElementById('cCurrentStatus');
    if (i && i.status) {
        badge.textContent = i.status;
        badge.className = 'badge status-badge ' + getBadgeClass(i.status);
        document.getElementById('interviewStatus').value = i.status;
        document.getElementById('interviewNotes').value = i.notes || '';
    } else {
        badge.textContent = 'Not Interviewed';
        badge.className = 'badge status-badge bg-secondary';
        document.getElementById('interviewStatus').value = '';
        document.getElementById('interviewNotes').value = '';
    }
}

function getBadgeClass(status) {
    if(status === 'Selected') return 'bg-success';
    if(status === 'Shortlisted') return 'bg-primary';
    if(status === 'Rejected') return 'bg-danger';
    return 'bg-secondary';
}

function hideCandidate() {
    document.getElementById('emptyState').classList.remove('d-none');
    document.getElementById('candidateState').classList.add('d-none');
}

// ---------- Update Status ----------

document.getElementById('interviewForm').addEventListener('submit', function(e){
    e.preventDefault();
    const btn = document.getElementById('btnUpdateStatus');
    const alertBox = document.getElementById('updateAlert');
    
    btn.innerHTML = 'Saving...';
    btn.disabled = true;
    alertBox.classList.add('d-none');
    
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('candidate_id', document.getElementById('candidateId').value);
    formData.append('status', document.getElementById('interviewStatus').value);
    formData.append('notes', document.getElementById('interviewNotes').value);
    
    fetch('api_company_interview.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(res => {
        btn.innerHTML = 'Save & Notify Candidate';
        btn.disabled = false;
        
        if (res.success) {
            alertBox.className = 'alert alert-success mt-3';
            alertBox.textContent = 'Status updated and candidate notified via email!';
            alertBox.classList.remove('d-none');
            
            // update badge
            const status = document.getElementById('interviewStatus').value;
            const badge = document.getElementById('cCurrentStatus');
            badge.textContent = status;
            badge.className = 'badge status-badge ' + getBadgeClass(status);

            // refresh stats and list
            loadStats();
            loadList();
        } else {
            alertBox.className = 'alert alert-danger mt-3';
            alertBox.textContent = res.error || 'Failed to update status.';
            alertBox.classList.remove('d-none');
        }
    })
    .catch(err => {
        btn.innerHTML = 'Save & Notify Candidate';
        btn.disabled = false;
        alertBox.className = 'alert alert-danger mt-3';
        alertBox.textContent = 'Network error saving status.';
        alertBox.classList.remove('d-none');
    });
});
// ---------- Stats & Candidate List ----------

function loadStats() {
    const fd = new FormData();
    fd.append('action', 'stats');
    fetch('api_company_interview.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
        if (res.success && res.stats) {
            const s = res.stats;
            document.getElementById('statTotal').textContent = s.total || 0;
            document.getElementById('statSelected').textContent = s.selected || 0;
            document.getElementById('statShortlisted').textContent = s.shortlisted || 0;
            document.getElementById('statRejected').textContent = s.rejected || 0;
            const statsRow = document.getElementById('statsRow');
            statsRow.style.removeProperty('display');
            statsRow.style.display = '';
            statsRow.removeAttribute('style'); // remove !important override via class trick
            statsRow.classList.add('row');
        }
    });
}

function loadList() {
    const fd = new FormData();
    fd.append('action', 'list');
    fetch('api_company_interview.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
        const card = document.getElementById('candidateListCard');
        const tbody = document.getElementById('interviewedTbody');
        if (res.success && res.candidates && res.candidates.length > 0) {
            card.style.display = '';
            tbody.innerHTML = res.candidates.map(c => {
                const prefs = [c.job_pref_1, c.job_pref_2, c.job_pref_3].filter(Boolean).join(', ') || '—';
                const badgeCls = c.status === 'Selected' ? 'bg-success' : c.status === 'Shortlisted' ? 'bg-warning text-dark' : c.status === 'Rejected' ? 'bg-danger' : 'bg-secondary';
                return `<tr>
                    <td><code>${escapeHtml(c.registration_id)}</code></td>
                    <td><strong>${escapeHtml(c.name)}</strong></td>
                    <td>${escapeHtml(c.phone)}</td>
                    <td>${escapeHtml(c.education || '—')}</td>
                    <td>${escapeHtml(prefs)}</td>
                    <td><span class="badge ${badgeCls}">${escapeHtml(c.status)}</span></td>
                    <td><small class="text-muted">${escapeHtml(c.notes || '—')}</small></td>
                </tr>`;
            }).join('');
        } else if (res.success) {
            card.style.display = '';
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">No candidates interviewed yet.</td></tr>';
        }
    });
}

// Show stats & list on page load
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('statsRow').style.display = '';
    loadStats();
    loadList();
});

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
