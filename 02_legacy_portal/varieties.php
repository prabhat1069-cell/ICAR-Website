<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * National Variety Database & Registry Page (PHP & MySQL/SQLite)
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'National Variety Database & Registry | ICAR – High Yielding Seeds';
$pageDescription = 'Search official notified high-yielding, biofortified, and climate-resilient maize cultivars developed by ICAR institutes and state agricultural universities.';
$activeNav = 'varieties';
$breadcrumbs = [
    'National Variety Database' => null
];

// Fetch all published varieties from DB
$db = get_db();
try {
    $stmt = $db->query("SELECT * FROM seed_varieties WHERE workflow_status = 'PUBLISHED' ORDER BY id ASC");
    $dbVarieties = $stmt->fetchAll();
} catch (Throwable $e) {
    $dbVarieties = [];
}

// Convert DB records to portal format for JS engine
$formattedVarieties = [];
foreach ($dbVarieties as $row) {
    $states = array_map('trim', explode(',', $row['recommended_states']));
    $formattedVarieties[] = [
        'id' => $row['id'],
        'code' => $row['code'],
        'crop' => $row['crop_name_en'],
        'category' => $row['category'],
        'categoryHi' => $row['category_hi'] ?? '',
        'variety' => $row['variety_name'],
        'season' => $row['growing_season'],
        'seasonHi' => $row['season_hi'] ?? '',
        'yieldPotential' => $row['yield_potential'],
        'averageYield' => $row['average_yield'],
        'maturityDays' => (string)$row['maturity_days'],
        'maturityCategory' => $row['maturity_category'],
        'agroZone' => $row['agro_climatic_zone'],
        'recommendedStates' => $states,
        'notificationNo' => $row['notification_number'],
        'notificationDate' => $row['notification_date'],
        'breederInstitute' => $row['breeder_institute'],
        'specialTraits' => $row['special_traits'],
        'diseaseResistance' => $row['disease_resistance'] ?? '',
        'biofortified' => (bool)$row['is_biofortified'],
        'proteinContent' => $row['protein_content'] ?? '',
        'waterRequirement' => $row['water_requirement'] ?? '',
        'status' => 'Verified Notified Variety'
    ];
}

include __DIR__ . '/includes/header.php';
?>

  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">National Maize (Corn / मक्का) Variety Search &amp; Registry</h1>
        <p class="section-subtitle">Official ICAR-IIMR registry of notified High-Yielding Single Cross Hybrids, Quality Protein Maize (QPM), Provitamin-A Biofortified, Sweet Corn, Baby Corn, and Popcorn cultivars.</p>
      </div>

      <!-- Advanced Filter Form -->
      <div class="variety-filter-bar">
        <div class="filter-group">
          <label for="variety-search-input">Search Maize Variety / Trait / Center</label>
          <input type="text" id="variety-search-input" class="form-input" placeholder="e.g. Pusa Vivek QPM 9, HQPM 1, DMRH 1308, Sweet Corn, Baby Corn, Lysine...">
        </div>
        <div class="filter-group">
          <label for="filter-crop-category">Maize Type / Category</label>
          <select id="filter-crop-category" class="form-select">
            <option value="all">All Maize Types (सभी मक्का प्रकार)</option>
            <option value="grain_hybrids">Grain / Field Hybrids (सामान्य दाना मक्का संकर)</option>
            <option value="qpm">Quality Protein Maize - QPM (उच्च गुणवत्ता प्रोटीन मक्का)</option>
            <option value="biofortified_vitA">Biofortified Provitamin-A (प्रोविटामिन-ए मक्का)</option>
            <option value="specialty_sweet">Sweet Corn (स्वीट कॉर्न)</option>
            <option value="specialty_baby">Baby Corn (बेबी कॉर्न)</option>
            <option value="specialty_pop">Popcorn (पॉपकॉर्न)</option>
          </select>
        </div>
        <div class="filter-group">
          <label for="filter-season">Growing Season</label>
          <select id="filter-season" class="form-select">
            <option value="all">All Seasons (सभी मौसम)</option>
            <option value="Kharif">Kharif (खरीफ मक्का)</option>
            <option value="Rabi">Rabi (रबी मक्का)</option>
            <option value="Spring">Spring / Summer (बसंत एवं जायद)</option>
          </select>
        </div>
        <div class="filter-group">
          <label for="filter-biofortified">Biofortification Status</label>
          <select id="filter-biofortified" class="form-select">
            <option value="all">All Maize Varieties</option>
            <option value="yes">Biofortified / QPM Only (जैव-संवर्धित / QPM)</option>
            <option value="no">Standard Field Grain Hybrids</option>
          </select>
        </div>
        <div style="align-self: flex-end;">
          <button id="btn-reset-filters" class="btn btn-secondary btn-sm">Reset All Filters</button>
        </div>
      </div>

      <!-- Live Count Display -->
      <div id="variety-count-display" class="mb-3 font-weight-bold" style="font-size: 0.95rem; color: var(--gov-blue-dark);" aria-live="polite">
        Showing <?= count($formattedVarieties) ?> Notified High-Yielding Cultivars (Connected to Live Database)
      </div>

      <!-- Variety Cards Container -->
      <div id="variety-grid-container" class="variety-cards-grid">
        <!-- Pre-rendered for zero-JS fallback, dynamically hydrated by seed-database.js -->
        <?php foreach ($formattedVarieties as $item): ?>
          <article class="variety-card" data-category="<?= e($item['category']) ?>" data-season="<?= e($item['season']) ?>">
            <div class="card-header">
              <span class="card-category-badge"><?= e($item['category']) ?></span>
              <span class="card-season-badge"><?= e($item['season']) ?></span>
            </div>
            <div class="card-body">
              <h3 class="card-title"><?= e($item['code']) ?></h3>
              <p class="card-institution">🏛️ <?= e($item['breederInstitute']) ?></p>
              <div class="card-kpis">
                <div class="kpi-item">
                  <span class="kpi-label">Yield Potential</span>
                  <span class="kpi-val"><?= e($item['yieldPotential']) ?></span>
                </div>
                <div class="kpi-item">
                  <span class="kpi-label">Maturity</span>
                  <span class="kpi-val"><?= e($item['maturityDays']) ?> Days</span>
                </div>
              </div>
              <p class="card-traits"><?= e($item['specialTraits']) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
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

  <!-- Variety Details Modal -->
  <div id="modal-variety-detail" class="portal-modal-overlay" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="portal-modal-card modal-lg">
      <div class="modal-header">
        <h3 id="variety-modal-title" class="modal-title">Variety Dossier</h3>
        <button id="btn-variety-modal-close" class="modal-close" aria-label="Close variety details">&times;</button>
      </div>
      <div id="variety-modal-body" class="modal-body">
        <!-- Injected via seed-database.js -->
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" onclick="document.getElementById('modal-variety-detail').classList.remove('active')">Close</button>
      </div>
    </div>
  </div>

  <!-- Inject dynamic varieties from database before script runs -->
  <script>
    window.addEventListener('DOMContentLoaded', () => {
      if (window.PORTAL_DATA) {
        window.PORTAL_DATA.varieties = <?= json_encode($formattedVarieties, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
      }
    });
  </script>

<?php
$extraScripts = '<script src="assets/js/seed-database.js"></script>';
include __DIR__ . '/includes/footer.php';
?>
