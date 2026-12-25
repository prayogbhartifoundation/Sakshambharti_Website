<?php
require_once __DIR__ . '/includes/security.php';
$page_title       = 'Saksham Bharti — Company Registration';
$page_description = 'Register your company for Swami Vivekanand Ajeevika Mahotsav - Job Fair 2027 (21 January 2027, Thursday) and connect with verified candidates across India.';
require_once 'includes/header.php';
?>
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    :root{
      --brand:#2346a6;
      --brand-dark:#12306a;
      --muted:#6c757d;
      --card-radius:14px;
    }
    .hero{
      background: linear-gradient(90deg, rgba(35,70,166,0.08), rgba(35,70,166,0.03));
      border-bottom-left-radius: 48px;
      border-bottom-right-radius: 48px;
      padding:32px 0 36px;
      margin-bottom: 28px;
    }
    .event-badge {
      display:inline-flex;
      align-items:center;
      gap:.5rem;
      background: rgba(35,70,166,0.12);
      color:var(--brand);
      padding:.4rem .7rem;
      border-radius:999px;
      font-weight:600;
      font-size:.92rem;
    }
    .hero h1{font-size:1.4rem; margin:0; font-weight:700; color:var(--brand-dark)}
    .hero p.lead{margin:.35rem 0 0; color: #334155}
    .content-wrap{max-width:1100px; margin:0 auto; padding:0 14px}
    .card-modern{
      border-radius:var(--card-radius);
      box-shadow: 0 10px 30px rgba(21,30,63,0.08);
      overflow:visible;
    }
    .form-section-title{
      display:flex;
      align-items:center;
      gap:.8rem;
      font-weight:700;
      color:var(--brand-dark);
      margin-bottom:.6rem;
    }
    .btn-primary-oval{
      background: linear-gradient(180deg,var(--brand) 0%, var(--brand-dark) 100%);
      border: none;
      padding: .7rem 1.4rem;
      border-radius: 999px;
      box-shadow: 0 6px 18px rgba(35,70,166,0.12);
      font-weight:600;
      color:#fff;
    }
    .btn-primary-oval:hover { color:#fff; opacity:0.95; }
    /* Clean internal Bootstrap 5 floating labels with zero overlap */
    .form-floating > .form-control,
    .form-floating > .form-select {
      min-height: calc(3.5rem + 2px);
    }
    .form-floating > label {
      max-width: 100%;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      padding-right: 0.9rem;
    }
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label,
    .form-floating > .form-select ~ label {
      transform: scale(.82) translateY(-.55rem) translateX(.15rem);
      opacity: .92;
      color: var(--brand-dark);
    }
    .form-floating > textarea.form-control {
      min-height: 82px;
    }
    @media (min-width:992px){
      .hero h1{font-size:1.6rem}
      .hero p.lead{font-size:1rem}
    }
    .muted-sm{font-size:.88rem;color:var(--muted)}
    .required {color:#d6336c;margin-left:3px}
</style>

<!-- HERO -->
<header class="hero">
  <div class="content-wrap">
    <div class="d-flex align-items-start gap-3 flex-column flex-md-row">
      <div class="flex-grow-1">
        <div class="event-badge mb-2"><i class="bi bi-calendar-event"></i> 21 January 2027 (Thursday) &bull; Partner With Us</div>
        <h1 class="mb-1" style="white-space:nowrap; font-size:clamp(1.1rem, 3.2vw, 1.85rem);">Swami Vivekanand Ajeevika Mahotsav</h1>
        <div class="fw-bold mb-2" style="color:#d97706; font-size:1.1rem;">Job Fair 2027</div>
        <p class="lead">Company Registration Portal — Register your organization to participate on <strong>21 January 2027 (Thursday)</strong> and hire from a pool of skilled and verified candidates.</p>
      </div>
    </div>
  </div>
</header>

<!-- MAIN -->
<main class="content-wrap mb-5">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-8">
      <div class="card card-modern p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h5 class="mb-0">Company Registration Form</h5>
            <div class="muted-sm">All fields marked with * are mandatory.</div>
          </div>
        </div>

        <form id="companyRegForm" method="POST" action="api_company_public.php">
          
          <!-- COMPANY DETAILS -->
          <div class="mb-4">
            <div class="form-section-title"><i class="bi bi-briefcase-fill"></i> Company Details</div>
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <input required name="company_name" type="text" class="form-control" id="company_name" placeholder="Company Name">
                  <label for="company_name">Name of Company <span class="required">*</span></label>
                </div>
              </div>
              
              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <select required name="company_form" id="company_form" class="form-select notranslate" translate="no">
                    <option value="">Select Form of Company</option>
                    <option value="Partnership">Partnership</option>
                    <option value="Private Ltd.">Private Ltd.</option>
                    <option value="Public Limited">Public Limited</option>
                    <option value="Sole Proprietorship">Sole Proprietorship</option>
                    <option value="LLP">LLP</option>
                    <option value="Trust / NGO / Society">Trust / NGO / Society</option>
                    <option value="Other">Other (Specify)</option>
                  </select>
                  <label for="company_form">Form of Company <span class="required">*</span></label>
                </div>
                <input type="text" class="form-control mt-2 d-none" name="company_form_other" id="company_form_other" placeholder="Specify Form of Company">
              </div>

              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <input name="net_worth" type="text" class="form-control" id="net_worth" placeholder="e.g. ₹50 Lakhs / ₹5 Cr">
                  <label for="net_worth">Net Worth of the Company</label>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <input name="employee_count" type="text" class="form-control" id="employee_count" placeholder="e.g. 50">
                  <label for="employee_count">No. of Employees in Company</label>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <input name="website" type="text" class="form-control" id="website" placeholder="Website URL">
                  <label for="website">Company Website</label>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="input-group">
                  <span class="input-group-text bg-white border-end-0"><i class="bi bi-telephone-fill"></i></span>
                  <div class="form-floating flex-grow-1">
                    <input name="company_contact_number" type="tel" class="form-control border-start-0" id="company_contact_number" value="+91 " placeholder="+91 9XXXXXXXXX" maxlength="15">
                    <label for="company_contact_number">Company Contact Number</label>
                  </div>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <input name="company_email" type="email" class="form-control" id="company_email" placeholder="company@example.com">
                  <label for="company_email">Company's E-mail ID</label>
                </div>
                <div id="companyEmailFeedback" class="small mt-1"></div>
              </div>

              <div class="col-12">
                <div class="form-floating">
                  <textarea required name="location" id="location" class="form-control" placeholder="Office / Building / Street Address" style="height:70px"></textarea>
                  <label for="location">Location / Office Address of Company <span class="required">*</span></label>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <select required name="state" id="company_state" class="form-select">
                    <option value="">Select State / Union Territory</option>
                  </select>
                  <label for="company_state">State / Union Territory <span class="required">*</span></label>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <input required name="pincode" type="text" class="form-control" id="company_pincode" placeholder="PIN Code" maxlength="6" pattern="\d{6}">
                  <label for="company_pincode">PIN Code <span class="required">*</span></label>
                </div>
                <div id="companyPinFeedback" class="small mt-1"></div>
              </div>

              <div class="col-12">
                <div class="form-floating">
                  <textarea name="company_profile" id="company_profile" class="form-control" placeholder="Company Profile" style="height:90px"></textarea>
                  <label for="company_profile">Brief profile of the company</label>
                </div>
              </div>
            </div>
          </div>

          <!-- CONTACT DETAILS -->
          <div class="mb-4">
            <div class="form-section-title"><i class="bi bi-person-lines-fill"></i> Point of Contact Details</div>
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <input required name="contact_person" type="text" class="form-control" id="contact_person" placeholder="Contact Person">
                  <label for="contact_person">Name of Contact Person <span class="required">*</span></label>
                </div>
              </div>
              
              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <input required name="designation" type="text" class="form-control" id="designation" placeholder="Designation">
                  <label for="designation">Designation <span class="required">*</span></label>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-floating">
                  <input required name="email" type="email" class="form-control" id="email" placeholder="name@example.com">
                  <label for="email">E-mail ID (Contact Person) <span class="required">*</span></label>
                </div>
                <div id="emailFeedback" class="small mt-1"></div>
                <small class="text-muted d-block mt-1 ms-1" style="font-size:0.8rem;">Note: This Email ID will be your User ID for login and all further communication.</small>
              </div>

              <div class="col-12 col-md-6">
                <div class="input-group">
                  <span class="input-group-text bg-white border-end-0"><i class="bi bi-phone-fill"></i></span>
                  <div class="form-floating flex-grow-1">
                    <input required name="phone" type="tel" class="form-control border-start-0" id="phone" value="+91 " placeholder="+91 9XXXXXXXXX" maxlength="15">
                    <label for="phone">Mobile Number <span class="required">*</span></label>
                  </div>
                </div>
                <div id="phoneHelp" class="form-text muted-sm">Pre-filled with <code>+91</code>. Enter 10-digit mobile number.</div>
              </div>
            </div>
          </div>

          <!-- JOB DETAILS -->
          <div class="mb-4">
            <div class="form-section-title mb-2">
              <span><i class="bi bi-file-earmark-person-fill"></i> Hiring Requirements</span>
            </div>
            <p class="text-muted small mb-3">
              Enter your first hiring role below (mandatory). Additional sections for <strong>Hiring Requirement #2</strong> and <strong>#3</strong> are provided for multiple job roles—leave them blank or remove them if not needed, or click <strong>Add</strong> below for more.
            </p>
            
            <div id="hiringRequirementsContainer">
              <?php for ($reqIdx = 1; $reqIdx <= 3; $reqIdx++):
                $isFirstReq = ($reqIdx === 1);
                $reqAttr = $isFirstReq ? 'required' : '';
              ?>
              <div class="requirement-block p-3 mb-3 border rounded shadow-sm bg-white" data-initial-required="<?php echo $isFirstReq ? '1' : '0'; ?>">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2 flex-wrap">
                  <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-primary small text-uppercase req-block-title">Hiring Requirement #<?php echo $reqIdx; ?></span>
                    <span class="badge <?php echo $isFirstReq ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary'; ?> req-status-badge" style="font-size:0.72rem;">
                      <?php echo $isFirstReq ? 'Mandatory' : 'Optional'; ?>
                    </span>
                  </div>
                  <button type="button" class="btn btn-sm btn-outline-danger remove-req-btn <?php echo $isFirstReq ? 'd-none' : ''; ?>"><i class="bi bi-trash me-1"></i> Remove</button>
                </div>
                <div class="row g-3">
                  <div class="col-12 col-md-6">
                    <div class="form-floating">
                      <select <?php echo $reqAttr; ?> data-req="1" name="job_roles[]" class="form-select role-select notranslate" translate="no">
                        <option value="">Select Job Category</option>
                        <option value="IT & Computer Services">IT &amp; Computer Services</option>
                        <option value="BPO (Telemarketing)">BPO (Telemarketing)</option>
                        <option value="Sales & Marketing">Sales &amp; Marketing</option>
                        <option value="Customer Support">Customer Support</option>
                        <option value="Front Office">Front Office</option>
                        <option value="Accounts">Accounts</option>
                        <option value="Training & Coaching">Training &amp; Coaching</option>
                        <option value="Health & Hospitality">Health &amp; Hospitality</option>
                        <option value="Beauty">Beauty</option>
                        <option value="Fashion">Fashion</option>
                        <option value="Stitching & Tailoring">Stitching &amp; Tailoring</option>
                        <option value="Housekeeping">Housekeeping</option>
                        <option value="Other">Other (Specify)</option>
                      </select>
                      <label>Category of Job / Role <span class="required req-star <?php echo $isFirstReq ? '' : 'd-none'; ?>">*</span></label>
                    </div>
                    <input type="text" class="form-control mt-2 role-other d-none" name="job_roles_other[]" placeholder="Specify Job Category / Role">
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-floating">
                      <input <?php echo $reqAttr; ?> data-req="1" name="nature_of_job[]" type="text" class="form-control" placeholder="e.g. Desk Job, Field Work, Telecalling, Technical">
                      <label>Nature of Job of Vacant Position <span class="required req-star <?php echo $isFirstReq ? '' : 'd-none'; ?>">*</span></label>
                    </div>
                  </div>

                  <div class="col-12 col-md-4">
                    <div class="form-floating">
                      <input <?php echo $reqAttr; ?> data-req="1" name="vacancies[]" type="number" class="form-control" placeholder="Expected Vacancies" min="1">
                      <label>No. of Vacancies <span class="required req-star <?php echo $isFirstReq ? '' : 'd-none'; ?>">*</span></label>
                    </div>
                  </div>

                  <div class="col-12 col-md-4">
                    <div class="form-floating">
                      <select <?php echo $reqAttr; ?> data-req="1" name="job_type[]" class="form-select notranslate" translate="no">
                        <option value="">Select Type</option>
                        <option value="Permanent">Permanent</option>
                        <option value="Part Time">Part Time</option>
                        <option value="Internship">Internship</option>
                      </select>
                      <label>Type of Job <span class="required req-star <?php echo $isFirstReq ? '' : 'd-none'; ?>">*</span></label>
                    </div>
                  </div>

                  <div class="col-12 col-md-4">
                    <div class="form-floating">
                      <select <?php echo $reqAttr; ?> data-req="1" name="job_shift[]" class="form-select notranslate" translate="no">
                        <option value="">Select Shift</option>
                        <option value="Normal Shift">Normal Shift</option>
                        <option value="Night Shift">Night Shift</option>
                        <option value="Part-Time">Part-Time</option>
                      </select>
                      <label>Work Shift <span class="required req-star <?php echo $isFirstReq ? '' : 'd-none'; ?>">*</span></label>
                    </div>
                  </div>
                  
                  <div class="col-12 col-md-6">
                    <div class="form-floating">
                      <select <?php echo $reqAttr; ?> data-req="1" name="edu_qualifications[]" class="form-select edu-select notranslate" translate="no">
                        <option value="">Select Qualification</option>
                        <option value="10th Pass">10th Pass</option>
                        <option value="12th Pass">12th Pass</option>
                        <option value="Graduate">Graduate</option>
                        <option value="Post Graduate">Post Graduate</option>
                        <option value="Diploma">Diploma</option>
                        <option value="ITI">ITI</option>
                        <option value="Other">Other (Specify)</option>
                      </select>
                      <label>Educational Qualifications <span class="required req-star <?php echo $isFirstReq ? '' : 'd-none'; ?>">*</span></label>
                    </div>
                    <input type="text" class="form-control mt-2 edu-other d-none" name="edu_qualifications_other[]" placeholder="Qualification Details (e.g. Specialization / Branch)">
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label small text-muted mb-1">Salary Range Offered (₹ / Month)</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light">₹</span>
                      <input name="salary_min[]" type="number" min="0" class="form-control" placeholder="Min (e.g. 12000)">
                      <span class="input-group-text bg-light">&ndash;</span>
                      <input name="salary_max[]" type="number" min="0" class="form-control" placeholder="Max (e.g. 25000)">
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-floating">
                      <input <?php echo $reqAttr; ?> data-req="1" name="hiring_location[]" type="text" class="form-control" placeholder="Job / Hiring Location Address">
                      <label>Hiring Location Address <span class="required req-star <?php echo $isFirstReq ? '' : 'd-none'; ?>">*</span></label>
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-floating">
                      <textarea name="job_descriptions[]" class="form-control" placeholder="Job descriptions &amp; skills required" style="height:58px"></textarea>
                      <label>Job descriptions &amp; skills required</label>
                    </div>
                  </div>
                </div>
              </div>
              <?php endfor; ?>
            </div>

            <div class="alert alert-light border d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 py-2 px-3 mt-2 mb-0">
              <div class="small text-secondary mb-0">
                <i class="bi bi-info-circle-fill text-primary me-1"></i>
                If you are hiring candidates for more job roles or positions, please click on the <strong>Add</strong> button to enter additional hiring requirements.
              </div>
              <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 text-nowrap" id="addRequirementBtn">
                <i class="bi bi-plus-circle me-1"></i> Add
              </button>
            </div>
          </div>

          <!-- ACCOUNT PASSWORD SETUP (BEFORE CAPTCHA) -->
          <div class="mb-4">
            <div class="form-section-title"><i class="bi bi-shield-lock-fill"></i> Company Portal Password Setup</div>
            <div class="alert alert-primary bg-primary-subtle border-0 text-dark small py-2 px-3 mb-3">
              <i class="bi bi-key-fill text-primary me-1"></i>
              <strong>Strong Password Guide:</strong> Use at least <strong>8 characters</strong> combining letters (<strong>A-Z</strong>, <strong>a-z</strong>), numbers (<strong>0-9</strong>), and at least one special character (<code>@ # $ ! % &amp; *</code>).
              <div class="mt-1 text-muted">
                <strong>Strong Password Examples:</strong> <code>Saksham@2027</code> or <code>Hiring#Delhi99</code>
              </div>
            </div>
            <div class="row g-3">
              <div class="col-12 col-md-6">
                <div class="input-group">
                  <div class="form-floating flex-grow-1">
                    <input required name="password" type="password" class="form-control" id="password" placeholder="Example: Saksham@2027" minlength="8" autocomplete="new-password">
                    <label for="password">Create Password (e.g. Saksham@2027) <span class="required">*</span></label>
                  </div>
                  <button class="btn btn-outline-secondary" type="button" id="togglePwdBtn" title="Show/Hide Password" aria-label="Show or hide password">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
                <div id="pwdStrengthFeedback" class="small mt-1 text-muted">Include alphanumeric + special character (Example: <code>Saksham@2027</code>).</div>
              </div>

              <div class="col-12 col-md-6">
                <div class="input-group">
                  <div class="form-floating flex-grow-1">
                    <input required type="password" class="form-control" id="confirm_password" placeholder="Confirm Password" minlength="8" autocomplete="new-password">
                    <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                  </div>
                  <button class="btn btn-outline-secondary" type="button" id="toggleCpwdBtn" title="Show/Hide Confirm Password" aria-label="Show or hide confirm password">
                    <i class="bi bi-eye"></i>
                  </button>
                </div>
                <div id="cpwdFeedback" class="small mt-1 text-danger d-none">Passwords do not match.</div>
              </div>
            </div>
          </div>

          <!-- SECURITY CAPTCHA & ANTI-BOT -->
          <?php echo sb_render_captcha_widget('company_reg', 'Company Security Verification'); ?>

          <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary-oval d-flex align-items-center gap-2">
              <i class="bi bi-send-fill"></i> Submit Registration
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>

<script>
    // Password strength, visibility toggles & match validation
    const pwd = document.getElementById('password');
    const cpwd = document.getElementById('confirm_password');
    const pwdFeedback = document.getElementById('pwdStrengthFeedback');
    const cpwdFeedback = document.getElementById('cpwdFeedback');

    function isStrongPassword(val) {
        return /^(?=.*[A-Za-z])(?=.*\d)(?=.*[^A-Za-z0-9\s]).{8,}$/.test(val);
    }

    function wirePwdToggle(btnId, inputEl) {
        const btn = document.getElementById(btnId);
        if (!btn || !inputEl) return;
        btn.addEventListener('click', function() {
            const isPwd = inputEl.type === 'password';
            inputEl.type = isPwd ? 'text' : 'password';
            btn.innerHTML = isPwd ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    }
    wirePwdToggle('togglePwdBtn', pwd);
    wirePwdToggle('toggleCpwdBtn', cpwd);

    function checkPasswordMatch() {
        if (cpwd.value !== '' && cpwd.value !== pwd.value) {
            cpwd.setCustomValidity('Passwords do not match');
            cpwd.classList.add('is-invalid');
            if (cpwdFeedback) cpwdFeedback.classList.remove('d-none');
        } else {
            cpwd.setCustomValidity('');
            cpwd.classList.remove('is-invalid');
            if (cpwdFeedback) cpwdFeedback.classList.add('d-none');
        }
    }

    pwd.addEventListener('input', function() {
        const val = pwd.value;
        if (!val) {
            pwd.setCustomValidity('');
            pwd.classList.remove('is-valid', 'is-invalid');
            if (pwdFeedback) {
                pwdFeedback.className = 'small mt-1 text-muted';
                pwdFeedback.innerHTML = 'Include alphanumeric + special character (Example: <code>Saksham@2027</code>).';
            }
        } else if (isStrongPassword(val)) {
            pwd.setCustomValidity('');
            pwd.classList.remove('is-invalid');
            pwd.classList.add('is-valid');
            if (pwdFeedback) {
                pwdFeedback.className = 'small mt-1 text-success fw-semibold';
                pwdFeedback.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Strong password!';
            }
        } else {
            pwd.setCustomValidity('Password must be at least 8 characters and include letters, numbers, and a special character (e.g. Saksham@2027).');
            pwd.classList.remove('is-valid');
            pwd.classList.add('is-invalid');
            if (pwdFeedback) {
                pwdFeedback.className = 'small mt-1 text-danger';
                pwdFeedback.innerHTML = 'Use 8+ chars with letter, number &amp; special character (Example: <code>Saksham@2027</code>).';
            }
        }
        checkPasswordMatch();
    });
    cpwd.addEventListener('input', checkPasswordMatch);

    // Company Form "Other" toggle
    const compFormSel = document.getElementById('company_form');
    const compFormOther = document.getElementById('company_form_other');
    if (compFormSel && compFormOther) {
        compFormSel.addEventListener('change', function() {
            if (this.value === 'Other') {
                compFormOther.classList.remove('d-none');
                compFormOther.required = true;
                compFormOther.focus();
            } else {
                compFormOther.classList.add('d-none');
                compFormOther.required = false;
                compFormOther.value = '';
            }
        });
    }

    // Dynamic requirements setup
    const container = document.getElementById('hiringRequirementsContainer');
    const addBtn = document.getElementById('addRequirementBtn');

    function syncBlockRequired(block, idx) {
        const inputs = Array.from(block.querySelectorAll('input, select, textarea'));
        const hasAnyValue = inputs.some(el => el.value.trim() !== '');
        const enforce = (idx === 0) || hasAnyValue;

        block.querySelectorAll('[data-req="1"]').forEach(el => {
            if (enforce) el.setAttribute('required', 'required');
            else el.removeAttribute('required');
        });
        block.querySelectorAll('.req-star').forEach(star => {
            star.classList.toggle('d-none', !enforce);
        });
        const badge = block.querySelector('.req-status-badge');
        if (badge) {
            if (idx === 0) {
                badge.className = 'badge bg-primary-subtle text-primary req-status-badge';
                badge.textContent = 'Mandatory';
            } else if (hasAnyValue) {
                badge.className = 'badge bg-warning-subtle text-dark req-status-badge';
                badge.textContent = 'Filled — Complete All * Fields';
            } else {
                badge.className = 'badge bg-secondary-subtle text-secondary req-status-badge';
                badge.textContent = 'Optional';
            }
        }
    }
    
    function attachOtherListeners(block) {
        const eduSelect = block.querySelector('.edu-select');
        const eduOther = block.querySelector('.edu-other');
        eduSelect.addEventListener('change', function() {
            if (this.value === 'Other') {
                eduOther.classList.remove('d-none');
                eduOther.required = true;
                eduOther.placeholder = 'Specify Qualification *';
            } else if (this.value !== '') {
                eduOther.classList.remove('d-none');
                eduOther.required = false;
                eduOther.placeholder = 'Qualification Details (Optional, e.g. B.Tech / B.Com / Trade)';
            } else {
                eduOther.classList.add('d-none');
                eduOther.required = false;
                eduOther.value = '';
            }
        });
        
        const roleSelect = block.querySelector('.role-select');
        const roleOther = block.querySelector('.role-other');
        roleSelect.addEventListener('change', function() {
            if(this.value === 'Other') {
                roleOther.classList.remove('d-none');
                roleOther.required = true;
            } else {
                roleOther.classList.add('d-none');
                roleOther.required = false;
                roleOther.value = '';
            }
        });

        block.querySelectorAll('input, select, textarea').forEach(el => {
            const eventName = el.tagName === 'SELECT' ? 'change' : 'input';
            el.addEventListener(eventName, () => renumberRequirementBlocks());
        });
        
        const removeBtn = block.querySelector('.remove-req-btn');
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                block.remove();
                renumberRequirementBlocks();
            });
        }
    }

    function renumberRequirementBlocks() {
        container.querySelectorAll('.requirement-block').forEach((blk, idx) => {
            const titleEl = blk.querySelector('.req-block-title');
            if (titleEl) titleEl.textContent = `Hiring Requirement #${idx + 1}`;
            const rmBtn = blk.querySelector('.remove-req-btn');
            if (rmBtn) {
                if (idx === 0) rmBtn.classList.add('d-none');
                else rmBtn.classList.remove('d-none');
            }
            syncBlockRequired(blk, idx);
        });
    }
    
    // Attach listeners to all pre-rendered blocks (#1, #2, #3)
    container.querySelectorAll('.requirement-block').forEach(blk => attachOtherListeners(blk));
    renumberRequirementBlocks();
    
    // Add new block (#4, #5, ...)
    addBtn.addEventListener('click', function() {
        const firstBlock = container.querySelector('.requirement-block');
        const clone = firstBlock.cloneNode(true);
        
        // Reset values cleanly while keeping all columns visible & active
        clone.querySelectorAll('input, select, textarea').forEach(el => {
            el.value = '';
            if (el.tagName === 'SELECT') el.selectedIndex = 0;
            if (el.classList.contains('edu-other') || el.classList.contains('role-other')) {
                el.classList.add('d-none');
                el.required = false;
            }
        });
        
        attachOtherListeners(clone);
        container.appendChild(clone);
        renumberRequirementBlocks();
        clone.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });

</script>
<script src="includes/india_geo.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
// Setup Indian Phone Inputs (+91 prefill & 10-digit mobile enforcement)
setupIndianPhoneInput(document.getElementById('company_contact_number'));
setupIndianPhoneInput(document.getElementById('phone'));

// Setup Email Validations
setupEmailValidation(document.getElementById('company_email'), document.getElementById('companyEmailFeedback'), false);
setupEmailValidation(document.getElementById('email'), document.getElementById('emailFeedback'), true);

// Setup India State and PIN Code validation (English placeholder)
setupIndiaStateCityPin({
  stateEl: 'company_state',
  pinEl: 'company_pincode',
  feedbackEl: 'companyPinFeedback',
  statePlaceholder: 'Select State / Union Territory'
});

document.getElementById('companyRegForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  if (!isStrongPassword(pwd.value)) {
      alert('Please set a strong password (minimum 8 characters with letters, numbers, and a special character, e.g. Saksham@2027).');
      pwd.focus();
      return;
  }

  if (cpwd.value !== pwd.value) {
      alert('Passwords do not match.');
      cpwd.focus();
      return;
  }

  // 1. Validate Contact Person Mobile (+91 Indian mobile)
  const phone = document.getElementById('phone').value.trim();
  const phoneDigits = phone.replace(/\D/g, '');
  const validPhone = (phoneDigits.startsWith('91') && phoneDigits.length === 12 && /^[6-9]/.test(phoneDigits.substring(2)))
                  || (phoneDigits.length === 10 && /^[6-9]/.test(phoneDigits));
  if (!validPhone) {
    alert('Please enter a valid 10-digit Indian mobile number for Contact Person (+91 9XXXXXXXXX).');
    document.getElementById('phone').focus();
    return;
  }

  // 2. Validate Contact Person Email
  const email = document.getElementById('email').value.trim();
  if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email)) {
    alert('Please enter a valid E-mail address for Contact Person (e.g. name@company.com).');
    document.getElementById('email').focus();
    return;
  }

  // 3. Validate Company Email (if provided)
  const cemail = document.getElementById('company_email').value.trim();
  if (cemail && !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(cemail)) {
    alert('Please enter a valid Company E-mail address.');
    document.getElementById('company_email').focus();
    return;
  }

  // 4. Validate State
  const st = document.getElementById('company_state').value.trim();
  if (!st) {
    alert('Please select State / Union Territory.');
    document.getElementById('company_state').focus();
    return;
  }

  // 5. Validate PIN Code against State
  const pin = document.getElementById('company_pincode').value.trim();
  const pinRes = validatePinCode(pin, st);
  if (!pinRes.valid) {
    alert(pinRes.error);
    document.getElementById('company_pincode').focus();
    return;
  }

  const btn = this.querySelector('button[type="submit"]');
  const ogText = btn.innerHTML;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...';
  btn.disabled = true;

  const fd = new FormData(this);
  fetch('api_company_public.php', {
    method: 'POST',
    body: fd
  })
  .then(r => r.json())
  .then(data => {
    if(data.success) {
      alert('Registration successful! We will contact you shortly.');
      window.location.href = 'index.php';
    } else {
      alert('Error: ' + data.error);
      if (typeof sb_refresh_captcha === 'function') sb_refresh_captcha('company_reg');
      btn.innerHTML = ogText;
      btn.disabled = false;
    }
  })
  .catch(err => {
    alert('Failed to submit form. Please try again.');
    if (typeof sb_refresh_captcha === 'function') sb_refresh_captcha('company_reg');
    btn.innerHTML = ogText;
    btn.disabled = false;
  });
});
});
</script>

<?php require_once 'includes/footer.php'; ?>
