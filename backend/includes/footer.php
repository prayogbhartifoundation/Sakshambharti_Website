<?php
// admin/includes/footer.php
require_once dirname(__DIR__, 2) . '/includes/organization_config.php';
?>
        <!-- Admin Global Footer Attribution -->
        <footer class="admin-global-footer mt-5 pt-3 pb-3 border-top bg-white">
            <div class="container-fluid px-3">
                <div class="row align-items-center gy-2">
                    <div class="col-md-6 col-12 text-center text-md-start">
                        <div class="d-inline-flex align-items-center flex-wrap gap-2 text-muted" style="font-size: 0.82rem;">
                            <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="d-inline-flex align-items-center text-decoration-none">
                                <img src="../assets/images/prayogbharti-logo.png" onerror="this.onerror=null;this.src='https://prayogbharti.org/assets/images/logo.png';" alt="Prayogbharti Foundation" style="height: 18px; width: auto; object-fit: contain;">
                            </a>
                            <span class="fw-semibold text-dark">Developed &amp; Maintained by <a href="https://prayogbharti.org/" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-dark fw-bold">Prayogbharti Foundation</a></span>
                            <span class="d-none d-lg-inline opacity-50">&bull;</span>
                            <span class="d-none d-lg-inline text-muted">A Research, Development &amp; Technology Organization</span>
                        </div>
                    </div>
                    <div class="col-md-6 col-12 text-center text-md-end">
                        <div class="admin-footer-links text-muted" style="font-size: 0.78rem;">
                            <a href="../copyright.php" target="_blank" class="text-decoration-none text-muted hover-primary">Copyright</a>
                            <span class="opacity-50 mx-1">&bull;</span>
                            <a href="../privacy-policy.php" target="_blank" class="text-decoration-none text-muted hover-primary">Privacy</a>
                            <span class="opacity-50 mx-1">&bull;</span>
                            <a href="../data-protection.php" target="_blank" class="text-decoration-none text-muted hover-primary">Data Protection (DPDP)</a>
                            <span class="opacity-50 mx-1">&bull;</span>
                            <a href="../information-security.php" target="_blank" class="text-decoration-none text-muted hover-primary">Security</a>
                            <span class="opacity-50 mx-1">&bull;</span>
                            <a href="../terms.php" target="_blank" class="text-decoration-none text-muted hover-primary">Terms</a>
                            <span class="opacity-50 mx-1">&bull;</span>
                            <span>&copy; <?= date('Y') ?> All Rights Reserved</span>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
