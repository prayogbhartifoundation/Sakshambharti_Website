<?php
// backend/jobfair.php
require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/jobfair_settings_helper.php';

$jf_settings = get_jobfair_settings();
$jf_wa_tpl = get_jobfair_template('candidate_whatsapp_msg');
$jf_wa_body = $jf_wa_tpl && !empty($jf_wa_tpl['body_content']) ? $jf_wa_tpl['body_content'] : "Hello {name},\n\nThis is Saksham Bharti regarding your registration (ID: {registration_id}) for {event_name} on {event_date}.\n\nThank you for joining the job fair!\n\nRegards,\nSaksham Bharti Team";

$STATUSES = ['Shortlisted','Selected','Try Again'];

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
?>
<style>
    /* Compact enterprise typography and best-fit aesthetic */
    .jobfair-panel-scope {
        font-size: 0.835rem;
        color: #344054;
        line-height: 1.45;
    }
    .jobfair-panel-scope h2, .jobfair-panel-scope .page-header-title {
        font-size: 1.3rem !important;
        letter-spacing: -0.2px;
    }
    .jobfair-panel-scope .btn {
        font-size: 0.79rem;
        padding: 0.36rem 0.75rem;
        font-weight: 500;
        border-radius: 6px;
        line-height: 1.35;
    }
    .jobfair-panel-scope .btn-sm {
        font-size: 0.73rem;
        padding: 0.24rem 0.55rem;
    }
    .jobfair-panel-scope .form-control,
    .jobfair-panel-scope .form-select {
        font-size: 0.81rem;
        padding: 0.36rem 0.65rem;
        border-radius: 6px;
        border-color: #d0d5dd;
        color: #101828;
    }
    .jobfair-panel-scope .form-control:focus,
    .jobfair-panel-scope .form-select:focus {
        border-color: #2f3e7a;
        box-shadow: 0 0 0 3px rgba(47, 62, 122, 0.12);
    }
    .jobfair-card {background:#fff;padding:14px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,.05)}
    .jobfair-table {width:100%;border-collapse:collapse}
    .jobfair-table th {
        font-size: 0.73rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475467;
        background: #f8fafc;
        padding: 8px 10px;
        border-bottom: 1px solid #eaecf0;
        text-align: left;
    }
    .jobfair-table td {
        padding: 7px 10px;
        border-bottom: 1px solid #f2f4f7;
        font-size: 0.79rem;
        vertical-align: middle;
    }
    .small-text {font-size:0.73rem;color:#667085}
    .status_sel, .jobcat_sel, .company_input {
        padding: 3px 6px;
        border: 1px solid #d0d5dd;
        border-radius: 5px;
        font-size: 0.78rem;
        color: #101828;
        background-color: #fff;
    }
    .status_sel:focus, .jobcat_sel:focus, .company_input:focus {
        border-color: #2f3e7a;
        outline: none;
    }
    .comment_box {
        width: 100%;
        height: 38px;
        padding: 4px 6px;
        border: 1px solid #d0d5dd;
        border-radius: 5px;
        font-size: 0.78rem;
        resize: vertical;
    }
    .company_save, .comment_save {
        font-size: 0.72rem;
        padding: 2px 7px;
        margin-top: 2px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        background: #f8fafc;
        color: #344054;
    }
    .company_save:hover, .comment_save:hover {
        background: #e2e8f0;
    }
    .spinner{display:none}
    .selected-row{background:#f7fff7}
    .history-row { background:#fbfbfd; }
    .history-panel { padding:10px 12px; border-top:1px solid #eaecf0; display:flex; gap:12px; align-items:flex-start; font-size: 0.78rem; }
    .hist-col { flex:1; min-width:0; }
    .hist-actions { min-width:200px; text-align:right; }
    .hist-entry { padding:6px 8px; border:1px solid #eaecf0; border-radius:6px; margin-bottom:6px; background:#fff; font-size: 0.76rem; }
    .hist-new { padding:6px 8px; border:1px dashed #cbd5e1; border-radius:6px; margin-top:6px; background:#fff; font-size: 0.76rem; }
    .stats-box{background:#fff;padding:8px 12px;border-radius:6px;box-shadow:0 2px 8px rgba(0,0,0,.03);min-width:130px; font-size: 0.8rem;}
</style>

<div class="jobfair-panel-scope">

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="fw-bold text-primary mb-0 page-header-title">Job Fair Registrations</h2>
    <div class="d-flex gap-2">
        <a href="jobfair_settings.php" class="btn btn-outline-primary"><i class="fas fa-sliders-h me-1"></i> Job Fair Settings &amp; Notifications</a>
        <a href="company_list.php" class="btn btn-outline-secondary"><i class="fas fa-building me-1"></i> Companies</a>
    </div>
</div>
  <div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">
      <div class="d-flex gap-3 align-items-start flex-wrap mb-4">
        <div class="flex-grow-1" style="min-width:320px;">
          <div class="input-group">
            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
            <input id="q" class="form-control border-start-0 ps-0" placeholder="Search by Reg ID, Name, Phone, Aadhaar, Status..." autofocus>
            <select id="filter_year" class="form-select" style="max-width: 110px;">
              <option value="">Year</option>
              <option value="2026">2026</option>
              <option value="2025">2025</option>
              <option value="2024">2024</option>
            </select>
            <select id="filter_month" class="form-select" style="max-width: 120px;">
              <option value="">Month</option>
              <option value="1">Jan</option><option value="2">Feb</option><option value="3">Mar</option>
              <option value="4">Apr</option><option value="5">May</option><option value="6">Jun</option>
              <option value="7">Jul</option><option value="8">Aug</option><option value="9">Sep</option>
              <option value="10">Oct</option><option value="11">Nov</option><option value="12">Dec</option>
            </select>
            <button class="btn btn-primary" id="btnSearch"><i class="fas fa-search me-1"></i> Search</button>
            <button class="btn btn-outline-secondary" id="btnRefresh" title="Refresh List"><i class="fas fa-sync-alt me-1"></i> Refresh</button>
          </div>
          <!-- Batch Quick Filters -->
          <div class="d-flex gap-2 mt-2 align-items-center flex-wrap">
            <span class="text-muted small fw-semibold">Quick Filter:</span>
            <button class="btn btn-sm btn-outline-secondary batch-btn active" data-batch=""><i class="fas fa-list me-1"></i> All Records</button>
            <button class="btn btn-sm btn-outline-success batch-btn" data-batch="today">
              <i class="fas fa-check-circle me-1"></i> Today's Registrations <span class="badge bg-success ms-1" id="batchCountToday"></span>
            </button>
          </div>
        </div>

        <!-- Compact Summary & Actions Bar -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 mb-3 p-2 bg-light rounded-3 border">
            <div class="d-flex align-items-center gap-3">
                <div id="stat_total" class="fw-bold text-dark small"></div>
                <div id="stat_status" class="d-none"></div>
                <a href="index.php" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
                    <i class="fas fa-chart-line me-1"></i> View Analytics Dashboard &rarr;
                </a>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-success shadow-sm" id="btnExportCSV"><i class="fas fa-file-csv me-1"></i> Export CSV</button>
                <button class="btn btn-sm btn-danger shadow-sm" id="btnExportPDF"><i class="fas fa-file-pdf me-1"></i> Export PDF</button>
            </div>
        </div>
      </div>

      <div class="table-responsive" style="max-height: 75vh;">
        <table class="table table-hover align-middle jobfair-table" id="dataTable">
          <thead class="table-light sticky-top">
            <tr>
              <th>Reg. ID</th>
              <th>Attendance</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Education Stream</th>
              <th>Center</th>
              <th>Reference By</th>
              <th>Job Prefs</th>
              <th>Status</th>
              <th>Assign Company</th>
              <th>Assign Job Category</th>
              <th>Comments</th>
              <th>Submitted</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tbody">
            <!-- filled by AJAX -->
          </tbody>
        </table>
      </div>

      <div class="d-flex gap-2 align-items-center mt-3 p-3 bg-light rounded">
        <div style="display:none;">
          <select id="bulk_status" class="form-select" style="max-width: 200px;">
            <option value="">Bulk change status...</option>
            <?php foreach($STATUSES as $s): ?><option><?=htmlspecialchars($s)?></option><?php endforeach; ?>
          </select>
          <button class="btn btn-primary" id="btnBulkUpdate">Apply</button>
        </div>
        <div class="text-muted small ms-auto">Showing up to 1000 recent registrations.</div>
      </div>
    </div>
  </div>
</div> <!-- end .jobfair-panel-scope -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
        function normalizePhone(phone) {
          if (!phone) return '';
          // remove spaces, +, -, ()
          let p = phone.replace(/[^\d]/g, '');
          // if Indian number without country code
          if (p.length === 10) p = '91' + p;
          return p;
        }

        const WA_TEMPLATE = <?php echo json_encode($jf_wa_body, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
        const EVENT_NAME = <?php echo json_encode($jf_settings['event_name'] ?? 'Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027'); ?>;
        const EVENT_DATE = <?php echo json_encode($jf_settings['event_date_formatted'] ?: ($jf_settings['event_date'] ?? '')); ?>;
        const EVENT_TIME = <?php echo json_encode($jf_settings['event_time'] ?? ''); ?>;
        const WA_ENABLED = <?php echo (int)($jf_settings['enable_whatsapp_links'] ?? 1); ?>;
        
        function buildWhatsAppLink(phone, name, regId, center = '') {
          if (!WA_ENABLED) return '#';
          const p = normalizePhone(phone);
          if (!p) return '#';
        
          let msg = WA_TEMPLATE
            .replace(/{name}/g, name || '')
            .replace(/{registration_id}/g, regId || '')
            .replace(/{event_name}/g, EVENT_NAME)
            .replace(/{event_date}/g, EVENT_DATE)
            .replace(/{event_time}/g, EVENT_TIME)
            .replace(/{center}/g, center || '');
        
          return 'https://wa.me/' + p + '?text=' + encodeURIComponent(msg);
        }

const API = 'api_jobfair.php';
const JOB_CATEGORIES = <?php echo json_encode($JOB_CATEGORIES, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;

document.addEventListener('DOMContentLoaded', ()=> {
  const tbody = document.getElementById('tbody');
  const q = document.getElementById('q');

  let currentBatch = '';

  function fetchData(){
    const params = new URLSearchParams();
    params.set('action', 'list');
    const qval = (q.value || '').trim();

    // Search by registration_id (SB format) or universal text
    if (/^SB\d+/i.test(qval)) {
      params.set('reg_id', qval);
      params.set('q', '');
    } else {
      params.set('q', qval);
    }

    // Batch filter (overrides year/month)
    if (currentBatch) {
      params.set('batch', currentBatch);
    } else {
      const yearVal = document.getElementById('filter_year').value;
      if (yearVal) params.set('year', yearVal);
      const monthVal = document.getElementById('filter_month').value;
      if (monthVal) params.set('month', monthVal);
    }

    fetch(API, {
      method: 'POST',
      body: params,
      credentials: 'same-origin'
    })
    .then(async (resp) => {
      if (!resp.ok) {
        const txt = await resp.text().catch(()=>'(no body)');
        throw new Error('Server returned status ' + resp.status + ': ' + txt);
      }
      const text = await resp.text();
      try { return JSON.parse(text); } catch (e) { throw new Error('Invalid JSON: ' + text); }
    })
    .then(data => {
      if (data.error) {
        alert('Error: ' + (data.message || 'Unknown'));
        return;
      }
      tbody.innerHTML = '';
      data.rows.forEach(r=>{
        const tr = document.createElement('tr');
        tr.dataset.id = r.id;

        // build job category options from JOB_CATEGORIES - **BLANK BY DEFAULT**
        const jobcatOptions = '<option value="">— Select Category —</option>' +
          JOB_CATEGORIES.map(c => `<option value="${escapeAttr(c)}"${(r.job_category==c)?' selected':''}>${escapeHtml(c)}</option>`).join('') + 
          '<option value="Other">Other</option>';


        // status select: default blank when new registration (r.status empty)
        const statusOptions = ['Select Status', 'Shortlisted','Selected','Try Again']
          .map(s => {
            const val = escapeAttr(s);
            const label = s === '' ? '—' : escapeHtml(s);
            const sel = ( (!r.status && s==='') || (r.status==s) ) ? ' selected' : '';
            return `<option value="${val}"${sel}>${label}</option>`;
          }).join('');

        const isAttended = (r.attended && Number(r.attended) === 1);
        const disabledAttr = isAttended ? '' : 'disabled';
        const disabledClass = isAttended ? '' : ' disabled-input'; // Optional styling class

        tr.innerHTML = `
          <td><span class="badge bg-secondary" style="font-size:0.7rem;font-family:monospace;">${r.registration_id || r.id}</span></td>
          <td style="text-align:center">
        <input class="attended_cb" type="checkbox" data-id="${r.id}" 
         ${r.attended && Number(r.attended) ? 'checked disabled' : ''} 
         title="${r.attended && Number(r.attended) ? 'Attendance marked (cannot be changed)' : 'Mark attendance'}">
            </td>

          <td>${escapeHtml(r.name)}</td>
          <td>${escapeHtml(r.email)}</td>
          <td>
              <a href="${buildWhatsAppLink(r.phone, r.name, r.id, r.center)}"
                 target="_blank"
                 style="color:#2d4c9d;font-weight:600;text-decoration:underline">
                 ${escapeHtml(r.phone)}
              </a>
            </td>
          <td>${escapeHtml(r.education_stream ?? '')}</td>
          <td>${escapeHtml(r.center)}</td>
          <td>${escapeHtml(r.reference_by ?? '')}</td>
          <td>${escapeHtml(r.job_pref_1)} / ${escapeHtml(r.job_pref_2)} / ${escapeHtml(r.job_pref_3)}</td>
          <td>
            <select class="status_sel" ${disabledAttr}>${statusOptions}</select>
          </td>
          <td>
            <input class="company_input" type="text" value="${escapeAttr(r.company||'')}" placeholder="Add company" ${disabledAttr}>
            <button class="btn company_save" ${disabledAttr}>Save</button>
          </td>
          <td>
            <select class="jobcat_sel" ${disabledAttr}>${jobcatOptions}</select>
          </td>
          <td>
            <textarea class="comment_box" ${disabledAttr}>${escapeAttr(r.comments||'')}</textarea>
            <div><button class="btn comment_save" ${disabledAttr}>Save</button></div>
          </td>
          <td>${r.created_at}</td>
          <td>
            <button class="btn btn-sm btn-outline-primary btnHistory" data-id="${r.id}">History</button>
            <button class="btn btn-sm btn-outline-secondary btnView">View</button>
          </td>
        `;
        // Store attendance for history panel usage
        tr.dataset.attended = isAttended ? '1' : '0';
        tbody.appendChild(tr);
      });

      attachRowHandlers();

        // attended checkboxes handlers - **IRREVERSIBLE ONCE MARKED**
        document.querySelectorAll('.attended_cb').forEach(cb=>{
          cb.addEventListener('change', function(e){
            // **PREVENT UNCHECKING IF ALREADY ATTENDED**
            if (this.checked === false && this.dataset.wasAttended === '1') {
              this.checked = true; // Force re-check
              alert('Attendance cannot be unmarked once recorded!');
              return;
            }
            
            const tr = this.closest('tr'), id = tr.dataset.id;
            const val = this.checked ? '1' : '0';
            
            // **MARK AS IRREVERSIBLE AFTER CHECKING**
            if (this.checked) {
              this.dataset.wasAttended = '1';
              this.disabled = true; // **DISABLE CHECKBOX**
              this.title = 'Attendance marked (cannot be changed)';
              
              // Enable other inputs in this row
              tr.querySelectorAll('input:not(.attended_cb), select, textarea, button').forEach(el => {
                 // don't enable things that should stay disabled or aren't part of the editable set
                 if (el.classList.contains('rowchk')) return;
                 el.disabled = false;
              });
              tr.dataset.attended = '1'; 
            }
            
            updateField(id, 'attended', val);
            // refresh stats after a short delay
            setTimeout(()=>fetchData(), 300);
          });
        });


      // update stats UI — show only Shortlisted / Selected / Try Again and attended count
      if (data.stats) {
        const total = data.stats.total || 0;
        const attended = data.stats.attended_count || 0;
        document.getElementById('stat_total').innerHTML = `${total} <span style="font-size:12px;color:#666;margin-left:10px">Attended: <strong style="color:#2d4c9d">${attended}</strong></span>`;

        const sc = data.stats.status_counts || {};
        const statusOrder = ['Shortlisted', 'Selected', 'Try Again'];
        const parts = [];
        statusOrder.forEach(s => {
          const cnt = sc[s] ? Number(sc[s]) : 0;
          if (cnt > 0) parts.push(`${s}: ${cnt}`);
        });
        document.getElementById('stat_status').textContent = parts.length ? parts.join(' · ') : 'No interview statuses yet';
      }

    })
    .catch(e => {
      console.error('Fetch/list error:', e);
      alert('Failed to fetch data: ' + (e.message || e));
    });
  }

  function attachRowHandlers(){
    document.querySelectorAll('.status_sel').forEach(el=>{
      el.addEventListener('change', function(){
        const tr = this.closest('tr'), id=tr.dataset.id, val=this.value;
        updateField(id, 'status', val);
      });
    });
    document.querySelectorAll('.company_save').forEach(btn=>{
      btn.addEventListener('click', function(){
        const tr=this.closest('tr'), id=tr.dataset.id;
        const val = tr.querySelector('.company_input').value;
        updateField(id, 'company', val);
      });
    });
    document.querySelectorAll('.comment_save').forEach(btn=>{
      btn.addEventListener('click', function(){
        const tr=this.closest('tr'), id=tr.dataset.id;
        const val = tr.querySelector('.comment_box').value;
        updateField(id, 'comments', val);
      });
    });
    document.querySelectorAll('.jobcat_sel').forEach(sel=>{
      sel.addEventListener('change', function(){
        const tr=this.closest('tr'), id=tr.dataset.id;
        updateField(id, 'job_category', this.value);
      });
    });
    document.querySelectorAll('.btnView').forEach(b=>{
      b.addEventListener('click', function(){
        const id=this.closest('tr').dataset.id;
        window.open('jobfair_view.php?id='+id, '_blank');
      });
    });
    // History buttons are handled by document click listener in the inline history script
  }

  function updateField(id, field, value){
    const params = new URLSearchParams();
    params.set('action','update');
    params.set('id', id);
    params.set('field', field);
    params.set('value', value);
    return fetch(API, {method:'POST', body: params, credentials: 'same-origin'})
      .then(r=>r.json())
      .then(j=>{
        if (j.success || (j.success === undefined && !j.error)) {
          const tr = document.querySelector('tr[data-id="'+id+'"]');
          if (tr) {
            tr.classList.add('selected-row');
            setTimeout(()=>tr.classList.remove('selected-row'), 900);
          }
        } else {
          alert('Update failed: '+(j.error||j.message||'unknown'));
        }
        return j;
      }).catch(e=>{
        console.error(e);
        alert('Update failed');
        throw e;
      });
  }

  // bulk update
  document.getElementById('btnBulkUpdate').addEventListener('click', ()=>{
    const status = document.getElementById('bulk_status').value;
    if (!status) return alert('Choose status to set');
    const checks = Array.from(document.querySelectorAll('.rowchk:checked')).map(i=>i.dataset.id);
    if (!checks.length) return alert('Select at least one row');
    const params = new URLSearchParams();
    params.set('action','bulk_update');
    params.set('ids', checks.join(','));
    params.set('field','status');
    params.set('value', status);
    fetch(API, {method:'POST', body: params, credentials: 'same-origin'})
      .then(r=>r.json()).then(j=>{
        if (j.success) fetchData(); else alert('Bulk update failed: ' + (j.error || j.message || 'unknown'));
      }).catch(e=>{ console.error(e); alert('Bulk update failed'); });
  });

  document.getElementById('btnSearch').addEventListener('click', () => { fetchData(); fetchStats(); });
  document.getElementById('filter_year').addEventListener('change', () => { fetchData(); fetchStats(); });
  document.getElementById('filter_month').addEventListener('change', () => { fetchData(); fetchStats(); });
  document.getElementById('btnRefresh').addEventListener('click', () => { fetchData(); fetchStats(); });
  // q.addEventListener('keyup', ()=>{ setTimeout(fetchData, 350);});
  // Search on Enter key
  q.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      fetchData();
    }
  });

  // Batch filter buttons
  document.querySelectorAll('.batch-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.batch-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      currentBatch = this.dataset.batch;
      // clear year/month dropdowns when using batch filter
      if (currentBatch) {
        document.getElementById('filter_year').value = '';
        document.getElementById('filter_month').value = '';
      }
      fetchData();
      fetchStats();
    });
  });

  // Load batch counts for the badge labels
  function loadBatchCounts() {
    const fd2 = new URLSearchParams({action:'list', batch:'today'});
    fetch(API, {method:'POST', body:fd2, credentials:'same-origin'})
      .then(r=>r.json()).then(d=>{
        const el = document.getElementById('batchCountToday');
        if (el && d.rows) el.textContent = d.rows.length;
      });
  }
  loadBatchCounts();

  const selectAll = document.getElementById('selectAll');
  if (selectAll) {
    selectAll.addEventListener('change', function(){
      document.querySelectorAll('.rowchk').forEach(ch=>ch.checked = this.checked);
    });
  }

  // Export CSV
  document.getElementById('btnExportCSV').addEventListener('click', ()=>{
    const params = new URLSearchParams();
    params.set('action','export_csv');
    params.set('q', q.value || '');
    const yearVal = document.getElementById('filter_year').value;
    if (yearVal) params.set('year', yearVal);
    const monthVal = document.getElementById('filter_month').value;
    if (monthVal) params.set('month', monthVal);
    window.location = API + '?' + params.toString();
  });

  // Export PDF (print-friendly)
  document.getElementById('btnExportPDF').addEventListener('click', ()=>{
    const params = new URLSearchParams();
    params.set('q', q.value || '');
    const yearVal = document.getElementById('filter_year').value;
    if (yearVal) params.set('year', yearVal);
    const monthVal = document.getElementById('filter_month').value;
    if (monthVal) params.set('month', monthVal);
    window.open(API + '?action=printview&' + params.toString(), '_blank');
  });

  // initial load
  fetchData();
  fetchStats();
});

function fetchStats() {
    // Full analytics charts moved to the Executive Analytics Dashboard (index.php)
}
function renderCharts(data) {}

// helpers
function escapeHtml(s){ if (!s && s !== 0) return ''; return String(s).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;');}
function escapeAttr(s){ if (!s && s !== 0) return ''; return String(s).replaceAll('"','&quot;').replaceAll("'",'&#39;');}

/* Inline history panel (opens below a candidate row) */
(function(){
  const API = 'admin_api.php';
  let openRowId = null; // currently opened registration id
  let openPanelTr = null;

  // helper to create the inline panel node
  function makeHistoryPanel(reg) {
    const panelWrap = document.createElement('tr');
    panelWrap.className = 'history-row';
    panelWrap.dataset.regid = reg.id;
    const td = document.createElement('td');
    td.colSpan = 15; // adjust if your table column count differs
    td.style.padding = '12px';

    // build inner HTML
    td.innerHTML = `
      <div class="history-panel">
        <div class="hist-col">
          <div id="hist_list_${reg.id}">Loading history...</div>
          <div id="hist_new_${reg.id}" class="hist-new"></div>
        </div>
        <div class="hist-actions">
          <div style="margin-bottom:8px;">
            <button class="hist-btn" id="hist_add_${reg.id}">+ Add Row</button>
            <button class="hist-btn secondary" id="hist_close_${reg.id}">Close</button>
          </div>
          <div style="font-size:13px;color:#666">Registration: <strong>${reg.id}</strong></div>
          <div style="font-size:13px;color:#666">Name: <strong>${escapeHtml(reg.name || '')}</strong></div>
        </div>
      </div>
    `;
    panelWrap.appendChild(td);
    return panelWrap;
  }

  // fetch and render history list for reg id
  function loadHistory(regId, panelTr, regRowData) {
    const listDiv = panelTr.querySelector(`#hist_list_${regId}`);
    const newDiv = panelTr.querySelector(`#hist_new_${regId}`);
    listDiv.innerHTML = '<div class="small">Loading history…</div>';
    newDiv.innerHTML = '';

    const fd = new FormData();
    fd.append('action','history_list');
    fd.append('reg_id', regId);
    fetch(API, {method:'POST', body: fd, credentials:'same-origin'})
      .then(r=>r.json()).then(j=>{
        if (j.error) { listDiv.innerHTML = '<div style="color:#b00020">Failed to load history</div>'; return; }
        const rows = j.rows || [];
        if (!rows.length) { listDiv.innerHTML = '<div class="small">No history yet.</div>'; }
        else {
          listDiv.innerHTML = '';
          rows.forEach(hr=>{
            const d = document.createElement('div');
            d.className = 'hist-entry';
            d.innerHTML = `
              <div style="display:flex;justify-content:space-between;gap:12px">
                <div>
                  <div style="font-weight:700">${escapeHtml(hr.status || '')}</div>
                  <div style="font-size:13px;margin-top:6px"><strong>Company:</strong> ${escapeHtml(hr.company || '')}</div>
                  <div style="font-size:13px;margin-top:6px"><strong>Job Category:</strong> ${escapeHtml(hr.job_category || '')}</div>
                  <div style="font-size:13px;margin-top:6px"><strong>Comments:</strong> ${escapeHtml(hr.comments || '')}</div>
                </div>
                <div style="min-width:160px;text-align:right">
                  <div class="small">${escapeHtml(hr.changed_by || '')}</div>
                  <div class="small">${hr.created_at || ''}</div>
                  <div style="margin-top:8px"><button class="hist-del hist-btn secondary" data-hid="${hr.id}">Delete</button></div>
                </div>
              </div>
            `;
            listDiv.appendChild(d);
          });
          // attach deletes
          listDiv.querySelectorAll('.hist-del').forEach(btn=>{
            btn.addEventListener('click', function(){
              const hid = this.dataset.hid;
              if (!confirm('Delete this history entry?')) return;
              const f = new FormData(); f.append('action','history_delete'); f.append('hist_id', hid);
              fetch(API, {method:'POST', body: f, credentials:'same-origin'})
                .then(r=>r.json()).then(resp=>{
                  if (resp.success) {
                    loadHistory(regId, panelTr, regRowData);
                    fetchData();
                  } else alert('Deleted: ' + (resp.error || resp.message || 'unknown'));
                }).catch(e=>{ console.error(e); alert('Deleted'); });
            });
          });
        }
      }).catch(e=>{ console.error(e); listDiv.innerHTML = '<div style="color:#b00020">Error loading history</div>'; });
  }

  // create new-row form element
  function createNewRowForm(regId, panelTr) {
    const wrapper = document.createElement('div');
    wrapper.style.marginTop = '8px';

    // build job category options from JOB_CATEGORIES
    const jobCatOptions = JOB_CATEGORIES.map(c => `<option value="${escapeAttr(c)}">${escapeHtml(c)}</option>`).join('') + '<option value="Other">Other</option>';

    wrapper.innerHTML = `
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
        <div>
          <label style="display:block;font-weight:600">Status</label>
          <select class="h_status" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc">
            <option value="">-- select --</option>
            <option value="Registered">Registered</option>
            <option value="Shortlisted">Shortlisted</option>
            <option value="Selected">Selected</option>
            <option value="Try Again">Try Again</option>
            <option value="Attended">Attended</option>
          </select>
        </div>

        <div>
          <label style="display:block;font-weight:600">Company</label>
          <input type="text" class="h_company" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc" placeholder="Company (optional)">
        </div>

        <div style="grid-column:1 / -1">
          <label style="display:block;font-weight:600">Job Category</label>
          <select class="h_jobcat_select" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc">
            ${jobCatOptions}
          </select>
          <input type="text" class="h_jobcat_other" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc;margin-top:8px;display:none" placeholder="If Other, specify">
        </div>

        <div style="grid-column:1 / -1">
          <label style="display:block;font-weight:600">Comments</label>
          <textarea class="h_comments" style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc" rows="2" placeholder="Comments"></textarea>
        </div>
      </div>

      <div style="text-align:right;margin-top:8px">
        <button class="hist-btn hist-save">Save</button>
        <button class="hist-btn secondary hist-cancel">Cancel</button>
      </div>
    `;

    // show "Other" text input when user chooses Other
    const sel = wrapper.querySelector('.h_jobcat_select');
    const otherBox = wrapper.querySelector('.h_jobcat_other');
    sel.addEventListener('change', function(){
      if (this.value === 'Other') otherBox.style.display = 'block';
      else { otherBox.style.display = 'none'; otherBox.value = ''; }
    });

    wrapper.querySelector('.hist-save').addEventListener('click', function(){
      const status = wrapper.querySelector('.h_status').value;
      const company = wrapper.querySelector('.h_company').value;
      // pick job category: either selected or "other" text
      let jobcat = wrapper.querySelector('.h_jobcat_select').value;
      const jobcatOther = wrapper.querySelector('.h_jobcat_other').value.trim();
      if (jobcat === 'Other' && jobcatOther !== '') jobcat = jobcatOther;

      const comments = wrapper.querySelector('.h_comments').value;
      if (!status) return alert('Choose status');

      const fd = new FormData();
      fd.append('action','history_add');
      fd.append('reg_id', regId);
      fd.append('status', status);
      fd.append('company', company);
      fd.append('job_category', jobcat);
      fd.append('comments', comments);

      fetch(API, { method:'POST', body: fd, credentials:'same-origin' })
        .then(r=>r.json())
        .then(resp=>{
          if (resp.success) {
            wrapper.remove();
            loadHistory(regId, panelTr, {}); // reload history list
            // refresh main table & stats
            setTimeout(()=>{ const evt = new Event('refresh-data'); document.dispatchEvent(evt); }, 150);
          } else {
            alert('Save failed: ' + (resp.error || resp.message || 'unknown'));
          }
        }).catch(e=>{
          console.error(e);
          alert('Save failed');
        });
    });

    wrapper.querySelector('.hist-cancel').addEventListener('click', ()=> wrapper.remove());

    return wrapper;
  }

  // toggle open inline panel after the clicked row
  document.addEventListener('click', function(e){
    const btn = e.target.closest('.btnHistory');
    if (!btn) return;
    const regId = btn.dataset.id;
    const tr = btn.closest('tr');

    // if the panel for this id already open -> close it
    if (openRowId && openRowId == regId) {
      const next = tr.nextElementSibling;
      if (next && next.classList.contains('history-row')) next.remove();
      openRowId = null; openPanelTr = null;
      return;
    }

    // close any open panel first
    if (openPanelTr) {
      const prevPanel = openPanelTr.nextElementSibling;
      if (prevPanel && prevPanel.classList.contains('history-row')) prevPanel.remove();
      openRowId = null; openPanelTr = null;
    }

    // build panel and insert after the clicked row
    // NOTE: name is in the 3rd <td> (0-based index 2) because columns are: ID, Attendance, Name...
    const nameTd = tr.querySelectorAll('td')[2];
    const isAttended = (tr.dataset.attended === '1');
    const regData = {
      id: regId,
      name: nameTd ? nameTd.textContent.trim() : '',
      attended: isAttended
    };
    const panel = makeHistoryPanel(regData);
    tr.parentNode.insertBefore(panel, tr.nextSibling);
    openRowId = regId; openPanelTr = tr;

    // hook close and add buttons
    panel.querySelector(`#hist_close_${regId}`).addEventListener('click', function(){
      panel.remove();
      openRowId = null; openPanelTr = null;
    });

    const btnAdd = panel.querySelector(`#hist_add_${regId}`);
    if (btnAdd) {
      if (!isAttended) {
        btnAdd.disabled = true;
        btnAdd.title = "Mark attendance first to add history";
        btnAdd.style.opacity = "0.6";
        btnAdd.style.cursor = "not-allowed";
      } else {
        btnAdd.addEventListener('click', function(){
          const newDiv = panel.querySelector(`#hist_new_${regId}`);
          newDiv.appendChild(createNewRowForm(regId, panel));
        });
      }
    }

    // load existing history
    loadHistory(regId, panel, regData);
  });

  // listen for external refresh event (dispatched after adding a history row)
  document.addEventListener('refresh-data', function(){ 
    // simply re-run the main fetch by clicking refresh button programmatically
    const btn = document.getElementById('btnRefresh');
    if (btn) btn.click();
  });

  // util escape
  function escapeHtml(s){ if (!s && s !== 0) return ''; return String(s).replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;'); }
  function escapeAttr(s){ if (!s && s !== 0) return ''; return String(s).replaceAll('"','&quot;').replaceAll("'",'&#39;'); }

})();
</script>
<?php require_once 'includes/footer.php'; ?>
