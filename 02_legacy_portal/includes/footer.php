<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Unified GIGW 3.0 Institutional Footer & Script Loader
 */

$lastUpdated = $lastUpdated ?? '17 September 2026';
?>
  <!-- INSTITUTIONAL FOOTER (GIGW 3.0 & CERT-In COMPLIANT) -->
  <footer class="portal-footer main-footer" role="contentinfo">
    <div class="footer-top">
      <div class="footer-grid footer-container">
        <!-- Col 1: Portal Mission -->
        <div class="footer-col footer-col-mission">
          <div class="footer-brand">
            <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
              <img src="assets/icons/emblem.svg" alt="Emblem of India" width="36" height="44" style="filter: brightness(0) invert(1);">
              <img src="assets/icons/icar-logo.png" alt="ICAR Logo" width="34" height="44" style="object-fit: contain;">
              <img src="assets/icons/iari-logo.png" alt="ICAR-IARI Logo" width="42" height="44" style="object-fit: contain;">
            </div>
            <div style="margin-left: 6px;">
              <span class="footer-brand-title" data-i18n="portalTitle">National Mission on High Yielding Seeds</span>
              <span class="footer-brand-sub" data-i18n="icarTitle">Indian Council of Agricultural Research (ICAR)</span>
            </div>
          </div>
          <p class="footer-desc" data-i18n="footerMissionDesc">
            Apex portal for national release notifications, breeder seed allocation, climate-resilient cultivar database, and farmer advisory in compliance with GIGW 3.0 and CERT-In security standards.
          </p>
        </div>

        <!-- Col 2: Government Website Policies (GIGW 3.0 Mandatory) -->
        <div class="footer-col footer-col-policies">
          <h4 data-i18n="footerPolicies">Government Website Policies</h4>
          <ul class="footer-links">
            <li><a href="policies.php#accessibility">Accessibility Statement</a></li>
            <li><a href="policies.php#copyright">Copyright Policy</a></li>
            <li><a href="policies.php#privacy">Privacy Policy</a></li>
            <li><a href="policies.php#hyperlink">Hyperlinking Policy</a></li>
            <li><a href="policies.php#terms">Terms of Use</a></li>
            <li><a href="policies.php#archival">Content Archival Policy (CAP)</a></li>
            <li><a href="policies.php#review">Content Review Policy (CRP)</a></li>
            <li><a href="policies.php#security">Security Policy</a></li>
          </ul>
        </div>

        <!-- Col 3: Portals & Discoverability -->
        <div class="footer-col">
          <h4 data-i18n="footerQuickLinks">Important Links</h4>
          <ul class="footer-links">
            <li><a href="https://icar.org.in" target="_blank" rel="noopener noreferrer">ICAR Apex Portal</a></li>
            <li><a href="https://agricoop.nic.in" target="_blank" rel="noopener noreferrer">Ministry of Agriculture &amp; Farmers Welfare</a></li>
            <li><a href="https://seednet.gov.in" target="_blank" rel="noopener noreferrer">SeedNet India Portal</a></li>
            <li><a href="https://sathi.cagri.gov.in" target="_blank" rel="noopener noreferrer">SATHI Seed Traceability Portal</a></li>
            <li><a href="sitemap.php">Portal HTML Sitemap</a></li>
            <li><a href="grievance.php">Citizen Grievance Redressal</a></li>
            <li><a href="admin-portal/login.php">CMS Workflow Administration</a></li>
          </ul>
        </div>

        <!-- Col 4: Contact & Nodal -->
        <div class="footer-col">
          <h4 data-i18n="footerContact">Contact &amp; Nodal Information</h4>
          <p style="color: #cbd5e1; font-size: 0.85rem; line-height: 1.6;">
            <strong>Nodal Officer:</strong><br>
            <span class="dynamic-nodal-officer">Assistant Director General (Seeds)</span><br>
            Krishi Bhavan, Dr. Rajendra Prasad Road,<br>
            New Delhi - 110 001, India.<br><br>
            <strong>Helpline:</strong> <span class="dynamic-helpline">1800-180-1551 (Kisan Call Centre)</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Bottom Bar with Last Updated and Compliance -->
    <div class="footer-bottom">
      <div class="footer-bottom-container">
        <div class="footer-meta-text">
          <span data-i18n="copyrightNotice">Content on this website is published and managed by the Indian Council of Agricultural Research, Government of India.</span><br>
          <span data-i18n="lastUpdatedText">Page Last Updated:</span> <strong class="dynamic-last-updated"><?= e($lastUpdated) ?></strong>
        </div>
        <div class="footer-compliance-tag" data-i18n="designedForGIGW">
          Designed strictly in compliance with GIGW 3.0 &amp; CERT-In Guidelines
        </div>
      </div>
    </div>
  </footer>

  <!-- Core JavaScript Bundles -->
  <script src="assets/js/data.js"></script>
  <script src="assets/js/i18n.js"></script>
  <script src="assets/js/accessibility.js"></script>
  <script src="assets/js/dashboard.js"></script>
  <script src="assets/js/forms.js"></script>
  <script src="assets/js/app.js"></script>
  <script src="assets/js/ai-nav-bot.js"></script>

  <?php if (!empty($extraScripts)): ?>
    <?= $extraScripts ?>
  <?php endif; ?>

</body>
</html>
