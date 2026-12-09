<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Government Website Governance & Legal Policies (PHP)
 * Aligned with GIGW 3.0 & CERT-In Guidelines
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Government Website Governance & Legal Policies | ICAR';
$pageDescription = 'Official policies formulated in strict adherence with Guidelines for Indian Government Websites (GIGW 3.0) and CERT-In Cybersecurity Mandates.';
$activeNav = 'policies';
$breadcrumbs = [
    'Government Policies' => null
];

include __DIR__ . '/includes/header.php';
?>

  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">Government Website Governance &amp; Legal Policies</h1>
        <p class="section-subtitle">Official policies formulated in strict adherence with Guidelines for Indian Government Websites (GIGW 3.0) and CERT-In Cybersecurity Mandates.</p>
      </div>

      <!-- Quick Policy Nav Anchors -->
      <div class="variety-filter-bar mb-4" style="flex-wrap: wrap;">
        <strong style="font-size: 0.9rem; color: var(--gov-blue-dark);">Jump to Section:</strong>
        <a href="#accessibility" class="btn btn-sm btn-secondary">Accessibility Statement</a>
        <a href="#copyright" class="btn btn-sm btn-secondary">Copyright Policy</a>
        <a href="#privacy" class="btn btn-sm btn-secondary">Privacy Policy</a>
        <a href="#hyperlink" class="btn btn-sm btn-secondary">Hyperlinking Policy</a>
        <a href="#terms" class="btn btn-sm btn-secondary">Terms of Use</a>
        <a href="#archival" class="btn btn-sm btn-secondary">Content Archival (CAP)</a>
        <a href="#review" class="btn btn-sm btn-secondary">Content Review (CRP)</a>
        <a href="#security" class="btn btn-sm btn-secondary">Security Policy</a>
      </div>

      <!-- Policy 1: Accessibility Statement -->
      <article id="accessibility" class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.35rem; color: var(--gov-blue-dark); border-bottom: 2px solid var(--gov-blue-subtle); padding-bottom: 8px; margin-bottom: 14px;">
          1. Accessibility Statement (अभिगम्यता विवरण)
        </h2>
        <p>The Indian Council of Agricultural Research (ICAR) is committed to ensuring that the National Mission on High Yielding Seeds portal is accessible to all users irrespective of device in use, technology, or physical ability. It has been built to conform to <strong>World Wide Web Consortium (W3C) Web Content Accessibility Guidelines (WCAG) 2.1 Level AA</strong> and the <strong>Guidelines for Indian Government Websites (GIGW 3.0)</strong>.</p>
        <p>Key accessibility features incorporated:</p>
        <ul style="margin-left: 24px; margin-bottom: 12px; font-size: 0.925rem;">
          <li><strong>Skip to Main Content:</strong> Direct keyboard shortcut enabling screen reader users to bypass top repetitive headers.</li>
          <li><strong>Text Resizing Controls:</strong> Instant text scaling between 90% and 125% without layout disruption.</li>
          <li><strong>High Contrast &amp; Dark Mode Themes:</strong> Enhanced contrast ratio exceeding 15:1 for users with low vision.</li>
          <li><strong>Alternative Text:</strong> All informative agricultural graphics include descriptive alt text, while decorative elements are marked with empty alt attributes.</li>
          <li><strong>Accessible Charts:</strong> Every statistical visualization features a dedicated 1-click tabular equivalent with CSV export.</li>
          <li><strong>Form Accessibility:</strong> Inline error identifiers, aria-describedby associations, and accessible mathematical anti-spam verification.</li>
        </ul>
        <p class="text-muted">For accessibility feedback or assistance in accessing content, contact our Nodal Accessibility Officer at <code>accessibility.seeds@icar.gov.in</code>.</p>
      </article>

      <!-- Policy 2: Copyright Policy -->
      <article id="copyright" class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.35rem; color: var(--gov-blue-dark); border-bottom: 2px solid var(--gov-blue-subtle); padding-bottom: 8px; margin-bottom: 14px;">
          2. Copyright Policy (कॉपीराइट नीति)
        </h2>
        <p>Material featured on this website may be reproduced free of charge in any format or media without requiring specific permission, subject to the material being reproduced accurately and not being used in a derogatory manner or in a misleading context. Where the material is being published or issued to others, the source must be prominently acknowledged as: <em>"Source: ICAR - National Mission on High Yielding Seeds, Government of India"</em>.</p>
        <p>However, the permission to reproduce this material does not extend to any material on this site that is explicitly identified as being the copyright of a third party. Authorization to reproduce such material must be obtained from the copyright holders concerned.</p>
      </article>

      <!-- Policy 3: Privacy Policy -->
      <article id="privacy" class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.35rem; color: var(--gov-blue-dark); border-bottom: 2px solid var(--gov-blue-subtle); padding-bottom: 8px; margin-bottom: 14px;">
          3. Privacy Policy (गोपनीयता नीति)
        </h2>
        <p>This portal does not automatically capture any specific personal information from you (like name, phone number, or e-mail address) that allows us to identify you individually, unless you specifically choose to provide such information through our Citizen Grievance, Feedback, or Seed Inquiry modules.</p>
        <p>We do not sell or share any personally identifiable information volunteered on the portal to any private party. Any information provided will be protected from loss, misuse, unauthorized access, disclosure, or alteration in accordance with the Digital Personal Data Protection Act (DPDPA) and applicable Government of India rules.</p>
      </article>

      <!-- Policy 4: Hyperlinking Policy -->
      <article id="hyperlink" class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.35rem; color: var(--gov-blue-dark); border-bottom: 2px solid var(--gov-blue-subtle); padding-bottom: 8px; margin-bottom: 14px;">
          4. Hyperlinking Policy (हाइपरलिंकिंग नीति)
        </h2>
        <p><strong>Links to External Websites:</strong> At many places on this portal, you shall find links to other websites/portals created and maintained by other Government, non-government, or private organizations. ICAR is not responsible for the contents and reliability of the linked websites and does not necessarily endorse the views expressed in them.</p>
        <p><strong>External Link Notice:</strong> In compliance with GIGW 3.0, whenever an external link is activated, an explicit advisory dialog informs users that they are exiting the official Government of India portal.</p>
        <p><strong>Links to this Portal:</strong> Prior permission is not required to link directly to information hosted on this portal. However, pages must load into a newly opened browser window and must not be loaded into frames on your site.</p>
      </article>

      <!-- Policy 5: Terms of Use -->
      <article id="terms" class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.35rem; color: var(--gov-blue-dark); border-bottom: 2px solid var(--gov-blue-subtle); padding-bottom: 8px; margin-bottom: 14px;">
          5. Terms of Use (उपयोग की शर्तें)
        </h2>
        <p>This website is designed, developed, and hosted by the Indian Council of Agricultural Research (ICAR). Though all efforts have been made to ensure the accuracy and currency of the content on this website, the same should not be construed as a statement of law or used for any legal purposes.</p>
        <p>In case of any ambiguity or doubts, users are advised to verify/check with the Department(s) and/or other source(s), and to obtain appropriate professional advice. Under no circumstances will ICAR be liable for any expense, loss, or damage arising from use of this website. These terms and conditions shall be governed by and construed in accordance with the Indian Laws.</p>
      </article>

      <!-- Policy 6: Content Archival Policy (CAP) -->
      <article id="archival" class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.35rem; color: var(--gov-blue-dark); border-bottom: 2px solid var(--gov-blue-subtle); padding-bottom: 8px; margin-bottom: 14px;">
          6. Content Archival Policy - CAP (सामग्री अभिलेखागार नीति)
        </h2>
        <p>To prevent outdated or invalid administrative information from confusing citizens while preserving historical regulatory records, the portal enforces an automated Content Archival Policy:</p>
        <ul style="margin-left: 24px; font-size: 0.925rem;">
          <li><strong>Tenders:</strong> Transferred to Public Tender Archive within 15 days after the closing date.</li>
          <li><strong>Notifications &amp; Circulars:</strong> Retained on the live section for 24 months, after which they are systematically transferred to the Official Gazette Archive.</li>
          <li><strong>Seed Varieties:</strong> Cultivars remain actively listed as long as they are officially notified under the Seeds Act, 1966. Cultivars denotified by Central Sub-Committee are badged as "Denotified / Historical Reference".</li>
        </ul>
      </article>

      <!-- Policy 7: Content Review Policy (CRP) -->
      <article id="review" class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.35rem; color: var(--gov-blue-dark); border-bottom: 2px solid var(--gov-blue-subtle); padding-bottom: 8px; margin-bottom: 14px;">
          7. Content Review Policy - CRP (सामग्री समीक्षा नीति)
        </h2>
        <p>All content on the portal is subjected to a two-tier review mechanism (Maker-Checker workflow) prior to publication. Live content is scheduled for periodic review according to the following matrix:</p>
        <ul style="margin-left: 24px; font-size: 0.925rem;">
          <li><strong>Seed Production Targets &amp; Statistics:</strong> Reviewed and updated monthly during cropping seasons.</li>
          <li><strong>Variety Technical Dossiers:</strong> Reviewed bi-annually following the National Seed Release Committee meetings.</li>
          <li><strong>Institutional Contacts &amp; Officials:</strong> Reviewed quarterly or immediately upon administrative postings.</li>
        </ul>
      </article>

      <!-- Policy 8: Security Policy -->
      <article id="security" class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.35rem; color: var(--gov-blue-dark); border-bottom: 2px solid var(--gov-blue-subtle); padding-bottom: 8px; margin-bottom: 14px;">
          8. Cybersecurity Policy &amp; Vulnerability Disclosure (सुरक्षा नीति)
        </h2>
        <p>The ICAR National Mission portal has been architected to align with <strong>CERT-In cybersecurity guidelines</strong> for government entities. Application security controls include:</p>
        <ul style="margin-left: 24px; font-size: 0.925rem;">
          <li>Enforcement of Strict Transport Security (HSTS) and TLS 1.3 encryption.</li>
          <li>Strict Content-Security-Policy (CSP) headers eliminating unauthorized script injections and clickjacking (X-Frame-Options: SAMEORIGIN).</li>
          <li>Maker-Checker role-based access control (RBAC) with tamper-evident audit logging for all editorial actions.</li>
          <li>Zero server-side filesystem path exposure and parameterized database interaction.</li>
        </ul>
        <p class="mt-2"><strong>Responsible Vulnerability Disclosure:</strong> Security researchers who identify potential vulnerabilities are invited to report findings directly to <code>ciso@icar.gov.in</code> and <code>incident@cert-in.org.in</code>.</p>
      </article>

    </div>
  </main>

  <!-- SEARCH OVERLAY MODAL -->
  <div id="modal-site-search" class="portal-modal-overlay" role="dialog" aria-modal="true">
    <div class="portal-modal-card modal-lg">
      <div class="modal-header">
        <h3 class="modal-title">Search Portal</h3>
        <button id="btn-search-close" class="modal-close">&times;</button>
      </div>
      <div class="modal-body">
        <input type="search" id="site-search-input" class="form-control" placeholder="Search...">
        <div id="site-search-results" class="search-results-container py-3"></div>
      </div>
    </div>
  </div>

<?php
include __DIR__ . '/includes/footer.php';
?>
