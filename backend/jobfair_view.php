<?php
// backend/jobfair_view.php
session_start();
require_once 'config/db.php';

$JOB_CATEGORIES = [
    'IT & Computer Services',
    'BPO (Telemarketing)',
    'Sales & Marketing',
    'Customer Support',
    'Front Office',
    'Accounts',
    'Training & Coaching',
    'Health & Hospitality',
    'Beauty',
    'Fashion',
    'Stitching & Tailoring',
    'Housekeeping',
    'Others',
];

if (empty($_SESSION['admin_id'])) {
    header('Location: index.php'); // Redirect to dashboard login
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    echo "Invalid ID";
    exit;
}

// fetch record
$stmt = $pdo->prepare("SELECT * FROM jobfair_registrations WHERE id = ?");
$stmt->execute([$id]);
$rec = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$rec) {
    echo "Record not found.";
    exit;
}

// build QR payload as Key: Value lines (same format as submission)
$text_lines = [
    "Registration ID: " . $rec['id'],
    "Name: " . ($rec['name'] ?? ''),
    "Email: " . ($rec['email'] ?? ''),
    "Phone: " . ($rec['phone'] ?? ''),
    "Father Name: " . ($rec['father_name'] ?? ''),
    "DOB: " . ($rec['dob'] ?? ''),
    "Gender: " . ($rec['gender'] ?? ''),
    "Category: " . ($rec['category'] ?? 'General'),
    "Residential Address: " . ($rec['res_address'] ?? ''),
    "Permanent Address (Aadhaar): " . ($rec['permanent_address'] ?? ''),
    "State: " . ($rec['state'] ?? ''),
    "District: " . ($rec['district'] ?? ''),
    "PIN Code: " . ($rec['pin_code'] ?? ''),
    "Center: " . ($rec['center'] ?? ''),
    "Academic Qualification: " . ($rec['education'] ?? ''),
    "Education Stream: " . ($rec['education_stream'] ?? ''),
    "Additional Qualification: " . ($rec['additional_qualification'] ?? ''),
    "Experienced: " . ($rec['experienced'] ?? ''),
    "Experience Details: " . ($rec['experience_details'] ?? ''),
    "Job Preference 1: " . ($rec['job_pref_1'] ?? ''),
    "Job Preference 2: " . ($rec['job_pref_2'] ?? ''),
    "Job Preference 3: " . ($rec['job_pref_3'] ?? ''),
    "Other Notes: " . ($rec['other_notes'] ?? ''),
    "Referance_By: " . ($rec['reference_by'] ?? ''),
    "Declaration Date: " . ($rec['decl_date'] ?? ''),
    "Declaration Place: " . ($rec['decl_place'] ?? ''),
        "Submission Date: " . ($rec['created_at'] ?? ''),
    // include optional admin fields if present
    "Status: " . ($rec['status'] ?? 'Applied'),
    "Company: " . ($rec['company'] ?? ''),
    "Job Category: " . ($rec['job_category'] ?? ''),
    "Comments: " . ($rec['comments'] ?? '')
];
$qr_payload = implode("\n", $text_lines);

// prepare QR file path in tmp (admin-only)
$tmp_dir = __DIR__ . '/../tmp';
if (!is_dir($tmp_dir)) @mkdir($tmp_dir, 0755, true);
$qr_file = $tmp_dir . "/qr_view_{$id}.png";

// Try phpqrcode lib if available
$qr_generated = false;
$phpqrcode_path = __DIR__ . '/../lib/phpqrcode.php';
if (file_exists($phpqrcode_path)) {
    require_once $phpqrcode_path;
    try {
        QRcode::png($qr_payload, $qr_file, 'L', 4, 2);
        $qr_generated = file_exists($qr_file);
    } catch (Exception $e) {
        error_log("phpqrcode error: " . $e->getMessage());
        $qr_generated = false;
    }
}

// fallback: Google Chart API fetch
if (!$qr_generated) {
    $chart_url = "https://chart.googleapis.com/chart?cht=qr&chs=400x400&chl=" . rawurlencode($qr_payload) . "&chld=L|0";
    $img = @file_get_contents($chart_url);
    if ($img !== false) {
        @file_put_contents($qr_file, $img);
        $qr_generated = file_exists($qr_file);
    }
}

// if still not generated, $qr_generated=false and we'll show the plain text block instead
// build displayable values for template
function h($s){ return htmlspecialchars($s); }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>View Registration #<?php echo (int)$rec['id']; ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Inter',Arial,Helvetica,sans-serif;background:#f4f6f9;margin:0;padding:18px;font-size:0.835rem;color:#344054;line-height:1.45}
    .wrap{max-width:980px;margin:18px auto}
    .card{background:#fff;padding:18px;border-radius:10px;box-shadow:0 2px 12px rgba(0,0,0,.04);border:1px solid #eaecf0}
    .grid{display:grid;grid-template-columns:1fr 320px;gap:18px}
    h2{font-size:1.25rem;font-weight:700;color:#1a2242;margin-top:0;letter-spacing:-0.2px}
    dl{margin:0}
    dt{font-weight:600;color:#475467;margin-top:8px;font-size:0.74rem;text-transform:uppercase;letter-spacing:0.3px}
    dd{margin:2px 0 10px;color:#101828;font-size:0.835rem}
    .qrbox{text-align:center;padding:14px;border:1px solid #eaecf0;border-radius:8px;background:#f8fafc}
    .topbar{display:flex;gap:8px;align-items:center;margin-bottom:14px}
    .btn{display:inline-block;padding:6px 14px;background:#1a2242;color:#fff;border-radius:6px;text-decoration:none;font-size:0.79rem;font-weight:500;transition:0.15s ease}
    .btn:hover{background:#2f3e7a;color:#fff}
    .btn.secondary{background:#64748b}
    .btn.secondary:hover{background:#475467}
    label{display:block;margin-top:8px;font-weight:600;font-size:0.77rem;color:#344054}
    input[type=text], select, textarea{width:100%;padding:6px 8px;border:1px solid #d0d5dd;border-radius:6px;box-sizing:border-box;font-size:0.81rem;color:#101828}
    input[type=text]:focus, select:focus, textarea:focus{border-color:#2f3e7a;outline:none}
    textarea{min-height:80px}
    .small{font-size:0.75rem;color:#667085;margin-top:8px}
    .success{color:#15803d}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="topbar">
      <a class="btn" href="jobfair.php">&larr; Back to Panel</a>
      <a class="btn secondary" href="api_jobfair.php?action=printview&q=&center=&status=&id=<?php echo (int)$rec['id']; ?>" target="_blank">Print</a>
      <div style="margin-left:auto" class="small">Logged in as <?php echo h($_SESSION['admin_username'] ?? 'Admin'); ?></div>
    </div>

    <div class="card">
      <h2>Registration #<?php echo (int)$rec['id']; ?> — <?php echo h($rec['name']); ?></h2>

      <div class="grid">
        <div>
          <dl>
            <dt>Name</dt><dd><?php echo h($rec['name']); ?></dd>

            <dt>Email</dt><dd><?php echo h($rec['email']); ?></dd>

            <dt>Phone</dt><dd><?php echo h($rec['phone']); ?></dd>

            <dt>Father's Name</dt><dd><?php echo h($rec['father_name']); ?></dd>

            <dt>DOB</dt><dd><?php echo h($rec['dob']); ?></dd>

            <dt>Gender</dt><dd><?php echo h($rec['gender'] ?? ''); ?></dd>

            <dt>Category</dt><dd><?php echo h($rec['category'] ?? 'General'); ?></dd>

            <dt>Center</dt><dd><?php echo h($rec['center']); ?></dd>

            <dt>State</dt><dd><?php echo h($rec['state'] ?? ''); ?></dd>

            <dt>District / City</dt><dd><?php echo h($rec['district']); ?></dd>

            <dt>PIN Code</dt><dd><?php echo h($rec['pin_code'] ?? ''); ?></dd>

            <dt>Residential Address</dt><dd><?php echo nl2br(h($rec['res_address'])); ?></dd>

            <dt>Permanent Address (As per Aadhaar Card)</dt><dd><?php echo nl2br(h($rec['permanent_address'] ?? '')); ?></dd>

            <dt>Academic Qualification</dt><dd><?php echo h($rec['education']); ?></dd>

            <dt>Education Stream</dt><dd><?php echo h($rec['education_stream'] ?? ''); ?></dd>

            <dt>Additional Qualification</dt><dd><?php echo h($rec['additional_qualification'] ?? ''); ?></dd>

            <dt>Experienced</dt><dd><?php echo h($rec['experienced']); ?></dd>

            <dt>Experience Details</dt><dd><?php echo nl2br(h($rec['experience_details'])); ?></dd>

            <dt>Job Preferences</dt>
            <dd>
              1) <?php echo h($rec['job_pref_1']); ?><br>
              2) <?php echo h($rec['job_pref_2']); ?><br>
              3) <?php echo h($rec['job_pref_3']); ?>
            </dd>

            <dt>Other Notes</dt><dd><?php echo nl2br(h($rec['other_notes'])); ?></dd>

            <dt>Declaration Date & Place</dt><dd><?php echo h($rec['decl_date']); ?> — <?php echo h($rec['decl_place']); ?></dd>


            <dt>Submission Date</dt><dd><?php echo h($rec['created_at']); ?></dd>
          </dl>
                  </div>
                  <!-- BEGIN: Status History panel -->
<div style="margin-top:14px" class="card">
  <h3>Status History</h3>
  <p class="small">Add multiple status/company/job-category entries. Each row is recorded and timestamped.</p>

  <div id="historyList" style="margin-bottom:12px">
    <!-- populated by JS -->
  </div>

  <div id="historyNewRows">
    <!-- dynamic new rows will be appended here -->
  </div>

  <div style="margin-top:8px">
    <button id="btnAddHistRow" class="btn">+ Add Row</button>
  </div>
</div>

<script>
(function(){
  const API = 'api_jobfair.php';
  const regId = <?php echo (int)$rec['id']; ?>;
  const historyList = document.getElementById('historyList');
  const historyNewRows = document.getElementById('historyNewRows');
  const btnAdd = document.getElementById('btnAddHistRow');

  function renderHistoryRow(r) {
    const div = document.createElement('div');
    div.className = 'card';
    div.style.marginBottom = '8px';
    div.innerHTML = `
      <div style="display:flex;gap:8px;align-items:flex-start;">
        <div style="flex:1">
          <div style="font-size:13px;color:#666">Status</div>
          <div style="margin-top:6px;font-weight:600">${escapeHtml(r.status ?? '') || '<span style="color:#666">—</span>'}</div>
          <div style="margin-top:8px;font-size:12px;color:#444"><strong>Company:</strong> ${escapeHtml(r.company ?? '')}</div>
          <div style="margin-top:6px;font-size:12px;color:#444"><strong>Job Category:</strong> ${escapeHtml(r.job_category ?? '')}</div>
          <div style="margin-top:6px;font-size:12px;color:#444"><strong>Comments:</strong><div style="margin-top:6px">${escapeHtml(r.comments ?? '')}</div></div>
        </div>
        <div style="min-width:150px;text-align:right">
          <div class="small">By: ${escapeHtml(r.changed_by ?? '')}</div>
          <div class="small">${r.created_at ?? ''}</div>
          <div style="margin-top:8px"><button class="btn btnDel" data-id="${r.id}">Delete</button></div>
        </div>
      </div>
    `;
    return div;
  }

  function loadHistory(){
    historyList.innerHTML = '<div class="small">Loading history…</div>';
    const fd = new FormData();
    fd.append('action','history_list');
    fd.append('reg_id', regId);
    fetch(API, {method:'POST', body: fd, credentials:'same-origin'})
      .then(r => r.json())
      .then(j => {
        historyList.innerHTML = '';
        if (j.error) {
          historyList.innerHTML = '<div class="small" style="color:#b00020">Failed load history</div>';
          return;
        }
        if (!j.rows || !j.rows.length) {
          historyList.innerHTML = '<div class="small">No history yet.</div>';
          return;
        }
        j.rows.forEach(row => historyList.appendChild(renderHistoryRow(row)));
        // attach delete handlers
        historyList.querySelectorAll('.btnDel').forEach(b => {
          b.addEventListener('click', function(){
            if (!confirm('Delete this history entry?')) return;
            const hid = this.dataset.id;
            const fd2 = new FormData(); fd2.append('action','history_delete'); fd2.append('hist_id', hid);
            fetch(API, {method:'POST', body:fd2, credentials:'same-origin'}).then(r=>r.json()).then(j=>{
              if (j.success) loadHistory(); else alert('Delete failed: ' + (j.error||j.message||'unknown'));
            });
          });
        });
      }).catch(e => {
        console.error(e); historyList.innerHTML = '<div class="small" style="color:#b00020">Error loading history</div>';
      });
  }

  function makeNewRowElement() {
    const container = document.createElement('div');
    container.className = 'card';
    container.style.marginBottom = '8px';
    container.innerHTML = `
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
        <div>
          <label style="display:block;font-weight:600">Status</label>
          <select class="h_status" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc">
            <option value="">-- select --</option>
            <option>Registered</option>
            <option>Shortlisted</option>
            <option>Selected</option>
            <option>Try Again</option>
            <option>Attended</option>
          </select>
        </div>
        <div>
          <label style="display:block;font-weight:600">Company</label>
          <input type="text" class="h_company" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc" placeholder="Company name (optional)">
        </div>
        <div style="grid-column:1 / -1">
          <label style="display:block;font-weight:600">Job Category</label>
          <input type="text" class="h_jobcat" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc" placeholder="e.g. Sales">
        </div>
        <div style="grid-column:1 / -1">
          <label style="display:block;font-weight:600">Comments</label>
          <textarea class="h_comments" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc" rows="2" placeholder="Comments (optional)"></textarea>
        </div>
      </div>
      <div style="margin-top:8px;text-align:right">
        <button class="btn btnSaveHist">Save</button>
        <button class="btn btnCancelHist" style="background:#6c757d;margin-left:6px">Cancel</button>
      </div>
    `;

    // save handler
    container.querySelector('.btnSaveHist').addEventListener('click', function(){
      const status = container.querySelector('.h_status').value;
      const company = container.querySelector('.h_company').value;
      const jobcat = container.querySelector('.h_jobcat').value;
      const comments = container.querySelector('.h_comments').value;
      const fd = new FormData();
      fd.append('action','history_add');
      fd.append('reg_id', regId);
      fd.append('status', status);
      fd.append('company', company);
      fd.append('job_category', jobcat);
      fd.append('comments', comments);
      fetch(API, {method:'POST', body: fd, credentials: 'same-origin'}).then(r=>r.json()).then(j=>{
        if (j.success) {
          // clear new rows and reload history
          container.remove();
          loadHistory();
        } else {
          alert('Save failed: ' + (j.error||j.message||'unknown'));
        }
      }).catch(e=>{ console.error(e); alert('Save failed'); });
    });

    container.querySelector('.btnCancelHist').addEventListener('click', function(){
      container.remove();
    });

    return container;
  }

  btnAdd.addEventListener('click', function(e){
    e.preventDefault();
    if (!window.isAttended) {
        alert('Please mark this candidate as Attended in the main Admin Panel to add history.');
        return;
    }
    // append a new row to historyNewRows
    historyNewRows.appendChild(makeNewRowElement());
    // scroll into view
    historyNewRows.lastElementChild.scrollIntoView({behavior:'smooth', block:'center'});
  });

  // initial load
  loadHistory();
  
  // Disable button visually if not attended
  if (!window.isAttended) {
      btnAdd.disabled = true;
      btnAdd.style.opacity = '0.5';
      btnAdd.title = 'Mark attendance first';
  }

  // helper escape
  function escapeHtml(s){ if (!s && s !== 0) return ''; return String(s).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;'); }
})();
</script>
<!-- END: Status History panel -->


        <div>
          <div class="qrbox card">
            <?php if ($qr_generated && file_exists($qr_file)): ?>
              <!-- Display QR image stored in tmp (path relative to webroot). We expose via ../tmp/ -->
              <img src="<?php echo h('../tmp/' . basename($qr_file)); ?>" alt="QR code" style="max-width:100%;height:auto;border:1px solid #ddd;padding:6px;background:#fff;">
              <p class="small">Scan to view registration details as plain text.</p>
            <?php else: ?>
              <p class="small">QR currently not available as an image. You can copy the text below and generate a QR with any tool if required.</p>
              <pre style="white-space:pre-wrap;background:#f8f9fb;padding:10px;border-radius:6px;border:1px solid #eee;"><?php echo h($qr_payload); ?></pre>
            <?php endif; ?>
          </div>

          <div style="margin-top:12px" class="card">
            <?php 
              $isAttended = !empty($rec['attended']) && $rec['attended'] == 1;
              $disabledAttr = $isAttended ? '' : 'disabled';
            ?>
            
            <?php if (!$isAttended): ?>
              <div style="background:#fff3cd;color:#856404;padding:10px;border-radius:6px;margin-bottom:12px;border:1px solid #ffeeba;">
                <strong>Note:</strong> You must mark this candidate as <em>Attended</em> in the Admin Panel main list before editing details or history.
              </div>
            <?php endif; ?>

            <label for="status">Status</label>
            <select id="status" <?php echo $disabledAttr; ?>>
              <?php
                $STATUS_OPTIONS = ['Shortlisted','Selected','Try Again'];
                $cur = $rec['status'] ?? 'Applied';
                foreach ($STATUS_OPTIONS as $opt) {
                    echo '<option'.($cur==$opt?' selected':'').'>'.h($opt).'</option>';
                }
              ?>
            </select>

            <label for="company">Assign Company</label>
            <input type="text" id="company" value="<?php echo h($rec['company'] ?? ''); ?>" placeholder="Type company name or add new" <?php echo $disabledAttr; ?>>

         <label for="job_category">Job Category</label>
            <select id="job_category" <?php echo $disabledAttr; ?>>
              <option value="">-- Select Job Category --</option>
              <?php foreach ($JOB_CATEGORIES as $jc): ?>
                <option value="<?php echo h($jc); ?>" <?php echo (($rec['job_category'] ?? '') === $jc) ? 'selected' : ''; ?>>
                  <?php echo h($jc); ?>
                </option>
              <?php endforeach; ?>
            </select>
            <label for="comments">Comments</label>
            <textarea id="comments" <?php echo $disabledAttr; ?>><?php echo h($rec['comments'] ?? ''); ?></textarea>

            <div style="margin-top:10px;display:flex;gap:8px;">
              <button id="btnSave" class="btn" <?php echo $disabledAttr; ?>>Save Changes</button>
              <button id="btnRefresh" class="btn secondary">Refresh</button>
            </div>

            <div id="msg" style="margin-top:8px"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Pass attended status to JS -->
  <script>window.isAttended = <?php echo $isAttended ? 'true' : 'false'; ?>;</script>

<script>
function postUpdate(field, value) {
  const fd = new FormData();
  fd.append('action','update');
  fd.append('id', <?php echo (int)$rec['id']; ?>);
  fd.append('field', field);
  fd.append('value', value);

  return fetch('admin_api.php', {method:'POST', body: fd})
    .then(r => r.json());
}

document.getElementById('btnSave').addEventListener('click', function(){
  const status = document.getElementById('status').value;
  const company = document.getElementById('company').value;
  const jobcat = document.getElementById('job_category').value;
  const comments = document.getElementById('comments').value;
  const msg = document.getElementById('msg');
  msg.textContent = 'Saving...';
  // update sequentially (could be parallel)
  postUpdate('status', status)
    .then(()=> postUpdate('company', company))
    .then(()=> postUpdate('job_category', jobcat))
    .then(()=> postUpdate('comments', comments))
    .then(res=>{
      msg.innerHTML = '<span class="success">Saved successfully.</span>';
    }).catch(err=>{
      console.error(err);
      msg.innerHTML = '<span style="color:#b00020">Save failed.</span>';
    });
});

document.getElementById('btnRefresh').addEventListener('click', function(){
  location.reload();
});
</script>
<div class="wrap" style="margin-top:18px;padding-top:12px;border-top:1px solid #eaecf0;text-align:center;font-size:0.78rem;color:#667085;">
  &copy; <?php echo date('Y'); ?> <a href="../index.php" style="color:#101828;text-decoration:none;font-weight:600;">Saksham Bharti</a>. All Rights Reserved. &bull; Powered by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" style="color:#2f3e7a;text-decoration:none;font-weight:600;">Prayogbharti</a> | Research &amp; Development Partner.
</div>
</body>
</html>
