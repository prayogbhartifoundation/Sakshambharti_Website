<?php
/**
 * legal_layout.php
 * Reusable Shell & Layout for All Legal & Compliance Policy Pages
 */
require_once __DIR__ . '/organization_config.php';

function render_legal_header($policy_key, $page_title, $subtitle = '', $effective_date = 'November 2026') {
    $current_year = date('Y');
?>
<section class="py-5 text-white" style="background: linear-gradient(135deg, #121933 0%, #1f327f 100%);">
    <div class="container py-2 text-center">
        <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-white" style="font-size: 0.8rem; letter-spacing: 0.5px;">
            <i class="fas fa-shield-alt text-warning"></i>
            <span>LEGAL, INTELLECTUAL PROPERTY &amp; DATA PRIVACY COMPLIANCE</span>
        </div>
        <h1 class="fw-bold display-6 mb-2 text-white"><?= htmlspecialchars($page_title) ?></h1>
        <?php if (!empty($subtitle)): ?>
            <p class="lead text-white-50 mx-auto mb-3" style="max-width: 780px; font-size: 1rem;"><?= htmlspecialchars($subtitle) ?></p>
        <?php endif; ?>
        <div class="small text-white-50">
            <span><i class="fas fa-calendar-check me-1 text-warning"></i> Effective Date: <?= htmlspecialchars($effective_date) ?></span>
        </div>
    </div>
</section>

<div class="container py-4">
    <!-- Centralized Reusable Legal Navigation Tabs -->
    <?= render_legal_navigation($policy_key) ?>
</div>
<?php
}

function render_legal_footer_contact() {
    $current_year = date('Y');
?>
<div class="mt-5 p-4 rounded-3 border bg-light">
    <div class="row align-items-center gy-3">
        <div class="col-md-8 col-12">
            <h5 class="fw-bold mb-1 text-dark"><i class="fas fa-question-circle text-primary me-2"></i>Questions or Legal Notice?</h5>
            <p class="mb-0 text-muted small">
                For questions regarding intellectual property rights, data protection under the DPDP Act 2023, or terms of service, reach out to the technology and administrative teams.
            </p>
        </div>
        <div class="col-md-4 col-12 text-md-end">
            <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm mb-1">
                <i class="fas fa-external-link-alt me-1"></i> Prayogbharti Foundation
            </a>
            <a href="contact.php" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm mb-1">
                <i class="fas fa-envelope me-1"></i> Contact Desk
            </a>
        </div>
    </div>
</div>
<?php
}
