<?php
/**
 * organization_config.php
 * Centralized Prayogbharti Foundation Attribution & Legal Policy Framework
 *
 * Defines organizational identity, verified branding, legal policy metadata,
 * and centralized helper functions for platform-wide attribution.
 */

if (!defined('PRAYOGBHARTI_ORG_NAME')) {
    define('PRAYOGBHARTI_ORG_NAME', 'Prayogbharti Foundation');
    define('PRAYOGBHARTI_ORG_URL', 'https://prayogbharti.org/');
    define('PRAYOGBHARTI_ORG_TAGLINE', 'A Research, Development & Technology Organization');
    define('PRAYOGBHARTI_ATTRIBUTION_STATEMENT', 'Developed & Maintained by Prayogbharti Foundation – A Research, Development & Technology Organization.');
    define('PRAYOGBHARTI_LOGO_LIGHT', 'assets/images/prayogbharti-logo.png');
    define('PRAYOGBHARTI_LOGO_DARK', 'assets/images/prayogbharti-logo-white.png');
}

/**
 * Returns the centralized legal policies registry
 */
function get_legal_policies_registry() {
    return [
        'copyright' => [
            'key'         => 'copyright',
            'title'       => 'Copyright & Intellectual Property Policy',
            'short_title' => 'Copyright & IP Policy',
            'url'         => 'copyright.php',
            'clean_url'   => 'copyright',
            'icon'        => 'fas fa-copyright',
            'description' => 'Platform ownership, intellectual property rights, protected assets, and restrictions under the Indian Copyright Act, 1957.'
        ],
        'data-protection' => [
            'key'         => 'data-protection',
            'title'       => 'Data Protection Policy (DPDP Act, 2023)',
            'short_title' => 'Data Protection Policy',
            'url'         => 'data-protection.php',
            'clean_url'   => 'data-protection',
            'icon'        => 'fas fa-shield-halved',
            'description' => 'Controls, safeguards, and individual rights designed to align with the Digital Personal Data Protection Act, 2023.'
        ],
        'privacy-policy' => [
            'key'         => 'privacy-policy',
            'title'       => 'Privacy Policy',
            'short_title' => 'Privacy Policy',
            'url'         => 'privacy-policy.php',
            'clean_url'   => 'privacy-policy',
            'icon'        => 'fas fa-user-shield',
            'description' => 'Collection, processing, storage, protection, and grievance redressal practices for personal data.'
        ],
        'information-security' => [
            'key'         => 'information-security',
            'title'       => 'Information Security Statement',
            'short_title' => 'Information Security',
            'url'         => 'information-security.php',
            'clean_url'   => 'information-security',
            'icon'        => 'fas fa-lock',
            'description' => 'Security engineering standards, encryption, access control, vulnerability management, and incident response.'
        ],
        'terms' => [
            'key'         => 'terms',
            'title'       => 'Terms & Conditions',
            'short_title' => 'Terms & Conditions',
            'url'         => 'terms.php',
            'clean_url'   => 'terms',
            'icon'        => 'fas fa-file-contract',
            'description' => 'Acceptance of terms, user account obligations, prohibited activities, limitation of liability, and jurisdiction.'
        ],
    ];
}

/**
 * Returns appropriate asset path depending on whether the current script
 * is inside /backend or root.
 */
function get_platform_asset_path($path = '') {
    $in_backend = (strpos($_SERVER['PHP_SELF'] ?? '', '/backend/') !== false);
    $prefix = $in_backend ? '../' : '';
    return $prefix . ltrim($path, '/');
}

/**
 * Render centralized legal navigation tabs/pills
 */
function render_legal_navigation($current_key = '') {
    $policies = get_legal_policies_registry();
    $in_backend = (strpos($_SERVER['PHP_SELF'] ?? '', '/backend/') !== false);
    $prefix = $in_backend ? '../' : '';

    $html = '<nav class="legal-nav-tabs d-flex flex-wrap gap-2 justify-content-center mb-4" aria-label="Legal & Compliance Navigation">';
    foreach ($policies as $key => $p) {
        $isActive = ($key === $current_key);
        $activeClass = $isActive ? 'active-legal-pill shadow-sm' : 'inactive-legal-pill';
        $targetUrl = $prefix . $p['url'];
        $html .= sprintf(
            '<a href="%s" class="legal-pill-link %s" title="%s"><i class="%s me-1"></i>%s</a>',
            htmlspecialchars($targetUrl),
            $activeClass,
            htmlspecialchars($p['title']),
            htmlspecialchars($p['icon']),
            htmlspecialchars($p['short_title'])
        );
    }
    $html .= '</nav>';
    return $html;
}

/**
 * Render Prayogbharti Foundation attribution block across layouts
 *
 * @param string $format 'full' | 'compact' | 'badge' | 'footer'
 * @param string $theme  'dark' (default for public footer) | 'light' (for white admin panels/cards)
 */
function render_prayogbharti_attribution($format = 'full', $theme = 'dark') {
    $current_year = date('Y');
    $logo_file = ($theme === 'dark') ? PRAYOGBHARTI_LOGO_DARK : PRAYOGBHARTI_LOGO_LIGHT;
    $logo_src = get_platform_asset_path($logo_file);
    
    // Fallback if local file not found
    $fallback_src = ($theme === 'dark') 
        ? 'https://prayogbharti.org/assets/images/logo-white.png' 
        : 'https://prayogbharti.org/assets/images/logo.png';

    if ($format === 'compact') {
        // Compact attribution for login pages, user profile, registration, modal footers
        $textColor = ($theme === 'dark') ? 'text-white-50' : 'text-muted';
        $brandColor = ($theme === 'dark') ? 'text-white' : 'text-dark';
        $linkColor = ($theme === 'dark') ? 'text-warning' : 'text-primary';
        $in_backend = (strpos($_SERVER['PHP_SELF'] ?? '', '/backend/') !== false);
        $homeHref = $in_backend ? '../index.php' : 'index.php';
        
        return <<<HTML
<div class="prayogbharti-compact-attribution text-center py-2 px-3">
    <div class="d-inline-flex align-items-center justify-content-center flex-wrap gap-2 {$textColor}" style="font-size: 0.82rem;">
        <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="d-inline-flex align-items-center text-decoration-none">
            <img src="{$logo_src}" onerror="this.onerror=null;this.src='{$fallback_src}';" alt="Prayogbharti Foundation" style="height: 18px; width: auto; max-height: 18px; object-fit: contain; vertical-align: middle;" class="me-1">
        </a>
        <span>&copy; {$current_year} <a href="{$homeHref}" class="fw-semibold text-decoration-none {$brandColor}">Saksham Bharti</a>. All Rights Reserved.</span>
        <span class="opacity-50">&bull;</span>
        <span>Powered by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none {$linkColor}">Prayogbharti</a> | Research &amp; Development Partner.</span>
    </div>
</div>
HTML;
    }

    if ($format === 'badge') {
        // Minimal badge for dashboard headers or status bars
        return <<<HTML
<a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="badge bg-light text-dark border d-inline-flex align-items-center text-decoration-none px-2 py-1" style="font-size: 0.75rem;" title="A Research, Development &amp; Technology Organization">
    <img src="{$logo_src}" onerror="this.onerror=null;this.src='{$fallback_src}';" alt="Prayogbharti Foundation" style="height: 14px; width: auto; margin-right: 4px;">
    <span>Prayogbharti Foundation</span>
</a>
HTML;
    }

    // Default 'full' or 'footer' section
    $policies = get_legal_policies_registry();
    $in_backend = (strpos($_SERVER['PHP_SELF'] ?? '', '/backend/') !== false);
    $prefix = $in_backend ? '../' : '';

    $legalLinks = [];
    foreach ($policies as $p) {
        $legalLinks[] = sprintf(
            '<a href="%s" class="text-decoration-none legal-footer-link" title="%s">%s</a>',
            htmlspecialchars($prefix . $p['url']),
            htmlspecialchars($p['title']),
            htmlspecialchars($p['short_title'])
        );
    }
    $legalLinksHtml = implode(' <span class="footer-divider-dot">&bull;</span> ', $legalLinks);

    $bgClass = ($theme === 'dark') ? 'bg-dark text-white' : 'bg-light text-dark border-top';
    $mutedClass = ($theme === 'dark') ? 'text-white-50' : 'text-muted';
    $borderClass = ($theme === 'dark') ? 'border-secondary border-opacity-25' : 'border-light-subtle';

    return <<<HTML
<div class="prayogbharti-global-footer w-100 mt-4 pt-3 pb-2 border-top {$borderClass}">
    <div class="container-fluid px-0">
        <!-- Section A: Organizational Attribution -->
        <div class="row align-items-center gy-3 mb-3">
            <div class="col-lg-6 col-12 text-center text-lg-start">
                <div class="d-inline-flex align-items-center flex-wrap gap-2 justify-content-center justify-content-lg-start">
                    <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="d-inline-block prayogbharti-logo-link me-1" title="Prayogbharti Foundation – Official Website">
                        <img src="{$logo_src}" onerror="this.onerror=null;this.src='{$fallback_src}';" alt="Prayogbharti Foundation" style="height: 24px; width: auto; max-height: 26px; object-fit: contain; vertical-align: middle;">
                    </a>
                    <div>
                        <div class="fw-bold prayogbharti-org-title" style="font-size: 0.88rem; line-height: 1.2;">
                            Developed &amp; Maintained by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-bold" style="color: inherit;">Prayogbharti Foundation</a>
                        </div>
                        <div class="{$mutedClass}" style="font-size: 0.74rem;">
                            A Research, Development &amp; Technology Organization &bull; <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="text-decoration-underline" style="color: inherit;">https://prayogbharti.org/</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Section C: Legal Navigation Links -->
            <div class="col-lg-6 col-12 text-center text-lg-end">
                <div class="prayogbharti-legal-links" style="font-size: 0.78rem;">
                    {$legalLinksHtml}
                </div>
            </div>
        </div>

        <!-- Section B: Comprehensive Copyright Notice -->
        <div class="text-center pt-2 border-top {$borderClass}" style="font-size: 0.75rem;">
            <p class="mb-1 {$mutedClass}">
                &copy; {$current_year} <a href="{$prefix}index.php" class="text-decoration-none fw-semibold" style="color: inherit;">Saksham Bharti</a>. All Rights Reserved.
                <span class="mx-1 opacity-50">&bull;</span>
                Powered by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold" style="color: inherit;">Prayogbharti</a> | Research &amp; Development Partner.
            </p>
            <p class="mb-0 {$mutedClass} opacity-75" style="font-size: 0.69rem; max-width: 960px; margin: 0 auto; line-height: 1.35;">
                All original software, platform architecture, interface designs, source code, workflows, visual elements and associated technological components are protected under applicable intellectual property and copyright laws.
            </p>
        </div>
    </div>
</div>
HTML;
}
