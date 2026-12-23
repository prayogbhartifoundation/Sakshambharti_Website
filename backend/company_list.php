<?php
// backend/company_list.php
$page_title = 'Company Registrations — Admin';
require_once 'includes/header.php';
$can_edit_companies = is_super_admin() || has_module_permission('companies', 'edit') || has_module_permission('user_management', 'edit');
$can_edit_company_details = is_super_admin() || has_module_permission('companies', 'edit');
$can_delete_companies = is_super_admin() || has_module_permission('companies', 'delete');
?>
<style>
    /* Compact enterprise typography and best-fit aesthetic */
    .company-panel-scope,
    .modal.company-panel-scope {
        font-size: 0.835rem;
        color: #344054;
        line-height: 1.45;
    }
    .company-panel-scope h2, .company-panel-scope .page-header-title {
        font-size: 1.3rem !important;
        letter-spacing: -0.2px;
    }
    .company-panel-scope .btn,
    .modal.company-panel-scope .btn {
        font-size: 0.79rem;
        padding: 0.36rem 0.75rem;
        font-weight: 500;
        border-radius: 6px;
        line-height: 1.35;
    }
    .company-panel-scope .btn-sm,
    .modal.company-panel-scope .btn-sm {
        font-size: 0.73rem;
        padding: 0.24rem 0.55rem;
    }
    .company-panel-scope .form-control,
    .company-panel-scope .form-select,
    .modal.company-panel-scope .form-control,
    .modal.company-panel-scope .form-select {
        font-size: 0.81rem;
        padding: 0.36rem 0.65rem;
        border-radius: 6px;
        border-color: #d0d5dd;
        color: #101828;
    }
    .company-panel-scope .form-control:focus,
    .company-panel-scope .form-select:focus,
    .modal.company-panel-scope .form-control:focus,
    .modal.company-panel-scope .form-select:focus {
        border-color: #2f3e7a;
        box-shadow: 0 0 0 3px rgba(47, 62, 122, 0.12);
    }
    .company-panel-scope .form-label,
    .modal.company-panel-scope .form-label {
        font-size: 0.77rem;
        font-weight: 600;
        color: #344054;
        margin-bottom: 0.25rem;
    }
    #companyTable th {
        font-size: 0.73rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475467;
        background: #f8fafc;
        padding: 8px 10px;
        border-bottom: 1px solid #eaecf0;
    }
    #companyTable td {
        font-size: 0.79rem;
        padding: 8px 10px;
        vertical-align: middle;
        border-bottom: 1px solid #f2f4f7;
    }
    .table-hover tbody tr:hover { background-color: #f8f9fa; cursor: pointer; }
    .status-badge { padding: 3px 8px; border-radius: 12px; font-size: 0.72rem; font-weight: 600; }
    .status-Pending { background-color: #fef3c7; color: #92400e; }
    .status-Approved { background-color: #dcfce7; color: #15803d; }
    .status-Rejected { background-color: #fee2e2; color: #b91c1c; }
    .modal.company-panel-scope .modal-title { font-size: 0.98rem; font-weight: 600; }
    .modal.company-panel-scope .modal-body { font-size: 0.81rem; }
</style>

<div class="company-panel-scope">

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="fw-bold text-dark mb-0 page-header-title"><i class="fas fa-building text-primary me-2"></i> Company Registrations</h2>
    <div class="d-flex gap-2">
        <a href="jobfair.php" class="btn btn-outline-secondary"><i class="fas fa-briefcase me-1"></i> Registrations</a>
        <a href="jobfair_settings.php" class="btn btn-outline-primary"><i class="fas fa-sliders-h me-1"></i> Job Fair Settings</a>
        <button class="btn btn-primary shadow-sm" onclick="inviteCompany()"><i class="fas fa-paper-plane me-1"></i> Invite Company</button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
            <div class="input-group" style="max-width: 420px;">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input id="q" class="form-control border-start-0" placeholder="Search by name, email, phone...">
                <button class="btn btn-primary" id="btnSearch"><i class="fas fa-search me-1"></i> Search</button>
            </div>
            <button class="btn btn-outline-secondary" id="btnRefresh" title="Refresh List"><i class="fas fa-sync-alt me-1"></i> Refresh</button>
            <button class="btn btn-outline-success ms-auto" id="btnExportCsv" onclick="exportCompaniesCsv()" title="Export Companies Data (CSV)"><i class="fas fa-file-csv me-1"></i> Export CSV</button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="companyTable">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Company</th>
                        <th>Contact Person</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Vacancies</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    <tr><td colspan="8" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm me-2"></div>Loading data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div> <!-- end .company-panel-scope -->

<!-- Send Email Modal -->
<div class="modal fade company-panel-scope" id="emailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Send Email to <span id="emailCompanyName" class="text-primary"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="emailCompanyId">
        <div class="mb-3">
            <label class="form-label">Email Template</label>
            <select class="form-select" id="emailTemplate" onchange="loadTemplate()">
                <option value="">-- Select Template --</option>
                <option value="invite">Job Fair Invitation</option>
                <option value="reminder">Event Reminder</option>
                <option value="thanks">Thank You for Participating</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" class="form-control" id="emailSubject">
        </div>
        <div class="mb-3">
            <label class="form-label">Message Body (HTML allowed)</label>
            <textarea class="form-control" id="emailBody" rows="6"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="sendEmail()" id="btnSendEmail">Send Email</button>
      </div>
    </div>
  </div>
</div>

<!-- Invite New Company Modal -->
<div class="modal fade company-panel-scope" id="inviteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Invite New Company</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Company Name</label>
            <input type="text" class="form-control" id="inviteCompanyName" placeholder="e.g. Acme Corp">
        </div>
        <div class="mb-3">
            <label class="form-label">Contact Person Name</label>
            <input type="text" class="form-control" id="inviteContactPerson" placeholder="e.g. John Doe">
        </div>
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control" id="inviteEmail" placeholder="e.g. john@acme.com">
        </div>
        <div class="alert alert-info py-2 small">
            <i class="bi bi-info-circle"></i> A professionally designed email containing job fair details and the registration link will be sent to this address.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="sendInvite()" id="btnSendInvite">Send Invitation</button>
      </div>
    </div>
  </div>
</div>

<!-- View Details Modal -->
<div class="modal fade company-panel-scope" id="viewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Company Registration Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="max-height:75vh; overflow-y:auto;">
        
        <h6 class="text-primary border-bottom pb-2 mb-3">Company Details</h6>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Name of Company</div>
          <div class="col-sm-8 fw-bold" id="viewCompanyName"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Form of Company</div>
          <div class="col-sm-8" id="viewCompanyForm"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Net Worth</div>
          <div class="col-sm-8" id="viewNetWorth"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">No. of Employees</div>
          <div class="col-sm-8" id="viewEmployeeCount"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Company Contact Number</div>
          <div class="col-sm-8" id="viewCompanyPhone"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Company E-mail ID</div>
          <div class="col-sm-8" id="viewCompanyEmail"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Website</div>
          <div class="col-sm-8" id="viewWebsite"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Address</div>
          <div class="col-sm-8" id="viewLocation"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Company Profile</div>
          <div class="col-sm-8" id="viewProfile"></div>
        </div>

        <h6 class="text-primary border-bottom pb-2 mt-4 mb-3">Contact Person Details</h6>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Name of Contact Person</div>
          <div class="col-sm-8" id="viewContactPerson"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Designation</div>
          <div class="col-sm-8" id="viewDesignation"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Mobile Number</div>
          <div class="col-sm-8" id="viewPhone"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">E-mail ID</div>
          <div class="col-sm-8" id="viewEmail"></div>
        </div>

        <h6 class="text-primary border-bottom pb-2 mt-4 mb-3">Hiring Requirements</h6>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Expected Vacancies</div>
          <div class="col-sm-8" id="viewVacancies"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Educational Qualifications</div>
          <div class="col-sm-8" id="viewEdu"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Salary Offered</div>
          <div class="col-sm-8" id="viewSalary"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Job Descriptions & Skills</div>
          <div class="col-sm-8" id="viewJobDesc"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">General Job Preferences</div>
          <div class="col-sm-8" id="viewJobRoles"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Nature of Job</div>
          <div class="col-sm-8" id="viewNatureOfJob"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Type of Job</div>
          <div class="col-sm-8" id="viewJobType"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Work Shift</div>
          <div class="col-sm-8" id="viewJobShift"></div>
        </div>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Hiring Location Address</div>
          <div class="col-sm-8" id="viewHiringLocation"></div>
        </div>

        <h6 class="text-primary border-bottom pb-2 mt-4 mb-3">System</h6>
        <div class="row mb-3">
          <div class="col-sm-4 text-muted">Registration Date</div>
          <div class="col-sm-8" id="viewDate"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Company Modal -->
<div class="modal fade company-panel-scope" id="editCompanyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-edit text-success me-2"></i> Edit Company Registration <span class="text-muted fw-normal" id="editCompanyIdLabel"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editCompanyForm" onsubmit="submitEditCompany(event)">
        <div class="modal-body" style="max-height:75vh; overflow-y:auto;">
          <input type="hidden" id="editCompanyId" name="id">

          <h6 class="text-primary border-bottom pb-2 mb-3">Company Details</h6>
          <div class="row g-3 mb-4">
            <div class="col-md-8">
              <label class="form-label">Name of Company <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="editCompanyName" name="company_name" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Approval Status</label>
              <select class="form-select" id="editStatus" name="status">
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Rejected">Rejected</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Form of Company</label>
              <input type="text" class="form-control" id="editCompanyLegalForm" name="company_form" list="editCompanyFormSuggestions" placeholder="Partnership / Private Ltd. / Public Limited">
            </div>
            <div class="col-md-4">
              <label class="form-label">Net Worth of Company</label>
              <input type="text" class="form-control" id="editNetWorth" name="net_worth" placeholder="e.g. ₹50 Lakhs">
            </div>
            <div class="col-md-4">
              <label class="form-label">No. of Employees</label>
              <input type="text" class="form-control" id="editEmployeeCount" name="employee_count" placeholder="e.g. 50">
            </div>
            <div class="col-md-4">
              <label class="form-label">Company Contact Number</label>
              <input type="text" class="form-control" id="editCompanyPhone" name="company_contact_number">
            </div>
            <div class="col-md-4">
              <label class="form-label">Company E-mail ID</label>
              <input type="email" class="form-control" id="editCompanyEmail" name="company_email">
            </div>
            <div class="col-md-4">
              <label class="form-label">Website</label>
              <input type="text" class="form-control" id="editWebsite" name="website" placeholder="https://...">
            </div>
            <div class="col-12">
              <label class="form-label">Address / Location</label>
              <textarea class="form-control" id="editLocation" name="location" rows="2"></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label">State / UT</label>
              <input type="text" class="form-control" id="editState" name="state">
            </div>
            <div class="col-md-4">
              <label class="form-label">City</label>
              <input type="text" class="form-control" id="editCity" name="city">
            </div>
            <div class="col-md-4">
              <label class="form-label">PIN Code</label>
              <input type="text" class="form-control" id="editPincode" name="pincode" maxlength="10">
            </div>
            <div class="col-12">
              <label class="form-label">Company Profile</label>
              <textarea class="form-control" id="editCompanyProfile" name="company_profile" rows="2"></textarea>
            </div>
          </div>

          <h6 class="text-primary border-bottom pb-2 mb-3">Contact Person Details</h6>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label">Contact Person Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="editContactPerson" name="contact_person" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Designation</label>
              <input type="text" class="form-control" id="editDesignation" name="designation">
            </div>
            <div class="col-md-6">
              <label class="form-label">Login E-mail ID <span class="text-danger">*</span></label>
              <input type="email" class="form-control" id="editEmail" name="email" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="editPhone" name="phone" required>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
            <h6 class="text-primary mb-0">Hiring Requirements</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addEditRequirementRow()">
              <i class="fas fa-plus me-1"></i> Add Requirement
            </button>
          </div>
          <div id="editRequirementsContainer" class="d-flex flex-column gap-3"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success" id="btnSaveCompanyEdit">
            <i class="fas fa-save me-1"></i> Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<datalist id="editEduSuggestions">
  <option value="10th Pass"></option>
  <option value="12th Pass"></option>
  <option value="Graduate"></option>
  <option value="Post Graduate"></option>
  <option value="Diploma"></option>
  <option value="ITI"></option>
</datalist>

<datalist id="editCompanyFormSuggestions">
  <option value="Partnership"></option>
  <option value="Private Ltd."></option>
  <option value="Public Limited"></option>
  <option value="Sole Proprietorship"></option>
  <option value="LLP"></option>
  <option value="Trust / NGO / Society"></option>
</datalist>

<datalist id="editRoleSuggestions">
  <option value="IT & Computer Services"></option>
  <option value="BPO (Telemarketing)"></option>
  <option value="Sales & Marketing"></option>
  <option value="Customer Support"></option>
  <option value="Front Office"></option>
  <option value="Accounts"></option>
  <option value="Training & Coaching"></option>
  <option value="Health & Hospitality"></option>
  <option value="Beauty"></option>
  <option value="Fashion"></option>
  <option value="Stitching & Tailoring"></option>
  <option value="Housekeeping"></option>
  <option value="Others"></option>
</datalist>

<!-- Delete Company Confirmation Modal -->
<div class="modal fade company-panel-scope" id="deleteCompanyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-bottom px-4 py-3 bg-white">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
            <i class="fas fa-trash-alt"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold text-dark mb-0">Delete Company</h5>
            <small class="text-muted">Permanent removal confirmation</small>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="deleteCompanyId">
        <p class="mb-2">Are you sure you want to permanently delete this company registration?</p>
        <div class="p-3 bg-light rounded-3 border mb-3">
          <div class="fw-bold text-dark" id="deleteCompanyName"></div>
          <div class="small text-muted" id="deleteCompanyMeta"></div>
        </div>
        <div class="alert alert-warning py-2 px-3 small mb-0">
          <i class="fas fa-exclamation-triangle me-1"></i> This will also delete any interview records associated with this company. This action cannot be undone.
        </div>
      </div>
      <div class="modal-footer border-top px-4 py-3 bg-light">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="btnConfirmDeleteCompany" onclick="submitDeleteCompany()">
          <i class="fas fa-trash-alt me-1"></i> Delete Company
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Reset Company Password Modal -->
<div class="modal fade" id="resetCompanyPasswordModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header border-bottom px-4 py-3 bg-white">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-2 me-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
            <i class="fas fa-key fa-lg"></i>
          </div>
          <div>
            <h5 class="modal-title fw-bold text-dark mb-0">Reset Company Password</h5>
            <small class="text-muted">Set a new Company Portal password</small>
          </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="resetCompanyId">
        <div class="mb-3">
          <label class="form-label small text-muted fw-semibold">Target Company</label>
          <div class="p-2 bg-light rounded-3">
            <div class="fw-bold text-dark" id="resetCompanyName"></div>
            <div class="small text-muted" id="resetCompanyEmail"></div>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small text-muted fw-semibold">New Password <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="text" id="resetCompanyPasswordInput" class="form-control font-monospace" minlength="6" placeholder="Enter or generate password (min 6 chars)">
            <button type="button" class="btn btn-outline-secondary" onclick="generateCompanyPassword()" title="Generate Strong Password">
              <i class="fas fa-random me-1"></i> Generate
            </button>
            <button type="button" class="btn btn-outline-secondary" onclick="copyCompanyPassword()" title="Copy Password">
              <i class="fas fa-copy"></i>
            </button>
          </div>
        </div>
        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" id="resetCompanyNotify" checked>
          <label class="form-check-label small text-muted" for="resetCompanyNotify">
            <i class="fas fa-envelope text-primary me-1"></i> Send new password via email to <strong id="resetCompanyNotifyEmail"></strong>
          </label>
        </div>
      </div>
      <div class="modal-footer border-top px-4 py-3 bg-light">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary rounded-pill px-4" id="btnResetCompanyPass" onclick="submitResetCompanyPassword()">
          <i class="fas fa-key me-1"></i> Reset Password
        </button>
      </div>
    </div>
  </div>
</div>

<script>
const API = 'api_company_admin.php';
const CAN_EDIT_COMPANIES = <?= $can_edit_companies ? 'true' : 'false' ?>;
const CAN_EDIT_COMPANY_DETAILS = <?= $can_edit_company_details ? 'true' : 'false' ?>;
const CAN_DELETE_COMPANIES = <?= $can_delete_companies ? 'true' : 'false' ?>;
let companiesData = [];

document.addEventListener('DOMContentLoaded', () => {
    fetchData();

    document.getElementById('btnSearch').addEventListener('click', fetchData);
    document.getElementById('btnRefresh').addEventListener('click', fetchData);
    document.getElementById('q').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') fetchData();
    });
});

function exportCompaniesCsv() {
    const q = document.getElementById('q').value.trim();
    const params = new URLSearchParams({ action: 'export_csv', q: q });
    window.location.href = `${API}?${params.toString()}`;
}

function fetchData() {
    const q = document.getElementById('q').value;
    const params = new URLSearchParams({ action: 'list', q: q });

    document.getElementById('tbody').innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm me-2"></div>Loading data...</td></tr>';

    fetch(API, { method: 'POST', body: params })
    .then(r => r.json())
    .then(data => {
        companiesData = data.rows || [];
        renderTable(companiesData);
    })
    .catch(err => {
        console.error(err);
        document.getElementById('tbody').innerHTML = '<tr><td colspan="8" class="text-center text-danger py-4">Error loading data.</td></tr>';
    });
}

function renderTable(rows) {
    const tbody = document.getElementById('tbody');
    tbody.innerHTML = '';
    
    if (rows.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">No company registrations found.</td></tr>';
        return;
    }

    rows.forEach(r => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${r.id}</td>
            <td><strong>${escapeHtml(r.company_name)}</strong></td>
            <td>${escapeHtml(r.contact_person)}</td>
            <td><a href="mailto:${escapeHtml(r.email)}">${escapeHtml(r.email)}</a></td>
            <td>${escapeHtml(r.phone)}</td>
            <td>${escapeHtml(r.vacancies)}</td>
            <td>
                <select class="form-select form-select-sm" style="width: 110px; display:inline-block;" onchange="updateStatus(${r.id}, this.value)">
                    <option value="Pending" ${r.status==='Pending'?'selected':''}>Pending</option>
                    <option value="Approved" ${r.status==='Approved'?'selected':''}>Approved</option>
                    <option value="Rejected" ${r.status==='Rejected'?'selected':''}>Rejected</option>
                </select>
            </td>
            <td class="text-end text-nowrap">
                <button class="btn btn-sm btn-outline-info me-1" onclick="viewDetails(${r.id})" title="View Details"><i class="fas fa-eye"></i></button>
                ${CAN_EDIT_COMPANY_DETAILS ? `<button class="btn btn-sm btn-outline-success me-1" onclick="openEditCompanyModal(${r.id})" title="Edit Company"><i class="fas fa-edit"></i></button>` : ''}
                <button class="btn btn-sm btn-outline-primary me-1" onclick="openEmailModal(${r.id})" title="Send Email"><i class="fas fa-envelope"></i></button>
                ${CAN_EDIT_COMPANIES ? `<button class="btn btn-sm btn-outline-warning me-1" onclick="openResetPasswordModal(${r.id})" title="Reset Password"><i class="fas fa-key"></i></button>` : ''}
                ${CAN_DELETE_COMPANIES ? `<button class="btn btn-sm btn-outline-danger" onclick="openDeleteCompanyModal(${r.id})" title="Delete Company"><i class="fas fa-trash-alt"></i></button>` : ''}
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function updateStatus(id, newStatus) {
    const params = new URLSearchParams({ action: 'update_status', id: id, status: newStatus });
    fetch(API, { method: 'POST', body: params })
    .then(r => r.json())
    .then(res => {
        if (!res.success) alert('Failed to update status: ' + res.error);
    });
}

function openEmailModal(id) {
    const company = companiesData.find(c => Number(c.id) === Number(id));
    if (!company) return;
    
    document.getElementById('emailCompanyId').value = company.id;
    document.getElementById('emailCompanyName').textContent = company.company_name;
    document.getElementById('emailTemplate').value = '';
    document.getElementById('emailSubject').value = '';
    document.getElementById('emailBody').value = '';
    
    new bootstrap.Modal(document.getElementById('emailModal')).show();
}

function loadTemplate() {
    const tpl = document.getElementById('emailTemplate').value;
    const companyId = document.getElementById('emailCompanyId').value;
    const company = companiesData.find(c => Number(c.id) === Number(companyId));
    
    if (tpl === 'invite') {
        document.getElementById('emailSubject').value = 'Special Invitation: Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027 (21 January 2027, Thursday)';
        document.getElementById('emailBody').value = `Dear ${company.contact_person},

Greetings from Saksham Bharti Foundation!

We are pleased to invite you and ${company.company_name} to participate in:

Swami Vivekanand Ajeevika Mahotsav
Job Fair 2027
A collaborative initiative by Saksham Bharti Foundation
in association with Jamia National Foundation

Event Details:
• Date: 21 January 2027 (Thursday)
• Time: 10:00 AM – 3:00 PM
• Venue: Jamia Millia Islamia University Centenary Gate, Fountain Park, Gate No. 13, Okhla, New Delhi 110025
• Nearest Metro Station: Jamia Millia Islamia & Sukhdev Vihar

This event will connect your hiring team with skilled youth, freshers, and vocational candidates across IT & Computer Services, BPO (Telemarketing), Sales & Marketing, Customer Support, Front Office, Accounts, Training & Coaching, Health & Hospitality, Beauty, Fashion, Stitching & Tailoring, and Housekeeping.

We have created a dedicated Company Portal for you to search candidates, scan QR passes, and update interview statuses during the event:
Dashboard URL: https://www.sakshambharti.org/company_login.php
Login Username: ${company.email}
Password: The password you set during registration.

For coordination or assistance, please contact:
• Shweta: +91 8368924988
• Farhat Ansari: +91 9716505478

Warm regards,
Team Saksham Bharti Foundation
www.sakshambharti.org

© ${new Date().getFullYear()} Saksham Bharti. All Rights Reserved.
Powered by Prayogbharti | Research & Development Partner.`;
    } else if (tpl === 'reminder') {
        document.getElementById('emailSubject').value = 'Reminder: Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027 (21 January 2027, Thursday)';
        document.getElementById('emailBody').value = `Dear ${company.contact_person},

This is a gentle reminder regarding ${company.company_name}'s participation in Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027) — a collaborative initiative by Saksham Bharti Foundation in association with Jamia National Foundation.

• Date: 21 January 2027 (Thursday)
• Time: 10:00 AM – 3:00 PM
• Venue: Jamia Millia Islamia University Centenary Gate, Fountain Park, Gate No. 13, Okhla, New Delhi 110025
• Nearest Metro Station: Jamia Millia Islamia & Sukhdev Vihar

Please ensure your hiring team arrives 30 minutes prior for desk setup.

Event Coordinators:
• Shweta: +91 8368924988
• Farhat Ansari: +91 9716505478

Best Regards,
Team Saksham Bharti Foundation

© ${new Date().getFullYear()} Saksham Bharti. All Rights Reserved.
Powered by Prayogbharti | Research & Development Partner.`;
    } else if (tpl === 'thanks') {
        document.getElementById('emailSubject').value = 'Thank You for Participating — Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027)!';
        document.getElementById('emailBody').value = `Dear ${company.contact_person},

Thank you for representing ${company.company_name} at Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027) — a collaborative initiative by Saksham Bharti Foundation in association with Jamia National Foundation. We hope you found great candidates for your vacancies.

For follow-up support, feel free to reach out to Shweta (+91 8368924988) or Farhat Ansari (+91 9716505478).

Best Regards,
Team Saksham Bharti Foundation

© ${new Date().getFullYear()} Saksham Bharti. All Rights Reserved.
Powered by Prayogbharti | Research & Development Partner.`;
    }
}

function sendEmail() {
    const id = document.getElementById('emailCompanyId').value;
    const subject = document.getElementById('emailSubject').value;
    const body = document.getElementById('emailBody').value;
    
    if (!subject || !body) return alert("Please provide a subject and message.");
    
    const btn = document.getElementById('btnSendEmail');
    const ogText = btn.innerHTML;
    btn.innerHTML = 'Sending...';
    btn.disabled = true;

    const params = new URLSearchParams({ action: 'send_email', id: id, subject: subject, body: body });
    fetch(API, { method: 'POST', body: params })
    .then(r => r.json())
    .then(res => {
        btn.innerHTML = ogText;
        btn.disabled = false;
        if (res.success) {
            alert('Email sent successfully!');
            bootstrap.Modal.getInstance(document.getElementById('emailModal')).hide();
        } else {
            alert('Error: ' + res.error);
        }
    });
}

function inviteCompany() {
    document.getElementById('inviteCompanyName').value = '';
    document.getElementById('inviteContactPerson').value = '';
    document.getElementById('inviteEmail').value = '';
    new bootstrap.Modal(document.getElementById('inviteModal')).show();
}

function viewDetails(id) {
    const company = companiesData.find(c => Number(c.id) === Number(id));
    if (!company) return;
    
    document.getElementById('viewCompanyName').textContent = company.company_name;
    document.getElementById('viewCompanyForm').textContent = company.company_form || 'N/A';
    document.getElementById('viewNetWorth').textContent = company.net_worth || 'N/A';
    document.getElementById('viewEmployeeCount').textContent = company.employee_count || 'N/A';
    document.getElementById('viewCompanyPhone').textContent = company.company_contact_number || 'N/A';
    document.getElementById('viewCompanyEmail').textContent = company.company_email || 'N/A';
    document.getElementById('viewWebsite').innerHTML = company.website ? `<a href="${escapeHtml(company.website)}" target="_blank">${escapeHtml(company.website)}</a>` : 'N/A';
    document.getElementById('viewLocation').textContent = company.location || 'N/A';
    document.getElementById('viewProfile').textContent = company.company_profile || 'N/A';

    document.getElementById('viewContactPerson').textContent = company.contact_person;
    document.getElementById('viewDesignation').textContent = company.designation || 'N/A';
    document.getElementById('viewPhone').innerHTML = `<a href="tel:${escapeHtml(company.phone)}">${escapeHtml(company.phone)}</a>`;
    document.getElementById('viewEmail').innerHTML = `<a href="mailto:${escapeHtml(company.email)}">${escapeHtml(company.email)}</a>`;
    
    document.getElementById('viewVacancies').textContent = company.vacancies;
    document.getElementById('viewEdu').textContent = company.edu_qualifications || 'N/A';
    document.getElementById('viewSalary').textContent = company.salary_offered || 'N/A';
    document.getElementById('viewJobDesc').textContent = company.job_descriptions || 'N/A';
    document.getElementById('viewJobRoles').textContent = company.job_roles;
    document.getElementById('viewNatureOfJob').textContent = company.nature_of_job || 'N/A';
    document.getElementById('viewJobType').textContent = company.job_type || 'N/A';
    document.getElementById('viewJobShift').textContent = company.job_shift || 'N/A';
    document.getElementById('viewHiringLocation').textContent = company.hiring_location || 'N/A';
    
    document.getElementById('viewDate').textContent = new Date(company.created_at).toLocaleString();
    
    new bootstrap.Modal(document.getElementById('viewModal')).show();
}

function sendInvite() {
    const company = document.getElementById('inviteCompanyName').value.trim();
    const contact = document.getElementById('inviteContactPerson').value.trim();
    const email = document.getElementById('inviteEmail').value.trim();
    
    if (!company || !contact || !email) return alert("Please fill out all fields.");
    
    const btn = document.getElementById('btnSendInvite');
    const ogText = btn.innerHTML;
    btn.innerHTML = 'Sending...';
    btn.disabled = true;

    const params = new URLSearchParams({ 
        action: 'send_invite', 
        company_name: company, 
        contact_person: contact, 
        email: email 
    });
    
    fetch(API, { method: 'POST', body: params })
    .then(r => r.json())
    .then(res => {
        btn.innerHTML = ogText;
        btn.disabled = false;
        if (res.success) {
            alert('Invitation sent successfully!');
            bootstrap.Modal.getInstance(document.getElementById('inviteModal')).hide();
        } else {
            alert('Error: ' + res.error);
        }
    });
}

function openResetPasswordModal(id) {
    const company = companiesData.find(c => Number(c.id) === Number(id));
    if (!company) return;

    document.getElementById('resetCompanyId').value = company.id;
    document.getElementById('resetCompanyName').textContent = company.company_name;
    document.getElementById('resetCompanyEmail').textContent = company.email || 'No email on file';
    document.getElementById('resetCompanyNotifyEmail').textContent = company.email || 'N/A';

    const notifyCb = document.getElementById('resetCompanyNotify');
    notifyCb.disabled = !company.email;
    notifyCb.checked = !!company.email;

    generateCompanyPassword();
    new bootstrap.Modal(document.getElementById('resetCompanyPasswordModal')).show();
}

function generateCompanyPassword() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789@#$';
    let pass = '';
    for (let i = 0; i < 10; i++) {
        pass += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('resetCompanyPasswordInput').value = pass;
}

function copyCompanyPassword() {
    const val = document.getElementById('resetCompanyPasswordInput').value;
    if (!val) return;
    navigator.clipboard.writeText(val).then(() => {
        alert('Password copied to clipboard.');
    });
}

function submitResetCompanyPassword() {
    const id = document.getElementById('resetCompanyId').value;
    const newPass = document.getElementById('resetCompanyPasswordInput').value.trim();
    const notify = document.getElementById('resetCompanyNotify').checked ? '1' : '0';

    if (newPass.length < 6) {
        alert('Password must be at least 6 characters long.');
        return;
    }

    const btn = document.getElementById('btnResetCompanyPass');
    const ogText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Resetting...';
    btn.disabled = true;

    const params = new URLSearchParams({
        action: 'reset_password',
        id: id,
        new_password: newPass,
        notify_company: notify
    });

    fetch(API, { method: 'POST', body: params })
    .then(r => r.json())
    .then(res => {
        btn.innerHTML = ogText;
        btn.disabled = false;
        if (res.success) {
            alert(res.message || 'Company password reset successfully.');
            bootstrap.Modal.getInstance(document.getElementById('resetCompanyPasswordModal')).hide();
        } else {
            alert('Error: ' + (res.error || 'Failed to reset password.'));
        }
    })
    .catch(err => {
        console.error(err);
        btn.innerHTML = ogText;
        btn.disabled = false;
        alert('Network error while resetting password.');
    });
}

function parseMaybeJsonArray(val) {
    if (Array.isArray(val)) return val;
    if (val === null || val === undefined || val === '') return [];
    const str = String(val).trim();
    if (str.startsWith('[')) {
        try {
            const parsed = JSON.parse(str);
            if (Array.isArray(parsed)) return parsed;
        } catch (e) {}
    }
    return [str];
}

function addEditRequirementRow(req = {}) {
    const container = document.getElementById('editRequirementsContainer');
    const row = document.createElement('div');
    row.className = 'p-3 border rounded-3 bg-light position-relative edit-req-row';
    row.innerHTML = `
        <button type="button" class="btn btn-sm btn-outline-danger position-absolute top-0 end-0 m-2" onclick="removeEditRequirementRow(this)" title="Remove Requirement">
            <i class="fas fa-times"></i>
        </button>
        <div class="row g-2 pe-4">
            <div class="col-md-3">
                <label class="form-label">Vacancies</label>
                <input type="number" class="form-control req-vacancies" name="vacancies[]" min="0" placeholder="e.g. 10">
            </div>
            <div class="col-md-4">
                <label class="form-label">Educational Qualification</label>
                <input type="text" class="form-control req-edu" name="edu_qualifications[]" list="editEduSuggestions" placeholder="e.g. Graduate">
            </div>
            <div class="col-md-5">
                <label class="form-label">Salary Range Offered</label>
                <input type="text" class="form-control req-salary" name="salary_offered[]" placeholder="e.g. ₹15,000 - ₹25,000">
            </div>
            <div class="col-md-4">
                <label class="form-label">Category / Job Role</label>
                <input type="text" class="form-control req-role" name="job_roles[]" list="editRoleSuggestions" placeholder="e.g. IT & Computer Services">
            </div>
            <div class="col-md-4">
                <label class="form-label">Nature of Job</label>
                <input type="text" class="form-control req-nature" name="nature_of_job[]" placeholder="e.g. Desk / Field / Technical">
            </div>
            <div class="col-md-2">
                <label class="form-label">Job Type</label>
                <select class="form-select req-type" name="job_type[]">
                    <option value="">--</option>
                    <option value="Permanent">Permanent</option>
                    <option value="Part Time">Part Time</option>
                    <option value="Internship">Internship</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Work Shift</label>
                <select class="form-select req-shift" name="job_shift[]">
                    <option value="">--</option>
                    <option value="Normal Shift">Normal Shift</option>
                    <option value="Night Shift">Night Shift</option>
                    <option value="Part-Time">Part-Time</option>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Hiring Location Address</label>
                <input type="text" class="form-control req-hiring-loc" name="hiring_location[]" placeholder="Job / Interview location address">
            </div>
            <div class="col-md-7">
                <label class="form-label">Job Description &amp; Skills</label>
                <input type="text" class="form-control req-desc" name="job_descriptions[]" placeholder="Role details & skills">
            </div>
        </div>
    `;
    row.querySelector('.req-vacancies').value = req.vacancies ?? '';
    row.querySelector('.req-edu').value = req.edu ?? '';
    row.querySelector('.req-salary').value = req.salary ?? '';
    row.querySelector('.req-role').value = req.role ?? '';
    row.querySelector('.req-nature').value = req.nature ?? '';
    row.querySelector('.req-type').value = req.job_type ?? '';
    row.querySelector('.req-shift').value = req.job_shift ?? '';
    row.querySelector('.req-hiring-loc').value = req.hiring_loc ?? '';
    row.querySelector('.req-desc').value = req.desc ?? '';
    container.appendChild(row);
}

function removeEditRequirementRow(btn) {
    const container = document.getElementById('editRequirementsContainer');
    const row = btn.closest('.edit-req-row');
    if (container.querySelectorAll('.edit-req-row').length <= 1) {
        row.querySelectorAll('input, select').forEach(inp => inp.value = '');
        return;
    }
    row.remove();
}

function openEditCompanyModal(id) {
    const company = companiesData.find(c => Number(c.id) === Number(id));
    if (!company) return;

    document.getElementById('editCompanyId').value = company.id;
    document.getElementById('editCompanyIdLabel').textContent = `#${company.id}`;
    document.getElementById('editCompanyName').value = company.company_name || '';
    document.getElementById('editStatus').value = ['Pending', 'Approved', 'Rejected'].includes(company.status) ? company.status : 'Pending';
    document.getElementById('editCompanyLegalForm').value = company.company_form || '';
    document.getElementById('editNetWorth').value = company.net_worth || '';
    document.getElementById('editEmployeeCount').value = company.employee_count || '';
    document.getElementById('editCompanyPhone').value = company.company_contact_number || '';
    document.getElementById('editCompanyEmail').value = company.company_email || '';
    document.getElementById('editWebsite').value = company.website || '';
    document.getElementById('editLocation').value = company.location || '';
    document.getElementById('editState').value = company.state || '';
    document.getElementById('editCity').value = company.city || '';
    document.getElementById('editPincode').value = company.pincode || '';
    document.getElementById('editCompanyProfile').value = company.company_profile || '';

    document.getElementById('editContactPerson').value = company.contact_person || '';
    document.getElementById('editDesignation').value = company.designation || '';
    document.getElementById('editEmail').value = company.email || '';
    document.getElementById('editPhone').value = company.phone || '';

    const vacs = parseMaybeJsonArray(company.vacancies);
    const edus = parseMaybeJsonArray(company.edu_qualifications);
    const sals = parseMaybeJsonArray(company.salary_offered);
    const roles = parseMaybeJsonArray(company.job_roles);
    const descs = parseMaybeJsonArray(company.job_descriptions);
    const natures = parseMaybeJsonArray(company.nature_of_job);
    const types = parseMaybeJsonArray(company.job_type);
    const shifts = parseMaybeJsonArray(company.job_shift);
    const hLocs = parseMaybeJsonArray(company.hiring_location);
    const count = Math.max(vacs.length, edus.length, sals.length, roles.length, descs.length, natures.length, types.length, shifts.length, hLocs.length, 1);

    const container = document.getElementById('editRequirementsContainer');
    container.innerHTML = '';
    for (let i = 0; i < count; i++) {
        addEditRequirementRow({
            vacancies: vacs[i] !== undefined ? vacs[i] : '',
            edu: edus[i] !== undefined ? edus[i] : '',
            salary: sals[i] !== undefined ? sals[i] : '',
            role: roles[i] !== undefined ? roles[i] : '',
            desc: descs[i] !== undefined ? descs[i] : '',
            nature: natures[i] !== undefined ? natures[i] : '',
            job_type: types[i] !== undefined ? types[i] : '',
            job_shift: shifts[i] !== undefined ? shifts[i] : '',
            hiring_loc: hLocs[i] !== undefined ? hLocs[i] : ''
        });
    }

    new bootstrap.Modal(document.getElementById('editCompanyModal')).show();
}

function submitEditCompany(e) {
    e.preventDefault();
    const form = document.getElementById('editCompanyForm');
    const fd = new FormData(form);
    fd.append('action', 'update_company');

    const btn = document.getElementById('btnSaveCompanyEdit');
    const ogText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
    btn.disabled = true;

    fetch(API, { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
        btn.innerHTML = ogText;
        btn.disabled = false;
        if (res.success) {
            bootstrap.Modal.getInstance(document.getElementById('editCompanyModal')).hide();
            fetchData();
        } else {
            alert('Error: ' + (res.error || 'Failed to update company details.'));
        }
    })
    .catch(err => {
        console.error(err);
        btn.innerHTML = ogText;
        btn.disabled = false;
        alert('Network error while saving company details.');
    });
}

function openDeleteCompanyModal(id) {
    const company = companiesData.find(c => Number(c.id) === Number(id));
    if (!company) return;

    document.getElementById('deleteCompanyId').value = company.id;
    document.getElementById('deleteCompanyName').textContent = `${company.company_name} (ID #${company.id})`;
    document.getElementById('deleteCompanyMeta').textContent = `${company.contact_person || 'N/A'} • ${company.email || 'No email'} • ${company.phone || 'No phone'}`;
    new bootstrap.Modal(document.getElementById('deleteCompanyModal')).show();
}

function submitDeleteCompany() {
    const id = document.getElementById('deleteCompanyId').value;
    const btn = document.getElementById('btnConfirmDeleteCompany');
    const ogText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Deleting...';
    btn.disabled = true;

    const params = new URLSearchParams({ action: 'delete_company', id: id });
    fetch(API, { method: 'POST', body: params })
    .then(r => r.json())
    .then(res => {
        btn.innerHTML = ogText;
        btn.disabled = false;
        if (res.success) {
            bootstrap.Modal.getInstance(document.getElementById('deleteCompanyModal')).hide();
            fetchData();
        } else {
            alert('Error: ' + (res.error || 'Failed to delete company.'));
        }
    })
    .catch(err => {
        console.error(err);
        btn.innerHTML = ogText;
        btn.disabled = false;
        alert('Network error while deleting company.');
    });
}

function escapeHtml(s) {
    if (!s && s !== 0) return '';
    return String(s)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');
}
</script>

<?php require_once 'includes/footer.php'; ?>
