<?php
// data-protection.php — DPDP Act, 2023 Data Protection Policy
$page_title       = 'Data Protection Policy (DPDP Act, 2023) | Saksham Bharti';
$page_description = 'Official Data Protection Policy aligned with the Digital Personal Data Protection Act, 2023 (DPDP Act). Learn about data principal rights, technical safeguards, and consent management.';
require_once __DIR__ . '/backend/config/db.php';
require_once __DIR__ . '/backend/includes/functions.php';
require_once __DIR__ . '/includes/organization_config.php';
require_once __DIR__ . '/includes/legal_layout.php';
require_once __DIR__ . '/includes/header.php';

$current_year = date('Y');
?>

<?php render_legal_header(
    'data-protection',
    'Data Protection Policy',
    'Statutory compliance framework, technical safeguards, and Data Principal rights designed to align with the Digital Personal Data Protection Act, 2023 (DPDP Act) and applicable Indian rules.',
    'November 2026'
); ?>

<section class="py-4 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">

                    <!-- Mandatory DPDP Declaration Box -->
                    <div class="alert alert-primary border-primary border-opacity-25 rounded-4 p-4 mb-5 shadow-sm" style="background-color: #f0f4ff;">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle bg-primary text-white p-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                <i class="fas fa-shield-halved fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-primary mb-2">Mandatory DPDP Act, 2023 Declaration</h5>
                                <p class="mb-2 text-dark" style="line-height: 1.6; font-size: 0.95rem;">
                                    "This platform is developed and maintained with an emphasis on privacy, data protection and information security. Its data processing practices and security framework are designed to align with the <strong>Digital Personal Data Protection Act, 2023 (DPDP Act)</strong>, and applicable rules and requirements in India.
                                </p>
                                <p class="mb-2 text-dark" style="line-height: 1.6; font-size: 0.95rem;">
                                    Appropriate technical and organizational measures are implemented or maintained, as applicable, to protect digital personal data against unauthorized access, disclosure, alteration, loss, misuse and destruction.
                                </p>
                                <p class="mb-0 text-dark" style="line-height: 1.6; font-size: 0.95rem;">
                                    The platform is committed to transparency, purpose limitation, data minimization, appropriate consent management, accountability and the protection of applicable rights of individuals."
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- CONTROL AREA A: Data Collection & Processing -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-database"></i></span> Control Area A: Data Collection &amp; Purpose Limitation
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Personal data processed by the platform is collected solely for defined, lawful, and specific purposes related to livelihood skilling, job fair recruitment, volunteer engagement, and administrative record-keeping.
                        </p>
                        <div class="table-responsive border rounded-3 mb-3">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Data Category</th>
                                        <th>Data Elements Collected</th>
                                        <th>Lawful Processing Purpose</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Candidate Identification</strong></td>
                                        <td>Full legal name, father's name, date of birth, gender, Aadhaar reference number</td>
                                        <td>Candidate verification, age qualification checks (&ge; 17 yrs), and identity confirmation at interview desks</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Contact Coordinates</strong></td>
                                        <td>Indian mobile number (+91), email address, residential address, district, state, PIN code</td>
                                        <td>Interview call alerts, hall ticket dispatch, SMS notifications, and recruitment follow-up</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Professional &amp; Academic</strong></td>
                                        <td>Qualification level, stream, past experience, preferred job categories (Prefs 1, 2, 3)</td>
                                        <td>Matching candidates with appropriate recruiter vacancies and training batches</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Internal Tracking</strong></td>
                                        <td>Reference Given By, registration timestamp, assigned company, interview comments</td>
                                        <td>Mobilization transparency, event attendance check-in, and placement auditing</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="text-muted small">
                            <i class="fas fa-check-circle text-success me-1"></i> <strong>Data Minimization:</strong> Only fields strictly required for employment facilitation and event management are requested. No sensitive biometric or financial credentials are ever stored.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- CONTROL AREA B: Consent Management -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-handshake"></i></span> Control Area B: Consent Management &amp; Notice
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            In accordance with Section 6 of the DPDP Act, 2023, data processing operates upon clear, affirmative, and informed consent:
                        </p>
                        <ul class="text-secondary leading-relaxed ps-3">
                            <li class="mb-2"><strong>Unbundled Notice:</strong> Candidates are provided clear notice before submitting registration forms stating that data is shared solely with prospective employers for recruitment and skilling initiatives.</li>
                            <li class="mb-2"><strong>Affirmative Action:</strong> Forms require direct submission by the Data Principal; no pre-ticked consent agreements exist.</li>
                            <li class="mb-2"><strong>Consent Records:</strong> Timestamps and declaration places are immutably logged upon registration submission for audit validation.</li>
                            <li class="mb-2"><strong>Withdrawal Mechanism:</strong> Individuals may request consent withdrawal or cancellation of their registration record via the grievance redressal channel, subject to statutory retention limits.</li>
                        </ul>
                    </div>

                    <hr class="my-4">

                    <!-- CONTROL AREA C: Access Management & RBAC -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-user-lock"></i></span> Control Area C: Access Management &amp; Role-Based Access Control (RBAC)
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Access to personal data repositories is governed by strict Role-Based Access Control principles:
                        </p>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6 col-12">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="fas fa-id-badge text-primary me-1"></i> Role Segregation</div>
                                    <div class="text-muted small">Granular permission matrices govern administrative staff (Super Admin, Job Fair Manager, Content Editor, Operations, Auditor) enforcing the principle of least privilege.</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="fas fa-shield-alt text-primary me-1"></i> Privileged Access Controls</div>
                                    <div class="text-muted small">Administrative passwords are encrypted using one-way bcrypt hashing. Brute-force throttling and session regeneration protect authenticated backends.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- CONTROL AREA D: Information Security Safeguards -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-lock"></i></span> Control Area D: Technical Safeguards &amp; Security Controls
                        </h4>
                        <div class="row g-3">
                            <div class="col-md-4 col-12">
                                <div class="border rounded-3 p-3 text-center h-100 bg-light">
                                    <i class="fas fa-key text-primary fa-2x mb-2"></i>
                                    <h6 class="fw-bold text-dark">Data in Transit</h6>
                                    <div class="text-muted small">Enforced HTTPS / TLS 1.3 protocol encryption for all communications across public and administrative interfaces.</div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="border rounded-3 p-3 text-center h-100 bg-light">
                                    <i class="fas fa-code text-primary fa-2x mb-2"></i>
                                    <h6 class="fw-bold text-dark">Injection Prevention</h6>
                                    <div class="text-muted small">PDO Prepared Statements with parameterized queries prevent SQL injection across all database interactions.</div>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="border rounded-3 p-3 text-center h-100 bg-light">
                                    <i class="fas fa-robot text-primary fa-2x mb-2"></i>
                                    <h6 class="fw-bold text-dark">Automated Bot Defense</h6>
                                    <div class="text-muted small">Cryptographic security challenges, honeypot inputs, and rate-limiting protect forms from automated scraping and spamming.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- CONTROL AREA E: Data Retention & Deletion -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-calendar-alt"></i></span> Control Area E: Data Retention &amp; Secure Erasure
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Digital personal data is retained only for the duration necessary to fulfill the recruitment and skilling drive objectives or to meet statutory auditing requirements. Upon expiration of the defined lifecycle or upon a verified erasure request, candidate records undergo secure programmatic deletion from primary databases and backup archives.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- CONTROL AREA F: Security Incident Management -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-bell"></i></span> Control Area F: Security Incident Management &amp; Breach Protocol
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            The technology and infrastructure operations maintain documented incident response workflows. In the event of a confirmed personal data security incident, impact assessments are executed immediately, containment protocols are triggered, and notifications are made to the Data Protection Board of India and affected Data Principals in accordance with statutory guidelines.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- CONTROL AREA G: Data Principal Rights -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-users-cog"></i></span> Control Area G: Data Principal Rights under the DPDP Act
                        </h4>
                        <p class="text-secondary mb-3">Individuals whose personal data is processed on this platform may exercise the following rights:</p>
                        <div class="row g-3">
                            <div class="col-md-6 col-12">
                                <div class="p-3 border rounded-3 bg-light">
                                    <strong>1. Right to Access Information:</strong>
                                    <div class="text-muted small">Right to obtain a summary of personal data being processed and third-party recipients with whom it has been shared.</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="p-3 border rounded-3 bg-light">
                                    <strong>2. Right to Correction &amp; Updating:</strong>
                                    <div class="text-muted small">Right to rectify inaccurate, misleading, or outdated personal coordinates and academic streams.</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="p-3 border rounded-3 bg-light">
                                    <strong>3. Right to Erasure:</strong>
                                    <div class="text-muted small">Right to request erasure of digital personal data once the recruitment purpose is completed.</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="p-3 border rounded-3 bg-light">
                                    <strong>4. Right of Grievance Redressal:</strong>
                                    <div class="text-muted small">Right to an accessible grievance mechanism for prompt resolution of privacy or data processing concerns.</div>
                                </div>
                            </div>
                            <div class="col-md-12 col-12">
                                <div class="p-3 border rounded-3 bg-light">
                                    <strong>5. Right to Nominate:</strong>
                                    <div class="text-muted small">Right to nominate another individual who, in the event of death or incapacity, shall exercise rights under the DPDP Act.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- CONTROL AREA H: Third-Party Data Processing -->
                    <div class="mb-4">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-hand-holding-hand"></i></span> Control Area H: Third-Party Recipient &amp; Processor Governance
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Candidate profiles and credentials are shared strictly with verified recruiting corporate partners participating in the Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027), and with secure delivery infrastructure (transactional email and SMS gateways). Contractual safeguards enforce confidentiality, purpose limitation, and strict non-disclosure obligations upon all receiving entities.
                        </p>
                    </div>

                    <?php render_legal_footer_contact(); ?>

                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
