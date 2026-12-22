<?php
// terms.php — Terms & Conditions of Platform Use
$page_title       = 'Terms & Conditions | Saksham Bharti';
$page_description = 'Terms & Conditions governing the use of Saksham Bharti and Swami Vivekanand Ajeevika Mahotsav (Job Fair 2027) digital platforms, maintained by Prayogbharti Foundation.';
require_once __DIR__ . '/backend/config/db.php';
require_once __DIR__ . '/backend/includes/functions.php';
require_once __DIR__ . '/includes/organization_config.php';
require_once __DIR__ . '/includes/legal_layout.php';
require_once __DIR__ . '/includes/header.php';

$current_year = date('Y');
?>

<?php render_legal_header(
    'terms',
    'Terms & Conditions',
    'Binding contractual terms governing access, user conduct, intellectual property protections, account responsibilities, and dispute resolution across all platform interfaces.',
    'November 2026'
); ?>

<section class="py-4 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">

                    <!-- 1. Acceptance of Terms -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-file-signature"></i></span> 1. Acceptance of Terms
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            By accessing, browsing, or registering upon this website, job portal (Swami Vivekanand Ajeevika Mahotsav — Job Fair 2027), or associated digital applications, you acknowledge that you have read, understood, and agree to be bound by these Terms &amp; Conditions, together with our <a href="privacy-policy.php" class="text-primary fw-semibold text-decoration-none">Privacy Policy</a>, <a href="data-protection.php" class="text-primary fw-semibold text-decoration-none">Data Protection Policy</a>, and <a href="copyright.php" class="text-primary fw-semibold text-decoration-none">Copyright Policy</a>. If you do not agree to these terms, you must refrain from using the platform.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 2. Permitted Use of Platform -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-check-circle"></i></span> 2. Permitted Use of the Platform
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            This platform is designed to facilitate community skilling, job fair recruitment, non-profit initiatives, and educational empowerment. You may use the platform solely for lawful personal or organizational purposes aligned with seeking employment, listing legitimate job vacancies, applying for volunteer programs, or making charitable contributions.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 3. User Account & Credential Responsibilities -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-user-shield"></i></span> 3. User Account Responsibilities
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            Users issued administrative, employer, or staff credentials are responsible for maintaining the confidentiality of their passwords and session tokens. You agree to immediately notify platform administrators of any unauthorized use of your credentials. You are responsible for all activities executed under your account.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 4. Prohibited Activities -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-danger me-2"><i class="fas fa-ban"></i></span> 4. Prohibited Activities
                        </h4>
                        <p class="text-secondary leading-relaxed">Users shall NOT engage in:</p>
                        <ul class="text-secondary leading-relaxed ps-3">
                            <li>Submitting false, fabricated, or deceptive personal, academic, or professional records.</li>
                            <li>Attempting to bypass security challenges, access controls, rate limits, or authorization barriers.</li>
                            <li>Scraping, crawling, or systematically harvesting candidate rosters or contact coordinates.</li>
                            <li>Introducing viruses, malicious scripts, automated bot runners, or denial-of-service traffic.</li>
                            <li>Using the platform to solicit unauthorized fees or payments from job candidates.</li>
                        </ul>
                    </div>

                    <hr class="my-4">

                    <!-- 5. Intellectual Property -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-copyright"></i></span> 5. Intellectual Property Rights
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            All proprietary source code, software workflows, platform designs, database models, visual assets, and technology integrations are the intellectual property of <strong>Prayogbharti Foundation</strong> or its licensors and are protected under the <strong>Indian Copyright Act, 1957</strong> and international treaties. No commercial reproduction or code redistribution is permitted without written consent.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 6. User-Generated Content -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-file-alt"></i></span> 6. User-Generated Content
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            You retain ownership of any resumes, certificates, and information you submit. You grant the platform a non-exclusive, royalty-free license to use, display, and process your data solely for recruitment and placement facilitation as disclosed in our Privacy Policy.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 7. Service Availability & Termination -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-power-off"></i></span> 7. Service Availability, Suspension &amp; Termination
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            While we endeavor to provide continuous availability, platform services are provided on an "as is" and "as available" basis without warranties of uninterrupted uptime. We reserve the right to suspend or terminate accounts that violate platform policies or compromise system security without prior notice.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 8. Limitation of Liability -->
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-scale-balanced"></i></span> 8. Limitation of Liability
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            To the fullest extent permitted by applicable Indian law, neither Saksham Bharti nor Prayogbharti Foundation shall be liable for indirect, incidental, consequential, or punitive damages arising from the use or inability to use the platform, including any recruitment hiring outcomes or partner interview decisions.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 9. Governing Law & Jurisdiction -->
                    <div class="mb-4">
                        <h4 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-landmark"></i></span> 9. Governing Law &amp; Jurisdiction
                        </h4>
                        <p class="text-secondary leading-relaxed">
                            These Terms &amp; Conditions are governed by and construed in accordance with the laws of the Republic of India. Any disputes arising out of or related to the platform shall be subject to the exclusive jurisdiction of the competent courts situated in <strong>New Delhi, India</strong>.
                        </p>
                    </div>

                    <?php render_legal_footer_contact(); ?>

                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
