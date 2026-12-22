<?php
// privacy-policy.php — Official Platform Privacy Policy
$page_title       = 'Privacy Policy | Saksham Bharti';
$page_description = 'Official Privacy Policy for Saksham Bharti and Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027), maintained by Prayogbharti Foundation. Learn about data collection, storage, and individual privacy protections.';
require_once __DIR__ . '/backend/config/db.php';
require_once __DIR__ . '/backend/includes/functions.php';
require_once __DIR__ . '/includes/organization_config.php';
require_once __DIR__ . '/includes/legal_layout.php';
require_once __DIR__ . '/includes/header.php';

$current_year = date('Y');
?>

<?php render_legal_header(
    'privacy-policy',
    'Platform Privacy Policy',
    'Comprehensive disclosure of personal data collection, processing workflows, storage architectures, and grievance redressal mechanisms across all digital touchpoints.',
    'November 2026'
); ?>

<section class="py-4 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">

                    <!-- 1. What Personal Data is Collected -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-clipboard-list"></i></span> 1. What Personal Data We Collect
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Depending on your interaction with the portal (as a job fair candidate, employer partner, volunteer applicant, or website visitor), we collect the following categories of information:
                        </p>
                        <ul class="text-secondary leading-relaxed ps-3">
                            <li><strong>Candidate Details:</strong> Full Name, Father's Name, Date of Birth, Gender, Aadhaar Number, Category, Residential Address, State, City/District, and PIN Code.</li>
                            <li><strong>Communication Coordinates:</strong> Indian Mobile Number (+91) and personal Email Address.</li>
                            <li><strong>Academic &amp; Skill Information:</strong> Educational qualification level (8th, 10th, 12th, Graduate, etc.), stream, past work experience, and job preferences (Preferences 1, 2, and 3).</li>
                            <li><strong>Event Tracking:</strong> Nearest center preference, reference given by, check-in timestamps, QR hall ticket status, and interview records.</li>
                            <li><strong>Technical Logs:</strong> Server access timestamps, browser user-agent strings, and IP address hashes for security monitoring and bot detection.</li>
                        </ul>
                    </div>

                    <hr class="my-4">

                    <!-- 2. Why Information is Collected -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-bullseye"></i></span> 2. Purpose of Collection
                        </h4>
                        <p class="text-secondary leading-relaxed">Personal data is collected strictly for the following legitimate purposes:</p>
                        <ol class="text-secondary leading-relaxed ps-3">
                            <li>To verify identity and eligibility for job fair placement drives and vocational training batches.</li>
                            <li>To match candidate skills and preferences with registered employer openings.</li>
                            <li>To generate and issue candidate hall tickets with secure QR validation.</li>
                            <li>To dispatch transactional interview alerts, batch updates, and appointment reminders.</li>
                            <li>To fulfill non-profit program reporting and placement outcome audits.</li>
                        </ol>
                    </div>

                    <hr class="my-4">

                    <!-- 3. How Personal Data is Processed -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-cogs"></i></span> 3. Processing Workflows
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Data is entered directly by the individual or designated front-desk registration staff. Input data undergoes automated server-side validation, anti-bot mathematical challenges, phone normalization, and state-PIN consistency checks. Processing is strictly manual or rule-based; no automated profiling or invasive biometric processing is conducted.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 4. How Information is Stored -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-server"></i></span> 4. Storage &amp; Encryption Architecture
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Personal data is stored within hardened relational database clusters (MySQL/MariaDB) housed in secure enterprise cloud infrastructure. Critical administrative access tokens and authentication credentials are encrypted using one-way <strong>bcrypt</strong> password hashing. All transmissions are encrypted in transit using <strong>TLS 1.3 / HTTPS</strong>.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 5. Retention Periods -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-history"></i></span> 5. Retention &amp; Data Deletion
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Candidate profiles and event logs are retained for the operational cycle of the corresponding job fair drive and subsequent placement reporting (typically 12 to 24 months). Records past their operational utility undergo automated purging or anonymization, except where statutory compliance mandates retention.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 6. Third-Party Service Providers -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-handshake-angle"></i></span> 6. Third-Party Service Providers &amp; Recipients
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            We do not sell, lease, or monetize personal information. Personal data is shared exclusively with:
                        </p>
                        <ul class="text-secondary leading-relaxed ps-3">
                            <li><strong>Recruiting Employers:</strong> Verified corporate partners interviewing at the job fair.</li>
                            <li><strong>Communication Infrastructure:</strong> Transactional SMS and SMTP email relays for status alerts.</li>
                            <li><strong>Cloud Infrastructure:</strong> Managed cloud hosting and backup storage facilities.</li>
                        </ul>
                    </div>

                    <hr class="my-4">

                    <!-- 7. Security Measures Applied -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-shield-alt"></i></span> 7. Technical &amp; Operational Security Measures
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            The security architecture incorporates parameterized database queries to thwart SQL injection, HTML entity encoding against cross-site scripting (XSS), honeypot traps and rate limiting against automated scraping, and strict role-based access restrictions for administrative staff.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 8. Exercise of Individual Rights -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-user-check"></i></span> 8. How Users Can Exercise Rights
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Individuals have the right to request access to their registered profile, rectify inaccurate information, or request deletion of their records. Requests can be submitted via email to <a href="mailto:info@sakshambharti.org" class="text-primary fw-semibold">info@sakshambharti.org</a> or via our contact portal. Requests are validated and resolved within 30 days.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 9. Grievance Redressal Mechanism -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-headset"></i></span> 9. Grievance Redressal &amp; Contacts
                        </h4>
                        <div class="p-4 rounded-3 border bg-light">
                            <p class="mb-2 text-dark"><strong>Grievance &amp; Compliance Desk:</strong></p>
                            <p class="text-muted small mb-1"><i class="fas fa-building me-2 text-primary"></i> Saksham Bharti / Technology Operations: Prayogbharti Foundation</p>
                            <p class="text-muted small mb-1"><i class="fas fa-envelope me-2 text-primary"></i> <a href="mailto:info@sakshambharti.org" class="text-decoration-none">info@sakshambharti.org</a> / <a href="mailto:info@prayogbharti.org" class="text-decoration-none">info@prayogbharti.org</a></p>
                            <p class="text-muted small mb-0"><i class="fas fa-globe me-2 text-primary"></i> <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer">https://prayogbharti.org/</a></p>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- 10. Communication of Policy Updates -->
                    <div class="mb-4">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-sync-alt"></i></span> 10. Policy Updates &amp; Notifications
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            We reserve the right to modify this Privacy Policy periodically to reflect technological, operational, or statutory enhancements. The updated version will be published on this page with an amended "Effective Date". Continued use of the platform constitutes acknowledgment of the revised terms.
                        </p>
                    </div>

                    <?php render_legal_footer_contact(); ?>

                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
