<?php
/**
 * platform_footer.php
 * Reusable Global Footer Component (PlatformFooter / GlobalFooter)
 *
 * Implements Section A (Organizational Attribution), Section B (Copyright Notice),
 * and Section C (Legal Navigation) for Prayogbharti Foundation.
 */
require_once __DIR__ . '/organization_config.php';

$footer_theme = $footer_theme ?? 'dark'; // 'dark' for main public footer, 'light' for admin dashboard
?>
<style>
/* Prayogbharti Foundation Global Footer Styling */
.prayogbharti-global-footer {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}
.prayogbharti-logo-link img {
    transition: transform 0.2s ease, opacity 0.2s ease;
}
.prayogbharti-logo-link:hover img {
    transform: scale(1.05);
    opacity: 0.95;
}
.prayogbharti-legal-links a.legal-footer-link {
    color: inherit;
    opacity: 0.82;
    transition: opacity 0.2s ease, color 0.2s ease, text-decoration 0.2s ease;
    white-space: nowrap;
}
.prayogbharti-legal-links a.legal-footer-link:hover {
    opacity: 1;
    color: #f4a020 !important;
    text-decoration: underline !important;
}
.footer-divider-dot {
    opacity: 0.45;
    margin: 0 4px;
}
/* Reusable Legal Navigation Tabs */
.legal-nav-tabs {
    border-bottom: 2px solid rgba(0,0,0,0.06);
    padding-bottom: 12px;
}
.legal-pill-link {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    border-radius: 50rem;
    font-size: 0.84rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
}
.legal-pill-link.inactive-legal-pill {
    background: #f1f3f7;
    color: #495057;
    border: 1px solid #e2e6ea;
}
.legal-pill-link.inactive-legal-pill:hover {
    background: #e4e7ed;
    color: #1f327f;
    border-color: #cbd3da;
}
.legal-pill-link.active-legal-pill {
    background: #1f327f;
    color: #ffffff !important;
    border: 1px solid #1f327f;
    box-shadow: 0 2px 6px rgba(31,50,127,0.25);
}
.legal-pill-link.active-legal-pill i {
    color: #f4a020;
}
</style>

<?php echo render_prayogbharti_attribution('full', $footer_theme); ?>
