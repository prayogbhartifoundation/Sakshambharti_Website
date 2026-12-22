<?php
// backend/jobfair_settings.php
// Job Fair Dynamic Settings, Notification Templates, and Event Messages Management

require_once 'config/db.php';
require_once 'includes/header.php';
require_once 'includes/jobfair_settings_helper.php';

if (!has_module_permission('jobfair')) {
    echo '<div class="alert alert-danger m-4">Access Denied. You do not have permission to access Job Fair Settings.</div>';
    require_once 'includes/footer.php';
    exit;
}
?>

<style>
  /* Compact enterprise typography and best-fit aesthetic */
  .jobfair-settings-scope,
  .modal.jobfair-settings-scope {
    font-size: 0.835rem;
    color: #344054;
    line-height: 1.45;
  }
  .jobfair-settings-scope h2, .jobfair-settings-scope .page-header-title {
    font-size: 1.3rem !important;
    letter-spacing: -0.2px;
  }
  .jobfair-settings-scope h3 {
    font-size: 1.12rem;
  }
  .jobfair-settings-scope h4 {
    font-size: 0.95rem;
  }
  .jobfair-settings-scope h5 {
    font-size: 0.9rem;
  }
  .jobfair-settings-scope .form-label,
  .modal.jobfair-settings-scope .form-label {
    font-size: 0.77rem;
    font-weight: 600;
    color: #344054;
    margin-bottom: 0.25rem;
  }
  .jobfair-settings-scope .form-control,
  .jobfair-settings-scope .form-select,
  .modal.jobfair-settings-scope .form-control,
  .modal.jobfair-settings-scope .form-select {
    font-size: 0.81rem;
    padding: 0.36rem 0.65rem;
    border-radius: 6px;
    border-color: #d0d5dd;
    color: #101828;
    line-height: 1.4;
  }
  .jobfair-settings-scope .form-control:focus,
  .jobfair-settings-scope .form-select:focus,
  .modal.jobfair-settings-scope .form-control:focus,
  .modal.jobfair-settings-scope .form-select:focus {
    border-color: #2f3e7a;
    box-shadow: 0 0 0 3px rgba(47, 62, 122, 0.12);
  }
  .jobfair-settings-scope .form-text,
  .jobfair-settings-scope .text-muted,
  .jobfair-settings-scope small,
  .modal.jobfair-settings-scope .text-muted,
  .modal.jobfair-settings-scope small {
    font-size: 0.73rem;
    line-height: 1.35;
  }
  .jobfair-settings-scope .btn,
  .modal.jobfair-settings-scope .btn {
    font-size: 0.79rem;
    padding: 0.36rem 0.75rem;
    font-weight: 500;
    border-radius: 6px;
    line-height: 1.35;
  }
  .jobfair-settings-scope .btn-sm,
  .modal.jobfair-settings-scope .btn-sm {
    font-size: 0.73rem;
    padding: 0.24rem 0.55rem;
  }
  .jobfair-settings-scope .btn-lg,
  .modal.jobfair-settings-scope .btn-lg {
    font-size: 0.85rem;
    padding: 0.45rem 1rem;
  }
  .jobfair-settings-scope .settings-card {
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    border: 1px solid #eaecf0;
    margin-bottom: 18px;
    overflow: hidden;
  }
  .jobfair-settings-scope .settings-header {
    background: #f8fafc;
    border-bottom: 1px solid #eaecf0;
    padding: 11px 16px;
    font-weight: 600;
    font-size: 0.86rem;
    color: #1a2242;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .jobfair-settings-scope .settings-card .card-body {
    padding: 16px !important;
  }
  .jobfair-settings-scope .nav-tabs .nav-link {
    font-weight: 600;
    font-size: 0.81rem;
    color: #64748b;
    border: none;
    border-bottom: 2.5px solid transparent;
    padding: 8px 15px;
  }
  .jobfair-settings-scope .nav-tabs .nav-link.active {
    color: #1a2242;
    border-bottom-color: #2f3e7a;
    background: transparent;
  }
  .jobfair-settings-scope .badge-category {
    font-size: 0.69rem;
    padding: 2.5px 7.5px;
    border-radius: 50rem;
    font-weight: 600;
  }
  .jobfair-settings-scope .badge-candidate { background: #e0f2fe; color: #0369a1; }
  .jobfair-settings-scope .badge-company { background: #fef3c7; color: #92400e; }
  .jobfair-settings-scope .badge-general { background: #f3e8ff; color: #7e22ce; }
  .jobfair-settings-scope .badge-whatsapp { background: #dcfce7; color: #15803d; }
  
  .jobfair-settings-scope .placeholder-chip,
  .modal.jobfair-settings-scope .placeholder-chip {
    display: inline-block;
    background: #f8fafc;
    border: 1px solid #d0d5dd;
    color: #344054;
    border-radius: 5px;
    padding: 2px 6.5px;
    font-size: 0.71rem;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    cursor: pointer;
    margin: 2px;
    transition: all 0.15s ease;
  }
  .jobfair-settings-scope .placeholder-chip:hover,
  .modal.jobfair-settings-scope .placeholder-chip:hover {
    background: #1a2242;
    color: #fff;
    border-color: #1a2242;
    transform: translateY(-1px);
  }
  .jobfair-settings-scope .venue-box {
    border: 1px solid #eaecf0;
    border-radius: 8px;
    padding: 10px 12px;
    margin-bottom: 8px;
    background: #fcfdfe;
    position: relative;
    font-size: 0.8rem;
  }
  .jobfair-settings-scope .venue-box:hover {
    border-color: #cbd5e1;
    background: #fff;
  }
  .jobfair-settings-scope .table th {
    font-size: 0.73rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: #475467;
    background: #f8fafc;
    padding: 8px 10px;
    border-bottom: 1px solid #eaecf0;
  }
  .jobfair-settings-scope .table td {
    font-size: 0.79rem;
    padding: 8px 10px;
    vertical-align: middle;
    border-bottom: 1px solid #f2f4f7;
  }
  .jobfair-settings-scope .switch-label,
  .modal.jobfair-settings-scope .switch-label {
    cursor: pointer;
    user-select: none;
    font-size: 0.8rem;
  }
  .jobfair-settings-scope .form-check-input,
  .modal.jobfair-settings-scope .form-check-input {
    width: 1.85rem;
    height: 1.05rem;
    margin-top: 0.15rem;
  }
  .modal.jobfair-settings-scope .modal-title {
    font-size: 0.98rem;
  }
  .modal.jobfair-settings-scope .modal-body {
    font-size: 0.81rem;
  }
  #edit_tpl_body, #new_tpl_body {
    font-size: 0.79rem;
    line-height: 1.45;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
  }
  .toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1090;
  }
</style>

<div class="toast-container" id="toastContainer"></div>

<div class="jobfair-settings-scope">

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div>
    <h2 class="fw-bold text-primary mb-1 page-header-title"><i class="fas fa-sliders-h me-2"></i>Job Fair Settings &amp; Notifications</h2>
    <p class="text-muted mb-0 small">Customize event details, email templates, WhatsApp messages, CC/BCC routes, and dynamic event notifications.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="jobfair.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Registrations</a>
    <a href="company_list.php" class="btn btn-outline-secondary"><i class="fas fa-building me-1"></i> Companies</a>
    <button type="button" class="btn btn-primary" onclick="saveAllGeneralSettings()">
      <i class="fas fa-save me-1"></i> Save General Settings
    </button>
  </div>
</div>

<!-- Navigation Tabs -->
<ul class="nav nav-tabs mb-4" id="settingsTab" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general-pane" type="button" role="tab">
      <i class="fas fa-calendar-alt me-2"></i>General Event &amp; Routing
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="templates-tab" data-bs-toggle="tab" data-bs-target="#templates-pane" type="button" role="tab">
      <i class="fas fa-envelope-open-text me-2"></i>Message &amp; Email Templates
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link" id="venues-tab" data-bs-toggle="tab" data-bs-target="#venues-pane" type="button" role="tab">
      <i class="fas fa-map-marker-alt me-2"></i>Event Centers &amp; Venues
    </button>
  </li>
</ul>

<div class="tab-content" id="settingsTabContent">

  <!-- ═══════════════════════════════════════════════════════════════ -->
  <!-- TAB 1: GENERAL EVENT SETTINGS & ROUTING                         -->
  <!-- ═══════════════════════════════════════════════════════════════ -->
  <div class="tab-pane fade show active" id="general-pane" role="tabpanel">
    
    <div class="row">
      <!-- Left Column: Event Core Info -->
      <div class="col-lg-6">
        <div class="settings-card">
          <div class="settings-header">
            <span><i class="fas fa-bullhorn me-2 text-primary"></i>Event Details</span>
          </div>
          <div class="card-body p-4">
            <div class="mb-3">
              <label class="form-label fw-semibold">Event Name (आधिकारिक नाम)</label>
              <input type="text" class="form-control" id="event_name" placeholder="Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027">
              <small class="text-muted">Used across all confirmation slips, emails, and WhatsApp headers.</small>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Event Date</label>
                <input type="date" class="form-control" id="event_date">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Event Timing</label>
                <input type="text" class="form-control" id="event_time" placeholder="10:00 AM – 3:00 PM">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Formatted Date for Notifications</label>
              <input type="text" class="form-control" id="event_date_formatted" placeholder="21 January 2027 (Thursday)">
              <small class="text-muted">Human-readable date string displayed in emails (e.g. 21 January 2027 (Thursday)).</small>
            </div>
          </div>
        </div>

        <!-- Master Toggles -->
        <div class="settings-card">
          <div class="settings-header">
            <span><i class="fas fa-toggle-on me-2 text-primary"></i>Master Notification Switches</span>
          </div>
          <div class="card-body p-4">
            <div class="form-check form-switch mb-3">
              <input class="form-check-input" type="checkbox" role="switch" id="enable_candidate_emails" checked>
              <label class="form-check-label fw-semibold switch-label" for="enable_candidate_emails">
                Send Candidate Confirmation Emails
              </label>
              <div class="text-muted small">Immediately dispatches registration slip with embedded digital QR pass upon candidate form submission.</div>
            </div>

            <div class="form-check form-switch mb-3">
              <input class="form-check-input" type="checkbox" role="switch" id="enable_company_emails" checked>
              <label class="form-check-label fw-semibold switch-label" for="enable_company_emails">
                Send Company Invitation &amp; Registration Emails
              </label>
              <div class="text-muted small">Dispatches official invitation letter and recruiter portal credentials to companies.</div>
            </div>

            <div class="form-check form-switch mb-0">
              <input class="form-check-input" type="checkbox" role="switch" id="enable_whatsapp_links" checked>
              <label class="form-check-label fw-semibold switch-label" for="enable_whatsapp_links">
                Enable Direct WhatsApp Action Links
              </label>
              <div class="text-muted small">Generates instant WhatsApp chat links with prefilled event message in admin table rows.</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Email Sender & CC/BCC Routing -->
      <div class="col-lg-6">
        <div class="settings-card">
          <div class="settings-header">
            <span><i class="fas fa-envelope-open-text me-2 text-primary"></i>Email Sender &amp; CC / BCC Routes</span>
          </div>
          <div class="card-body p-4">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Default Sender Name</label>
                <input type="text" class="form-control" id="default_from_name" placeholder="Saksham Bharti">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Default Sender Email</label>
                <input type="email" class="form-control" id="default_from_email" placeholder="updates@sakshambharti.org">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Default Reply-To Email</label>
              <input type="email" class="form-control" id="default_reply_to" placeholder="info@sakshambharti.org">
              <small class="text-muted">When candidates or employers hit 'Reply', their email goes to this address.</small>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Global CC Email Addresses</label>
              <input type="text" class="form-control" id="global_cc_emails" placeholder="coordinator1@example.com, coordinator2@example.com">
              <small class="text-muted">Separate multiple emails with commas. Included in ALL automated job fair emails.</small>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Global BCC Email Addresses</label>
              <input type="text" class="form-control" id="global_bcc_emails" placeholder="sanjay.arora@sakashmbhartifoundation.org, audit@example.com">
              <small class="text-muted">Silent copy delivered to these monitoring/management inboxes.</small>
            </div>

            <div class="alert alert-info py-2 px-3 small mb-0 mt-3">
              <i class="fas fa-info-circle me-1"></i> Each individual message template can also specify its own custom CC and BCC addresses in the <strong>Message &amp; Email Templates</strong> tab.
            </div>
          </div>
        </div>

        <div class="d-grid">
          <button type="button" class="btn btn-primary btn-lg" onclick="saveAllGeneralSettings()">
            <i class="fas fa-check-circle me-2"></i> Save All General Settings
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══════════════════════════════════════════════════════════════ -->
  <!-- TAB 2: MESSAGE & EMAIL TEMPLATES MANAGER                        -->
  <!-- ═══════════════════════════════════════════════════════════════ -->
  <div class="tab-pane fade" id="templates-pane" role="tabpanel">

    <div class="card border-0 shadow-sm rounded-4 mb-3">
      <div class="card-body p-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div class="d-flex gap-2 align-items-center flex-wrap">
            <span class="fw-semibold text-muted small"><i class="fas fa-filter me-1"></i>Filter:</span>
            <button class="btn btn-sm btn-outline-primary active filter-btn" data-filter="all" onclick="filterTemplates('all', this)">All (<span id="countAll">0</span>)</button>
            <button class="btn btn-sm btn-outline-primary filter-btn" data-filter="Candidate" onclick="filterTemplates('Candidate', this)">Candidate (<span id="countCandidate">0</span>)</button>
            <button class="btn btn-sm btn-outline-primary filter-btn" data-filter="Company" onclick="filterTemplates('Company', this)">Company (<span id="countCompany">0</span>)</button>
            <button class="btn btn-sm btn-outline-primary filter-btn" data-filter="General" onclick="filterTemplates('General', this)">General (<span id="countGeneral">0</span>)</button>
            <button class="btn btn-sm btn-outline-success filter-btn" data-filter="whatsapp" onclick="filterTemplates('whatsapp', this)"><i class="fab fa-whatsapp me-1"></i>WhatsApp (<span id="countWhatsapp">0</span>)</button>
          </div>

          <div class="d-flex gap-2 align-items-center flex-grow-1 justify-content-md-end" style="max-width: 480px;">
            <div class="input-group input-group-sm">
              <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
              <input type="text" id="tplSearchInput" class="form-control border-start-0" placeholder="Search title, key, subject..." oninput="handleTemplateSearch()">
            </div>
            <button type="button" class="btn btn-sm btn-success text-nowrap" onclick="openAddTemplateModal()">
              <i class="fas fa-plus me-1"></i> Add Custom Message
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Templates List Container -->
    <div id="templatesListContainer">
      <div class="text-center py-5 text-muted">
        <div class="spinner-border spinner-border-sm me-2"></div> Loading templates...
      </div>
    </div>

  </div>

  <!-- ═══════════════════════════════════════════════════════════════ -->
  <!-- TAB 3: EVENT CENTERS & VENUES MANAGER                           -->
  <!-- ═══════════════════════════════════════════════════════════════ -->
  <div class="tab-pane fade" id="venues-pane" role="tabpanel">
    
    <div class="settings-card">
      <div class="settings-header">
        <span><i class="fas fa-map-marked-alt me-2 text-primary"></i>Configured Job Fair Centers &amp; Venues</span>
        <button type="button" class="btn btn-sm btn-primary" onclick="addNewVenueRow()">
          <i class="fas fa-plus me-1"></i> Add Another Center
        </button>
      </div>
      <div class="card-body p-4">
        <p class="text-muted small mb-3">
          These venues are dynamically formatted into company invitation emails, candidate selection options, and official event notices.
        </p>

        <div id="venuesList"></div>

        <button type="button" class="btn btn-outline-primary mt-2" onclick="addNewVenueRow()">
          <i class="fas fa-plus me-1"></i> Add Another Center
        </button>
      </div>
      <div class="card-footer bg-white border-top p-3 text-end">
        <button type="button" class="btn btn-primary" onclick="saveAllGeneralSettings()">
          <i class="fas fa-save me-1"></i> Save Venues &amp; Centers
        </button>
      </div>
    </div>

  </div>

</div>
</div> <!-- end .jobfair-settings-scope -->


<!-- ═══════════════════════════════════════════════════════════════ -->
<!-- MODAL: EDIT / PREVIEW TEMPLATE                                  -->
<!-- ═══════════════════════════════════════════════════════════════ -->
<div class="modal fade jobfair-settings-scope" id="templateModal" tabindex="-1" aria-labelledby="templateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold" id="templateModalLabel"><i class="fas fa-edit me-2 text-primary"></i>Edit Message Template</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <input type="hidden" id="edit_tpl_id">

        <div class="d-flex justify-content-between align-items-center mb-3 p-2 px-3 bg-light rounded border">
          <div>
            <span class="text-muted small fw-semibold me-2">Template Key:</span>
            <code class="fw-bold text-dark fs-6" id="edit_tpl_key_display">candidate_registration_email</code>
          </div>
          <div>
            <span class="badge bg-secondary" id="edit_tpl_system_badge">System Template</span>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Template Title</label>
            <input type="text" class="form-control" id="edit_tpl_title" required>
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label fw-semibold">Category</label>
            <select class="form-select" id="edit_tpl_category">
              <option value="Candidate">Candidate</option>
              <option value="Company">Company</option>
              <option value="General">General / Custom</option>
            </select>
          </div>
          <div class="col-md-3 mb-3">
            <label class="form-label fw-semibold">Message Type</label>
            <select class="form-select" id="edit_tpl_type">
              <option value="email">Email</option>
              <option value="whatsapp">WhatsApp</option>
              <option value="sms">SMS</option>
            </select>
          </div>
        </div>

        <div class="mb-3" id="edit_subject_group">
          <label class="form-label fw-semibold">Email Subject Line</label>
          <input type="text" class="form-control" id="edit_tpl_subject" placeholder="Supports placeholders like {event_name}, {registration_id}">
        </div>

        <div class="row" id="edit_sender_group">
          <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Custom Sender Name <small class="text-muted">(Optional)</small></label>
            <input type="text" class="form-control" id="edit_tpl_from_name" placeholder="Leave blank to use default">
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Custom Sender Email <small class="text-muted">(Optional)</small></label>
            <input type="email" class="form-control" id="edit_tpl_from_email" placeholder="Leave blank to use default">
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Custom Reply-To <small class="text-muted">(Optional)</small></label>
            <input type="email" class="form-control" id="edit_tpl_reply_to" placeholder="Leave blank to use default">
          </div>
        </div>

        <div class="row" id="edit_cc_group">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Template CC Emails <small class="text-muted">(Comma separated)</small></label>
            <input type="text" class="form-control" id="edit_tpl_cc" placeholder="e.g. supervisor@sakshambharti.org">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Template BCC Emails <small class="text-muted">(Comma separated)</small></label>
            <input type="text" class="form-control" id="edit_tpl_bcc" placeholder="e.g. audit@sakshambharti.org">
          </div>
        </div>

        <!-- Dynamic Placeholders Palette -->
        <div class="mb-3 p-3 bg-light rounded border">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label fw-semibold mb-0 small text-uppercase text-secondary">
              <i class="fas fa-tags me-1"></i>Available Dynamic Placeholders (Click to insert into body):
            </label>
          </div>
          <div id="placeholdersPalette" class="d-flex flex-wrap mt-2"></div>
        </div>

        <!-- Body Editor & Live Preview -->
        <div class="mb-3">
          <ul class="nav nav-pills mb-2" id="bodyTab" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active py-1 px-3 small" id="editor-tab" data-bs-toggle="pill" data-bs-target="#editor-pane" type="button" role="tab">
                <i class="fas fa-code me-1"></i> Content Editor
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link py-1 px-3 small" id="preview-tab" data-bs-toggle="pill" data-bs-target="#preview-pane" type="button" role="tab" onclick="updateLivePreview()">
                <i class="fas fa-eye me-1"></i> Live HTML Preview
              </button>
            </li>
          </ul>

          <div class="tab-content" id="bodyTabContent">
            <div class="tab-pane fade show active" id="editor-pane" role="tabpanel">
              <textarea class="form-control font-monospace" id="edit_tpl_body" rows="12" style="font-size:13px;line-height:1.5;" required></textarea>
            </div>
            <div class="tab-pane fade" id="preview-pane" role="tabpanel">
              <div id="livePreviewContainer" class="border rounded p-3 bg-white" style="min-height:300px; max-height:480px; overflow-y:auto;"></div>
            </div>
          </div>
        </div>

        <!-- Active Switch -->
        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" role="switch" id="edit_tpl_is_active">
          <label class="form-check-label fw-semibold switch-label" for="edit_tpl_is_active">
            Template is Enabled &amp; Active
          </label>
        </div>

        <!-- Test Send Panel for Emails -->
        <div class="p-3 bg-light rounded border mt-3" id="testSendPanel">
          <label class="form-label fw-semibold small text-uppercase text-secondary mb-2">
            <i class="fas fa-paper-plane me-1"></i> Send Real-time Test Email
          </label>
          <div class="input-group">
            <input type="email" class="form-control" id="testEmailInput" placeholder="Enter recipient email (e.g. your email)">
            <button class="btn btn-outline-primary" type="button" onclick="sendTestEmail()">
              <i class="fas fa-paper-plane me-1"></i> Send Test
            </button>
          </div>
          <div id="testEmailFeedback" class="small mt-1"></div>
        </div>

      </div>

      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="saveTemplateChanges()">
          <i class="fas fa-save me-1"></i> Save Changes
        </button>
      </div>
    </div>
  </div>
</div>


<!-- ═══════════════════════════════════════════════════════════════ -->
<!-- MODAL: ADD NEW CUSTOM EVENT MESSAGE                             -->
<!-- ═══════════════════════════════════════════════════════════════ -->
<div class="modal fade jobfair-settings-scope" id="addTemplateModal" tabindex="-1" aria-labelledby="addTemplateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold" id="addTemplateModalLabel"><i class="fas fa-plus-circle me-2 text-success"></i>Add New Event Message</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <div class="row">
          <div class="col-md-7 mb-3">
            <label class="form-label fw-semibold">Message Title</label>
            <input type="text" class="form-control" id="new_tpl_title" placeholder="e.g. Candidate Selected Confirmation" required>
          </div>
          <div class="col-md-5 mb-3">
            <label class="form-label fw-semibold">Unique Key Identifier</label>
            <input type="text" class="form-control font-monospace" id="new_tpl_key" placeholder="e.g. candidate_selected_email">
            <small class="text-muted">Unique programmatic key</small>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Category</label>
            <select class="form-select" id="new_tpl_category">
              <option value="Candidate">Candidate</option>
              <option value="Company">Company</option>
              <option value="General" selected>General / Custom</option>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Message Type</label>
            <select class="form-select" id="new_tpl_type">
              <option value="email" selected>Email</option>
              <option value="whatsapp">WhatsApp</option>
              <option value="sms">SMS</option>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Subject Line (For Emails)</label>
          <input type="text" class="form-control" id="new_tpl_subject" placeholder="Subject with optional {name}, {event_name}">
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">CC Emails <small class="text-muted">(Optional)</small></label>
            <input type="text" class="form-control" id="new_tpl_cc" placeholder="cc1@example.com">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">BCC Emails <small class="text-muted">(Optional)</small></label>
            <input type="text" class="form-control" id="new_tpl_bcc" placeholder="bcc1@example.com">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Message Body / Content</label>
          <textarea class="form-control font-monospace" id="new_tpl_body" rows="8" placeholder="Type email HTML or WhatsApp message body here..." required></textarea>
        </div>

        <div class="form-check form-switch mb-0">
          <input class="form-check-input" type="checkbox" role="switch" id="new_tpl_is_active" checked>
          <label class="form-check-label fw-semibold switch-label" for="new_tpl_is_active">
            Enable Immediately
          </label>
        </div>
      </div>

      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success" onclick="submitNewTemplate()">
          <i class="fas fa-plus me-1"></i> Create Message Template
        </button>
      </div>
    </div>
  </div>
</div>


<script>
const API_URL = 'api_jobfair_settings.php';
let appSettings = {};
let appTemplates = [];
let currentFilter = 'all';

// Toast Helper
function showToast(message, type = 'success') {
  const container = document.getElementById('toastContainer');
  const id = 'toast_' + Date.now();
  const bg = type === 'success' ? 'bg-success text-white' : (type === 'danger' ? 'bg-danger text-white' : 'bg-primary text-white');
  const html = `
    <div id="${id}" class="toast align-items-center ${bg} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">${message}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>`;
  container.insertAdjacentHTML('beforeend', html);
  const el = document.getElementById(id);
  const t = new bootstrap.Toast(el, { delay: 4000 });
  t.show();
  el.addEventListener('hidden.bs.toast', () => el.remove());
}

// ── 1. Load Settings & Templates on Start ──────────────────────
document.addEventListener('DOMContentLoaded', () => {
  loadSettings();
  loadTemplates();
});

function loadSettings() {
  fetch(`${API_URL}?action=get_settings`)
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        appSettings = data.settings;
        populateSettingsForm(data.settings);
      } else {
        showToast(data.error || 'Failed to load settings', 'danger');
      }
    })
    .catch(err => {
      console.error(err);
      showToast('Network error loading settings', 'danger');
    });
}

function populateSettingsForm(s) {
  document.getElementById('event_name').value = s.event_name || '';
  document.getElementById('event_date').value = s.event_date || '';
  document.getElementById('event_date_formatted').value = s.event_date_formatted || '';
  document.getElementById('event_time').value = s.event_time || '';
  
  document.getElementById('default_from_name').value = s.default_from_name || '';
  document.getElementById('default_from_email').value = s.default_from_email || '';
  document.getElementById('default_reply_to').value = s.default_reply_to || '';
  document.getElementById('global_cc_emails').value = s.global_cc_emails || '';
  document.getElementById('global_bcc_emails').value = s.global_bcc_emails || '';

  document.getElementById('enable_candidate_emails').checked = s.enable_candidate_emails == '1';
  document.getElementById('enable_company_emails').checked = s.enable_company_emails == '1';
  document.getElementById('enable_whatsapp_links').checked = s.enable_whatsapp_links == '1';

  renderVenuesList(s.venues_parsed || []);
}

// ── 2. Venues Manager ──────────────────────────────────────────
function renderVenuesList(venues) {
  const container = document.getElementById('venuesList');
  if (!venues || venues.length === 0) {
    container.innerHTML = '<div class="alert alert-warning">No venues configured yet. Click "Add Another Center" below.</div>';
    return;
  }

  let html = '';
  venues.forEach((v, idx) => {
    html += `
      <div class="venue-box" id="venue_row_${idx}">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <strong class="text-primary"><i class="fas fa-building me-1"></i> Venue #${idx + 1}</strong>
          <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeVenueRow(${idx})">
            <i class="fas fa-trash-alt me-1"></i> Remove
          </button>
        </div>
        <div class="row g-2">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Center / Venue Name</label>
            <input type="text" class="form-control form-control-sm venue-name" value="${escapeHtml(v.name || '')}" placeholder="Saksham Bharti Center Name">
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-semibold">Contact Person</label>
            <input type="text" class="form-control form-control-sm venue-person" value="${escapeHtml(v.contact_person || '')}" placeholder="Renu Pal">
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-semibold">Contact Phone</label>
            <input type="text" class="form-control form-control-sm venue-phone" value="${escapeHtml(v.contact_phone || '')}" placeholder="8587039484">
          </div>
          <div class="col-md-7">
            <label class="form-label small fw-semibold">Complete Address</label>
            <input type="text" class="form-control form-control-sm venue-addr" value="${escapeHtml(v.address || '')}" placeholder="Full address, Delhi 110027">
          </div>
          <div class="col-md-5">
            <label class="form-label small fw-semibold">Google Maps Link</label>
            <input type="url" class="form-control form-control-sm venue-map" value="${escapeHtml(v.map_link || '')}" placeholder="https://maps.app.goo.gl/...">
          </div>
        </div>
      </div>
    `;
  });
  container.innerHTML = html;
}

function addNewVenueRow() {
  const current = collectVenues();
  current.push({
    name: 'New Saksham Bharti Center',
    address: 'Address details',
    contact_person: '',
    contact_phone: '',
    map_link: ''
  });
  renderVenuesList(current);
}

function removeVenueRow(idx) {
  if (confirm('Are you sure you want to remove this venue?')) {
    const current = collectVenues();
    current.splice(idx, 1);
    renderVenuesList(current);
  }
}

function collectVenues() {
  const rows = document.querySelectorAll('#venuesList .venue-box');
  const arr = [];
  rows.forEach(r => {
    arr.push({
      name: r.querySelector('.venue-name').value.trim(),
      contact_person: r.querySelector('.venue-person').value.trim(),
      contact_phone: r.querySelector('.venue-phone').value.trim(),
      address: r.querySelector('.venue-addr').value.trim(),
      map_link: r.querySelector('.venue-map').value.trim()
    });
  });
  return arr;
}

// ── 3. Save General Settings ───────────────────────────────────
function saveAllGeneralSettings() {
  const payload = {
    event_name: document.getElementById('event_name').value.trim(),
    event_date: document.getElementById('event_date').value.trim(),
    event_date_formatted: document.getElementById('event_date_formatted').value.trim(),
    event_time: document.getElementById('event_time').value.trim(),
    
    default_from_name: document.getElementById('default_from_name').value.trim(),
    default_from_email: document.getElementById('default_from_email').value.trim(),
    default_reply_to: document.getElementById('default_reply_to').value.trim(),
    global_cc_emails: document.getElementById('global_cc_emails').value.trim(),
    global_bcc_emails: document.getElementById('global_bcc_emails').value.trim(),

    enable_candidate_emails: document.getElementById('enable_candidate_emails').checked ? 1 : 0,
    enable_company_emails: document.getElementById('enable_company_emails').checked ? 1 : 0,
    enable_whatsapp_links: document.getElementById('enable_whatsapp_links').checked ? 1 : 0,

    event_venues: collectVenues()
  };

  fetch(`${API_URL}?action=save_settings`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast('Settings & venues saved successfully!', 'success');
      loadSettings();
    } else {
      showToast(data.error || 'Failed to save settings', 'danger');
    }
  })
  .catch(err => {
    console.error(err);
    showToast('Network error while saving settings', 'danger');
  });
}

// ── 4. Message Templates Manager ───────────────────────────────
function loadTemplates() {
  fetch(`${API_URL}?action=get_templates`)
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        appTemplates = data.templates;
        updateFilterCounts();
        applyFiltersAndSearch();
      } else {
        showToast(data.error || 'Failed to load templates', 'danger');
      }
    })
    .catch(err => {
      console.error(err);
      showToast('Network error loading templates', 'danger');
    });
}

function updateFilterCounts() {
  const elAll = document.getElementById('countAll');
  if (elAll) elAll.textContent = appTemplates.length;
  const elCand = document.getElementById('countCandidate');
  if (elCand) elCand.textContent = appTemplates.filter(t => (t.category || '').toLowerCase() === 'candidate').length;
  const elComp = document.getElementById('countCompany');
  if (elComp) elComp.textContent = appTemplates.filter(t => (t.category || '').toLowerCase() === 'company').length;
  const elGen = document.getElementById('countGeneral');
  if (elGen) elGen.textContent = appTemplates.filter(t => (t.category || '').toLowerCase() === 'general').length;
  const elWa = document.getElementById('countWhatsapp');
  if (elWa) elWa.textContent = appTemplates.filter(t => (t.message_type || '').toLowerCase() === 'whatsapp').length;
}

function handleTemplateSearch() {
  applyFiltersAndSearch();
}

function filterTemplates(category, btn) {
  currentFilter = category;
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');
  applyFiltersAndSearch();
}

function applyFiltersAndSearch() {
  const searchInput = document.getElementById('tplSearchInput');
  const q = searchInput ? (searchInput.value || '').toLowerCase().trim() : '';
  
  let list = appTemplates;
  if (currentFilter === 'whatsapp') {
    list = list.filter(t => (t.message_type || '').toLowerCase() === 'whatsapp');
  } else if (currentFilter !== 'all') {
    list = list.filter(t => (t.category || '').toLowerCase() === currentFilter.toLowerCase());
  }

  if (q) {
    list = list.filter(t => 
      ((t.title || '').toLowerCase().includes(q)) ||
      ((t.template_key || '').toLowerCase().includes(q)) ||
      ((t.subject || '').toLowerCase().includes(q)) ||
      ((t.body_content || '').toLowerCase().includes(q))
    );
  }

  renderTemplatesList(list);
}

function renderTemplatesList(list) {
  const container = document.getElementById('templatesListContainer');
  if (!list || list.length === 0) {
    container.innerHTML = '<div class="alert alert-info">No message templates found matching this filter or search.</div>';
    return;
  }

  let html = `
    <div class="table-responsive bg-white rounded-3 shadow-sm border">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width: 50px;">Status</th>
            <th>Template Name &amp; Key</th>
            <th>Category &amp; Type</th>
            <th>Subject / Preview</th>
            <th>CC / BCC</th>
            <th class="text-end" style="width: 190px;">Actions</th>
          </tr>
        </thead>
        <tbody>
  `;

  list.forEach(t => {
    const isAct = t.is_active == 1;
    const catClass = t.category.toLowerCase() === 'candidate' ? 'badge-candidate' : (t.category.toLowerCase() === 'company' ? 'badge-company' : 'badge-general');
    const typeBadge = t.message_type === 'whatsapp' ? '<span class="badge badge-whatsapp ms-1"><i class="fab fa-whatsapp me-1"></i>WhatsApp</span>' : '<span class="badge bg-secondary ms-1"><i class="fas fa-envelope me-1"></i>Email</span>';

    const ccBccText = [];
    if (t.cc_emails) ccBccText.push(`CC: ${escapeHtml(t.cc_emails)}`);
    if (t.bcc_emails) ccBccText.push(`BCC: ${escapeHtml(t.bcc_emails)}`);
    const ccBccDisplay = ccBccText.length ? `<span class="badge bg-light text-dark border small" title="${ccBccText.join(' | ')}">${ccBccText.join(', ')}</span>` : '<span class="text-muted small">—</span>';

    const deleteBtn = t.is_system == 0 ? `
      <button class="btn btn-sm btn-outline-danger" title="Delete Custom Template" onclick="deleteTemplate(${t.id}, '${escapeHtml(t.title)}')">
        <i class="fas fa-trash-alt"></i>
      </button>` : '';

    html += `
      <tr>
        <td>
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" role="switch" ${isAct ? 'checked' : ''} onchange="toggleTemplateStatus(${t.id}, this.checked)">
          </div>
        </td>
        <td>
          <div class="fw-bold text-dark">${escapeHtml(t.title)}</div>
          <div class="text-muted font-monospace small">${escapeHtml(t.template_key)} ${t.is_system == 1 ? '<span class="badge bg-light text-secondary border">System</span>' : ''}</div>
        </td>
        <td>
          <span class="badge ${catClass}">${escapeHtml(t.category)}</span>
          ${typeBadge}
        </td>
        <td style="max-width: 300px;" class="text-truncate">
          ${t.message_type === 'email' ? `<div class="fw-semibold small text-truncate">${escapeHtml(t.subject || '(No Subject)')}</div>` : ''}
          <div class="text-muted small text-truncate">${escapeHtml(t.body_content.substring(0, 80))}...</div>
        </td>
        <td style="max-width: 180px;" class="text-truncate">
          ${ccBccDisplay}
        </td>
        <td class="text-end">
          <button class="btn btn-sm btn-outline-primary me-1" onclick="openEditTemplateModal(${t.id})">
            <i class="fas fa-edit me-1"></i> Edit
          </button>
          ${deleteBtn}
        </td>
      </tr>
    `;
  });

  html += '</tbody></table></div>';
  container.innerHTML = html;
}

function toggleTemplateStatus(id, isActive) {
  fetch(`${API_URL}?action=toggle_template`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id: id, is_active: isActive ? 1 : 0 })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast(`Template ${isActive ? 'enabled' : 'disabled'}`, 'success');
      loadTemplates();
    } else {
      showToast(data.error || 'Failed to update template status', 'danger');
      loadTemplates();
    }
  })
  .catch(err => {
    console.error(err);
    showToast('Network error updating status', 'danger');
    loadTemplates();
  });
}

function deleteTemplate(id, title) {
  if (!confirm(`Are you sure you want to permanently delete the custom event message template "${title}"?`)) {
    return;
  }

  fetch(`${API_URL}?action=delete_template`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ id: id })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast(data.message, 'success');
      loadTemplates();
    } else {
      showToast(data.error || 'Failed to delete template', 'danger');
    }
  })
  .catch(err => {
    console.error(err);
    showToast('Network error deleting template', 'danger');
  });
}

// ── 5. Edit Template Modal ─────────────────────────────────────
let activeModalTemplate = null;

function openEditTemplateModal(id) {
  fetch(`${API_URL}?action=get_template&id=${id}`)
    .then(r => r.json())
    .then(data => {
      if (!data.success) {
        showToast(data.error || 'Template not found', 'danger');
        return;
      }

      const t = data.template;
      activeModalTemplate = t;

      document.getElementById('edit_tpl_id').value = t.id;
      document.getElementById('edit_tpl_key_display').textContent = t.template_key || '';
      const sysBadge = document.getElementById('edit_tpl_system_badge');
      if (sysBadge) {
        sysBadge.textContent = t.is_system == 1 ? 'System Template' : 'Custom Template';
        sysBadge.className = t.is_system == 1 ? 'badge bg-secondary' : 'badge bg-success';
      }

      document.getElementById('edit_tpl_title').value = t.title || '';
      document.getElementById('edit_tpl_category').value = t.category || 'Candidate';
      document.getElementById('edit_tpl_type').value = t.message_type || 'email';
      document.getElementById('edit_tpl_subject').value = t.subject || '';
      document.getElementById('edit_tpl_from_name').value = t.from_name || '';
      document.getElementById('edit_tpl_from_email').value = t.from_email || '';
      document.getElementById('edit_tpl_reply_to').value = t.reply_to || '';
      document.getElementById('edit_tpl_cc').value = t.cc_emails || '';
      document.getElementById('edit_tpl_bcc').value = t.bcc_emails || '';
      document.getElementById('edit_tpl_body').value = t.body_content || '';
      document.getElementById('edit_tpl_is_active').checked = t.is_active == 1;

      // Adjust UI for WhatsApp vs Email
      const isEmail = t.message_type === 'email';
      document.getElementById('edit_subject_group').style.display = isEmail ? 'block' : 'none';
      document.getElementById('edit_sender_group').style.display = isEmail ? 'flex' : 'none';
      document.getElementById('edit_cc_group').style.display = isEmail ? 'flex' : 'none';
      document.getElementById('testSendPanel').style.display = isEmail ? 'block' : 'none';

      // Render Placeholder Chips
      renderPlaceholderChips(t.available_placeholders || '{name}, {event_name}, {event_date}, {event_time}, {center}');

      // Reset tabs & live preview
      const firstTab = new bootstrap.Tab(document.getElementById('editor-tab'));
      firstTab.show();
      document.getElementById('testEmailFeedback').textContent = '';

      const modal = new bootstrap.Modal(document.getElementById('templateModal'));
      modal.show();
    })
    .catch(err => {
      console.error(err);
      showToast('Network error loading template details', 'danger');
    });
}

let lastFocusedInput = 'body';
document.addEventListener('DOMContentLoaded', () => {
  const sbj = document.getElementById('edit_tpl_subject');
  if (sbj) sbj.addEventListener('focus', () => { lastFocusedInput = 'subject'; });
  const bdy = document.getElementById('edit_tpl_body');
  if (bdy) bdy.addEventListener('focus', () => { lastFocusedInput = 'body'; });
});

function renderPlaceholderChips(placeholdersStr) {
  const container = document.getElementById('placeholdersPalette');
  const items = placeholdersStr.split(',').map(s => s.trim()).filter(Boolean);
  
  let html = '';
  items.forEach(p => {
    html += `<span class="placeholder-chip" onclick="insertPlaceholder('${p}')" title="Click to insert into message">${escapeHtml(p)}</span>`;
  });
  container.innerHTML = html;
}

function insertPlaceholder(p) {
  const target = (lastFocusedInput === 'subject') ? document.getElementById('edit_tpl_subject') : document.getElementById('edit_tpl_body');
  if (!target) return;
  const start = target.selectionStart !== undefined ? target.selectionStart : target.value.length;
  const end = target.selectionEnd !== undefined ? target.selectionEnd : target.value.length;
  const text = target.value;
  target.value = text.substring(0, start) + p + text.substring(end);
  target.focus();
  target.selectionStart = target.selectionEnd = start + p.length;
  if (lastFocusedInput !== 'subject') {
    updateLivePreview();
  }
}

function updateLivePreview() {
  const raw = document.getElementById('edit_tpl_body').value;
  const isEmail = document.getElementById('edit_tpl_type').value === 'email';
  const container = document.getElementById('livePreviewContainer');

  if (!isEmail) {
    container.innerHTML = `<pre style="white-space:pre-wrap;font-family:inherit;">${escapeHtml(raw)}</pre>`;
    return;
  }

  // Demo placeholder replacements for preview
  const demoValues = {
    '{name}': 'Demo Candidate',
    '{registration_id}': '1042',
    '{email}': 'candidate@example.com',
    '{phone}': '+91 9876543210',
    '{state}': 'Delhi',
    '{district}': 'New Delhi',
    '{pin_code}': '110001',
    '{category}': 'General',
    '{gender}': 'Male',
    '{dob}': '2000-05-12',
    '{aadhar_number}': 'XXXX XXXX 1234',
    '{center}': 'Sukhdev Vihar Metro Station',
    '{job_preferences}': 'IT & Computer Services / Sales & Marketing / Customer Support',
    '{event_name}': document.getElementById('event_name').value || 'Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027',
    '{event_date}': document.getElementById('event_date_formatted').value || '21 January 2027 (Thursday)',
    '{event_time}': document.getElementById('event_time').value || '10:00 AM – 3:00 PM',
    '{event_venue}': 'Jamia Millia Islamia University Centenary Gate, Fountain Park, Gate No. 13, Okhla, New Delhi 110025',
    '{nearest_metro}': 'Jamia Millia Islamia & Sukhdev Vihar',
    '{event_collaboration}': 'A collaborative initiative by Saksham Bharti Foundation in association with Jamia National Foundation',
    '{contact_coordinators}': 'Shweta: +91 8368924988 | Farhat Ansari: +91 9716505478',
    '{submission_date}': new Date().toLocaleString(),
    '{contact_person}': 'Rahul Sharma',
    '{company_name}': 'ABC Infotech Pvt Ltd',
    '{dashboard_url}': 'https://www.sakshambharti.org/company_login.php',
    '{venues_list}': '<p><em>[ Configured Centers & Venues List ]</em></p>',
    '{qr_code}': '<div style="display:inline-block;padding:12px;background:#1a2242;color:#fff;border-radius:6px;font-weight:bold;">[ DIGITAL QR PASS ]</div>'
  };

  let rendered = raw;
  for (const [k, v] of Object.entries(demoValues)) {
    rendered = rendered.split(k).join(v);
  }

  container.innerHTML = rendered;
}

function saveTemplateChanges() {
  const payload = {
    id: parseInt(document.getElementById('edit_tpl_id').value, 10),
    title: document.getElementById('edit_tpl_title').value.trim(),
    category: document.getElementById('edit_tpl_category').value,
    message_type: document.getElementById('edit_tpl_type').value,
    subject: document.getElementById('edit_tpl_subject').value.trim(),
    from_name: document.getElementById('edit_tpl_from_name').value.trim(),
    from_email: document.getElementById('edit_tpl_from_email').value.trim(),
    reply_to: document.getElementById('edit_tpl_reply_to').value.trim(),
    cc_emails: document.getElementById('edit_tpl_cc').value.trim(),
    bcc_emails: document.getElementById('edit_tpl_bcc').value.trim(),
    body_content: document.getElementById('edit_tpl_body').value.trim(),
    is_active: document.getElementById('edit_tpl_is_active').checked ? 1 : 0
  };

  if (!payload.title || !payload.body_content) {
    showToast('Please enter both Title and Body Content', 'danger');
    return;
  }

  fetch(`${API_URL}?action=save_template`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast('Template saved successfully!', 'success');
      const modal = bootstrap.Modal.getInstance(document.getElementById('templateModal'));
      if (modal) modal.hide();
      loadTemplates();
    } else {
      showToast(data.error || 'Failed to save template', 'danger');
    }
  })
  .catch(err => {
    console.error(err);
    showToast('Network error while saving template', 'danger');
  });
}

function sendTestEmail() {
  const testEmail = document.getElementById('testEmailInput').value.trim();
  const feedback = document.getElementById('testEmailFeedback');
  const tplKey = activeModalTemplate ? activeModalTemplate.template_key : 'candidate_registration_email';

  if (!testEmail || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(testEmail)) {
    feedback.textContent = 'Please enter a valid email address';
    feedback.className = 'small text-danger mt-1';
    return;
  }

  feedback.textContent = 'Sending test email...';
  feedback.className = 'small text-muted mt-1';

  fetch(`${API_URL}?action=test_send_email`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ test_email: testEmail, template_key: tplKey })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      feedback.textContent = data.message;
      feedback.className = 'small text-success fw-bold mt-1';
    } else {
      feedback.textContent = 'Error: ' + (data.error || 'Failed to send test email');
      feedback.className = 'small text-danger mt-1';
    }
  })
  .catch(err => {
    console.error(err);
    feedback.textContent = 'Network error sending test email';
    feedback.className = 'small text-danger mt-1';
  });
}

// ── 6. Add New Custom Event Message Modal ───────────────────────
function openAddTemplateModal() {
  document.getElementById('new_tpl_title').value = '';
  document.getElementById('new_tpl_key').value = '';
  document.getElementById('new_tpl_category').value = 'General';
  document.getElementById('new_tpl_type').value = 'email';
  document.getElementById('new_tpl_subject').value = '';
  document.getElementById('new_tpl_cc').value = '';
  document.getElementById('new_tpl_bcc').value = '';
  document.getElementById('new_tpl_body').value = '';
  document.getElementById('new_tpl_is_active').checked = true;

  const modal = new bootstrap.Modal(document.getElementById('addTemplateModal'));
  modal.show();
}

function submitNewTemplate() {
  const payload = {
    title: document.getElementById('new_tpl_title').value.trim(),
    template_key: document.getElementById('new_tpl_key').value.trim(),
    category: document.getElementById('new_tpl_category').value,
    message_type: document.getElementById('new_tpl_type').value,
    subject: document.getElementById('new_tpl_subject').value.trim(),
    cc_emails: document.getElementById('new_tpl_cc').value.trim(),
    bcc_emails: document.getElementById('new_tpl_bcc').value.trim(),
    body_content: document.getElementById('new_tpl_body').value.trim(),
    is_active: document.getElementById('new_tpl_is_active').checked ? 1 : 0
  };

  if (!payload.title || !payload.body_content) {
    showToast('Please enter both Title and Body Content', 'danger');
    return;
  }

  fetch(`${API_URL}?action=add_template`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast('New event message added successfully!', 'success');
      const modal = bootstrap.Modal.getInstance(document.getElementById('addTemplateModal'));
      if (modal) modal.hide();
      loadTemplates();
    } else {
      showToast(data.error || 'Failed to add template', 'danger');
    }
  })
  .catch(err => {
    console.error(err);
    showToast('Network error creating template', 'danger');
  });
}

function escapeHtml(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}
</script>

<?php require_once 'includes/footer.php'; ?>
