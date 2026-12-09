<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Hierarchical HTML Sitemap (PHP)
 * Aligned with GIGW 3.0 Mandatory Sitemap Guidelines
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Portal Hierarchical Sitemap | ICAR – High Yielding Seeds';
$pageDescription = 'Complete navigational index of all sections, databases, documents, and policies published on this portal.';
$activeNav = 'sitemap';
$breadcrumbs = [
    'Portal Sitemap' => null
];

include __DIR__ . '/includes/header.php';
?>

  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">Website Hierarchical Sitemap</h1>
        <p class="section-subtitle">Complete navigational index of all sections, databases, documents, and policies published on this portal.</p>
      </div>

      <ul class="sitemap-tree" style="list-style: none; padding: 0;">
        <li class="sitemap-section form-card mb-4" style="max-width: 100%;">
          <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 12px;">1. Main Portal Pages</h2>
          <ul class="sitemap-sublist" style="margin-left: 20px; line-height: 2;">
            <li><a href="index.php">Portal Homepage</a></li>
            <li><a href="about.php">About the Mission</a> (Vision, Objectives, Implementation Framework, Apex Institutes)</li>
            <li><a href="varieties.php">National Seed Variety Database</a> (Filterable database of notified cultivars)</li>
            <li><a href="research.php">Research &amp; Innovation</a> (Genomics, Speed Breeding, Biofortification)</li>
            <li><a href="documents.php">Official Documents &amp; Circulars</a> (Notifications, Tenders, Guidelines)</li>
            <li><a href="dashboard.php">Public Statistics Dashboard</a> (Production indicators, Crop distribution, Zone maps)</li>
            <li><a href="grievance.php">Citizen Grievance Redressal</a> (Farmer complaint lodging &amp; tracking)</li>
            <li><a href="admin-portal/login.php">Admin CMS Portal</a> (Maker-Checker workflow &amp; Audit trail)</li>
          </ul>
        </li>

        <li class="sitemap-section form-card mb-4" style="max-width: 100%;">
          <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 12px;">2. Crop &amp; Variety Registry Categories</h2>
          <ul class="sitemap-sublist" style="margin-left: 20px; line-height: 2;">
            <li><a href="varieties.php?category=grain_hybrids">Grain &amp; Field Hybrids</a></li>
            <li><a href="varieties.php?category=qpm">Quality Protein Maize (QPM)</a></li>
            <li><a href="varieties.php?category=biofortified_vitA">Biofortified Provitamin-A Maize</a></li>
            <li><a href="varieties.php?category=specialty_sweet">Sweet Corn (स्वीट कॉर्न)</a></li>
            <li><a href="varieties.php?category=specialty_baby">Baby Corn (बेबी कॉर्न)</a></li>
            <li><a href="varieties.php?category=specialty_pop">Popcorn (पॉपकॉर्न)</a></li>
          </ul>
        </li>

        <li class="sitemap-section form-card mb-4" style="max-width: 100%;">
          <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 12px;">3. GIGW 3.0 Governance &amp; Legal Policies</h2>
          <ul class="sitemap-sublist" style="margin-left: 20px; line-height: 2;">
            <li><a href="policies.php#accessibility">Accessibility Statement</a></li>
            <li><a href="policies.php#copyright">Copyright Policy</a></li>
            <li><a href="policies.php#privacy">Privacy Policy</a></li>
            <li><a href="policies.php#hyperlink">Hyperlinking Policy</a></li>
            <li><a href="policies.php#terms">Terms of Use</a></li>
            <li><a href="policies.php#archival">Content Archival Policy (CAP)</a></li>
            <li><a href="policies.php#review">Content Review Policy (CRP)</a></li>
            <li><a href="policies.php#security">Cybersecurity Policy</a></li>
          </ul>
        </li>
      </ul>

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
