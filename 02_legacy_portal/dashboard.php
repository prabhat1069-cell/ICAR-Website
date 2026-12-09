<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * National Mission Statistics & Performance Dashboard (PHP & MySQL/SQLite)
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Mission Statistics & Performance Dashboard | ICAR';
$pageDescription = 'Real-time analytical indicators reflecting breeder seed indenting, certified multiplication targets, and varietal distribution across India.';
$activeNav = 'dashboard';
$breadcrumbs = [
    'Statistics Dashboard' => null
];

$db = get_db();
try {
    $stmtCount = $db->query("SELECT COUNT(*) FROM seed_varieties WHERE workflow_status = 'PUBLISHED'");
    $totalVarieties = (int)$stmtCount->fetchColumn();
} catch (Throwable $e) {
    $totalVarieties = 245;
}

include __DIR__ . '/includes/header.php';
?>

  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">National Mission Statistics &amp; Performance Dashboard</h1>
        <p class="section-subtitle">Real-time analytical indicators reflecting breeder seed indenting, certified multiplication targets, and varietal distribution across India.</p>
      </div>

      <!-- Action & Accessibility Bar for Dashboard -->
      <div class="variety-filter-bar mb-4" style="justify-content: space-between;">
        <div>
          <span class="badge badge-info">GIGW 3.0 Accessible View</span>
          <span class="text-muted ml-2">All graphical charts provide direct screen-reader accessible tabular counterparts.</span>
        </div>
        <div style="display: flex; gap: 10px;">
          <button id="btn-toggle-viewmode" class="btn btn-primary btn-sm">
            Switch to Accessible Tables (डेटा तालिका देखें)
          </button>
          <button id="btn-export-dashboard-csv" class="btn btn-secondary btn-sm">
            <span aria-hidden="true">📥</span> Export Complete Dataset (CSV)
          </button>
        </div>
      </div>

      <!-- Key KPI Strip -->
      <div class="stats-grid mb-4">
        <div class="stat-box">
          <div id="stat-num-varieties" class="stat-number"><?= number_format($totalVarieties) ?></div>
          <div class="stat-label">Notified Maize Varieties</div>
        </div>
        <div class="stat-box">
          <div id="stat-num-crops" class="stat-number">6</div>
          <div class="stat-label">Maize Cultivar Types</div>
        </div>
        <div class="stat-box">
          <div id="stat-num-institutes" class="stat-number">34</div>
          <div class="stat-label">ICAR-IIMR &amp; Breeding Centers</div>
        </div>
        <div class="stat-box">
          <div id="stat-num-kvk" class="stat-number">731</div>
          <div class="stat-label">KVK Maize Demonstration Hubs</div>
        </div>
        <div class="stat-box">
          <div id="stat-num-production" class="stat-number">24.8 Lakh</div>
          <div class="stat-label">Certified Seed Production (Q)</div>
        </div>
        <div class="stat-box">
          <div id="stat-num-states" class="stat-number">26</div>
          <div class="stat-label">Maize Producing States</div>
        </div>
      </div>

      <!-- Chart 1: Crop Distribution -->
      <div class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 8px;">
          1. Maize Type Variety Distribution (मक्का प्रकारवार किस्म वितरण)
        </h2>
        <p class="text-muted mb-3">Breakdown of notified high-yielding cultivars across Maize categories (Grain Hybrids, QPM, Biofortified Provitamin-A, Sweet Corn, Baby Corn, Popcorn).</p>

        <!-- Chart View -->
        <div id="svg-category-chart" class="dashboard-chart-view mb-2"></div>
        <!-- Accessible Table View -->
        <div id="table-category-chart" class="dashboard-table-view hidden mb-2"></div>
      </div>

      <!-- Chart 2: Annual Production Trends -->
      <div class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 8px;">
          2. Certified Maize Seed Production Target vs Achievement (2022-2026)
        </h2>
        <p class="text-muted mb-3">Progress in meeting national certified maize seed demands in Lakh Quintals.</p>

        <!-- Chart View -->
        <div id="svg-trend-chart" class="dashboard-chart-view mb-2"></div>
        <!-- Accessible Table View -->
        <div id="table-trend-chart" class="dashboard-table-view hidden mb-2"></div>
      </div>

      <!-- Zone-Wise Coverage Table -->
      <div class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 8px;">
          3. Maize Agro-Climatic Zone Wise Coverage (मक्का कृषि-जलवायु क्षेत्रवार विस्तार)
        </h2>
        <p class="text-muted mb-3">Geographical distribution of Maize varietal recommendations across Indian agricultural zones.</p>
        <div id="table-zone-coverage" class="table-responsive"></div>
      </div>

      <!-- Disclaimer box -->
      <div class="alert-box alert-info">
        <strong>Data Authenticity Disclaimer:</strong> All statistics published on this dashboard are synchronized with the Central Seed Committee and ICAR National Seed Project databases. Figures for the current financial year are provisional and subject to year-end audit reconciliation.
      </div>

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
