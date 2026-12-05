<?php
// admin/volunteers.php
require_once 'config/db.php';
require_once 'includes/header.php';

ensure_volunteer_password_columns($pdo);

// ── Search + Pagination ─────────────────────────────────────
$search   = trim($_GET['search'] ?? '');
$interest = trim($_GET['interest'] ?? '');
$page     = max(1, (int)($_GET['page'] ?? 1));
$per_page = 10;
$offset   = ($page - 1) * $per_page;

$where_clauses = [];
$params        = [];

if ($search !== '') {
    $where_clauses[] = "(name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $like = '%' . $search . '%';
    $params = array_merge($params, [$like, $like, $like]);
}
if ($interest !== '') {
    $where_clauses[] = "interest = ?";
    $params[] = $interest;
}

$where_sql = $where_clauses ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM volunteers $where_sql");
$count_stmt->execute($params);
$total       = (int)$count_stmt->fetchColumn();
$total_pages = max(1, ceil($total / $per_page));
$page        = min($page, $total_pages);
$offset      = ($page - 1) * $per_page;

$data_stmt = $pdo->prepare("SELECT * FROM volunteers $where_sql ORDER BY created_at DESC LIMIT $per_page OFFSET $offset");
$data_stmt->execute($params);
$volunteers = $data_stmt->fetchAll();

// Fetch unique interests for filter dropdown
$interests = $pdo->query("SELECT DISTINCT interest FROM volunteers ORDER BY interest")->fetchAll(PDO::FETCH_COLUMN);

$can_reset_volunteer = is_super_admin()
    || has_module_permission('volunteers', 'edit')
    || has_module_permission('jobfair', 'edit')
    || has_module_permission('user_management', 'edit');
$vol_pass_status = get_volunteer_portal_password_status($pdo);

$all_volunteers_picker = [];
if ($can_reset_volunteer) {
    $all_volunteers_picker = $pdo->query("SELECT id, name, email, interest, password_updated_at FROM volunteers ORDER BY name ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold text-primary mb-0">Volunteer Network</h2>
        <small class="text-muted">Manage volunteer signups and Registration Desk portal access</small>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <?php if ($can_reset_volunteer): ?>
            <button type="button" id="btnResetSelectedVols" class="btn btn-primary rounded-pill px-3 shadow-sm fw-semibold d-none" onclick="openResetSelectedModal()">
                <i class="fas fa-user-lock me-1"></i> Reset Selected (<span id="selectedVolCountBtn">0</span>)
            </button>
            <button type="button" class="btn btn-warning rounded-pill px-3 shadow-sm fw-semibold" onclick="openResetVolunteerModal('portal')">
                <i class="fas fa-key me-1"></i> Reset Volunteer Portal Password
            </button>
        <?php endif; ?>
        <span class="badge bg-success px-3 py-2 rounded-pill">Total: <?= $total ?></span>
    </div>
</div>

<!-- Search + Filter Bar -->
<form method="GET" class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0"
                           placeholder="Search by name, email or phone..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="interest" class="form-select">
                    <option value="">All Interests</option>
                    <?php foreach ($interests as $int): ?>
                    <option value="<?= htmlspecialchars($int) ?>" <?= $interest === $int ? 'selected' : '' ?>>
                        <?= htmlspecialchars($int) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary rounded-pill flex-grow-1">Filter</button>
                <a href="volunteers.php" class="btn btn-outline-secondary rounded-pill">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <?php if ($can_reset_volunteer): ?>
                        <th class="ps-4" style="width: 36px;">
                            <input type="checkbox" class="form-check-input" id="selectAllVolunteers" title="Select all on this page" onchange="toggleSelectAllVols(this)">
                        </th>
                        <th>#</th>
                        <?php else: ?>
                        <th class="ps-4">#</th>
                        <?php endif; ?>
                        <th>Volunteer Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Interest</th>
                        <th>Signed Up</th>
                        <?php if ($can_reset_volunteer): ?>
                        <th class="text-end pe-4">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($volunteers as $i => $v): ?>
                    <tr>
                        <?php if ($can_reset_volunteer): ?>
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input volunteer-row-cb"
                                   value="<?= (int)$v['id'] ?>"
                                   data-name="<?= htmlspecialchars($v['name']) ?>"
                                   data-email="<?= htmlspecialchars($v['email']) ?>"
                                   onchange="updateSelectedVolCount()">
                        </td>
                        <td class="text-muted small"><?= $offset + $i + 1 ?></td>
                        <?php else: ?>
                        <td class="ps-4 text-muted small"><?= $offset + $i + 1 ?></td>
                        <?php endif; ?>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($v['name']) ?></div>
                            <?php if (!empty($v['password'])): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.68rem;"
                                      title="<?= !empty($v['password_updated_at']) ? 'Reset on ' . htmlspecialchars($v['password_updated_at']) . (!empty($v['password_updated_by']) ? ' by ' . htmlspecialchars($v['password_updated_by']) : '') : '' ?>">
                                    <i class="fas fa-user-lock me-1"></i>Personal Password
                                </span>
                            <?php endif; ?>
                        </td>
                        <td><a href="mailto:<?= htmlspecialchars($v['email']) ?>" class="text-decoration-none text-muted small"><?= htmlspecialchars($v['email']) ?></a></td>
                        <td class="small"><?= htmlspecialchars($v['phone']) ?></td>
                        <td><span class="badge bg-light text-primary border border-primary"><?= htmlspecialchars($v['interest']) ?></span></td>
                        <td class="text-muted small <?= $can_reset_volunteer ? '' : 'pe-4' ?>"><?= date('M d, Y', strtotime($v['created_at'])) ?></td>
                        <?php if ($can_reset_volunteer): ?>
                        <td class="text-end pe-4">
                            <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-semibold text-dark"
                                    onclick='openResetSingleVolunteer(<?= (int)$v["id"] ?>)'>
                                <i class="fas fa-key me-1"></i> Reset Password
                            </button>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($volunteers)): ?>
                    <tr><td colspan="<?= $can_reset_volunteer ? 8 : 6 ?>" class="text-center py-5 text-muted">
                        <i class="fas fa-users fa-3x mb-3 d-block opacity-25"></i>No volunteers found.
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
<nav class="mt-4 d-flex justify-content-center">
    <ul class="pagination pagination-sm">
        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link rounded-start-pill" href="volunteers.php?<?= http_build_query(array_filter(['search'=>$search,'interest'=>$interest,'page'=>$page-1])) ?>">
                <i class="fas fa-chevron-left"></i>
            </a>
        </li>
        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
            <a class="page-link" href="volunteers.php?<?= http_build_query(array_filter(['search'=>$search,'interest'=>$interest,'page'=>$p])) ?>"><?= $p ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link rounded-end-pill" href="volunteers.php?<?= http_build_query(array_filter(['search'=>$search,'interest'=>$interest,'page'=>$page+1])) ?>">
                <i class="fas fa-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
<p class="text-center text-muted small">Showing page <?= $page ?> of <?= $total_pages ?> (<?= $total ?> total volunteers)</p>
<?php endif; ?>

<?php if ($can_reset_volunteer): ?>
<!-- Reset Volunteer Password Modal (Selected Volunteers OR Shared Portal) -->
<div class="modal fade" id="resetVolunteerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4 py-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <i class="fas fa-key fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Reset Volunteer Password</h5>
                        <small class="text-muted">Reset password for selected volunteer(s) or the shared Registration Desk portal (<code>frontdesk_login.php</code>)</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Target Switcher -->
                <div class="btn-group w-100 mb-3" role="group">
                    <input type="radio" class="btn-check" name="volResetScope" id="scopeSelectedVols" value="selected" autocomplete="off" checked onchange="setVolResetScope('selected')">
                    <label class="btn btn-outline-primary fw-semibold" for="scopeSelectedVols">
                        <i class="fas fa-user-check me-1"></i> Select Volunteer(s)
                    </label>
                    <input type="radio" class="btn-check" name="volResetScope" id="scopeSharedPortal" value="portal" autocomplete="off" onchange="setVolResetScope('portal')">
                    <label class="btn btn-outline-primary fw-semibold" for="scopeSharedPortal">
                        <i class="fas fa-globe me-1"></i> Shared Portal Password (All)
                    </label>
                </div>

                <!-- Selected Volunteer(s) Section -->
                <div id="volSelectedSection">
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                        <label class="form-label small text-muted fw-semibold mb-0">
                            Select Volunteer(s) to Reset (<span id="modalSelectedVolCount" class="text-primary fw-bold">0</span> selected)
                        </label>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="selectAllModalVols(true)">Select Visible</button>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="selectAllModalVols(false)">Clear</button>
                        </div>
                    </div>
                    <input type="text" id="modalVolunteerSearch" class="form-control form-control-sm mb-2" placeholder="Search volunteer by name or email..." oninput="filterModalVolunteers()">
                    <div id="modalVolunteerList" class="border rounded-3 bg-light p-2 mb-3" style="max-height: 210px; overflow-y: auto;">
                        <?php foreach ($all_volunteers_picker as $pv): ?>
                        <label class="d-flex align-items-center justify-content-between p-2 rounded hover-bg-white border-bottom modal-vol-item"
                               data-search="<?= htmlspecialchars(strtolower($pv['name'] . ' ' . $pv['email'] . ' ' . $pv['interest'])) ?>"
                               style="cursor: pointer;">
                            <div class="d-flex align-items-center gap-2 text-truncate me-2">
                                <input type="checkbox" class="form-check-input modal-vol-cb mt-0" value="<?= (int)$pv['id'] ?>" onchange="updateModalSelectedCount()">
                                <div class="text-truncate">
                                    <span class="fw-semibold text-dark small"><?= htmlspecialchars($pv['name']) ?></span>
                                    <span class="text-muted small d-block text-truncate"><?= htmlspecialchars($pv['email']) ?></span>
                                </div>
                            </div>
                            <span class="badge bg-white text-primary border border-primary-subtle flex-shrink-0" style="font-size: 0.68rem;">
                                <?= htmlspecialchars($pv['interest']) ?>
                            </span>
                        </label>
                        <?php endforeach; ?>
                        <?php if (empty($all_volunteers_picker)): ?>
                            <div class="text-center text-muted small py-3">No volunteers available.</div>
                        <?php endif; ?>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="volSendEmailCheck" checked>
                        <label class="form-check-label small text-muted" for="volSendEmailCheck">
                            <i class="fas fa-envelope text-primary me-1"></i> Send the new password &amp; login URL via email to each selected volunteer
                        </label>
                    </div>
                </div>

                <!-- Shared Portal Status Section -->
                <div id="volPortalSection" class="d-none">
                    <div class="p-3 rounded-3 bg-light border mb-3 small">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                            <span class="fw-semibold text-dark">Shared Portal Password Status:</span>
                            <span id="volPassStatusBadge" class="badge <?= $vol_pass_status['is_custom'] ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $vol_pass_status['is_custom'] ? 'Custom Password Active' : 'Default Legacy Password' ?>
                            </span>
                        </div>
                        <div id="volPassUpdatedMeta" class="text-muted mt-1 <?= empty($vol_pass_status['updated_at']) ? 'd-none' : '' ?>">
                            Last reset: <strong><?= htmlspecialchars($vol_pass_status['updated_at'] ?? '') ?></strong>
                            <?php if (!empty($vol_pass_status['updated_by'])): ?>
                                by <strong><?= htmlspecialchars($vol_pass_status['updated_by']) ?></strong>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Notify Emails (Optional)</label>
                        <input type="text" id="volNotifyEmails" class="form-control" placeholder="volunteer1@example.com, coordinator@example.com">
                        <small class="text-muted">Comma-separated email addresses to send the updated Shared Volunteer Portal password.</small>
                    </div>
                </div>

                <div class="mb-0">
                    <label class="form-label small text-muted fw-semibold">New Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" id="volNewPassword" class="form-control font-monospace" minlength="6" placeholder="Enter or generate password (min 6 chars)">
                        <button type="button" class="btn btn-outline-secondary" onclick="generateVolunteerPass()" title="Generate Strong Password">
                            <i class="fas fa-random me-1"></i> Generate
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="copyVolunteerPass()" title="Copy Password">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3 bg-light">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill px-4" id="btnResetVolPass" onclick="submitVolunteerPasswordReset()">
                    <i class="fas fa-key me-1"></i> Reset Password
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentVolResetScope = 'selected';

function toggleSelectAllVols(masterCb) {
    document.querySelectorAll('.volunteer-row-cb').forEach(cb => {
        cb.checked = masterCb.checked;
    });
    updateSelectedVolCount();
}

function updateSelectedVolCount() {
    const checked = document.querySelectorAll('.volunteer-row-cb:checked');
    const btn = document.getElementById('btnResetSelectedVols');
    const countSpan = document.getElementById('selectedVolCountBtn');
    if (countSpan) countSpan.textContent = checked.length;
    if (btn) {
        if (checked.length > 0) btn.classList.remove('d-none');
        else btn.classList.add('d-none');
    }
}

function setVolResetScope(scope) {
    currentVolResetScope = scope;
    const selSec = document.getElementById('volSelectedSection');
    const porSec = document.getElementById('volPortalSection');
    if (scope === 'selected') {
        selSec.classList.remove('d-none');
        porSec.classList.add('d-none');
        document.getElementById('scopeSelectedVols').checked = true;
    } else {
        selSec.classList.add('d-none');
        porSec.classList.remove('d-none');
        document.getElementById('scopeSharedPortal').checked = true;
    }
}

function updateModalSelectedCount() {
    const count = document.querySelectorAll('.modal-vol-cb:checked').length;
    const el = document.getElementById('modalSelectedVolCount');
    if (el) el.textContent = count;
}

function filterModalVolunteers() {
    const q = (document.getElementById('modalVolunteerSearch').value || '').trim().toLowerCase();
    document.querySelectorAll('.modal-vol-item').forEach(item => {
        const hay = item.getAttribute('data-search') || '';
        item.classList.toggle('d-none', q !== '' && !hay.includes(q));
    });
}

function selectAllModalVols(checked) {
    document.querySelectorAll('.modal-vol-item').forEach(item => {
        if (!item.classList.contains('d-none')) {
            const cb = item.querySelector('.modal-vol-cb');
            if (cb) cb.checked = checked;
        }
    });
    updateModalSelectedCount();
}

function syncTableSelectionToModal() {
    const selectedIds = new Set(Array.from(document.querySelectorAll('.volunteer-row-cb:checked')).map(cb => String(cb.value)));
    document.querySelectorAll('.modal-vol-cb').forEach(cb => {
        cb.checked = selectedIds.has(String(cb.value));
    });
    updateModalSelectedCount();
}

function openResetSingleVolunteer(volunteerId) {
    generateVolunteerPass();
    document.getElementById('modalVolunteerSearch').value = '';
    filterModalVolunteers();
    document.querySelectorAll('.modal-vol-cb').forEach(cb => {
        cb.checked = (String(cb.value) === String(volunteerId));
    });
    updateModalSelectedCount();
    setVolResetScope('selected');
    new bootstrap.Modal(document.getElementById('resetVolunteerModal')).show();
}

function openResetSelectedModal() {
    generateVolunteerPass();
    document.getElementById('modalVolunteerSearch').value = '';
    filterModalVolunteers();
    syncTableSelectionToModal();
    setVolResetScope('selected');
    new bootstrap.Modal(document.getElementById('resetVolunteerModal')).show();
}

function openResetVolunteerModal(defaultScope) {
    generateVolunteerPass();
    document.getElementById('modalVolunteerSearch').value = '';
    filterModalVolunteers();
    syncTableSelectionToModal();
    const checkedCount = document.querySelectorAll('.volunteer-row-cb:checked').length;
    setVolResetScope(checkedCount > 0 ? 'selected' : (defaultScope || 'selected'));
    new bootstrap.Modal(document.getElementById('resetVolunteerModal')).show();
}

function generateVolunteerPass() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789@#$';
    let pass = '';
    for (let i = 0; i < 10; i++) {
        pass += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('volNewPassword').value = pass;
}

function copyVolunteerPass() {
    const val = document.getElementById('volNewPassword').value;
    if (!val) return;
    navigator.clipboard.writeText(val).then(() => {
        alert('Volunteer password copied to clipboard.');
    });
}

function submitVolunteerPasswordReset() {
    const newPass = document.getElementById('volNewPassword').value.trim();
    if (newPass.length < 6) {
        alert('Password must be at least 6 characters long.');
        return;
    }

    const btn = document.getElementById('btnResetVolPass');
    const ogHtml = btn.innerHTML;
    const params = new URLSearchParams({ new_password: newPass });

    if (currentVolResetScope === 'selected') {
        const ids = Array.from(document.querySelectorAll('.modal-vol-cb:checked')).map(cb => cb.value);
        if (ids.length === 0) {
            alert('Please select at least one volunteer from the list.');
            return;
        }
        params.append('action', 'reset_selected_volunteer_passwords');
        params.append('volunteer_ids', ids.join(','));
        params.append('notify_volunteers', document.getElementById('volSendEmailCheck').checked ? '1' : '0');
    } else {
        params.append('action', 'reset_volunteer_password');
        params.append('notify_emails', document.getElementById('volNotifyEmails').value.trim());
    }

    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Resetting...';
    btn.disabled = true;

    fetch('api_jobfair_settings.php', { method: 'POST', body: params })
    .then(r => r.json())
    .then(res => {
        btn.innerHTML = ogHtml;
        btn.disabled = false;
        if (res.success) {
            if (currentVolResetScope === 'portal') {
                const badge = document.getElementById('volPassStatusBadge');
                badge.className = 'badge bg-success';
                badge.textContent = 'Custom Password Active';
                const meta = document.getElementById('volPassUpdatedMeta');
                meta.classList.remove('d-none');
                meta.innerHTML = `Last reset: <strong>${res.updated_at}</strong> by <strong>${res.updated_by}</strong>`;
            }
            alert(res.message || 'Volunteer password updated successfully.');
            bootstrap.Modal.getInstance(document.getElementById('resetVolunteerModal')).hide();
            if (currentVolResetScope === 'selected') {
                window.location.reload();
            }
        } else {
            alert('Error: ' + (res.error || 'Failed to reset volunteer password.'));
        }
    })
    .catch(err => {
        console.error(err);
        btn.innerHTML = ogHtml;
        btn.disabled = false;
        alert('Network error while resetting volunteer password.');
    });
}
</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
