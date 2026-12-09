<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Central Administration Console (PHP Session & Database RBAC)
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Guard this portal with authentication
require_auth();

$user = current_user();
$db = get_db();

// Fetch live metrics
try {
    $totalVarieties = (int)$db->query("SELECT COUNT(*) FROM seed_varieties")->fetchColumn();
    $pendingReview = (int)$db->query("SELECT COUNT(*) FROM seed_varieties WHERE workflow_status IN ('DRAFT', 'IN_REVIEW')")->fetchColumn();
    $publishedItems = (int)$db->query("SELECT COUNT(*) FROM seed_varieties WHERE workflow_status = 'PUBLISHED'")->fetchColumn();
    $activeGrievances = (int)$db->query("SELECT COUNT(*) FROM citizen_grievances WHERE status IN ('REGISTERED', 'UNDER_INVESTIGATION')")->fetchColumn();

    // Fetch initial datasets for instant hydration
    $stmtVar = $db->query("SELECT * FROM seed_varieties ORDER BY id ASC");
    $dbVarieties = $stmtVar->fetchAll();

    $stmtGrv = $db->query("SELECT * FROM citizen_grievances ORDER BY created_at DESC");
    $dbGrievances = $stmtGrv->fetchAll();

    $stmtNot = $db->query("SELECT * FROM announcements ORDER BY id ASC");
    $dbNotices = $stmtNot->fetchAll();

    $stmtAud = $db->query("SELECT * FROM audit_trail_logs ORDER BY id DESC LIMIT 50");
    $dbAudit = $stmtAud->fetchAll();
} catch (Throwable $e) {
    $totalVarieties = 0;
    $pendingReview = 0;
    $publishedItems = 0;
    $activeGrievances = 0;
    $dbVarieties = [];
    $dbGrievances = [];
    $dbNotices = [];
    $dbAudit = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Central Administration Portal | ICAR National Maize Variety Mission</title>
  <meta name="description" content="Central government administrative portal for Maize (Corn / मक्का) seed variety lifecycle management, direct editing, maker-checker publishing, and farmer grievance redressal.">
  <link rel="stylesheet" href="css/admin.css">
</head>
<body>

  <!-- Top Management Bar -->
  <header class="admin-top-bar" role="banner">
    <div class="admin-brand">
      <img src="../assets/icons/emblem.svg" alt="Emblem of India" style="height: 38px;">
      <img src="../assets/icons/icar-logo.png" alt="ICAR Logo" style="height: 38px; object-fit: contain;">
      <img src="../assets/icons/iari-logo.png" alt="ICAR-IARI Logo" style="height: 38px; object-fit: contain;">
      <div class="admin-brand-text">
        <h1>ICAR National Mission &bull; Maize Registry Central Administration</h1>
        <span>Government of India &bull; GIGW 3.0 &amp; CERT-In Secure CMS &bull; Maize (मक्का) Portal</span>
      </div>
    </div>

    <div class="admin-user-nav">
      <div class="user-badge">
        <span id="admin-user-name"><?= e($user['full_name']) ?></span>
        <span id="admin-user-role" class="role-pill"><?= e($user['role']) ?></span>
      </div>
      <a href="../varieties.php" class="btn btn-sm btn-secondary" target="_blank" title="View Public Maize Variety Registry">
        Public Registry &nearr;
      </a>
      <a href="../index.php" class="btn btn-sm btn-secondary" target="_blank" title="View Public Portal">
        Public Portal &nearr;
      </a>
      <a href="logout.php" class="btn-logout" style="text-decoration: none; display: inline-flex; align-items: center;">Sign Out</a>
    </div>
  </header>

  <!-- Main Layout -->
  <div class="admin-layout">
    <!-- Sidebar Navigation -->
    <aside class="admin-sidebar" role="navigation" aria-label="Admin Navigation">
      <ul class="sidebar-nav">
        <li class="sidebar-item active" data-tab="overview">
          <a href="#overview" class="sidebar-link" data-tab="overview">
            <span class="sidebar-icon">📊</span> Overview &amp; KPIs
          </a>
        </li>
        <li class="sidebar-item" data-tab="varieties">
          <a href="#varieties" class="sidebar-link" data-tab="varieties">
            <span class="sidebar-icon">🌽</span> Maize Variety Registry
          </a>
        </li>
        <li class="sidebar-item" data-tab="grievances">
          <a href="#grievances" class="sidebar-link" data-tab="grievances">
            <span class="sidebar-icon">⚖️</span> Grievance Redressal
          </a>
        </li>
        <li class="sidebar-item" data-tab="notices">
          <a href="#notices" class="sidebar-link" data-tab="notices">
            <span class="sidebar-icon">📢</span> Notices &amp; Ticker
          </a>
        </li>
        <li class="sidebar-item" data-tab="audit">
          <a href="#audit" class="sidebar-link" data-tab="audit">
            <span class="sidebar-icon">🛡️</span> Security Audit Trail
          </a>
        </li>
      </ul>

      <div class="sidebar-footer">
        <div><strong>Connected DB:</strong> <?= e(Database::getDriver()) ?></div>
        <div><strong>User:</strong> <?= e($user['email']) ?></div>
        <div><strong>Role:</strong> <?= e($user['role']) ?></div>
      </div>
    </aside>

    <!-- Main Content Work Area -->
    <main class="admin-main" role="main">
      
      <!-- PANE 1: OVERVIEW & KPIS -->
      <section id="pane-overview" class="admin-tab-pane">
        <div class="card-title" style="display: flex; justify-content: space-between; align-items: center;">
          <div>
            <h2>Maize Mission Governance Overview &amp; Real-time KPIs</h2>
            <p class="text-muted" style="font-size: 0.85rem;">Indian Council of Agricultural Research (ICAR) &amp; ICAR-IIMR Ludhiana</p>
          </div>
          <div style="display: flex; gap: 10px;">
            <button class="btn btn-sm btn-primary" onclick="window.ADMIN_APP.openKpisModal()">
              ✏️ Edit Mission KPIs
            </button>
            <span class="badge badge-published">System: Operational (PHP/<?= e(Database::getDriver()) ?>)</span>
          </div>
        </div>

        <div class="stat-cards-row">
          <div class="stat-widget" style="border-left-color: var(--admin-blue);">
            <div id="stat-total-varieties" class="stat-widget-num"><?= $totalVarieties ?></div>
            <div class="stat-widget-label">Maize Cultivars in System</div>
          </div>
          <div class="stat-widget" style="border-left-color: var(--color-warning);">
            <div id="stat-pending-review" class="stat-widget-num"><?= $pendingReview ?></div>
            <div class="stat-widget-label">Drafts &amp; Pending Review</div>
          </div>
          <div class="stat-widget" style="border-left-color: var(--color-success);">
            <div id="stat-published-items" class="stat-widget-num"><?= $publishedItems ?></div>
            <div class="stat-widget-label">Published Live on Portal</div>
          </div>
          <div class="stat-widget" style="border-left-color: var(--color-danger);">
            <div id="stat-active-grievances" class="stat-widget-num"><?= $activeGrievances ?></div>
            <div class="stat-widget-label">Active Farmer Grievances</div>
          </div>
        </div>

        <!-- National Mission Metrics Card -->
        <div class="admin-card mb-3">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <h3 class="card-title" style="margin-bottom: 0;">Official National Mission Metrics (Synchronized with Public Portal)</h3>
            <button class="btn btn-sm btn-secondary" onclick="window.ADMIN_APP.openKpisModal()">Direct Edit Metrics &rarr;</button>
          </div>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; background: #f8fafc; padding: 16px; border-radius: 6px; border: 1px solid #e2e8f0;">
            <div>
              <span class="text-muted" style="font-size: 0.775rem;">Certified Seed Target:</span>
              <div id="kpi-display-target" style="font-size: 1.2rem; font-weight: 700; color: #0b3b60;">24.8 Lakh Quintals</div>
            </div>
            <div>
              <span class="text-muted" style="font-size: 0.775rem;">Participating ICAR/SAU Centers:</span>
              <div id="kpi-display-institutes" style="font-size: 1.2rem; font-weight: 700; color: #0b3b60;">34 Institutes</div>
            </div>
            <div>
              <span class="text-muted" style="font-size: 0.775rem;">KVK Demonstration Hubs:</span>
              <div id="kpi-display-kvk" style="font-size: 1.2rem; font-weight: 700; color: #0b3b60;">731 Centers</div>
            </div>
            <div>
              <span class="text-muted" style="font-size: 0.775rem;">Major Maize States:</span>
              <div id="kpi-display-states" style="font-size: 1.2rem; font-weight: 700; color: #0b3b60;">26 States</div>
            </div>
            <div>
              <span class="text-muted" style="font-size: 0.775rem;">Farmers Reached:</span>
              <div id="kpi-display-farmers" style="font-size: 1.2rem; font-weight: 700; color: #0b3b60;">42.5 Lakh</div>
            </div>
          </div>
        </div>

        <div class="admin-card">
          <h3 class="card-title">Administrative Role Access &amp; Privileges</h3>
          <p class="mb-3" style="font-size: 0.875rem; color: var(--admin-muted);">
            Logged in as <strong><?= e($user['full_name']) ?></strong> (<code><?= e($user['email']) ?></code>) with role <span class="badge badge-published"><?= e($user['role']) ?></span>.
            All administrative actions are authenticated and recorded in the CERT-In audit trail.
          </p>
          <div style="background: #f1f5f9; padding: 14px; border-radius: 4px; display: flex; justify-content: space-around; font-size: 0.85rem; font-weight: 700; flex-wrap: wrap; gap: 8px;">
            <span>1. Content Editor &rarr; <span class="badge badge-draft">Draft / Propose</span></span>
            <span>2. Nodal Reviewer &rarr; <span class="badge badge-review">Technical Review</span></span>
            <span>3. Publisher &rarr; <span class="badge badge-approved">Approve &amp; Sign</span></span>
            <span>4. Administrator &rarr; <span class="badge badge-published">Direct Edit &amp; Immediate Publish</span></span>
          </div>
        </div>
      </section>

      <!-- PANE 2: VARIETY MANAGEMENT -->
      <section id="pane-varieties" class="admin-tab-pane hidden">
        <div class="card-title" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
          <div>
            <h2>National Maize (Corn / मक्का) Variety Management</h2>
            <p class="text-muted" style="font-size: 0.825rem;">Exclusively configured for ICAR Notified Maize Cultivars (Zea mays L.)</p>
          </div>
          <div style="display: flex; gap: 8px;">
            <button class="btn btn-primary btn-sm" onclick="window.ADMIN_APP.openAddVarietyModal()">
              + Add New Maize Cultivar
            </button>
            <button class="btn btn-secondary btn-sm" onclick="window.ADMIN_APP.resetToDefaultVarieties()" title="Restore authentic ICAR Maize catalog">
              🔄 Refresh from Database
            </button>
          </div>
        </div>

        <!-- Filter & Search Bar for Admin -->
        <div class="filter-bar-admin">
          <div style="flex-grow: 1; min-width: 220px;">
            <input type="text" id="admin-var-search" class="form-control" placeholder="🔍 Search by variety code, traits, institute, zone...">
          </div>
          <div style="min-width: 190px;">
            <select id="admin-var-category-filter" class="form-control">
              <option value="all">All Maize Types (सभी प्रकार)</option>
              <option value="grain_hybrids">Grain / Field Hybrids</option>
              <option value="qpm">Quality Protein Maize (QPM)</option>
              <option value="biofortified_vitA">Biofortified Provitamin-A</option>
              <option value="specialty_sweet">Sweet Corn</option>
              <option value="specialty_baby">Baby Corn</option>
              <option value="specialty_pop">Popcorn</option>
            </select>
          </div>
          <div style="min-width: 140px;">
            <select id="admin-var-status-filter" class="form-control">
              <option value="all">All Statuses</option>
              <option value="PUBLISHED">Published Live</option>
              <option value="APPROVED">Approved</option>
              <option value="IN_REVIEW">In Review</option>
              <option value="DRAFT">Draft</option>
            </select>
          </div>
          <span id="admin-var-count-badge" class="badge badge-info" style="font-size: 0.8rem; padding: 6px 10px;">
            <?= count($dbVarieties) ?> Varieties
          </span>
        </div>

        <!-- Table Container -->
        <div class="admin-card" style="padding: 0; overflow-x: auto;">
          <table class="admin-table">
            <thead>
              <tr>
                <th style="width: 12%;">Variety ID</th>
                <th style="width: 28%;">Cultivar Code &amp; Type</th>
                <th style="width: 18%;">Yield &amp; Maturity</th>
                <th style="width: 14%;">Workflow Status</th>
                <th style="width: 10%;">Last Modified</th>
                <th style="width: 18%;">Direct Governance Actions</th>
              </tr>
            </thead>
            <tbody id="admin-variety-tbody">
              <!-- Rendered and synced via admin-app.js -->
            </tbody>
          </table>
        </div>
      </section>

      <!-- PANE 3: GRIEVANCE REDRESSAL DESK -->
      <section id="pane-grievances" class="admin-tab-pane hidden">
        <div class="card-title">
          <h2>Farmer Grievance &amp; Seed Quality Investigation Desk</h2>
          <span class="badge badge-review">SLA: 15 Working Days</span>
        </div>

        <div class="admin-card" style="padding: 0; overflow-x: auto;">
          <table class="admin-table">
            <thead>
              <tr>
                <th style="width: 18%;">Tracking ID</th>
                <th style="width: 26%;">Complainant &amp; State</th>
                <th style="width: 30%;">Category &amp; Subject</th>
                <th style="width: 14%;">Status</th>
                <th style="width: 12%;">Action</th>
              </tr>
            </thead>
            <tbody id="admin-grievance-tbody">
              <!-- Rendered and synced via admin-app.js -->
            </tbody>
          </table>
        </div>
      </section>

      <!-- PANE 4: NOTICES & TICKER ANNOUNCEMENTS -->
      <section id="pane-notices" class="admin-tab-pane hidden">
        <div class="card-title" style="display: flex; justify-content: space-between; align-items: center;">
          <div>
            <h2>Portal Announcements &amp; Breaking News Ticker</h2>
            <p class="text-muted" style="font-size: 0.85rem;">Directly edit live alerts shown across the public website banner</p>
          </div>
          <button class="btn btn-primary btn-sm" onclick="window.ADMIN_APP.openAddNoticeModal()">
            + Add New Announcement
          </button>
        </div>

        <div class="admin-card" style="padding: 0; overflow-x: auto;">
          <table class="admin-table">
            <thead>
              <tr>
                <th style="width: 12%;">Notice ID</th>
                <th style="width: 45%;">Announcement Text (English / Hindi)</th>
                <th style="width: 15%;">Category</th>
                <th style="width: 13%;">Live Status</th>
                <th style="width: 15%;">Actions</th>
              </tr>
            </thead>
            <tbody id="admin-notices-tbody">
              <!-- Rendered and synced via admin-app.js -->
            </tbody>
          </table>
        </div>
      </section>

      <!-- PANE 5: SECURITY AUDIT TRAIL -->
      <section id="pane-audit" class="admin-tab-pane hidden">
        <div class="card-title" style="display: flex; justify-content: space-between; align-items: center;">
          <div>
            <h2>System Audit Trail Log (CERT-In Compliance)</h2>
            <p class="text-muted" style="font-size: 0.85rem;">Tamper-evident logs of administrative edits, authentication, and status transitions</p>
          </div>
          <span class="badge badge-approved">Audit Mode: STRICT</span>
        </div>

        <div class="admin-card" style="padding: 0; overflow-x: auto;">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Timestamp (IST)</th>
                <th>User &amp; Role</th>
                <th>Action Type</th>
                <th>Target Entity</th>
                <th>IP Address</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="admin-audit-table-body">
              <!-- Rendered and synced via admin-app.js -->
            </tbody>
          </table>
        </div>
      </section>

    </main>
  </div>

  <!-- Modal: EDIT Variety (Direct Access) -->
  <div id="modal-edit-variety" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-edit-var-title">
    <div class="modal-box modal-box-lg">
      <div class="modal-header">
        <h3 id="modal-edit-var-title" style="font-size: 1.1rem; color: #071e3d;">Direct Edit Maize Cultivar: <span id="edit-var-id-badge" style="color: #0284c7;"></span></h3>
        <button class="btn btn-sm btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-edit-variety')">&times;</button>
      </div>
      <form id="form-edit-variety">
        <div class="modal-box-scroll">
          <input type="hidden" id="edit-var-id">

          <div class="form-grid-2 mb-3">
            <div class="form-group">
              <label for="edit-var-code" class="form-label">Cultivar Code &amp; Commercial Name *</label>
              <input type="text" id="edit-var-code" class="form-control" required>
            </div>
            <div class="form-group">
              <label for="edit-var-category" class="form-label">Maize Category / Type *</label>
              <select id="edit-var-category" class="form-control" required>
                <option value="grain_hybrids">Grain / Field Hybrids (सामान्य दाना संकर)</option>
                <option value="qpm">Quality Protein Maize - QPM (उच्च गुणवत्ता प्रोटीन)</option>
                <option value="biofortified_vitA">Biofortified Provitamin-A (प्रोविटामिन-ए मक्का)</option>
                <option value="specialty_sweet">Sweet Corn (मीठी मक्का)</option>
                <option value="specialty_baby">Baby Corn (बेबी कॉर्न)</option>
                <option value="specialty_pop">Popcorn (पॉपकॉर्न)</option>
              </select>
            </div>
          </div>

          <div class="form-grid-3 mb-3">
            <div class="form-group">
              <label for="edit-var-season" class="form-label">Growing Season *</label>
              <input type="text" id="edit-var-season" class="form-control" placeholder="e.g. Kharif & Spring, Rabi" required>
            </div>
            <div class="form-group">
              <label for="edit-var-yield" class="form-label">Yield Potential *</label>
              <input type="text" id="edit-var-yield" class="form-control" placeholder="e.g. 72.5 q/ha" required>
            </div>
            <div class="form-group">
              <label for="edit-var-avg-yield" class="form-label">Average Yield</label>
              <input type="text" id="edit-var-avg-yield" class="form-control" placeholder="e.g. 62.0 q/ha">
            </div>
          </div>

          <div class="form-grid-3 mb-3">
            <div class="form-group">
              <label for="edit-var-maturity" class="form-label">Maturity Duration (Days) *</label>
              <input type="text" id="edit-var-maturity" class="form-control" placeholder="e.g. 90" required>
            </div>
            <div class="form-group">
              <label for="edit-var-maturity-cat" class="form-label">Maturity Class</label>
              <input type="text" id="edit-var-maturity-cat" class="form-control" placeholder="e.g. Medium (85-95 days)">
            </div>
            <div class="form-group">
              <label for="edit-var-status" class="form-label">Publication Status *</label>
              <select id="edit-var-status" class="form-control" required>
                <option value="PUBLISHED">PUBLISHED (Live on Public Portal)</option>
                <option value="APPROVED">APPROVED (Ready for Release)</option>
                <option value="IN_REVIEW">IN_REVIEW (Under Nodal Scrutiny)</option>
                <option value="DRAFT">DRAFT (Internal Preparation)</option>
              </select>
            </div>
          </div>

          <div class="form-grid-2 mb-3">
            <div class="form-group">
              <label for="edit-var-zone" class="form-label">Agro-Climatic Zones *</label>
              <input type="text" id="edit-var-zone" class="form-control" placeholder="e.g. Zone II (NWPZ) & Zone IV (CWZ)" required>
            </div>
            <div class="form-group">
              <label for="edit-var-states" class="form-label">Recommended States (Comma-separated) *</label>
              <input type="text" id="edit-var-states" class="form-control" placeholder="e.g. Punjab, Haryana, Rajasthan, UP" required>
            </div>
          </div>

          <div class="form-grid-2 mb-3">
            <div class="form-group">
              <label for="edit-var-institute" class="form-label">Breeding Center / Developing Institute *</label>
              <input type="text" id="edit-var-institute" class="form-control" placeholder="e.g. ICAR-IIMR Ludhiana / ICAR-IARI" required>
            </div>
            <div class="form-group">
              <label for="edit-var-disease" class="form-label">Disease &amp; Pest Resistance</label>
              <input type="text" id="edit-var-disease" class="form-control" placeholder="e.g. TLB, MLB, Post-flowering Stalk Rot">
            </div>
          </div>

          <div class="form-group mb-3">
            <label for="edit-var-traits" class="form-label">Special Agronomic &amp; Nutritional Traits *</label>
            <textarea id="edit-var-traits" rows="3" class="form-control" placeholder="Describe quality characteristics, biofortification, grain texture, protein/lysine content..." required></textarea>
          </div>

          <div class="form-group mb-3">
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 600;">
              <input type="checkbox" id="edit-var-biofortified" style="width: 18px; height: 18px;">
              Mark as Biofortified / QPM Cultivar (विशेष पोषण जैव-संवर्धित)
            </label>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-edit-variety')">Cancel</button>
          <button type="submit" class="btn btn-primary">💾 Save &amp; Update Cultivar Live</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal: ADD Variety (Direct Access) -->
  <div id="modal-add-variety" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-add-var-title">
    <div class="modal-box modal-box-lg">
      <div class="modal-header">
        <h3 id="modal-add-var-title" style="font-size: 1.1rem; color: #071e3d;">Add New Maize Cultivar to National Registry</h3>
        <button class="btn btn-sm btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-add-variety')">&times;</button>
      </div>
      <form id="form-add-variety">
        <div class="modal-box-scroll">
          <div class="form-grid-2 mb-3">
            <div class="form-group">
              <label for="new-var-code" class="form-label">Cultivar Code &amp; Name *</label>
              <input type="text" id="new-var-code" class="form-control" placeholder="e.g. DMRH 1308 (Maize Single Cross Hybrid)" required>
            </div>
            <div class="form-group">
              <label for="new-var-category" class="form-label">Maize Category / Type *</label>
              <select id="new-var-category" class="form-control" required>
                <option value="grain_hybrids">Grain / Field Hybrids (सामान्य दाना संकर)</option>
                <option value="qpm">Quality Protein Maize - QPM (उच्च गुणवत्ता प्रोटीन)</option>
                <option value="biofortified_vitA">Biofortified Provitamin-A (प्रोविटामिन-ए मक्का)</option>
                <option value="specialty_sweet">Sweet Corn (मीठी मक्का)</option>
                <option value="specialty_baby">Baby Corn (बेबी कॉर्न)</option>
                <option value="specialty_pop">Popcorn (पॉपकॉर्न)</option>
              </select>
            </div>
          </div>

          <div class="form-grid-3 mb-3">
            <div class="form-group">
              <label for="new-var-season" class="form-label">Growing Season *</label>
              <input type="text" id="new-var-season" class="form-control" placeholder="e.g. Kharif & Spring" required>
            </div>
            <div class="form-group">
              <label for="new-var-yield" class="form-label">Yield Potential *</label>
              <input type="text" id="new-var-yield" class="form-control" placeholder="e.g. 78.4 q/ha" required>
            </div>
            <div class="form-group">
              <label for="new-var-avg-yield" class="form-label">Average Yield</label>
              <input type="text" id="new-var-avg-yield" class="form-control" placeholder="e.g. 68.0 q/ha">
            </div>
          </div>

          <div class="form-grid-3 mb-3">
            <div class="form-group">
              <label for="new-var-maturity" class="form-label">Maturity Duration (Days) *</label>
              <input type="text" id="new-var-maturity" class="form-control" placeholder="e.g. 92" required>
            </div>
            <div class="form-group">
              <label for="new-var-maturity-cat" class="form-label">Maturity Class</label>
              <input type="text" id="new-var-maturity-cat" class="form-control" placeholder="e.g. Medium (90-95 days)">
            </div>
            <div class="form-group">
              <label for="new-var-status" class="form-label">Initial Status *</label>
              <select id="new-var-status" class="form-control" required>
                <option value="PUBLISHED">PUBLISHED (Immediate Live Release)</option>
                <option value="DRAFT" selected>DRAFT (Save for Later Verification)</option>
                <option value="IN_REVIEW">IN_REVIEW (Send for Technical Scrutiny)</option>
              </select>
            </div>
          </div>

          <div class="form-grid-2 mb-3">
            <div class="form-group">
              <label for="new-var-zone" class="form-label">Agro-Climatic Zones *</label>
              <input type="text" id="new-var-zone" class="form-control" placeholder="e.g. Zone II (NWPZ) & Zone III (NEPZ)" required>
            </div>
            <div class="form-group">
              <label for="new-var-states" class="form-label">Recommended States (Comma-separated) *</label>
              <input type="text" id="new-var-states" class="form-control" placeholder="e.g. Punjab, Haryana, Rajasthan, UP, Bihar" required>
            </div>
          </div>

          <div class="form-grid-2 mb-3">
            <div class="form-group">
              <label for="new-var-institute" class="form-label">Breeding Center / Institute *</label>
              <input type="text" id="new-var-institute" class="form-control" placeholder="e.g. ICAR-IIMR Ludhiana" required>
            </div>
            <div class="form-group">
              <label for="new-var-disease" class="form-label">Disease &amp; Pest Resistance</label>
              <input type="text" id="new-var-disease" class="form-control" placeholder="e.g. Turcicum Leaf Blight, Maydis Blight">
            </div>
          </div>

          <div class="form-group mb-3">
            <label for="new-var-traits" class="form-label">Special Agronomic &amp; Nutritional Traits *</label>
            <textarea id="new-var-traits" rows="3" class="form-control" placeholder="Describe plant architecture, cob characteristics, grain quality, staying green..." required></textarea>
          </div>

          <div class="form-group mb-3">
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 600;">
              <input type="checkbox" id="new-var-biofortified" style="width: 18px; height: 18px;">
              Mark as Biofortified / QPM Cultivar
            </label>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-add-variety')">Cancel</button>
          <button type="submit" class="btn btn-primary">+ Register New Maize Cultivar</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal: EDIT Mission KPIs -->
  <div id="modal-edit-kpis" class="modal-overlay" role="dialog" aria-modal="true">
    <div class="modal-box" style="max-width: 580px;">
      <div class="modal-header">
        <h3 style="font-size: 1.1rem; color: #071e3d;">Direct Edit National Maize Mission KPIs</h3>
        <button class="btn btn-sm btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-edit-kpis')">&times;</button>
      </div>
      <form id="form-edit-kpis">
        <div class="modal-body">
          <p class="text-muted mb-3" style="font-size: 0.8rem;">
            Changes here are immediately updated in real-time across both the Admin Dashboard and the Public Statistics portal.
          </p>

          <div class="form-grid-2 mb-3">
            <div class="form-group">
              <label for="kpi-input-varieties" class="form-label">Total Notified Varieties *</label>
              <input type="number" id="kpi-input-varieties" class="form-control" min="1" required>
            </div>
            <div class="form-group">
              <label for="kpi-input-target" class="form-label">Certified Seed Target (Lakh Quintals) *</label>
              <input type="number" step="0.1" id="kpi-input-target" class="form-control" min="0.1" required>
            </div>
          </div>

          <div class="form-grid-2 mb-3">
            <div class="form-group">
              <label for="kpi-input-institutes" class="form-label">Participating ICAR/SAU Institutes *</label>
              <input type="number" id="kpi-input-institutes" class="form-control" min="1" required>
            </div>
            <div class="form-group">
              <label for="kpi-input-kvk" class="form-label">KVK Demonstration Hubs *</label>
              <input type="number" id="kpi-input-kvk" class="form-control" min="1" required>
            </div>
          </div>

          <div class="form-grid-2 mb-3">
            <div class="form-group">
              <label for="kpi-input-states" class="form-label">Maize Producing States *</label>
              <input type="number" id="kpi-input-states" class="form-control" min="1" required>
            </div>
            <div class="form-group">
              <label for="kpi-input-farmers" class="form-label">Farmers Reached (Lakhs) *</label>
              <input type="number" step="0.1" id="kpi-input-farmers" class="form-control" min="0.1" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-edit-kpis')">Cancel</button>
          <button type="submit" class="btn btn-primary">💾 Save Mission KPIs</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal: Manage Grievance -->
  <div id="modal-manage-grievance" class="modal-overlay" role="dialog" aria-modal="true">
    <div class="modal-box" style="max-width: 550px;">
      <div class="modal-header">
        <h3 style="font-size: 1.1rem; color: #071e3d;">Update Grievance: <span id="mgrv-id"></span></h3>
        <button class="btn btn-sm btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-manage-grievance')">&times;</button>
      </div>
      <div class="modal-body">
        <div id="mgrv-details" style="background: #f8fafc; padding: 12px; border-radius: 4px; border: 1px solid #cbd5e1; margin-bottom: 16px; font-size: 0.85rem; line-height: 1.5;"></div>
        
        <div class="form-group mb-3">
          <label for="mgrv-status-select" class="form-label">Investigation / Resolution Status</label>
          <select id="mgrv-status-select" class="form-control">
            <option value="REGISTERED">REGISTERED (पंजीकृत)</option>
            <option value="UNDER_INVESTIGATION">UNDER_INVESTIGATION (जांच प्रक्रियाधीन)</option>
            <option value="RESOLVED">RESOLVED (निस्तारित)</option>
            <option value="CLOSED">CLOSED (बंद)</option>
          </select>
        </div>

        <div class="form-group">
          <label for="mgrv-notes-input" class="form-label">Official Investigation Remarks / Resolution Notes</label>
          <textarea id="mgrv-notes-input" rows="3" class="form-control" placeholder="Enter findings of seed inspection or redressal dispatch details..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-manage-grievance')">Cancel</button>
        <button type="button" id="btn-save-grievance" class="btn btn-primary">Save Official Resolution</button>
      </div>
    </div>
  </div>

  <!-- Modal: Add Announcement -->
  <div id="modal-add-notice" class="modal-overlay" role="dialog" aria-modal="true">
    <div class="modal-box" style="max-width: 580px;">
      <div class="modal-header">
        <h3 style="font-size: 1.1rem; color: #071e3d;">Publish Live Portal Announcement</h3>
        <button class="btn btn-sm btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-add-notice')">&times;</button>
      </div>
      <form id="form-add-notice">
        <div class="modal-body">
          <div class="form-group mb-3">
            <label for="notice-text-en" class="form-label">Announcement Text (English) *</label>
            <textarea id="notice-text-en" rows="2" class="form-control" placeholder="e.g. ICAR-IIMR invites breeder seed indents for Kharif 2026..." required></textarea>
          </div>
          <div class="form-group mb-3">
            <label for="notice-text-hi" class="form-label">Announcement Text (Hindi / हिन्दी)</label>
            <textarea id="notice-text-hi" rows="2" class="form-control" placeholder="उदा. भा.कृ.अनु.प.-आईआईएमआर ने खरीफ 2026 हेतु प्रजनक बीज मांग आमंत्रित की..."></textarea>
          </div>
          <div class="form-grid-2">
            <div class="form-group">
              <label for="notice-category" class="form-label">Category</label>
              <select id="notice-category" class="form-control">
                <option value="Variety Release">Variety Release</option>
                <option value="Breeder Seed">Breeder Seed Indent</option>
                <option value="Advisory">Farmer Advisory</option>
                <option value="Gazette">Gazette Notification</option>
              </select>
            </div>
            <div class="form-group">
              <label for="notice-status" class="form-label">Status</label>
              <select id="notice-status" class="form-control">
                <option value="ACTIVE">ACTIVE (Display Live on Ticker)</option>
                <option value="PAUSED">PAUSED</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="window.ADMIN_APP.closeModal('modal-add-notice')">Cancel</button>
          <button type="submit" class="btn btn-primary">Publish Announcement</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Hydrate initial data into JavaScript -->
  <script>
    window.PHP_ADMIN_SESSION = <?= json_encode(['authenticated' => true, 'user' => $user], JSON_UNESCAPED_UNICODE) ?>;
    window.PHP_INITIAL_VARIETIES = <?= json_encode($dbVarieties, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    window.PHP_INITIAL_GRIEVANCES = <?= json_encode($dbGrievances, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    window.PHP_INITIAL_NOTICES = <?= json_encode($dbNotices, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    window.PHP_INITIAL_AUDIT = <?= json_encode($dbAudit, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  </script>

  <!-- In-Page Script Dependencies -->
  <script src="../assets/js/data.js"></script>
  <script src="js/admin-auth.js"></script>
  <script src="js/admin-app.js"></script>
</body>
</html>
