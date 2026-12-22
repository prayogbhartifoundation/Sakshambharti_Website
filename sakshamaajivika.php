<?php
require_once __DIR__ . '/includes/security.php';
$page_title       = 'Saksham Bharti — Swami Vivekanand Ajeevika Mahotsav | Job Fair 2027';
$page_description = 'Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027) is a national-level digital employment and skill-linkage platform designed to connect youth, freshers, skilled workers, and underserved communities with verified employers, vocational training providers, and livelihood opportunities across India.';
require_once 'includes/header.php';
?>
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    :root{
      --brand:#2346a6;
      --brand-dark:#121933;
      --brand-mid:#1f327f;
      --accent:#f4a020;
      --muted:#64748b;
      --card-radius:16px;
    }
    html{scroll-behavior:smooth;}
    .btn-saksham {
      background: linear-gradient(90deg, #2346a6, #12306a);
      color: #fff;
      border: none;
      border-radius: 999px;
      padding: 12px 34px;
      font-weight: 700;
      letter-spacing: 0.3px;
      box-shadow: 0 10px 24px rgba(35, 70, 166, 0.25);
      transition: all 0.25s ease;
    }
    .btn-saksham:hover {
      background: linear-gradient(90deg, #12306a, #2346a6);
      transform: translateY(-1px);
      box-shadow: 0 14px 32px rgba(35, 70, 166, 0.35);
      color: #fff;
    }
    .btn-saksham:active {
      transform: translateY(0);
      box-shadow: 0 8px 18px rgba(35, 70, 166, 0.25);
    }
    .btn-accent-pill{
      background: linear-gradient(135deg, #f4a020 0%, #e08b10 100%);
      color:#121933;
      border:none;
      border-radius:999px;
      padding:12px 28px;
      font-weight:700;
      box-shadow:0 8px 22px rgba(244,160,32,0.32);
      transition:all 0.25s ease;
    }
    .btn-accent-pill:hover{
      background:linear-gradient(135deg, #ffb238 0%, #f4a020 100%);
      color:#121933;
      transform:translateY(-2px);
      box-shadow:0 12px 28px rgba(244,160,32,0.42);
    }
    .btn-glass-pill{
      background:rgba(255,255,255,0.12);
      color:#ffffff;
      border:1px solid rgba(255,255,255,0.28);
      border-radius:999px;
      padding:11px 24px;
      font-weight:600;
      backdrop-filter:blur(8px);
      transition:all 0.25s ease;
    }
    .btn-glass-pill:hover{
      background:rgba(255,255,255,0.22);
      color:#ffffff;
      border-color:rgba(255,255,255,0.5);
      transform:translateY(-2px);
    }
    .content-wrap{max-width:1140px; margin:0 auto; padding:0 16px;}

    /* Partner Logo Strip */
    .partners-bar-wrap{
      background:#ffffff;
      border-bottom:1px solid #e2e8f0;
      padding:14px 0;
    }
    .partner-logo-grid{
      display:grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap:12px;
      align-items:center;
    }
    @media (max-width: 991.98px){
      .partner-logo-grid{
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }
    @media (max-width: 575.98px){
      .partner-logo-grid{
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }
    .partner-logo-item{
      background:#f8fafc;
      border:1px solid #e8eef5;
      border-radius:12px;
      padding:10px 12px;
      display:flex;
      flex-direction:column;
      align-items:center;
      justify-content:center;
      text-align:center;
      height:92px;
      transition:transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .partner-logo-item:hover{
      transform:translateY(-2px);
      border-color:rgba(35,70,166,0.28);
      box-shadow:0 6px 16px rgba(18,25,51,0.06);
      background:#ffffff;
    }
    .partner-logo-item img{
      max-height:54px;
      max-width:100%;
      width:auto;
      object-fit:contain;
      display:block;
    }
    .partner-logo-item img.wide-logo{
      max-height:42px;
    }
    .partner-logo-caption{
      font-size:.69rem;
      font-weight:600;
      color:#475569;
      margin-top:5px;
      line-height:1.15;
    }

    /* Executive Hero */
    .aajivika-hero{
      background: linear-gradient(135deg, #0d142b 0%, #17275c 50%, #2346a6 100%);
      color:#ffffff;
      padding:48px 0 56px;
      position:relative;
      overflow:hidden;
    }
    .aajivika-hero::before,
    .aajivika-hero::after{
      content:"";
      position:absolute;
      border-radius:50%;
      pointer-events:none;
    }
    .aajivika-hero::before{
      width:520px; height:520px;
      top:-200px; right:-120px;
      background:radial-gradient(circle, rgba(244,160,32,0.22) 0%, transparent 70%);
    }
    .aajivika-hero::after{
      width:420px; height:420px;
      bottom:-160px; left:-110px;
      background:radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
    }
    .hero-pill-badge{
      display:inline-flex;
      align-items:center;
      gap:.5rem;
      background:rgba(244,160,32,0.16);
      border:1px solid rgba(244,160,32,0.45);
      color:#ffd17d;
      padding:.45rem 1rem;
      border-radius:999px;
      font-weight:700;
      font-size:.82rem;
      letter-spacing:.4px;
      text-transform:uppercase;
      backdrop-filter:blur(8px);
    }
    .aajivika-hero h1{
      font-size:2.15rem;
      font-weight:800;
      letter-spacing:-0.4px;
      color:#ffffff;
      margin:0;
      line-height:1.15;
    }
    .aajivika-hero .lead-copy{
      color:rgba(255,255,255,0.92);
      font-size:1.04rem;
      line-height:1.65;
    }
    .aajivika-hero .sub-copy{
      color:rgba(255,255,255,0.78);
      font-size:.95rem;
      line-height:1.68;
    }
    .hero-event-panel{
      background:rgba(255,255,255,0.08);
      border:1px solid rgba(255,255,255,0.18);
      border-radius:20px;
      padding:24px;
      backdrop-filter:blur(12px);
      box-shadow:0 20px 44px rgba(0,0,0,0.22);
    }
    .countdown-grid{
      display:grid;
      grid-template-columns:repeat(4, minmax(0, 1fr));
      gap:10px;
    }
    .countdown-box{
      background:rgba(13,20,43,0.65);
      border:1px solid rgba(255,255,255,0.15);
      border-radius:12px;
      padding:10px 6px;
      text-align:center;
    }
    .countdown-num{
      font-size:1.45rem;
      font-weight:800;
      color:#f4a020;
      line-height:1.1;
      font-variant-numeric:tabular-nums;
    }
    .countdown-label{
      font-size:.68rem;
      text-transform:uppercase;
      letter-spacing:.6px;
      color:rgba(255,255,255,0.72);
      margin-top:3px;
    }
    .hero-meta-row{
      display:flex;
      align-items:flex-start;
      gap:10px;
      font-size:.88rem;
      color:rgba(255,255,255,0.9);
      padding:8px 0;
      border-bottom:1px dashed rgba(255,255,255,0.14);
    }
    .hero-meta-row:last-child{border-bottom:none; padding-bottom:0;}

    /* Launch Event Card overlapping hero */
    .launch-card-wrap{
      margin-top:-58px;
      position:relative;
      z-index:5;
      margin-bottom:44px;
    }
    .launch-card{
      background:#ffffff;
      border:1px solid rgba(18,25,51,0.08);
      border-top:4px solid #f4a020;
      border-radius:20px;
      box-shadow:0 18px 45px rgba(18,25,51,0.12);
      padding:28px;
    }
    .launch-collab-pill{
      display:inline-flex;
      align-items:center;
      gap:8px;
      background:#f8fafc;
      color:#121933;
      border:1px solid #dbe4ef;
      border-radius:12px;
      padding:7px 14px;
      font-weight:700;
      font-size:.9rem;
    }
    .launch-collab-pill img{
      height:22px;
      width:auto;
      object-fit:contain;
    }
    .launch-info-tile{
      background:#f8fafc;
      border:1px solid #e2e8f0;
      border-radius:14px;
      padding:15px 16px;
      height:100%;
    }
    .launch-info-tile .tile-icon{
      width:40px;
      height:40px;
      border-radius:10px;
      background:rgba(31,50,127,0.1);
      color:#1f327f;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      font-size:1.15rem;
      flex-shrink:0;
    }

    /* Event Highlights & Steps */
    .event-highlights-section{
      margin-top:44px;
      margin-bottom:48px;
    }
    .highlight-card{
      background:#ffffff;
      border:1px solid #e2e8f0;
      border-radius:16px;
      padding:22px;
      height:100%;
      box-shadow:0 6px 20px rgba(18,25,51,0.04);
      transition:transform .2s ease, box-shadow .2s ease;
    }
    .highlight-card:hover{
      transform:translateY(-3px);
      box-shadow:0 12px 28px rgba(18,25,51,0.08);
    }
    .highlight-icon{
      width:46px;
      height:46px;
      border-radius:12px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      font-size:1.25rem;
      margin-bottom:14px;
    }
    .steps-banner{
      background:linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%);
      border:1px solid #dbe4f3;
      border-radius:18px;
      padding:24px;
    }
    .step-badge-num{
      width:34px;
      height:34px;
      border-radius:50%;
      background:#1f327f;
      color:#ffffff;
      font-weight:800;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      flex-shrink:0;
    }
    .section-divider-header{
      padding-top:26px;
      margin-top:0;
      margin-bottom:18px;
    }
    .aajivika-hero-top-border{
      border-top:1px solid #e2e8f0;
    }

    /* Portal Interfaces Grid (after form) */
    .interfaces-section{
      background:#f8fafc;
      border-top:1px solid #e2e8f0;
      padding:48px 0 54px;
      margin-top:44px;
    }
    .interface-card{
      background:#ffffff;
      border:1px solid #e2e8f0;
      border-radius:16px;
      padding:22px;
      height:100%;
      display:flex;
      flex-direction:column;
      box-shadow:0 6px 20px rgba(18,25,51,0.04);
      transition:transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
      text-decoration:none;
      color:inherit;
    }
    .interface-card:hover{
      transform:translateY(-4px);
      box-shadow:0 14px 34px rgba(18,25,51,0.1);
      border-color:rgba(31,50,127,0.35);
      color:inherit;
    }
    .interface-icon-box{
      width:48px;
      height:48px;
      border-radius:12px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      font-size:1.35rem;
      margin-bottom:14px;
    }
    .interface-cta{
      margin-top:auto;
      padding-top:14px;
      font-weight:700;
      font-size:.88rem;
      display:inline-flex;
      align-items:center;
      gap:6px;
    }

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
      color:#12306a;
      margin-bottom:.6rem;
    }
    .form-note{font-size:.9rem;color:var(--muted);margin-bottom:6px}
    .btn-primary-oval{
      background: linear-gradient(180deg,var(--brand) 0%, #12306a 100%);
      border: none;
      padding: .7rem 1.4rem;
      border-radius: 999px;
      box-shadow: 0 6px 18px rgba(35,70,166,0.12);
      font-weight:600;
    }
    .btn-outline-soft{
      border-radius: 999px;
      color:#12306a;
      border:1px solid rgba(35,70,166,0.18);
      background:transparent;
    }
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
      color: #12306a;
    }
    .form-floating > textarea.form-control {
      min-height: 88px;
    }
    .age-display{font-size:.92rem;color:#334155}
    @media (min-width:992px){
      .aajivika-hero h1{font-size:2.65rem;}
      .launch-collab-col{border-right:1px solid #e2e8f0; padding-right:1.75rem;}
    }
    .muted-sm{font-size:.88rem;color:var(--muted)}
    .required {color:#d6336c;margin-left:3px}
    .input-icon {min-width:40px; text-align:center; color:var(--muted)}
</style>

<!-- PARTNER LOGOS BAR -->
<section class="partners-bar-wrap">
  <div class="content-wrap">
    <div class="partner-logo-grid">
      <div class="partner-logo-item">
        <img src="assets/images/partners/saksham-bharti-foundation.png" alt="Saksham Bharti Foundation" class="wide-logo">
      </div>
      <div class="partner-logo-item">
        <img src="assets/images/partners/jamia-national-foundation.jpg" alt="Jamia National Foundation">
      </div>
      <div class="partner-logo-item">
        <img src="assets/images/partners/saksham-rozgar-society.png" alt="Saksham Rozgar Society">
        <div class="partner-logo-caption">Saksham Rozgar Society</div>
      </div>
      <div class="partner-logo-item">
        <img src="assets/images/partners/saksham-bharti.png" alt="Saksham Bharti - Aksham Se Saksham">
        <div class="partner-logo-caption">Saksham Bharti</div>
      </div>
    </div>
  </div>
</section>

<?php
$job_pref_options = [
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

<!-- CANDIDATE REGISTRATION SECTION (MOVED TO TOP BELOW PARTNER LOGOS) -->
<section class="content-wrap section-divider-header" id="regFormSection">
  <div class="text-center text-lg-start mb-2">
    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">
      <i class="bi bi-person-badge me-1"></i> Candidate Registration Form
    </span>
    <h1 class="fw-bold mb-1" style="color:#121933; font-size:clamp(1.02rem, 2.5vw, 1.75rem); line-height:1.25;">
      Registration for
      <span class="d-block mt-1" style="white-space:nowrap;">Swami Vivekanand Ajeevika Mahotsav</span>
    </h1>
    <div class="fw-bold mb-2" style="color:#f4a020; font-size:1.15rem;">Job Fair 2027</div>
    <p class="text-muted small mb-0">Complete your candidate registration below for <strong>21 January 2027 (Thursday)</strong> to reserve your seat and generate your digital QR pass.</p>
  </div>
</section>

  <!-- MAIN -->
  <main class="content-wrap mb-5">
    <div class="row g-4">
      <!-- FORM column -->
      <div class="col-12 col-lg-7">
        <div class="card card-modern p-3 p-md-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h5 class="mb-0">Job Registration Form</h5>
              <div class="muted-sm">All fields marked with * are mandatory.</div>
            </div>
          </div>

          <form id="regForm" method="POST" action="sakshamaajivika_process.php" novalidate>
            <!-- PERSONAL DETAILS -->
            <div class="mb-4">
              <div class="form-section-title mb-3"><i class="bi bi-person-circle"></i> Personal Details</div>
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <input required name="name" type="text" class="form-control" id="name" placeholder="Full name">
                    <label for="name">Full Name (पूरा नाम लिखें ) <span class="required">*</span></label>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <input name="email" type="email" class="form-control" id="email" placeholder="name@example.com">
                    <label for="email">Email ID (ईमेल आईडी)</label>
                  </div>
                  <div id="emailFeedback" class="small mt-1"></div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="input-group">
                    <span class="input-icon input-group-text bg-white border-end-0"><i class="bi bi-telephone-fill"></i></span>
                    <div class="form-floating flex-grow-1">
                      <input required id="phone" name="phone" type="tel" class="form-control border-start-0" value="+91 " placeholder="+91 9XXXXXXXXX" aria-describedby="phoneHelp" maxlength="15">
                      <label for="phone">Contact Number (फोन) <span class="required">*</span></label>
                    </div>
                  </div>
                  <div id="phoneHelp" class="form-text muted-sm">Pre-filled with <code>+91</code>. Enter 10-digit Indian mobile number.</div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <input required name="father_name" type="text" class="form-control" id="father_name" placeholder="Father's name">
                    <label for="father_name">Father's Name (पिता का नाम )<span class="required">*</span></label>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <input required id="dob" name="dob" type="date" class="form-control" placeholder="DOB" oninput="calculateAge()">
                    <label for="dob">Date of Birth (जन्मतिथि )<span class="required">*</span></label>
                  </div>
                  <div id="age_display" class="age-display mt-1"></div>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-1">Gender (लिंग )<span class="required">*</span></label>
                  <div class="d-flex gap-3 pt-1 notranslate" translate="no">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="gender" id="g_male" value="Male" required>
                      <label class="form-check-label" for="g_male">Male</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="gender" id="g_female" value="Female">
                      <label class="form-check-label" for="g_female">Female</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="gender" id="g_transgender" value="Transgender">
                      <label class="form-check-label" for="g_transgender">Transgender</label>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <select required name="category" id="category" class="form-select notranslate" translate="no">
                      <option value="">Select Category (श्रेणी चुनें)</option>
                      <option value="General">General (सामान्य)</option>
                      <option value="OBC">OBC (अन्य पिछड़ा वर्ग)</option>
                      <option value="SC">SC (अनुसूचित जाति)</option>
                      <option value="ST">ST (अनुसूचित जनजाति)</option>
                      <option value="EWS">EWS (आर्थिक रूप से कमजोर वर्ग)</option>
                      <option value="Minority">Minority (अल्पसंख्यक)</option>
                      <option value="PwD">PwD / Divyangjan (दिव्यांगजन)</option>
                      <option value="Others">Others (अन्य)</option>
                    </select>
                    <label for="category">Category (श्रेणी / सामाजिक वर्ग) <span class="required">*</span></label>
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-floating">
                    <textarea required name="res_address" id="res_address" class="form-control" placeholder="House / Flat / Street Address in English" style="height:88px"></textarea>
                    <label for="res_address">Residential Address (In English Only)<span class="required">*</span></label>
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-floating">
                    <textarea required name="permanent_address" id="permanent_address" class="form-control" placeholder="Permanent Address as per Aadhaar Card in English" style="height:88px"></textarea>
                    <label for="permanent_address">Permanent Address (As per Aadhaar Card) (In English Only)<span class="required">*</span></label>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <select required name="state" id="state" class="form-select notranslate" translate="no">
                      <option value="">Select State / UT (राज्य चुनें)</option>
                    </select>
                    <label for="state">State / UT (राज्य)<span class="required">*</span></label>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <input required name="pin_code" id="pin_code" type="text" class="form-control" placeholder="PIN code" maxlength="6" pattern="\d{6}">
                    <label for="pin_code">PIN Code (पिन कोड)<span class="required">*</span></label>
                  </div>
                  <div id="pinFeedback" class="small mt-1"></div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <input required name="aadhar_number" id="aadhar_number" type="text" class="form-control" placeholder="Aadhar" maxlength="12" pattern="\d{12}">
                    <label for="aadhar_number">Aadhar Number (आधार नंबर )<span class="required">*</span></label>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <select required name="center" id="center" class="form-select notranslate" translate="no">
                      <option value="">Select Centre</option>
                      <option value="Raghubir Nagar">Raghubir Nagar</option>
                      <option value="Ranjeet Vihar">Ranjeet Vihar</option>
                      <option value="Vikas Nagar">Vikas Nagar</option>
                      <option value="Aya Nagar">Aya Nagar</option>
                      <option value="Nangloi">Nangloi</option>
                      <option value="Dwarka">Dwarka</option>
                      <option value="Noida">Noida</option>
                      <option value="Jamia Millia Islamia">Jamia Millia Islamia</option>
                      <option value="Others">Others</option>
                    </select>
                    <label for="center">Nearest Saksham Bharti Centre (English Only)<span class="required">*</span></label>
                  </div>
                </div>
              </div>
            </div>

            <!-- EDUCATION -->
            <div class="mb-4 mt-4">
              <div class="form-section-title mb-3"><i class="bi bi-mortarboard-fill"></i> Education & Experience</div>
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <select required name="education" id="education" class="form-select notranslate" translate="no">
                      <option value="">Select</option>
                      <option value="8th">8th</option>
                      <option value="10th">10th</option>
                      <option value="12th">12th</option>
                      <option value="Graduation">Graduation</option>
                      <option value="Post Graduation">Post Graduation</option>
                      <option value="Diploma">Diploma</option>
                    </select>
                    <label for="education">Academic Qualification ( शैक्षिक योग्यता )<span class="required">*</span></label>
                  </div>
                  <div class="mt-2" id="education_other_wrapper" style="display: none;">
                    <div class="form-floating">
                      <input name="education_other" id="education_other" type="text" class="form-control" placeholder="Enter Qualification Details">
                      <label for="education_other" id="education_other_label">Qualification Details (e.g. Degree / Board / Trade / Year)</label>
                    </div>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <select required name="education_stream" id="education_stream" class="form-select notranslate" translate="no">
                      <option value="">Select Stream</option>
                      <option value="Medical">Medical</option>
                      <option value="Non Medical">Non Medical</option>
                      <option value="Commerce">Commerce</option>
                      <option value="Arts">Arts</option>
                      <option value="Vocational">Vocational</option>
                      <option value="Others">Others</option>
                    </select>
                    <label for="education_stream">Education Stream ( शैक्षिक धारा )<span class="required">*</span></label>
                  </div>
                  <div class="mt-2" id="education_stream_other_wrapper" style="display: none;">
                    <div class="form-floating">
                      <input name="education_stream_other" id="education_stream_other" type="text" class="form-control" placeholder="Enter Stream Details">
                      <label for="education_stream_other" id="education_stream_other_label">Education Stream Details (e.g. Subjects / Specialization)</label>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-floating">
                    <input name="additional_qualification" id="additional_qualification" type="text" class="form-control" placeholder="Example: Beauty Course, Computer Course, Diploma in Computer Applications, etc.">
                    <label for="additional_qualification">Additional Qualification (Diploma / Certificate / Course, if any)</label>
                  </div>
                  <div class="form-text muted-sm">Example: Beauty Course, Computer Course, Diploma in Computer Applications, etc.</div>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-1">Are you experienced? (क्या आपके पास अनुभव है?  )<span class="required">*</span></label>
                  <div class="d-flex gap-3 pt-1 notranslate" translate="no">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="experienced" id="exp_yes" value="Yes" required>
                      <label class="form-check-label" for="exp_yes">Yes</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" name="experienced" id="exp_no" value="No">
                      <label class="form-check-label" for="exp_no">No</label>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-floating">
                    <textarea name="experience_details" id="experience_details" class="form-control" placeholder="Experience (if any)" style="height:88px"></textarea>
                    <label for="experience_details">If experienced, give brief details (यदि अनुभव है, तो संक्षिप्त विवरण दें )</label>
                  </div>
                </div>
              </div>
            </div>

            <!-- JOB PREFERENCES -->
            <div class="mb-4 mt-4">
              <div class="form-section-title mb-3"><i class="bi bi-briefcase-fill"></i> Job Preferences</div>
              <div class="row g-3">
                <?php for ($pref_idx = 1; $pref_idx <= 3; $pref_idx++): ?>
                <div class="col-12">
                  <div class="form-floating">
                    <select required name="job_pref_<?= $pref_idx ?>" id="job_pref_<?= $pref_idx ?>" class="form-select notranslate" translate="no">
                      <option value="">Select</option>
                      <?php foreach ($job_pref_options as $jp_opt): ?>
                      <option value="<?= htmlspecialchars($jp_opt) ?>"><?= htmlspecialchars($jp_opt) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <label for="job_pref_<?= $pref_idx ?>">Job Preference - <?= $pref_idx ?> ( रोज़गार प्राथमिकता-<?= $pref_idx ?>)<span class="required">*</span></label>
                  </div>
                  <div class="mt-2" id="job_pref_<?= $pref_idx ?>_other_wrapper" style="display: none;">
                    <div class="form-floating">
                      <input name="job_pref_<?= $pref_idx ?>_other" id="job_pref_<?= $pref_idx ?>_other" type="text" class="form-control" placeholder="Specify Job Preference <?= $pref_idx ?>">
                      <label for="job_pref_<?= $pref_idx ?>_other">Please specify Job Preference - <?= $pref_idx ?> Details <span class="required">*</span></label>
                    </div>
                  </div>
                </div>
                <?php endfor; ?>

                <div class="col-12">
                  <div class="form-floating">
                    <select name="reference_by" id="reference_by" class="form-select notranslate" translate="no">
                      <option value="">Select Reference ( संदर्भ चुनें )</option>
                      <option value="Aakash Mathur">Aakash Mathur</option>
                      <option value="Akil">Akil</option>
                      <option value="Ananya">Ananya</option>
                      <option value="Anjali">Anjali</option>
                      <option value="Anshu">Anshu</option>
                      <option value="Avneesh">Avneesh</option>
                      <option value="Diya">Diya</option>
                      <option value="Garima">Garima</option>
                      <option value="Kajal">Kajal</option>
                      <option value="Kaushal">Kaushal</option>
                      <option value="Kavyanshi">Kavyanshi</option>
                      <option value="Khushboo">Khushboo</option>
                      <option value="Lakshya">Lakshya</option>
                      <option value="Manisha">Manisha</option>
                      <option value="Manisha Sagar">Manisha Sagar</option>
                      <option value="Nandani">Nandani</option>
                      <option value="Nikita Sharma">Nikita Sharma</option>
                      <option value="Nikki">Nikki</option>
                      <option value="Pooja Chauhan">Pooja Chauhan</option>
                      <option value="Priyanka Bisht">Priyanka Bisht</option>
                      <option value="Ranjana">Ranjana</option>
                      <option value="Renu">Renu</option>
                      <option value="Sandhya">Sandhya</option>
                      <option value="Shilpa">Shilpa</option>
                      <option value="Shivani">Shivani</option>
                      <option value="Shweta">Shweta</option>
                      <option value="Sonam">Sonam</option>
                      <option value="Vivek Kumar">Vivek Kumar</option>
                      <option value="Other">Other ( अन्य )</option>
                    </select>
                    <label for="reference_by">Reference Given By  ( संदर्भ देने वाले का नाम )</label>
                  </div>
                </div>

                <div class="col-12" id="reference_other_wrapper" style="display: none;">
                  <div class="form-floating">
                    <input name="reference_by_other" id="reference_by_other" type="text" class="form-control" placeholder="Specify Reference Name">
                    <label for="reference_by_other">Please specify Reference Name ( संदर्भ देने वाले का नाम लिखें )<span class="required">*</span></label>
                  </div>
                </div>

                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <input name="decl_place" id="decl_place" type="text" class="form-control" placeholder="Place (In English)">
                    <label for="decl_place">Place (In English)</label>
                  </div>
                </div>

                <?php
                date_default_timezone_set('Asia/Kolkata');
                $today_date = date('Y-m-d');
                ?>
                <div class="col-12 col-md-6">
                  <div class="form-floating">
                    <input name="decl_date" id="decl_date" type="date" class="form-control" value="<?php echo $today_date; ?>" readonly>
                    <label for="decl_date">Date</label>
                  </div>
                </div>

              </div>
            </div>

            <!-- SECURITY CAPTCHA & ANTI-BOT -->
            <?php echo sb_render_captcha_widget('candidate', ''); ?>

            <div class="d-flex justify-content-between align-items-center mt-3">
              <div class="muted-sm">By submitting you agree to share these details for recruitment purposes only.</div>
              <div>
                <button type="submit" class="btn btn-saksham" id="submitBtn">
                  Submit</button>
              </div>
            </div>

          </form>
        </div>
      </div>

      <!-- INFO / SIDEBAR column -->
      <div class="col-12 col-lg-5">
        <div class="card card-modern p-3 p-md-4">
          <h6 class="mb-2">What Swami Vivekanand Ajeevika Mahotsav Does</h6>
          <p class="form-note mb-3">Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027) is not just a job board; it is a complete employability ecosystem.</p>

<p>The platform enables:</p>
          <ul>
            <li>Job seekers to register, showcase their skills, education, and preferences</li>
            <li>Employers to post jobs, internships, and hiring drives</li>
            <li>Training partners to map candidates to skilling programs</li>
            <li>NGOs, CSR programs, and government initiatives to monitor placement outcomes</li>
            <li>Career counselors to guide candidates towards better livelihood pathways</li>
          </ul>
          <ul class="list-unstyled mb-3">
            <li class="d-flex align-items-start mb-2">
              <i class="bi bi-shield-lock-fill me-2 text-muted" style="font-size:1.1rem"></i>
              <div>
                <strong>Data Use:</strong> Your data is solely used for recruitment purposes only. 
                We have dedicated centres mentioned on the <a href="https://www.sakshambharti.org" target="_blank">Saksham Bharti website</a> for more information.
              </div>
            </li>
          </ul>

          <hr>

          <h3>For Job Seekers</h3>
          <p>Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027) supports:</p>
          <ul>
            <li>Students</li>
            <li>Fresh graduates</li>
            <li>ITI, diploma and vocational trainees</li>
            <li>Skilled and semi-skilled workers</li>
            <li>Women workforce</li>
            <li>Rural and urban youth</li>
            <li>Persons seeking reskilling or career transition</li>
          </ul>

          <h6 class="mb-2 mt-4">Quick Tips</h6>
          <ol class="small lh-sm">
            <li>Use full legal name (matching ID).</li>
            <li>Minimum age is <strong>17 years</strong> — DOB validation is enforced.</li>
            <li>Carry original Aadhaar/ID for verification on the day.</li>
          </ol>
        </div>
      </div>
    </div>
  </main>

<!-- HERO -->
<header class="aajivika-hero aajivika-hero-top-border">
  <div class="content-wrap position-relative" style="z-index:2;">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-7">
        <div class="hero-pill-badge mb-3">
          <i class="bi bi-calendar2-check-fill"></i>
          <span>21 January 2027 (Thursday) &bull; Official Job Fair</span>
        </div>
        <h2 class="mb-1 text-white fw-bold" style="white-space:nowrap; font-size:clamp(1.12rem, 3.1vw, 2.15rem); line-height:1.15;">Swami Vivekanand Ajeevika Mahotsav</h2>
        <div class="fs-4 fw-bold text-white mb-2" style="letter-spacing:0.3px;">Job Fair 2027</div>
        <div class="fs-5 fw-semibold text-warning mb-3">
          Empowering Capable Hearts with Sustainable Livelihoods
        </div>
        <p class="lead-copy mb-3">
          Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027) is a national-level digital employment and skill-linkage platform designed to connect youth, freshers, skilled workers, and underserved communities with verified employers, vocational training providers, and livelihood opportunities across India.
        </p>
        <p class="sub-copy mb-4">
          The portal is built to bridge the gap between skills, employability, and sustainable livelihoods by enabling structured hiring, transparent job matching, and continuous skill upskilling all through a single secure digital platform. Swami Vivekanand Ajeevika Mahotsav operates under the mission of <strong class="text-warning">&ldquo;Aksham Se Saksham&rdquo;</strong>.
        </p>
        <div class="d-flex flex-wrap gap-3 align-items-center">
          <a href="#regFormSection" class="btn btn-accent-pill">
            <i class="bi bi-pencil-square me-2"></i>Register for the Event
          </a>
          <a href="#eventHighlights" class="btn btn-glass-pill">
            <i class="bi bi-stars me-2"></i>Event Highlights
          </a>
          <a href="#portalInterfaces" class="btn btn-glass-pill">
            <i class="bi bi-grid-3x3-gap-fill me-2"></i>All Portal Links
          </a>
        </div>
      </div>

      <!-- Right: Event Launch Countdown & Summary Card -->
      <div class="col-lg-5">
        <div class="hero-event-panel">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
              <i class="bi bi-broadcast me-1"></i> Event Countdown
            </span>
            <span class="small text-white-50 fw-semibold">New Delhi</span>
          </div>

          <div class="countdown-grid mb-4" id="launchCountdown">
            <div class="countdown-box">
              <div class="countdown-num" id="cdDays">--</div>
              <div class="countdown-label">Days</div>
            </div>
            <div class="countdown-box">
              <div class="countdown-num" id="cdHours">--</div>
              <div class="countdown-label">Hours</div>
            </div>
            <div class="countdown-box">
              <div class="countdown-num" id="cdMins">--</div>
              <div class="countdown-label">Mins</div>
            </div>
            <div class="countdown-box">
              <div class="countdown-num" id="cdSecs">--</div>
              <div class="countdown-label">Secs</div>
            </div>
          </div>

          <div class="hero-meta-row">
            <i class="bi bi-calendar-event text-warning mt-1"></i>
            <div><strong>Date:</strong> 21 January 2027 (Thursday)</div>
          </div>
          <div class="hero-meta-row">
            <i class="bi bi-clock text-warning mt-1"></i>
            <div><strong>Time:</strong> 10:00 AM &ndash; 3:00 PM</div>
          </div>
          <div class="hero-meta-row">
            <i class="bi bi-geo-alt text-warning mt-1"></i>
            <div>
              <strong>Venue:</strong> Jamia Millia Islamia University Centenary Gate, Fountain Park, Gate No. 13, Okhla, New Delhi 110025
              <div class="mt-1">
                <a href="https://maps.app.goo.gl/eqNcMucQmhQoUctu8" target="_blank" rel="noopener noreferrer" class="text-warning text-decoration-none small fw-semibold"><i class="bi bi-map me-1"></i>View Map &rarr;</a>
              </div>
            </div>
          </div>
          <div class="hero-meta-row">
            <i class="bi bi-train-front text-warning mt-1"></i>
            <div><strong>Metro:</strong> Jamia Millia Islamia &amp; Sukhdev Vihar</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- EVENT HIGHLIGHTS & PARTICIPATION FLOW -->
<section class="content-wrap event-highlights-section" id="eventHighlights">
  <div class="text-center mb-4">
    <span class="text-uppercase fw-bold small" style="color:#f4a020; letter-spacing:1px;">Why Attend Swami Vivekanand Ajeevika Mahotsav &bull; Job Fair 2027</span>
    <h3 class="fw-bold mb-1" style="color:#121933;">Connecting Talent, Skills &amp; Opportunity</h3>
    <p class="text-muted small mx-auto mb-0" style="max-width:660px;">Join candidates, educators, skilling partners, and verified hiring companies at Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027) on 21 January 2027 (Thursday) to explore careers and digital skill pathways.</p>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
      <div class="highlight-card">
        <div class="highlight-icon bg-primary bg-opacity-10 text-primary">
          <i class="bi bi-people-fill"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1">Verified Employers</h6>
        <p class="text-muted small mb-0">Connect directly with participating recruiters offering entry- to mid-level career roles across sectors.</p>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="highlight-card">
        <div class="highlight-icon bg-warning bg-opacity-10 text-warning">
          <i class="bi bi-qr-code"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1">Instant QR Hall Pass</h6>
        <p class="text-muted small mb-0">Generate your personal digital registration QR pass for quick check-in and recruiter interviews.</p>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="highlight-card">
        <div class="highlight-icon bg-success bg-opacity-10 text-success">
          <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1">Skill &amp; Career Linkage</h6>
        <p class="text-muted small mb-0">Map your qualifications to vocational training, upskilling tracks, and career guidance counselors.</p>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3">
      <div class="highlight-card">
        <div class="highlight-icon bg-info bg-opacity-10 text-info">
          <i class="bi bi-graph-up-arrow"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1">Structured Tracking</h6>
        <p class="text-muted small mb-0">Transparent interview feedback, candidate status updates, and real-time analytics under one platform.</p>
      </div>
    </div>
  </div>

  <!-- 3-Step Participation Strip -->
  <div class="steps-banner">
    <div class="row align-items-center g-3">
      <div class="col-lg-3 text-center text-lg-start">
        <div class="fw-bold text-dark fs-6">How to Participate</div>
        <div class="text-muted small">Three quick steps for candidates</div>
      </div>
      <div class="col-lg-3">
        <div class="d-flex align-items-center gap-2">
          <span class="step-badge-num">1</span>
          <div class="small"><strong class="d-block text-dark">Register Online</strong>Fill out the event form above</div>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="d-flex align-items-center gap-2">
          <span class="step-badge-num">2</span>
          <div class="small"><strong class="d-block text-dark">Get QR Pass</strong>Download &amp; save your digital pass</div>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="d-flex align-items-center gap-2">
          <span class="step-badge-num">3</span>
          <div class="small"><strong class="d-block text-dark">Attend &amp; Interview</strong>21 January 2027 (Thursday) &bull; JMI Centenary Gate (Gate No. 13), Okhla</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ACCESS ALL PORTAL INTERFACES (BELOW EVENT INFO) -->
<section class="interfaces-section" id="portalInterfaces">
  <div class="content-wrap">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
      <div>
        <span class="text-uppercase fw-bold small" style="color:#f4a020; letter-spacing:1px;">Digital Ecosystem</span>
        <h3 class="fw-bold mb-1" style="color:#121933;">Access All Swami Vivekanand Ajeevika Mahotsav &mdash; Job Fair 2027 Interfaces</h3>
        <p class="text-muted small mb-0">Dedicated portals for candidates, employers, event volunteers, analytics viewers, and coordinators.</p>
      </div>
    </div>

    <div class="row g-3">
      <!-- 1. Candidate Registration -->
      <div class="col-md-6 col-lg-4">
        <a href="#regFormSection" class="interface-card">
          <div class="interface-icon-box bg-primary bg-opacity-10 text-primary">
            <i class="bi bi-person-plus-fill"></i>
          </div>
          <h5 class="fw-bold text-dark mb-1">Candidate Registration</h5>
          <p class="text-muted small mb-0">For Job Seekers &amp; Youth — Register above to generate your official digital QR pass for interviews.</p>
          <span class="interface-cta text-primary">Go to Registration Form <i class="bi bi-arrow-up"></i></span>
        </a>
      </div>

      <!-- 2. Company Registration -->
      <div class="col-md-6 col-lg-4">
        <a href="company_registration.php" class="interface-card">
          <div class="interface-icon-box bg-warning bg-opacity-10 text-warning">
            <i class="bi bi-building-add"></i>
          </div>
          <h5 class="fw-bold text-dark mb-1">Company Registration</h5>
          <p class="text-muted small mb-0">For Employers &amp; Recruiters — Register your organization, share job vacancies, and reserve a hiring desk.</p>
          <span class="interface-cta text-warning-emphasis">Register Organization <i class="bi bi-arrow-right"></i></span>
        </a>
      </div>

      <!-- 3. Company Portal Login -->
      <div class="col-md-6 col-lg-4">
        <a href="company_login.php" class="interface-card">
          <div class="interface-icon-box bg-success bg-opacity-10 text-success">
            <i class="bi bi-briefcase-fill"></i>
          </div>
          <h5 class="fw-bold text-dark mb-1">Company Portal</h5>
          <p class="text-muted small mb-0">For Verified Employers — Scan QR codes, search candidates, record interview status, and download reports.</p>
          <span class="interface-cta text-success">Open Company Login <i class="bi bi-arrow-right"></i></span>
        </a>
      </div>

      <!-- 4. Registration Desk / Volunteer Portal -->
      <div class="col-md-6 col-lg-4">
        <a href="frontdesk_login.php" class="interface-card">
          <div class="interface-icon-box bg-info bg-opacity-10 text-info">
            <i class="bi bi-qr-code-scan"></i>
          </div>
          <h5 class="fw-bold text-dark mb-1">Registration Desk (Volunteer)</h5>
          <p class="text-muted small mb-0">For Front-Desk Volunteers — Verify candidate passes via QR scan or search and mark live attendance.</p>
          <span class="interface-cta text-info-emphasis">Open Volunteer Desk <i class="bi bi-arrow-right"></i></span>
        </a>
      </div>

      <!-- 5. Job Fair Analytics -->
      <div class="col-md-6 col-lg-4">
        <a href="analytics.php" class="interface-card">
          <div class="interface-icon-box" style="background:rgba(111,66,193,0.1); color:#6f42c1;">
            <i class="bi bi-bar-chart-line-fill"></i>
          </div>
          <h5 class="fw-bold text-dark mb-1">Job Fair Analytics</h5>
          <p class="text-muted small mb-0">Live Data &amp; Insights — Track candidate registrations, education streams, centers, and job demand trends.</p>
          <span class="interface-cta" style="color:#6f42c1;">Explore Live Analytics <i class="bi bi-arrow-right"></i></span>
        </a>
      </div>

      <!-- 6. Admin Portal -->
      <div class="col-md-6 col-lg-4">
        <a href="backend/login.php" class="interface-card">
          <div class="interface-icon-box bg-dark bg-opacity-10 text-dark">
            <i class="bi bi-shield-lock-fill"></i>
          </div>
          <h5 class="fw-bold text-dark mb-1">Admin Control Portal</h5>
          <p class="text-muted small mb-0">For Coordinators &amp; Administrators — Manage registrations, employers, volunteers, and platform settings.</p>
          <span class="interface-cta text-dark">Admin Sign In <i class="bi bi-arrow-right"></i></span>
        </a>
      </div>
    </div>
  </div>
</section>

  <script>
    // Event Launch Countdown (21 January 2027 (Thursday), 10:00 AM IST)
    (function initLaunchCountdown() {
      const targetMs = new Date('2027-01-21T10:00:00+05:30').getTime();
      const dEl = document.getElementById('cdDays');
      const hEl = document.getElementById('cdHours');
      const mEl = document.getElementById('cdMins');
      const sEl = document.getElementById('cdSecs');
      if (!dEl || !hEl || !mEl || !sEl) return;

      function tick() {
        const diff = Math.max(0, targetMs - Date.now());
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hrs  = Math.floor((diff / (1000 * 60 * 60)) % 24);
        const mins = Math.floor((diff / (1000 * 60)) % 60);
        const secs = Math.floor((diff / 1000) % 60);

        dEl.textContent = String(days).padStart(2, '0');
        hEl.textContent = String(hrs).padStart(2, '0');
        mEl.textContent = String(mins).padStart(2, '0');
        sEl.textContent = String(secs).padStart(2, '0');
      }
      tick();
      setInterval(tick, 1000);
    })();
  </script>

  <script>
    // Age calculation & validation
    function calculateAge() {
      const dobEl = document.getElementById('dob');
      const disp = document.getElementById('age_display');
      const dobVal = dobEl.value;
      disp.textContent = '';

      if (!dobVal) return;

      const b = new Date(dobVal);
      const t = new Date();
      let age = t.getFullYear() - b.getFullYear();
      const m = t.getMonth() - b.getMonth();
      if (m < 0 || (m === 0 && t.getDate() < b.getDate())) age--;

      disp.innerHTML = `Age: <strong>${age} years</strong>`;
      if (age < 17) {
        disp.innerHTML += ' <span style="color:#d6336c">— Minimum age is 17</span>';
        dobEl.setCustomValidity('Candidate must be at least 17 years old.');
      } else {
        dobEl.setCustomValidity('');
      }
    }
  </script>

  <script src="includes/india_geo.js"></script>
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    // Setup Indian Phone Input with prefilled +91
    setupIndianPhoneInput(document.getElementById('phone'));

    // Setup Email Validation
    setupEmailValidation(document.getElementById('email'), document.getElementById('emailFeedback'), false);

    // Setup India States and PIN Code validation
    setupIndiaStateCityPin({
      stateEl: 'state',
      pinEl: 'pin_code',
      feedbackEl: 'pinFeedback'
    });

    // Shared handler for detail / "Others" inputs on select dropdowns
    const otherConfigs = [
      {
        selectId: 'education', wrapperId: 'education_other_wrapper', inputId: 'education_other',
        labelElId: 'education_other_label', label: 'Academic Qualification', showOnAny: true,
        otherLabelHtml: 'Please specify Qualification <span class="required">*</span>',
        anyLabelHtml: 'Qualification Details (e.g. Degree / Board / Trade / Year)'
      },
      {
        selectId: 'education_stream', wrapperId: 'education_stream_other_wrapper', inputId: 'education_stream_other',
        labelElId: 'education_stream_other_label', label: 'Education Stream', showOnAny: true,
        otherLabelHtml: 'Please specify Education Stream <span class="required">*</span>',
        anyLabelHtml: 'Education Stream Details (e.g. Subjects / Specialization)'
      },
      { selectId: 'job_pref_1', wrapperId: 'job_pref_1_other_wrapper', inputId: 'job_pref_1_other', label: 'Job Preference - 1' },
      { selectId: 'job_pref_2', wrapperId: 'job_pref_2_other_wrapper', inputId: 'job_pref_2_other', label: 'Job Preference - 2' },
      { selectId: 'job_pref_3', wrapperId: 'job_pref_3_other_wrapper', inputId: 'job_pref_3_other', label: 'Job Preference - 3' },
      { selectId: 'reference_by', wrapperId: 'reference_other_wrapper', inputId: 'reference_by_other', label: 'Reference Name' }
    ];

    function toggleOtherField(cfg, focusOnOpen) {
      const sel = document.getElementById(cfg.selectId);
      const wrap = document.getElementById(cfg.wrapperId);
      const inp = document.getElementById(cfg.inputId);
      if (!sel || !wrap || !inp) return;
      const val = sel.value;
      const isOther = (val === 'Other' || val === 'Others');
      const shouldShow = cfg.showOnAny ? (val !== '') : isOther;

      if (cfg.labelElId) {
        const lbl = document.getElementById(cfg.labelElId);
        if (lbl) lbl.innerHTML = isOther ? cfg.otherLabelHtml : cfg.anyLabelHtml;
      }

      if (shouldShow) {
        wrap.style.display = 'block';
        if (isOther) {
          inp.setAttribute('required', 'required');
        } else {
          inp.removeAttribute('required');
        }
        if (focusOnOpen) inp.focus();
      } else {
        wrap.style.display = 'none';
        inp.removeAttribute('required');
        inp.value = '';
      }
    }

    otherConfigs.forEach(cfg => {
      const sel = document.getElementById(cfg.selectId);
      if (sel) {
        sel.addEventListener('change', () => toggleOtherField(cfg, true));
        toggleOtherField(cfg, false);
      }
    });

    // Form submit validation
    document.getElementById('regForm').addEventListener('submit', function(e) {
      // 1. Phone validation
      const phone = document.getElementById('phone').value.trim();
      const phoneDigits = phone.replace(/\D/g, '');
      const validPhone = (phoneDigits.startsWith('91') && phoneDigits.length === 12 && /^[6-9]/.test(phoneDigits.substring(2)))
                      || (phoneDigits.length === 10 && /^[6-9]/.test(phoneDigits));
      if (!validPhone) {
        alert('Please enter a valid 10-digit Indian mobile number (+91 9XXXXXXXXX).');
        document.getElementById('phone').focus();
        e.preventDefault();
        return;
      }

      // 2. Email validation (if provided)
      const email = document.getElementById('email').value.trim();
      if (email && !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email)) {
        alert('Please enter a valid email address (e.g. name@example.com).');
        document.getElementById('email').focus();
        e.preventDefault();
        return;
      }

      // 2b. Ensure location/address/place fields are entered in English only
      const nonEnglishRe = /[\u0900-\u097F]/;
      const resAddrEl = document.getElementById('res_address');
      if (!resAddrEl || !resAddrEl.value.trim()) {
        alert('Please enter your Residential Address (In English Only).');
        if (resAddrEl) resAddrEl.focus();
        e.preventDefault();
        return;
      }
      if (nonEnglishRe.test(resAddrEl.value)) {
        alert('Please enter Residential Address in English only.');
        resAddrEl.focus();
        e.preventDefault();
        return;
      }
      const permAddrEl = document.getElementById('permanent_address');
      if (!permAddrEl || !permAddrEl.value.trim()) {
        alert('Please enter your Permanent Address (As per Aadhaar Card) in English.');
        if (permAddrEl) permAddrEl.focus();
        e.preventDefault();
        return;
      }
      if (nonEnglishRe.test(permAddrEl.value)) {
        alert('Please enter Permanent Address in English only.');
        permAddrEl.focus();
        e.preventDefault();
        return;
      }
      const declPlaceEl = document.getElementById('decl_place');
      if (declPlaceEl && nonEnglishRe.test(declPlaceEl.value)) {
        alert('Please enter Place in English only.');
        declPlaceEl.focus();
        e.preventDefault();
        return;
      }
      const addQualEl = document.getElementById('additional_qualification');
      if (addQualEl && nonEnglishRe.test(addQualEl.value)) {
        alert('Please enter Additional Qualification in English only.');
        addQualEl.focus();
        e.preventDefault();
        return;
      }

      // 2c. Mandatory Academic Qualification & Education Stream
      const eduEl = document.getElementById('education');
      if (!eduEl || !eduEl.value.trim()) {
        alert('Please select your Academic Qualification.');
        if (eduEl) eduEl.focus();
        e.preventDefault();
        return;
      }
      const streamEl = document.getElementById('education_stream');
      if (!streamEl || !streamEl.value.trim()) {
        alert('Please select your Education Stream.');
        if (streamEl) streamEl.focus();
        e.preventDefault();
        return;
      }

      // 3. State validation
      const state = document.getElementById('state').value.trim();
      if (!state) {
        alert('Please select your State / UT (राज्य).');
        document.getElementById('state').focus();
        e.preventDefault();
        return;
      }

      // 4. PIN code validation against State
      const pin = document.getElementById('pin_code').value.trim();
      const pinCheck = validatePinCode(pin, state);
      if (!pinCheck.valid) {
        alert(pinCheck.error);
        document.getElementById('pin_code').focus();
        e.preventDefault();
        return;
      }

      // 5. Aadhar check
      const aadhar = document.getElementById('aadhar_number').value.trim();
      if (aadhar && !/^\d{12}$/.test(aadhar)) {
        alert('Aadhar must be 12 digits.');
        document.getElementById('aadhar_number').focus();
        e.preventDefault();
        return;
      }

      // 6. Validate all "Other" / "Others" free-text inputs when selected
      for (const cfg of otherConfigs) {
        const sel = document.getElementById(cfg.selectId);
        const inp = document.getElementById(cfg.inputId);
        if (sel && inp && (sel.value === 'Other' || sel.value === 'Others')) {
          if (!inp.value.trim()) {
            alert(`Please specify details for ${cfg.label}.`);
            inp.focus();
            e.preventDefault();
            return;
          }
        }
      }
    });
  });
  </script>
<?php require_once 'includes/footer.php'; ?>
