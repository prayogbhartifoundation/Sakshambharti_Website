<?php
// information-security.php — Information Security Statement
$page_title       = 'Information Security Statement | Saksham Bharti';
$page_description = 'Information Security Statement detailing security engineering standards, encryption, authentication, access governance, and incident response maintained by Prayogbharti Foundation.';
require_once __DIR__ . '/backend/config/db.php';
require_once __DIR__ . '/backend/includes/functions.php';
require_once __DIR__ . '/includes/organization_config.php';
require_once __DIR__ . '/includes/legal_layout.php';
require_once __DIR__ . '/includes/header.php';

$current_year = date('Y');
?>

<?php render_legal_header(
    'information-security',
    'Information Security Statement',
    'Architectural overview of technological safeguards, secure development lifecycle, access governance, and incident management procedures maintaining platform integrity.',
    'November 2026'
); ?>

<section class="py-4 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">

                    <!-- 1. Secure Application Development Practices -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-shield-cat"></i></span> 1. Secure Application Development Lifecycle
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            The platform's technological components are architected and maintained following established OWASP Top 10 security standards and defense-in-depth principles:
                        </p>
                        <div class="row g-3">
                            <div class="col-md-6 col-12">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="fas fa-filter text-primary me-1"></i> Strict Input Validation &amp; Sanitization</div>
                                    <div class="text-muted small">All user inputs undergo strict type casting, regex normalization, and HTML entity encoding to neutralize Cross-Site Scripting (XSS) and injection vectors.</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><i class="fas fa-database text-primary me-1"></i> Parameterized SQL Queries</div>
                                    <div class="text-muted small">Database transactions utilize PHP Data Objects (PDO) with prepared statements, completely segregating query structure from user inputs to prevent SQL Injection.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- 2. Authentication & Authorization -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-fingerprint"></i></span> 2. Authentication, Session &amp; Credential Security
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Authentication across administrative backends and operational portals utilizes cryptographic controls:
                        </p>
                        <ul class="text-secondary leading-relaxed ps-3">
                            <li><strong>Cryptographic Password Hashing:</strong> Administrative passwords are protected using one-way <code>bcrypt</code> key derivation with adaptive work factors. No plaintext credentials are ever stored.</li>
                            <li><strong>Session Security:</strong> Sessions enforce cookie security flags (<code>HttpOnly</code>, <code>SameSite</code>), regenerate session IDs upon privilege elevation to defeat session fixation, and implement automatic expiration timeouts.</li>
                            <li><strong>Brute-Force &amp; Bot Throttling:</strong> Login endpoints implement progressive IP rate-limiting, mathematical CAPTCHA challenges, and anti-abuse safeguards.</li>
                        </ul>
                    </div>

                    <hr class="my-4">

                    <!-- 3. Access Control (RBAC) -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-user-shield"></i></span> 3. Role-Based Access Control (RBAC)
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            System resources are partitioned according to the Principle of Least Privilege. Access is restricted to authorized roles (Super Administrator, Job Fair Manager, Content Editor, Operations Staff, Auditor). Administrative modules verify granular read, edit, and delete permissions on each server-side execution.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 4. Secure Communications -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-lock"></i></span> 4. Transport Layer Security (TLS/HTTPS)
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            All network communications between user devices and our servers are encrypted using modern Transport Layer Security (TLS 1.2 / TLS 1.3) with SHA-256 digital certificates. Insecure HTTP connections are automatically upgraded to HTTPS.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 5. Vulnerability Management & Logging -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-bug"></i></span> 5. Security Monitoring &amp; Vulnerability Management
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Operating systems, web servers, and runtime environments undergo continuous security patch cycles. Centralized error handling suppresses system-level stack traces from public view while logging actionable security diagnostics internally for investigation.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 6. Backup, Resilience & Disaster Recovery -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-cloud-arrow-down"></i></span> 6. Backup &amp; Disaster Recovery
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Relational database archives and codebase snapshots are generated on automated recurring schedules with multi-region redundancy. Backup archives are encrypted, access-restricted, and periodically tested for restoration integrity to ensure operational continuity.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 7. Incident Response -->
                    <div class="mb-4">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-fire-extinguisher"></i></span> 7. Incident Response &amp; Reporting
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            The technology administration maintains dedicated incident response procedures covering identification, containment, eradication, recovery, and post-incident review. Security researchers and users may report vulnerabilities or security concerns to <a href="mailto:info@prayogbharti.org" class="text-primary fw-semibold">info@prayogbharti.org</a>.
                        </p>
                    </div>

                    <?php render_legal_footer_contact(); ?>

                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
