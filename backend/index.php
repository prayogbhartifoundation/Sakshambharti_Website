<?php
// admin/index.php — Executive Analytics Dashboard
require_once 'config/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

// ── 1. JOB FAIR CANDIDATE METRICS ──────────────────────────────────────────
$cand_stmt = $pdo->query("SELECT 
    COUNT(*) as total,
    SUM(DATE(created_at) = CURDATE()) as today_count,
    SUM(attended = 1) as attended_count
FROM jobfair_registrations");
$cand_stats = $cand_stmt->fetch(PDO::FETCH_ASSOC);

$total_candidates    = (int)($cand_stats['total'] ?? 0);
$today_candidates    = (int)($cand_stats['today_count'] ?? 0);
$attended_candidates = (int)($cand_stats['attended_count'] ?? 0);
$attendance_rate     = $total_candidates > 0 ? round(($attended_candidates / $total_candidates) * 100, 1) : 0;

// Monthly Trend (Chart 1)
$trend_stmt = $pdo->query("SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month, 
    COUNT(*) as count 
FROM jobfair_registrations 
GROUP BY month 
ORDER BY month ASC");
$trend_data = $trend_stmt->fetchAll(PDO::FETCH_ASSOC);

// Status Distribution (Chart 2)
$status_stmt = $pdo->query("SELECT 
    COALESCE(NULLIF(status, ''), 'Pending') as status, 
    COUNT(*) as count 
FROM jobfair_registrations 
GROUP BY status");
$status_data = $status_stmt->fetchAll(PDO::FETCH_ASSOC);

// Center Distribution (Chart 3)
$center_stmt = $pdo->query("SELECT 
    center, 
    COUNT(*) as count 
FROM jobfair_registrations 
WHERE center != '' 
GROUP BY center 
ORDER BY count DESC");
$center_data = $center_stmt->fetchAll(PDO::FETCH_ASSOC);

// Top Job Preferences
$pref_stmt = $pdo->query("SELECT pref, COUNT(*) as cnt FROM (
    SELECT job_pref_1 as pref FROM jobfair_registrations WHERE job_pref_1 != ''
    UNION ALL 
    SELECT job_pref_2 FROM jobfair_registrations WHERE job_pref_2 != ''
    UNION ALL 
    SELECT job_pref_3 FROM jobfair_registrations WHERE job_pref_3 != ''
) t GROUP BY pref ORDER BY cnt DESC LIMIT 5");
$job_prefs_data = $pref_stmt->fetchAll(PDO::FETCH_ASSOC);

// Top Education Streams
$edu_stmt = $pdo->query("SELECT education, COUNT(*) as cnt 
FROM jobfair_registrations 
WHERE education != '' 
GROUP BY education 
ORDER BY cnt DESC LIMIT 5");
$edu_data = $edu_stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent Candidate Registrations (Live Feed)
$recent_cand_stmt = $pdo->query("SELECT id, registration_id, name, phone, education, center, status, attended, created_at 
FROM jobfair_registrations 
ORDER BY created_at DESC LIMIT 8");
$recent_candidates = $recent_cand_stmt->fetchAll(PDO::FETCH_ASSOC);


// ── 2. PARTICIPATING COMPANIES & INTERVIEW PIPELINE ────────────────────────
$company_count = (int)$pdo->query("SELECT COUNT(*) FROM company_registrations")->fetchColumn();
$approved_companies = (int)$pdo->query("SELECT COUNT(*) FROM company_registrations WHERE status = 'approved'")->fetchColumn();
$total_interviews = (int)$pdo->query("SELECT COUNT(*) FROM company_interviews")->fetchColumn();

// Participating Companies List
$recent_companies_stmt = $pdo->query("SELECT 
    c.id, c.company_name, c.contact_person, c.phone, c.status,
    COUNT(ci.id) as interview_count
FROM company_registrations c
LEFT JOIN company_interviews ci ON c.id = ci.company_id
GROUP BY c.id
ORDER BY c.id DESC LIMIT 5");
$recent_companies = $recent_companies_stmt->fetchAll(PDO::FETCH_ASSOC);


// ── 3. COMMUNITY & WEBSITE METRICS ──────────────────────────────────────────
$donations_stats = $pdo->query("SELECT COUNT(*) as count, COALESCE(SUM(amount), 0) as total_amount FROM donations")->fetch(PDO::FETCH_ASSOC);
$donations_count = (int)($donations_stats['count'] ?? 0);
$donations_total_amount = (float)($donations_stats['total_amount'] ?? 0);

$volunteers_count = (int)$pdo->query("SELECT COUNT(*) FROM volunteers")->fetchColumn();
$contacts_count   = (int)$pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$unread_count     = (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE read_status = 0")->fetchColumn();

$blogs_count      = (int)$pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
$gallery_count    = (int)$pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn();
$programs_count   = (int)$pdo->query("SELECT COUNT(*) FROM programs")->fetchColumn();
$activities_count = (int)$pdo->query("SELECT COUNT(*) FROM activities")->fetchColumn();

$recent_donations  = $pdo->query("SELECT * FROM donations ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
$recent_volunteers = $pdo->query("SELECT * FROM volunteers ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid px-0">
    
    <!-- ── Top Header & Executive Controls ──────────────────────────────────── -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <h2 class="fw-bold text-primary mb-0">Executive Analytics Dashboard</h2>
                <span class="badge rounded-pill bg-success-subtle text-success border border-success px-2 py-1 small">
                    <i class="fas fa-circle text-success me-1" style="font-size:0.55rem;"></i> Live System
                </span>
            </div>
            <p class="text-muted mb-0">
                Welcome back, <strong><?= htmlspecialchars($_SESSION['admin_fullname'] ?? $_SESSION['admin_username']) ?></strong>. 
                Real-time job fair drives, candidate telemetry, and organization performance metrics.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-white text-muted border px-3 py-2 rounded-pill shadow-sm small">
                <i class="far fa-clock me-1 text-primary"></i> <?= date('D, M d, Y — h:i A') ?>
            </span>
            <button type="button" class="btn btn-outline-secondary rounded-pill px-3 shadow-sm" onclick="location.reload();" title="Refresh Live Data">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
            <a href="jobfair.php" class="btn btn-primary rounded-pill px-3 shadow-sm">
                <i class="fas fa-briefcase me-1"></i> Candidate Portal
            </a>
        </div>
    </div>

    <!-- ── Quick Nav Action Bar ─────────────────────────────────────────────── -->
    <div class="bg-white p-3 rounded-4 shadow-sm border mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="fw-semibold small text-muted text-uppercase me-2"><i class="fas fa-bolt text-warning me-1"></i> Quick Portals:</span>
            <a href="jobfair.php" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-users me-1"></i> Manage Candidates</a>
            <a href="company_list.php" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fas fa-building me-1"></i> Companies &amp; Vacancies</a>
            <a href="../frontdesk.php" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="fas fa-qrcode me-1"></i> Registration Desk <i class="fas fa-external-link-alt ms-1" style="font-size:0.7rem;"></i></a>
            <a href="../analytics.php" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="fas fa-chart-pie me-1"></i> Public Analytics <i class="fas fa-external-link-alt ms-1" style="font-size:0.7rem;"></i></a>
            <a href="../sakshamaajivika.php" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="fas fa-user-plus me-1"></i> Candidate Form <i class="fas fa-external-link-alt ms-1" style="font-size:0.7rem;"></i></a>
        </div>
        <div class="small text-muted">
            <i class="fas fa-database text-muted me-1"></i> Drive: <strong>Active Phase (Sep &ndash; Oct 2026)</strong>
        </div>
    </div>

    <!-- ── Primary KPI Scorecards (Top Metrics Row) ────────────────────────── -->
    <div class="row g-3 mb-4">
        
        <!-- Metric 1: Total Job Fair Candidates -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white border-top border-4 border-primary hover-lift">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="text-uppercase small fw-bold text-muted" style="letter-spacing:0.5px;">Job Fair Candidates</span>
                        <h2 class="display-6 fw-bold text-primary mb-0 mt-1"><?= number_format($total_candidates) ?></h2>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="fas fa-user-graduate fa-lg"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top">
                    <span class="badge bg-success rounded-pill px-2 py-1 small">
                        <i class="fas fa-arrow-up me-1"></i> +<?= $today_candidates ?> Registered Today
                    </span>
                    <a href="jobfair.php" class="text-decoration-none small fw-semibold text-primary">View all &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Metric 2: Candidate Turnout & Attendance -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white border-top border-4 border-success hover-lift">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="text-uppercase small fw-bold text-muted" style="letter-spacing:0.5px;">Candidate Attendance</span>
                        <h2 class="display-6 fw-bold text-success mb-0 mt-1"><?= number_format($attended_candidates) ?></h2>
                    </div>
                    <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="fas fa-clipboard-check fa-lg"></i>
                    </div>
                </div>
                <div class="mt-3 pt-2 border-top">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Turnout Rate:</span>
                        <strong class="text-dark"><?= $attendance_rate ?>%</strong>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: <?= min(100, $attendance_rate) ?>%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric 3: Participating Companies -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white border-top border-4 border-info hover-lift">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="text-uppercase small fw-bold text-muted" style="letter-spacing:0.5px;">Registered Companies</span>
                        <h2 class="display-6 fw-bold text-info mb-0 mt-1"><?= number_format($company_count) ?></h2>
                    </div>
                    <div class="rounded-circle bg-info bg-opacity-10 text-info p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="fas fa-building fa-lg"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top">
                    <span class="badge bg-info-subtle text-info border border-info rounded-pill px-2 py-1 small">
                        <?= $total_interviews ?> Interviews Logged
                    </span>
                    <a href="company_list.php" class="text-decoration-none small fw-semibold text-info">Manage &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Metric 4: Inquiries & Community -->
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white border-top border-4 border-warning hover-lift">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="text-uppercase small fw-bold text-muted" style="letter-spacing:0.5px;">Inquiries &amp; Donors</span>
                        <h2 class="display-6 fw-bold text-warning mb-0 mt-1"><?= number_format($contacts_count) ?></h2>
                    </div>
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="fas fa-comments fa-lg"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top">
                    <span class="badge bg-danger rounded-pill px-2 py-1 small">
                        <?= $unread_count ?> Unread Messages
                    </span>
                    <a href="contacts.php" class="text-decoration-none small fw-semibold text-warning">Inbox &rarr;</a>
                </div>
            </div>
        </div>

    </div>

    <!-- ── CORE DATA ANALYTICS CHARTS (MOVED & OPTIMIZED FROM JOB FAIR) ────────── -->
    <div class="row g-4 mb-4">
        
        <!-- Chart 1: Registrations Trend -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-chart-line text-primary me-2"></i> Registrations Trend</h5>
                        <small class="text-muted">Monthly candidate registration growth</small>
                    </div>
                    <span class="badge bg-light text-primary border rounded-pill">Monthly</span>
                </div>
                <div style="height: 240px; position: relative;">
                    <canvas id="chartTrendDashboard"></canvas>
                </div>
            </div>
        </div>

        <!-- Chart 2: Status Distribution -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-chart-pie text-warning me-2"></i> Status Distribution</h5>
                        <small class="text-muted">Candidate pipeline allocation</small>
                    </div>
                    <span class="badge bg-light text-muted border rounded-pill"><?= $total_candidates ?> Total</span>
                </div>
                <div style="height: 240px; position: relative;">
                    <canvas id="chartStatusDashboard"></canvas>
                </div>
            </div>
        </div>

        <!-- Chart 3: Center Distribution -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-map-marker-alt text-info me-2"></i> Center Distribution</h5>
                        <small class="text-muted">Geographic spread across centers</small>
                    </div>
                    <span class="badge bg-light text-info border rounded-pill"><?= count($center_data) ?> Centers</span>
                </div>
                <div style="height: 240px; position: relative;">
                    <canvas id="chartCenterDashboard"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- ── SECONDARY ANALYTICS: CAREER ASPIRATIONS & QUALIFICATIONS ────────── -->
    <div class="row g-4 mb-4">
        
        <!-- Top Job Preferences -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-briefcase text-primary me-2"></i> Top Candidate Job Preferences</h5>
                        <small class="text-muted">Most popular career sectors chosen by candidates</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary border border-primary rounded-pill">Top 5</span>
                </div>
                <div class="mt-2">
                    <?php 
                        $max_pref = !empty($job_prefs_data) ? max(array_column($job_prefs_data, 'cnt')) : 1;
                        foreach ($job_prefs_data as $pref): 
                            $pct = round(($pref['cnt'] / max(1, $total_candidates)) * 100);
                    ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small fw-semibold mb-1">
                                <span class="text-dark"><i class="fas fa-chevron-right text-muted me-1" style="font-size:0.7rem;"></i> <?= htmlspecialchars($pref['pref']) ?></span>
                                <span class="text-muted"><?= $pref['cnt'] ?> candidates (<?= $pct ?>%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar rounded-pill" role="progressbar" style="width: <?= min(100, round(($pref['cnt'] / $max_pref) * 100)) ?>%; background: linear-gradient(90deg, #1a2242, #2f3e7a);"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($job_prefs_data)): ?>
                        <div class="text-muted text-center py-4">No job preference records found.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Top Education Qualifications -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-user-graduate text-success me-2"></i> Candidate Education Profile</h5>
                        <small class="text-muted">Academic qualification levels among applicants</small>
                    </div>
                    <span class="badge bg-success-subtle text-success border border-success rounded-pill">Qualifications</span>
                </div>
                <div class="mt-2">
                    <?php 
                        $max_edu = !empty($edu_data) ? max(array_column($edu_data, 'cnt')) : 1;
                        foreach ($edu_data as $edu): 
                            $pct = round(($edu['cnt'] / max(1, $total_candidates)) * 100);
                    ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small fw-semibold mb-1">
                                <span class="text-dark"><i class="fas fa-award text-success me-1"></i> <?= htmlspecialchars($edu['education']) ?></span>
                                <span class="text-muted"><?= $edu['cnt'] ?> applicants (<?= $pct ?>%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px;">
                                <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: <?= min(100, round(($edu['cnt'] / $max_edu) * 100)) ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($edu_data)): ?>
                        <div class="text-muted text-center py-4">No education records found.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <!-- ── LIVE OPERATIONAL DATA: CANDIDATES & COMPANIES (2 COLUMNS) ────────── -->
    <div class="row g-4 mb-4">
        
        <!-- Left: Recent Candidate Registrations Live Feed -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-list-alt text-primary me-2"></i> Recent Candidate Registrations</h5>
                        <small class="text-muted">Latest live applications for Job Fair</small>
                    </div>
                    <a href="jobfair.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        View All (<?= $total_candidates ?>) &rarr;
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Reg. ID</th>
                                <th>Name</th>
                                <th>Center</th>
                                <th>Attendance</th>
                                <th>Status</th>
                                <th class="text-end">Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_candidates as $rc): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary font-monospace" style="font-size:0.75rem;">
                                            <?= htmlspecialchars($rc['registration_id'] ?: $rc['id']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($rc['name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($rc['phone']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($rc['center'] ?: 'N/A') ?></span>
                                    </td>
                                    <td>
                                        <?php if ($rc['attended']): ?>
                                            <span class="badge bg-success rounded-pill"><i class="fas fa-check me-1"></i> Attended</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary rounded-pill">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark rounded-pill"><?= htmlspecialchars($rc['status'] ?: 'Pending') ?></span>
                                    </td>
                                    <td class="text-end text-muted small">
                                        <?= date('M d, H:i', strtotime($rc['created_at'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_candidates)): ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">No candidates registered yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right: Participating Companies & Recruitment -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-building text-info me-2"></i> Participating Companies</h5>
                        <small class="text-muted">Corporate partners &amp; vacancies</small>
                    </div>
                    <a href="company_list.php" class="btn btn-sm btn-outline-info rounded-pill px-3">
                        Manage &rarr;
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Company</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th class="text-end">Interviews</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_companies as $comp): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($comp['company_name']) ?></div>
                                    </td>
                                    <td>
                                        <div class="small text-dark"><?= htmlspecialchars($comp['contact_person']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($comp['phone']) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($comp['status'] === 'approved'): ?>
                                            <span class="badge bg-success rounded-pill">Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary rounded-pill"><?= htmlspecialchars(ucfirst($comp['status'] ?: 'Pending')) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold text-primary">
                                        <?= $comp['interview_count'] ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_companies)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">No company partners registered yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- ── COMMUNITY IMPACT & WEBSITE ENGAGEMENT ROW ───────────────────────── -->
    <div class="row g-4 mb-4">
        
        <!-- Donations Summary Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-hand-holding-heart text-danger me-2"></i> Recent Donations</h5>
                        <small class="text-muted">Total Donated: <strong>₹<?= number_format($donations_total_amount, 2) ?></strong> (<?= $donations_count ?> contributions)</small>
                    </div>
                    <a href="donations.php" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        All Donations &rarr;
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Donor Name</th>
                                <th>Amount</th>
                                <th class="text-end">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_donations as $d): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($d['name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($d['email']) ?></small>
                                    </td>
                                    <td class="fw-bold text-success">₹<?= number_format($d['amount'], 2) ?></td>
                                    <td class="text-end text-muted small"><?= date('M d, Y', strtotime($d['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_donations)): ?>
                                <tr><td colspan="3" class="text-center text-muted py-4">No recent donations.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Volunteers Summary Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-users text-success me-2"></i> Registered Volunteers</h5>
                        <small class="text-muted">Total Volunteers: <strong><?= $volunteers_count ?></strong> active supporters</small>
                    </div>
                    <a href="volunteers.php" class="btn btn-sm btn-outline-success rounded-pill px-3">
                        All Volunteers &rarr;
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Volunteer</th>
                                <th>Interest Area</th>
                                <th class="text-end">Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_volunteers as $v): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($v['name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($v['email'] ?: $v['phone']) ?></small>
                                    </td>
                                    <td><span class="badge bg-secondary rounded-pill"><?= htmlspecialchars($v['interest']) ?></span></td>
                                    <td class="text-end text-muted small"><?= date('M d, Y', strtotime($v['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_volunteers)): ?>
                                <tr><td colspan="3" class="text-center text-muted py-4">No volunteers registered yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ── Chart.js Library & Dashboard Chart Initializations ───────────────────── -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Trend Chart (Registrations Trend)
    const trendCtx = document.getElementById('chartTrendDashboard');
    if (trendCtx) {
        const trendData = <?= json_encode($trend_data) ?>;
        new Chart(trendCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: trendData.map(d => d.month),
                datasets: [{
                    label: 'Registrations',
                    data: trendData.map(d => d.count),
                    backgroundColor: '#2d4c9d',
                    borderRadius: 6,
                    hoverBackgroundColor: '#1a2242'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a2242',
                        padding: 10,
                        titleFont: { size: 13, weight: 'bold' }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f0f3f6' },
                        ticks: { stepSize: 5 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // 2. Status Distribution (Doughnut Chart)
    const statusCtx = document.getElementById('chartStatusDashboard');
    if (statusCtx) {
        const statusData = <?= json_encode($status_data) ?>;
        const colorPalette = {
            'Pending': '#f59e0b',
            'Shortlisted': '#2563eb',
            'Selected': '#10b981',
            'Rejected': '#ef4444',
            'Interviewed': '#8b5cf6'
        };

        const bgColors = statusData.map(d => colorPalette[d.status] || '#6b7280');

        new Chart(statusCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: statusData.map(d => d.status),
                datasets: [{
                    data: statusData.map(d => d.count),
                    backgroundColor: bgColors,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 12,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1a2242',
                        padding: 10
                    }
                }
            }
        });
    }

    // 3. Center Distribution (Bar Chart)
    const centerCtx = document.getElementById('chartCenterDashboard');
    if (centerCtx) {
        const centerData = <?= json_encode($center_data) ?>;
        new Chart(centerCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: centerData.map(d => d.center),
                datasets: [{
                    label: 'Candidates',
                    data: centerData.map(d => d.count),
                    backgroundColor: '#0ea5e9',
                    borderRadius: 6,
                    hoverBackgroundColor: '#0284c7'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a2242',
                        padding: 10
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f0f3f6' },
                        ticks: { stepSize: 2 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
