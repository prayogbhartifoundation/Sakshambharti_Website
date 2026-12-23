<?php
require_once __DIR__ . '/includes/security.php';

// Check if user is authorized via login or previous CAPTCHA verification
$is_authorized = isset($_SESSION['admin_id']) 
    || isset($_SESSION['company_id']) 
    || isset($_SESSION['frontdesk_logged_in']) 
    || !empty($_SESSION['sb_analytics_verified']);

$verification_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_analytics_captcha'])) {
    if (!sb_verify_csrf_token('analytics_gate', $_POST['csrf_token'] ?? '')) {
        $verification_error = 'Security session expired. Please refresh the page and try again.';
    } elseif (!sb_verify_captcha('analytics_gate', $_POST['captcha_code'] ?? '')) {
        $verification_error = 'Invalid CAPTCHA code. Please type the characters shown in the image.';
    } else {
        $_SESSION['sb_analytics_verified'] = true;
        $_SESSION['sb_analytics_token'] = bin2hex(random_bytes(16));
        $is_authorized = true;
    }
}

if ($is_authorized && empty($_SESSION['sb_analytics_token'])) {
    $_SESSION['sb_analytics_token'] = bin2hex(random_bytes(16));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swami Vivekanand Ajeevika Mahotsav | Job Fair 2027 — Live Analytics</title>
    <link rel="icon" type="image/png" href="assets/images/image.png">
    <meta name="description" content="Swami Vivekanand Ajeevika Mahotsav — Job Fair 2027 (21 January 2027, Thursday) Live Analytics Dashboard for Saksham Bharti">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        /* ── Reset & Base ───────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0d1117;
            --bg2:       #161b22;
            --bg3:       #21262d;
            --border:    #30363d;
            --text:      #e6edf3;
            --muted:     #8b949e;
            --accent:    #f36b21;
            --accent2:   #58a6ff;
            --green:     #3fb950;
            --red:       #f85149;
            --yellow:    #d29922;
            --purple:    #a371f7;
            --radius:    12px;
            --refresh:   30;   /* seconds */
        }

        html, body {
            height: 100%;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            overflow-x: hidden;
        }

        /* ── Header Bar ─────────────────────────────────── */
        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 24px;
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
            flex-wrap: wrap;
            gap: 8px;
        }
        .top-bar .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .top-bar .brand img {
            height: 36px;
        }
        .top-bar .brand-text h1 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--accent);
            line-height: 1.1;
        }
        .top-bar .brand-text p {
            font-size: 0.72rem;
            color: var(--muted);
        }
        .top-bar .controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .live-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(63, 185, 80, 0.15);
            border: 1px solid var(--green);
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--green);
        }
        .live-dot {
            width: 8px; height: 8px;
            background: var(--green);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0%,100% { opacity: 1; transform: scale(1); }
            50%      { opacity: 0.5; transform: scale(1.3); }
        }
        .refresh-ring {
            width: 28px; height: 28px;
            position: relative;
        }
        .refresh-ring svg {
            transform: rotate(-90deg);
            width: 28px; height: 28px;
        }
        .refresh-ring circle.track {
            fill: none; stroke: var(--border); stroke-width: 3;
        }
        .refresh-ring circle.prog {
            fill: none; stroke: var(--accent2); stroke-width: 3;
            stroke-linecap: round;
            stroke-dasharray: 75.4;
            stroke-dashoffset: 75.4;
            transition: stroke-dashoffset 1s linear;
        }
        .meta-time {
            font-size: 0.72rem;
            color: var(--muted);
            font-family: 'JetBrains Mono', monospace;
        }
        .btn-ctrl {
            background: var(--bg3);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 6px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.78rem;
            font-weight: 500;
            font-family: inherit;
            transition: all 0.2s;
        }
        .btn-ctrl:hover { background: var(--border); }
        .btn-ctrl.active { background: var(--accent); border-color: var(--accent); color: #fff; }

        /* ── Grid Layout ─────────────────────────────────── */
        .main-grid {
            padding: 20px 24px 40px;
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(12, 1fr);
        }

        /* ── KPI Cards ───────────────────────────────────── */
        .kpi-strip {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
        }
        .kpi {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 18px 16px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s;
        }
        .kpi:hover { transform: translateY(-2px); }
        .kpi::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--kpi-color, var(--accent2));
        }
        .kpi .num {
            font-size: 2rem;
            font-weight: 800;
            font-family: 'JetBrains Mono', monospace;
            color: var(--kpi-color, var(--text));
            line-height: 1;
        }
        .kpi .label {
            font-size: 0.7rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-top: 6px;
        }
        .kpi .sub {
            font-size: 0.7rem;
            color: var(--muted);
            margin-top: 2px;
        }

        /* ── Chart Cards ─────────────────────────────────── */
        .card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
        }
        .card-header h2 {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }
        .card-header .icon {
            font-size: 1.1rem;
        }
        .card-body {
            padding: 16px;
            position: relative;
        }
        .chart-wrap {
            position: relative;
            height: 220px;
        }
        .chart-wrap.tall { height: 280px; }
        .chart-wrap.short { height: 160px; }

        /* Span helpers */
        .span-12 { grid-column: span 12; }
        .span-8  { grid-column: span 8; }
        .span-6  { grid-column: span 6; }
        .span-4  { grid-column: span 4; }
        .span-3  { grid-column: span 3; }
        @media (max-width: 900px) {
            .span-8, .span-6, .span-4, .span-3 { grid-column: span 12; }
        }
        @media (min-width: 901px) and (max-width: 1200px) {
            .span-3 { grid-column: span 6; }
            .span-4 { grid-column: span 6; }
        }

        /* ── Recent Registrations Table ──────────────────── */
        .recent-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.78rem;
        }
        .recent-table th {
            background: var(--bg3);
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 0.68rem;
            padding: 8px 12px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        .recent-table td {
            padding: 9px 12px;
            border-bottom: 1px solid var(--border);
            color: var(--text);
        }
        .recent-table tr:last-child td { border-bottom: none; }
        .recent-table tr { transition: background 0.15s; }
        .recent-table tr:hover td { background: var(--bg3); }
        .tag {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.68rem;
            font-weight: 600;
        }
        .tag-m  { background: rgba(88,166,255,0.15); color: var(--accent2); }
        .tag-f  { background: rgba(163,113,247,0.15); color: var(--purple); }
        .tag-o  { background: rgba(210,153,34,0.15);  color: var(--yellow); }
        .tag-reg { background: rgba(243,107,33,0.1); color: var(--accent); font-family: 'JetBrains Mono', monospace; font-size: 0.65rem; }

        /* ── Attendance Bar ───────────────────────────────── */
        .att-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .att-item { display: flex; flex-direction: column; gap: 4px; }
        .att-label { display: flex; justify-content: space-between; font-size: 0.75rem; color: var(--text); }
        .att-track { height: 6px; background: var(--bg3); border-radius: 4px; overflow: hidden; }
        .att-fill  { height: 100%; border-radius: 4px; background: var(--accent); transition: width 0.6s ease; }
        .att-fill.blue { background: var(--accent2); }

        /* ── Fullscreen ───────────────────────────────────── */
        :fullscreen body, :-webkit-full-screen body { overflow-y: auto; }
        .fullscreen-hidden { display: none !important; }

        /* ── Loading overlay ──────────────────────────────── */
        #loadingOverlay {
            position: fixed; inset: 0;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 16px;
            z-index: 9999;
            transition: opacity 0.4s;
        }
        #loadingOverlay.hidden { opacity: 0; pointer-events: none; }
        .spinner {
            width: 44px; height: 44px;
            border: 4px solid var(--border);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── Ticker ───────────────────────────────────────── */
        .ticker-wrap {
            grid-column: 1 / -1;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            overflow: hidden;
        }
        .ticker-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            white-space: nowrap;
        }
        .ticker-content {
            font-size: 0.78rem;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
        }
        .ticker-content span { margin-right: 40px; }
        .ticker-content .hi { color: var(--text); font-weight: 600; }
    </style>
</head>
<body>

<?php if (!$is_authorized): ?>
<div style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; background:#0d1117;">
    <div style="max-width:440px; width:100%; background:#161b22; border:1px solid #30363d; border-radius:16px; padding:32px 28px; box-shadow:0 12px 35px rgba(0,0,0,0.5); text-align:center;">
        <img src="assets/images/image.png" alt="Saksham Bharti" style="max-height:55px; margin-bottom:14px;">
        <div style="font-size:0.75rem; text-transform:uppercase; letter-spacing:1.5px; color:#8b949e; margin-bottom:4px;">Saksham Bharti Foundation</div>
        <h2 style="font-size:clamp(1rem, 2.5vw, 1.3rem); color:#f36b21; margin-bottom:2px; font-weight:700; white-space:nowrap;">Swami Vivekanand Ajeevika Mahotsav</h2>
        <div style="font-size:0.95rem; color:#ffffff; font-weight:600; margin-bottom:10px;">Job Fair 2027 &mdash; Live Analytics &bull; 21 January 2027 (Thursday)</div>
        <p style="color:#8b949e; font-size:0.85rem; line-height:1.45; margin-bottom:22px;">
            To protect candidate privacy and prevent automated bot scraping, please solve the security verification below to view live data.
        </p>

        <?php if (!empty($verification_error)): ?>
            <div style="background:rgba(248,81,73,0.15); border:1px solid #f85149; color:#f85149; padding:10px 14px; border-radius:8px; font-size:0.85rem; margin-bottom:18px;">
                <?php echo htmlspecialchars($verification_error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <?php echo sb_render_captcha_widget('analytics_gate', 'Human Verification'); ?>
            <button type="submit" name="verify_analytics_captcha" value="1" style="width:100%; padding:12px; background:linear-gradient(90deg, #f36b21, #e55a10); color:#fff; border:none; border-radius:30px; font-weight:700; cursor:pointer; font-size:0.95rem; margin-top:14px; box-shadow:0 4px 15px rgba(243,107,33,0.3); transition:0.2s;">
                <i class="fas fa-lock-open me-2"></i> Verify & Enter Dashboard
            </button>
        </form>

        <div style="margin-top:24px; border-top:1px solid #21262d; padding-top:14px;">
            <a href="index.php" style="color:#8b949e; text-decoration:none; font-size:0.82rem;">&larr; Back to Saksham Bharti Home</a>
            <div style="margin-top:12px; font-size:0.74rem; color:#8b949e; line-height:1.5;">
                &copy; <?php echo date('Y'); ?> <a href="index.php" style="color:#e6edf3; text-decoration:none; font-weight:600;">Saksham Bharti</a>. All Rights Reserved.<br>
                Powered by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" style="color:#f36b21; text-decoration:none; font-weight:600;">Prayogbharti</a> | Research &amp; Development Partner.
            </div>
        </div>
    </div>
</div>
</body>
</html>
<?php exit; endif; ?>

<!-- Loading Overlay -->
<div id="loadingOverlay">
    <div class="spinner"></div>
    <p style="color:var(--muted);font-size:0.85rem;">Loading live data…</p>
</div>

<!-- ── Header ──────────────────────────────────────── -->
<div class="top-bar">
    <div class="brand">
        <img src="images/logo.png" alt="Saksham Bharti" onerror="this.style.display='none'">
        <div class="brand-text">
            <h1 style="white-space:nowrap;">Swami Vivekanand Ajeevika Mahotsav</h1>
            <div style="font-size:0.78rem; color:#f36b21; font-weight:700;">Job Fair 2027 &mdash; Live Analytics &bull; 21 January 2027 (Thursday)</div>
            <p id="metaTime">Fetching data…</p>
        </div>
    </div>
    <div class="controls">
        <div class="live-pill"><div class="live-dot"></div> LIVE</div>
        <div class="refresh-ring" title="Auto-refresh countdown">
            <svg viewBox="0 0 28 28">
                <circle class="track" cx="14" cy="14" r="12"/>
                <circle class="prog" id="refreshRing" cx="14" cy="14" r="12"/>
            </svg>
        </div>
        <span class="meta-time" id="countdownText">—</span>
        <button class="btn-ctrl" id="btnPause" onclick="togglePause()">⏸ Pause</button>
        <button class="btn-ctrl" id="btnFullscreen" onclick="toggleFullscreen()">⛶ Fullscreen</button>
    </div>
</div>

<!-- ── Main Grid ────────────────────────────────────── -->
<div class="main-grid" id="mainGrid">

    <!-- KPI Strip -->
    <div class="kpi-strip" id="kpiStrip">
        <div class="kpi" style="--kpi-color:var(--accent2)">
            <div class="num" id="kTotal">—</div>
            <div class="label">Total Registered</div>
        </div>
        <div class="kpi" style="--kpi-color:var(--green)">
            <div class="num" id="kAttended">—</div>
            <div class="label">Attended</div>
            <div class="sub" id="kAttPct">—</div>
        </div>
        <div class="kpi" style="--kpi-color:var(--yellow)">
            <div class="num" id="kPending">—</div>
            <div class="label">Pending Review</div>
        </div>
        <div class="kpi" style="--kpi-color:var(--green)">
            <div class="num" id="kSelected">—</div>
            <div class="label">Selected</div>
        </div>
        <div class="kpi" style="--kpi-color:var(--accent)">
            <div class="num" id="kShortlisted">—</div>
            <div class="label">Shortlisted</div>
        </div>
        <div class="kpi" style="--kpi-color:var(--red)">
            <div class="num" id="kRejected">—</div>
            <div class="label">Rejected</div>
        </div>
        <div class="kpi" style="--kpi-color:var(--accent2)">
            <div class="num" id="kMale">—</div>
            <div class="label">Male</div>
        </div>
        <div class="kpi" style="--kpi-color:var(--purple)">
            <div class="num" id="kFemale">—</div>
            <div class="label">Female</div>
        </div>
        <div class="kpi" style="--kpi-color:var(--yellow)">
            <div class="num" id="kExperienced">—</div>
            <div class="label">Experienced</div>
        </div>
    </div>

    <!-- Ticker -->
    <div class="ticker-wrap span-12">
        <span class="ticker-label">🔴 Latest</span>
        <div class="ticker-content" id="tickerContent">Loading recent registrations…</div>
    </div>

    <!-- Daily Trend -->
    <div class="card span-8">
        <div class="card-header">
            <h2>📈 Daily Registrations (Last 30 Days)</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap"><canvas id="chartDaily"></canvas></div>
        </div>
    </div>

    <!-- Status Donut -->
    <div class="card span-4">
        <div class="card-header">
            <h2>🔵 Status Breakdown</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap"><canvas id="chartStatus"></canvas></div>
        </div>
    </div>

    <!-- Centers Bar -->
    <div class="card span-6">
        <div class="card-header">
            <h2>📍 Registrations by Center</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap tall"><canvas id="chartCenters"></canvas></div>
        </div>
    </div>

    <!-- Job Preferences -->
    <div class="card span-6">
        <div class="card-header">
            <h2>💼 Top Job Preferences</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap tall"><canvas id="chartJobs"></canvas></div>
        </div>
    </div>

    <!-- Education -->
    <div class="card span-4">
        <div class="card-header">
            <h2>🎓 Education Level</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap"><canvas id="chartEdu"></canvas></div>
        </div>
    </div>

    <!-- Gender Donut -->
    <div class="card span-3">
        <div class="card-header">
            <h2>⚥ Gender Split</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap"><canvas id="chartGender"></canvas></div>
        </div>
    </div>

    <!-- Experience -->
    <div class="card span-3">
        <div class="card-header">
            <h2>🏢 Experience</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap"><canvas id="chartExp"></canvas></div>
        </div>
    </div>

    <!-- Hourly today -->
    <div class="card span-2" style="grid-column: span 2;">
        <div class="card-header">
            <h2>⏱ Today (Hourly)</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap short"><canvas id="chartHourly"></canvas></div>
        </div>
    </div>

    <!-- Attendance by Center progress bars -->
    <div class="card span-4">
        <div class="card-header">
            <h2>✅ Attendance by Center</h2>
        </div>
        <div class="card-body" style="max-height:300px; overflow-y:auto;">
            <ul class="att-list" id="attList"></ul>
        </div>
    </div>

    <!-- Top Districts -->
    <div class="card span-4">
        <div class="card-header">
            <h2>🗺 Top Districts</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap tall"><canvas id="chartDistricts"></canvas></div>
        </div>
    </div>

    <!-- Gender × Education -->
    <div class="card span-4">
        <div class="card-header">
            <h2>📊 Gender × Education</h2>
        </div>
        <div class="card-body">
            <div class="chart-wrap tall"><canvas id="chartGenderEdu"></canvas></div>
        </div>
    </div>

    <!-- Recent Registrations -->
    <div class="card span-12">
        <div class="card-header">
            <h2>🆕 Recent Registrations (Last 10)</h2>
        </div>
        <div class="card-body" style="padding:0;">
            <table class="recent-table" id="recentTable">
                <thead>
                    <tr>
                        <th>Reg. ID</th>
                        <th>Name</th>
                        <th>Education</th>
                        <th>Gender</th>
                        <th>Center</th>
                        <th>Registered At</th>
                    </tr>
                </thead>
                <tbody id="recentBody">
                    <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:20px;">Loading…</td></tr>
                </tbody>
            </table>
        </div>
    </div>

</div><!-- /main-grid -->

<script>
// ── Config ─────────────────────────────────────────────
const REFRESH_SEC = 30;
let paused = false;
let countdown = REFRESH_SEC;
let intervalId = null;
const circumference = 2 * Math.PI * 12; // r=12

// ── Chart Registry ──────────────────────────────────────
const charts = {};

Chart.defaults.color = '#8b949e';
Chart.defaults.borderColor = '#30363d';
Chart.defaults.font.family = "'Inter', sans-serif";

const PALETTE = [
    '#f36b21','#58a6ff','#3fb950','#a371f7',
    '#d29922','#f85149','#79c0ff','#56d364',
    '#ff7b72','#ffa657','#d2a8ff','#7ee787',
    '#f78166','#ffa28b','#cae8ff'
];

function makeChart(id, config) {
    const ctx = document.getElementById(id)?.getContext('2d');
    if (!ctx) return null;
    if (charts[id]) charts[id].destroy();
    charts[id] = new Chart(ctx, config);
    return charts[id];
}

function updateChart(id, labels, data, extra = {}) {
    if (!charts[id]) return;
    charts[id].data.labels = labels;
    charts[id].data.datasets[0].data = data;
    if (extra.datasets) charts[id].data.datasets = extra.datasets;
    charts[id].update('none');
}

// ── Initialize empty charts ─────────────────────────────
function initCharts() {
    const barBase = (labels, data, color) => ({
        type: 'bar',
        data: { labels, datasets: [{ data, backgroundColor: color || PALETTE[0], borderRadius: 5, borderSkipped: false }]},
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }}, y: { grid: { color: '#21262d' } } } }
    });

    const donut = (labels, data) => ({
        type: 'doughnut',
        data: { labels, datasets: [{ data, backgroundColor: PALETTE, borderWidth: 2, borderColor: '#161b22', hoverOffset: 6 }]},
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }, cutout: '60%' }
    });

    makeChart('chartDaily', {
        type: 'line',
        data: { labels: [], datasets: [{ data: [], borderColor: '#f36b21', backgroundColor: 'rgba(243,107,33,0.1)', fill: true, tension: 0.4, pointRadius: 3, pointBackgroundColor: '#f36b21' }]},
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }}, y: { grid: { color: '#21262d' }, beginAtZero: true } } }
    });

    makeChart('chartStatus', donut([], []));
    makeChart('chartGender', donut([], []));
    makeChart('chartEdu', donut([], []));
    makeChart('chartExp', donut([], []));

    makeChart('chartCenters', {
        type: 'bar', data: { labels: [], datasets: [{ data: [], backgroundColor: PALETTE, borderRadius: 6, borderSkipped: false }]},
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { color: '#21262d' }, beginAtZero: true }, y: { grid: { display: false }, ticks: { font: { size: 11 } } } } }
    });

    makeChart('chartJobs', {
        type: 'bar', data: { labels: [], datasets: [{ data: [], backgroundColor: PALETTE, borderRadius: 6, borderSkipped: false }]},
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { color: '#21262d' }, beginAtZero: true }, y: { grid: { display: false }, ticks: { font: { size: 11 } } } } }
    });

    makeChart('chartDistricts', {
        type: 'bar', data: { labels: [], datasets: [{ data: [], backgroundColor: '#58a6ff', borderRadius: 5, borderSkipped: false }]},
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { color: '#21262d' }, beginAtZero: true }, y: { grid: { display: false }, ticks: { font: { size: 10 } } } } }
    });

    makeChart('chartGenderEdu', {
        type: 'bar',
        data: { labels: [], datasets: [] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }, scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, grid: { color: '#21262d' }, beginAtZero: true } } }
    });

    makeChart('chartHourly', {
        type: 'bar', data: { labels: [], datasets: [{ data: [], backgroundColor: '#3fb950', borderRadius: 4, borderSkipped: false }]},
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { font: { size: 10 } } }, y: { grid: { color: '#21262d' }, beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
}

// ── Fetch & Render ──────────────────────────────────────
function render(d) {
    // KPIs
    const k = d.kpi;
    const total = +k.total || 0;
    const attPct = total ? ((+k.attended / total) * 100).toFixed(1) : 0;
    animCount('kTotal',       total);
    animCount('kAttended',    +k.attended);
    animCount('kPending',     +k.pending);
    animCount('kSelected',    +k.selected);
    animCount('kShortlisted', +k.shortlisted);
    animCount('kRejected',    +k.rejected);
    animCount('kMale',        +k.male);
    animCount('kFemale',      +k.female);
    animCount('kExperienced', +k.experienced);
    document.getElementById('kAttPct').textContent = attPct + '% attendance';
    document.getElementById('metaTime').textContent = 'Updated: ' + d.generated_at;

    // Ticker
    if (d.recent && d.recent.length) {
        const ticker = d.recent.map(r =>
            `<span>🆕 <span class="hi">${r.name}</span> (${r.education}, ${r.center}) — ${r.registered_at}</span>`
        ).join('');
        document.getElementById('tickerContent').innerHTML = ticker;
    }

    // Daily trend
    updateChart('chartDaily', d.daily.map(x=>x.label), d.daily.map(x=>+x.value));

    // Status donut
    updateChart('chartStatus', d.status.map(x=>x.label), d.status.map(x=>+x.value));

    // Centers
    updateChart('chartCenters', d.centers.map(x=>x.label), d.centers.map(x=>+x.value));

    // Jobs
    updateChart('chartJobs', d.job_prefs.map(x=>x.label), d.job_prefs.map(x=>+x.value));

    // Education
    updateChart('chartEdu', d.education.map(x=>x.label), d.education.map(x=>+x.value));

    // Gender
    updateChart('chartGender', d.kpi ? ['Male','Female','Other'] : [], [+k.male, +k.female, +k.other_gender]);
    charts['chartGender'].data.datasets[0].backgroundColor = ['#58a6ff','#a371f7','#d29922'];
    charts['chartGender'].update('none');

    // Experience
    updateChart('chartExp', d.experience.map(x=>x.label), d.experience.map(x=>+x.value));

    // Districts
    updateChart('chartDistricts', d.districts.map(x=>x.label), d.districts.map(x=>+x.value));

    // Hourly
    updateChart('chartHourly', d.hourly.map(x=>x.label), d.hourly.map(x=>+x.value));

    // Gender × Education grouped bar
    const geRows = d.gender_edu;
    const eduLabels = [...new Set(geRows.map(r=>r.education))];
    const genders = [...new Set(geRows.map(r=>r.gender))];
    const geDatasets = genders.map((g, gi) => ({
        label: g,
        data: eduLabels.map(edu => {
            const row = geRows.find(r => r.gender === g && r.education === edu);
            return row ? +row.value : 0;
        }),
        backgroundColor: [PALETTE[0], PALETTE[3], PALETTE[4]][gi] || PALETTE[gi],
        borderRadius: 4,
    }));
    charts['chartGenderEdu'].data.labels = eduLabels;
    charts['chartGenderEdu'].data.datasets = geDatasets;
    charts['chartGenderEdu'].update('none');

    // Attendance by center bars
    const attList = document.getElementById('attList');
    attList.innerHTML = d.attendance_center.map(c => {
        const pct = c.total > 0 ? Math.round((+c.attended / +c.total) * 100) : 0;
        return `<li class="att-item">
            <div class="att-label">
                <span>${c.label}</span>
                <span style="color:var(--muted)">${c.attended}/${c.total} (${pct}%)</span>
            </div>
            <div class="att-track"><div class="att-fill" style="width:${pct}%"></div></div>
        </li>`;
    }).join('');

    // Recent table
    const tbody = document.getElementById('recentBody');
    tbody.innerHTML = d.recent.map(r => {
        const gTag = r.gender === 'Male' ? 'tag-m' : r.gender === 'Female' ? 'tag-f' : 'tag-o';
        return `<tr>
            <td><span class="tag tag-reg">${r.reg_id}</span></td>
            <td><strong>${r.name}</strong></td>
            <td>${r.education || '—'}</td>
            <td><span class="tag ${gTag}">${r.gender || '—'}</span></td>
            <td>${r.center || '—'}</td>
            <td style="color:var(--muted);font-family:'JetBrains Mono',monospace;font-size:0.72rem">${r.registered_at}</td>
        </tr>`;
    }).join('');
}

// ── Counter animation ───────────────────────────────────
const counters = {};
function animCount(id, target) {
    const el = document.getElementById(id);
    if (!el) return;
    const start = counters[id] || 0;
    const diff = target - start;
    if (diff === 0) return;
    counters[id] = target;
    const steps = 20, dur = 400;
    let step = 0;
    const t = setInterval(() => {
        step++;
        el.textContent = Math.round(start + (diff * step / steps)).toLocaleString();
        if (step >= steps) clearInterval(t);
    }, dur / steps);
}

// ── Data Fetch ──────────────────────────────────────────
const ANALYTICS_TOKEN = "<?php echo htmlspecialchars($_SESSION['sb_analytics_token'] ?? ''); ?>";
function fetchData() {
    fetch('api_analytics.php?token=' + encodeURIComponent(ANALYTICS_TOKEN) + '&t=' + Date.now())
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            render(d);
            document.getElementById('loadingOverlay').classList.add('hidden');
        } else if (d.error) {
            console.warn('Analytics API:', d.error);
        }
    })
    .catch(err => console.warn('Fetch error:', err));
}

// ── Countdown Ring ──────────────────────────────────────
function startCountdown() {
    if (intervalId) clearInterval(intervalId);
    countdown = REFRESH_SEC;
    const ring = document.getElementById('refreshRing');
    const txt  = document.getElementById('countdownText');

    intervalId = setInterval(() => {
        if (paused) return;
        countdown--;
        const pct = countdown / REFRESH_SEC;
        const offset = circumference * pct;
        ring.style.strokeDashoffset = circumference - offset;
        txt.textContent = countdown + 's';
        if (countdown <= 0) {
            fetchData();
            countdown = REFRESH_SEC;
        }
    }, 1000);
}

// ── Pause / Resume ──────────────────────────────────────
function togglePause() {
    paused = !paused;
    const btn = document.getElementById('btnPause');
    btn.textContent = paused ? '▶ Resume' : '⏸ Pause';
    btn.classList.toggle('active', paused);
}

// ── Fullscreen ──────────────────────────────────────────
function toggleFullscreen() {
    if (!document.fullscreenElement && !document.webkitFullscreenElement) {
        (document.documentElement.requestFullscreen || document.documentElement.webkitRequestFullscreen).call(document.documentElement);
        document.getElementById('btnFullscreen').textContent = '✕ Exit Fullscreen';
    } else {
        (document.exitFullscreen || document.webkitExitFullscreen).call(document);
        document.getElementById('btnFullscreen').textContent = '⛶ Fullscreen';
    }
}

document.addEventListener('fullscreenchange', () => {
    if (!document.fullscreenElement) {
        document.getElementById('btnFullscreen').textContent = '⛶ Fullscreen';
    }
});

// ── Boot ────────────────────────────────────────────────
window.addEventListener('DOMContentLoaded', () => {
    initCharts();
    fetchData();
    startCountdown();
});
</script>
<footer style="margin-top:28px; padding:16px 20px; border-top:1px solid rgba(255,255,255,0.08); text-align:center; font-size:0.8rem; color:#8b949e;">
    &copy; <?php echo date('Y'); ?> <a href="index.php" style="color:#e6edf3; text-decoration:none; font-weight:600;">Saksham Bharti</a>. All Rights Reserved.
    <span style="margin:0 6px; opacity:0.5;">&bull;</span>
    Powered by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" style="color:#f36b21; text-decoration:none; font-weight:600;">Prayogbharti</a> | Research &amp; Development Partner.
</footer>
</body>
</html>
