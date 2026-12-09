<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Official Documents & Circulars Repository (PHP & MySQL/SQLite)
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Official Documents & Circulars | ICAR – High Yielding Seeds';
$pageDescription = 'Official repository of ICAR Gazette notifications, office memorandums, annual seed production reports, technical guidelines, and procurement tenders.';
$activeNav = 'documents';
$breadcrumbs = [
    'Documents & Circulars' => null
];

$db = get_db();
try {
    $stmt = $db->query("SELECT * FROM official_documents ORDER BY publication_date DESC");
    $documents = $stmt->fetchAll();
} catch (Throwable $e) {
    $documents = [];
}

include __DIR__ . '/includes/header.php';
?>

  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">Official Document Repository &amp; Circulars</h1>
        <p class="section-subtitle">Access certified Gazette notifications, standard operating procedures, seed quality standards, annual reports, and tenders with CERT-In anti-tampering hash verification.</p>
      </div>

      <!-- Quick Tenders & Circulars Table -->
      <div class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 12px;">Active Circulars, Orders &amp; Procurement Notices</h2>
        <div class="table-responsive">
          <table class="table table-bordered table-striped" aria-label="Latest Circulars and Notices">
            <thead>
              <tr>
                <th scope="col" style="width: 15%;">Type &amp; Date</th>
                <th scope="col" style="width: 45%;">Title &amp; Reference Number</th>
                <th scope="col" style="width: 25%;">Issuing Wing / Integrity Hash</th>
                <th scope="col" style="width: 15%;">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($documents)): ?>
                <?php foreach ($documents as $doc): ?>
                  <tr>
                    <td>
                      <span class="badge badge-primary"><?= e($doc['category']) ?></span><br>
                      <small><?= format_gov_date($doc['publication_date']) ?></small>
                    </td>
                    <td>
                      <strong><?= e($doc['title_en']) ?></strong><br>
                      <?php if (!empty($doc['title_hi'])): ?>
                        <div style="font-size: 0.85rem; color: #475569;"><?= e($doc['title_hi']) ?></div>
                      <?php endif; ?>
                      <small class="text-muted">Ref No: <code><?= e($doc['doc_reference_no']) ?></code></small>
                    </td>
                    <td>
                      <div style="font-weight: 500;"><?= e($doc['issuing_authority']) ?></div>
                      <small class="text-muted" style="word-break: break-all;" title="SHA-256 Checksum">
                        <strong>SHA-256:</strong> <?= substr($doc['sha256_checksum'], 0, 16) ?>...
                      </small>
                    </td>
                    <td>
                      <button class="btn btn-sm btn-outline-primary" onclick="alert('Downloading verified document: <?= e($doc['doc_reference_no']) ?>\nSize: <?= round($doc['file_size_bytes'] / 1048576, 2) ?> MB\nChecksum: <?= e($doc['sha256_checksum']) ?>')">
                        <?= e($doc['file_format']) ?> (<?= round($doc['file_size_bytes'] / 1048576, 1) ?> MB)
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="4" class="text-center py-4 text-muted">No documents found in registry.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Major Publications & Compendiums -->
      <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 16px;">Key Publications &amp; Technical Manuals</h2>
      <div class="variety-cards-grid">
        <article class="variety-card">
          <span class="badge badge-primary mb-2">Compendium</span>
          <h3 class="variety-title" style="font-size: 1.15rem;">Compendium of High Yielding Maize Cultivars (2020-2026)</h3>
          <p class="variety-institute">Crop Science Division, ICAR &amp; ICAR-IIMR</p>
          <p class="variety-traits">Complete registry of all 245 notified cultivars including yield trials, genetic parentage, and agro-climatic adaptability maps.</p>
          <div class="variety-footer" style="justify-content: space-between; align-items: center; margin-top: 12px;">
            <small class="text-muted">PDF | 14.2 MB | Tagged Accessible</small>
            <button class="btn btn-sm btn-primary" onclick="alert('Downloading Compendium (14.2 MB)')">Download Document</button>
          </div>
        </article>

        <article class="variety-card">
          <span class="badge badge-primary mb-2">Technical Report</span>
          <h3 class="variety-title" style="font-size: 1.15rem;">Biofortified Provitamin-A Maize: Nutritional Manual</h3>
          <p class="variety-institute">Maize Science Division, ICAR</p>
          <p class="variety-traits">Technical specifications for biofortified cultivars containing enhanced beta-carotene, high lysine (0.36%), and tryptophan.</p>
          <div class="variety-footer" style="justify-content: space-between; align-items: center; margin-top: 12px;">
            <small class="text-muted">PDF | 8.6 MB | Tagged Accessible</small>
            <button class="btn btn-sm btn-primary" onclick="alert('Downloading Nutrition Manual (8.6 MB)')">Download Document</button>
          </div>
        </article>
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
