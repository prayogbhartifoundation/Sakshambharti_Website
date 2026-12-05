<?php
// copyright.php — Copyright & Intellectual Property Policy
$page_title       = 'Copyright & Intellectual Property Policy | Saksham Bharti';
$page_description = 'Official Copyright & Intellectual Property Policy. Learn about ownership, protected assets, restricted activities, and legal protections under the Indian Copyright Act, 1957.';
require_once __DIR__ . '/backend/config/db.php';
require_once __DIR__ . '/backend/includes/functions.php';
require_once __DIR__ . '/includes/organization_config.php';
require_once __DIR__ . '/includes/legal_layout.php';
require_once __DIR__ . '/includes/header.php';

$current_year = date('Y');
?>

<?php render_legal_header(
    'copyright',
    'Copyright & Intellectual Property Policy',
    'Official framework governing platform architecture, source code, user submissions, and intellectual property protections under applicable Indian and International IP laws.'
); ?>

<section class="py-4 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    
                    <!-- 1. Copyright Ownership -->
                    <div class="mb-5">
                        <h3 class="fw-bold text-dark mb-3">
                            <span class="text-primary me-2"><i class="fas fa-copyright"></i></span> 1. Copyright Ownership
                        </h3>
                        <p class="lead fw-semibold text-dark mb-3">
                            &copy; <?= $current_year ?> Prayogbharti Foundation. All Rights Reserved.
                        </p>
                        <p class="text-secondary leading-relaxed">
                            This website and its associated digital applications, software platforms, technological solutions and digital services contain original content and technological components developed, designed, implemented or maintained by <strong>Prayogbharti Foundation</strong>.
                        </p>
                        <p class="text-secondary leading-relaxed">
                            Unless otherwise expressly specified, original platform components, including software code, interface designs, layouts, visual elements, system workflows, database structures, technical documentation, application architecture and associated development assets, are protected under applicable intellectual property laws.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 2. Restricted Activities -->
                    <div class="mb-5">
                        <h3 class="fw-bold text-dark mb-3">
                            <span class="text-danger me-2"><i class="fas fa-ban"></i></span> 2. Restricted Activities
                        </h3>
                        <p class="text-secondary mb-3">
                            Without prior written authorization from the applicable rights holder, no individual, organization or third party may:
                        </p>
                        <div class="list-group list-group-flush border rounded-3 mb-3">
                            <div class="list-group-item d-flex align-items-start gap-3 py-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-2 mt-1"><i class="fas fa-times"></i></span>
                                <div>
                                    <strong>1. Proprietary Code Duplication:</strong>
                                    <div class="text-muted small">Copy, reproduce or redistribute the platform's proprietary source code, scripts, or application logic.</div>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-start gap-3 py-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-2 mt-1"><i class="fas fa-times"></i></span>
                                <div>
                                    <strong>2. Interface Replication:</strong>
                                    <div class="text-muted small">Duplicate, clone, or replicate the website or application interface, visual presentation, or theme.</div>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-start gap-3 py-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-2 mt-1"><i class="fas fa-times"></i></span>
                                <div>
                                    <strong>3. Commercial Exploitation:</strong>
                                    <div class="text-muted small">Republish, mirror, or commercially exploit protected platform content or workflows.</div>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-start gap-3 py-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-2 mt-1"><i class="fas fa-times"></i></span>
                                <div>
                                    <strong>4. Reverse Engineering:</strong>
                                    <div class="text-muted small">Modify, reverse engineer, decompile, or attempt to extract proprietary software components, except where expressly permitted by applicable law.</div>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-start gap-3 py-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-2 mt-1"><i class="fas fa-times"></i></span>
                                <div>
                                    <strong>5. Automated Scraping &amp; Data Mining:</strong>
                                    <div class="text-muted small">Extract, scrape, crawl, or systematically collect protected platform content, candidate registries, or data without authorization.</div>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-start gap-3 py-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-2 mt-1"><i class="fas fa-times"></i></span>
                                <div>
                                    <strong>6. Unauthorized Brand Use:</strong>
                                    <div class="text-muted small">Use the Prayogbharti Foundation name, logo, emblem, or branding in a manner that implies unauthorized endorsement, partnership, or affiliation.</div>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-start gap-3 py-3">
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-2 mt-1"><i class="fas fa-times"></i></span>
                                <div>
                                    <strong>7. Commercial Redistribution:</strong>
                                    <div class="text-muted small">Distribute, sell, sub-license, rent, or commercially exploit proprietary platform components without written authorization.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- 3. User-Generated Content -->
                    <div class="mb-5">
                        <h3 class="fw-bold text-dark mb-3">
                            <span class="text-success me-2"><i class="fas fa-file-alt"></i></span> 3. User-Generated Content
                        </h3>
                        <p class="text-secondary leading-relaxed">
                            Content, documents, resumes, registration data, information, and materials submitted by candidates, partner employers, volunteers, and visitors remain subject to the applicable rights of their respective owners.
                        </p>
                        <p class="text-secondary leading-relaxed">
                            Submission of content does not automatically transfer ownership of such content to Prayogbharti Foundation or Saksham Bharti.
                        </p>
                        <p class="text-secondary leading-relaxed">
                            The platform may process, store, and utilize submitted content only in accordance with the applicable <a href="privacy-policy.php" class="text-primary text-decoration-none fw-semibold">Privacy Policy</a>, <a href="data-protection.php" class="text-primary text-decoration-none fw-semibold">Data Protection Policy</a>, platform terms, and authorized recruitment or skilling purposes.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 4. Third-Party Intellectual Property -->
                    <div class="mb-5">
                        <h3 class="fw-bold text-dark mb-3">
                            <span class="text-info me-2"><i class="fas fa-cubes"></i></span> 4. Third-Party Intellectual Property
                        </h3>
                        <p class="text-secondary leading-relaxed">
                            Third-party trademarks, company logos (such as employer partners and recruiting organizations), software libraries, open-source packages, APIs, external integrations, font families, and other proprietary materials remain the property of their respective owners.
                        </p>
                        <p class="text-secondary leading-relaxed">
                            Their inclusion within this portal is solely for identification, recruitment partnership, or technological enablement, and is governed by applicable licenses and respective partner terms.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- 5. Legal Protection & Jurisdiction -->
                    <div class="mb-4">
                        <h3 class="fw-bold text-dark mb-3">
                            <span class="text-warning me-2"><i class="fas fa-gavel"></i></span> 5. Legal Protection &amp; Indian Statutory Framework
                        </h3>
                        <p class="text-secondary leading-relaxed">
                            Unauthorized use, duplication, or redistribution of protected materials may result in appropriate legal remedies under applicable Indian laws, including the <strong>Copyright Act, 1957</strong>, the <strong>Information Technology Act, 2000</strong>, and other relevant intellectual property legislation.
                        </p>
                        <div class="alert alert-secondary border-0 small text-muted">
                            <i class="fas fa-info-circle me-1 text-primary"></i> Nothing in this policy shall be interpreted as restricting statutory rights that cannot legally be restricted under applicable law.
                        </div>
                    </div>

                    <?php render_legal_footer_contact(); ?>

                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
