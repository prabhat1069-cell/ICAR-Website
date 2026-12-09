<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Citizen Grievance & Farmer Redressal System (PHP & MySQL/SQLite)
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Citizen Grievance Redressal & Farmer Support | ICAR';
$pageDescription = 'Lodge and track complaints or request advisory regarding certified seed quality, breeder seed availability, and spurious seed reporting under ICAR Citizen Charter.';
$activeNav = 'grievance';
$breadcrumbs = [
    'Citizen Grievance Redressal' => null
];

$db = get_db();
$lookupResult = null;
$lookupError = null;

// Handle direct server-side tracking lookup
if (!empty($_GET['track_id'])) {
    $trackId = trim($_GET['track_id']);
    try {
        $stmt = $db->prepare("SELECT * FROM citizen_grievances WHERE tracking_id = ? LIMIT 1");
        $stmt->execute([$trackId]);
        $lookupResult = $stmt->fetch();
        if (!$lookupResult) {
            $lookupError = "No grievance found with Tracking ID: " . htmlspecialchars($trackId);
        }
    } catch (Throwable $e) {
        $lookupError = "Database error while querying grievance: " . $e->getMessage();
    }
}

// Handle direct server-side form submission (fallback for zero-JS)
$submitSuccess = false;
$newTrackingId = null;
$formError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'lodge_grievance') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $formError = "Security token mismatch. Please reload the form and try again.";
    } else {
        $name = trim($_POST['complainant_name'] ?? '');
        $contact = trim($_POST['contact_info'] ?? '');
        $state = trim($_POST['state_region'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $desc = trim($_POST['detailed_description'] ?? '');

        if (empty($name) || empty($contact) || empty($state) || empty($category) || empty($subject) || empty($desc)) {
            $formError = "All required fields marked with an asterisk (*) must be provided.";
        } else {
            try {
                $newTrackingId = 'GRV-MAZ-' . date('Y') . '-' . random_int(10000, 99999);
                $stmt = $db->prepare("INSERT INTO citizen_grievances (tracking_id, complainant_name, contact_phone, contact_email, state_region, category, subject, detailed_description, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'REGISTERED')");
                
                $phone = filter_var($contact, FILTER_VALIDATE_EMAIL) ? null : $contact;
                $email = filter_var($contact, FILTER_VALIDATE_EMAIL) ? $contact : null;

                $stmt->execute([$newTrackingId, $name, $phone, $email, $state, $category, $subject, $desc]);
                
                log_audit_event('citizen', 'PUBLIC', 'GRIEVANCE_LODGED', $newTrackingId, 'SUCCESS', ['state' => $state, 'cat' => $category]);
                $submitSuccess = true;
            } catch (Throwable $e) {
                $formError = "Failed to record grievance: " . $e->getMessage();
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">Citizen Grievance &amp; Farmer Redressal Portal</h1>
        <p class="section-subtitle">Lodge complaints or check status regarding seed availability, authentic certification tags, germination standards, or spurious seeds under the ICAR Citizen Charter.</p>
      </div>

      <!-- TRACKING LOOKUP STRIP -->
      <div class="form-card mb-4" style="background: #f8fafc; border-left: 4px solid var(--gov-navy);">
        <h3 style="font-size: 1.1rem; color: var(--gov-navy); margin-bottom: 8px;">🔍 Track Existing Grievance Status</h3>
        <p style="font-size: 0.875rem; color: #475569; margin-bottom: 12px;">Enter your 16-character official ICAR Tracking ID (e.g. <code>GRV-MAZ-2026-40196</code>):</p>
        <form method="GET" action="grievance.php" style="display: flex; gap: 10px; max-width: 600px;">
          <input type="text" name="track_id" class="form-control" placeholder="GRV-MAZ-2026-XXXXX" value="<?= e($_GET['track_id'] ?? '') ?>" required>
          <button type="submit" class="btn btn-primary" style="white-space: nowrap;">Track Status</button>
        </form>

        <?php if ($lookupError): ?>
          <div class="alert alert-danger mt-3" style="font-size: 0.9rem; padding: 10px; margin-top: 12px;">
            <?= e($lookupError) ?>
          </div>
        <?php endif; ?>

        <?php if ($lookupResult): ?>
          <div class="mt-3 p-3" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: 6px; margin-top: 14px;">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; margin-bottom: 10px;">
              <strong style="font-size: 1.05rem; color: var(--gov-navy);"><?= e($lookupResult['tracking_id']) ?></strong>
              <span class="badge <?= $lookupResult['status'] === 'RESOLVED' ? 'badge-published' : 'badge-draft' ?>">
                Status: <?= e($lookupResult['status']) ?>
              </span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 0.875rem;">
              <div><strong>Complainant:</strong> <?= e($lookupResult['complainant_name']) ?> (<?= e($lookupResult['state_region']) ?>)</div>
              <div><strong>Date Lodged:</strong> <?= e($lookupResult['created_at']) ?></div>
              <div><strong>Category:</strong> <?= e($lookupResult['category']) ?></div>
              <div><strong>Assigned Officer:</strong> <?= e($lookupResult['assigned_nodal_officer'] ?: 'Under Initial Scrutiny') ?></div>
            </div>
            <div style="margin-top: 10px; font-size: 0.875rem;">
              <strong>Subject:</strong> <?= e($lookupResult['subject']) ?>
            </div>
            <?php if (!empty($lookupResult['resolution_notes'])): ?>
              <div style="margin-top: 10px; background: #ecfdf5; border: 1px solid #10b981; padding: 10px; border-radius: 4px; font-size: 0.875rem; color: #065f46;">
                <strong>Official Investigation / Resolution Note:</strong><br>
                <?= e($lookupResult['resolution_notes']) ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- SUCCESS CONFIRMATION IF LODGED -->
      <?php if ($submitSuccess): ?>
        <div class="alert alert-success p-4 mb-4" style="background: #ecfdf5; border: 1px solid #10b981; border-radius: 6px;">
          <h2 style="color: #065f46; font-size: 1.25rem; margin-bottom: 6px;">✓ Grievance Successfully Lodged in ICAR Central Registry</h2>
          <p style="color: #047857; margin-bottom: 12px;">Your grievance has been safely recorded and assigned to the Nodal Seed Quality Officer for immediate investigation.</p>
          <div style="background: white; padding: 12px 18px; border: 1px dashed #10b981; display: inline-block; border-radius: 4px; font-size: 1.1rem; font-weight: bold; color: #065f46;">
            Tracking ID: <?= e($newTrackingId) ?>
          </div>
          <p style="font-size: 0.85rem; color: #065f46; margin-top: 10px;">Please preserve this Tracking ID for future status inquiries.</p>
          <a href="grievance.php" class="btn btn-sm btn-primary mt-2">Lodge Another Grievance</a>
        </div>
      <?php endif; ?>

      <div id="grievance-form-container" <?= $submitSuccess ? 'style="display:none;"' : '' ?>>
        <!-- Grievance Form Card -->
        <div class="form-card">
          <?php if ($formError): ?>
            <div class="alert-box alert-danger" role="alert" style="margin-bottom: 16px;">
              <?= e($formError) ?>
            </div>
          <?php endif; ?>

          <form id="form-grievance" method="POST" action="grievance.php" novalidate aria-label="Citizen Grievance Submission Form">
            <input type="hidden" name="action" value="lodge_grievance">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

            <!-- Row 1: Name & Contact -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div class="form-group">
                <label for="grv-name" class="form-label">
                  Complainant / Farmer Name (पूरा नाम) <span class="required-indicator" aria-hidden="true">*</span>
                </label>
                <input type="text" name="complainant_name" id="grv-name" class="form-control" placeholder="e.g. Ramesh Kumar" required>
                <div id="err-grv-name" class="field-error-msg" aria-live="polite"></div>
              </div>

              <div class="form-group">
                <label for="grv-contact" class="form-label">
                  Mobile Number or Email (मोबाइल या ईमेल) <span class="required-indicator" aria-hidden="true">*</span>
                </label>
                <input type="text" name="contact_info" id="grv-contact" class="form-control" placeholder="10-digit mobile or email" required>
                <div id="err-grv-contact" class="field-error-msg" aria-live="polite"></div>
              </div>
            </div>

            <!-- Row 2: State & Category -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
              <div class="form-group">
                <label for="grv-state" class="form-label">
                  State / Union Territory (राज्य / केंद्रशासित प्रदेश) <span class="required-indicator" aria-hidden="true">*</span>
                </label>
                <select name="state_region" id="grv-state" class="form-control" required>
                  <option value="">-- Select State / UT --</option>
                  <option value="Punjab">Punjab</option>
                  <option value="Haryana">Haryana</option>
                  <option value="Uttar Pradesh">Uttar Pradesh</option>
                  <option value="Madhya Pradesh">Madhya Pradesh</option>
                  <option value="Rajasthan">Rajasthan</option>
                  <option value="Bihar">Bihar</option>
                  <option value="Gujarat">Gujarat</option>
                  <option value="Maharashtra">Maharashtra</option>
                  <option value="Karnataka">Karnataka</option>
                  <option value="Andhra Pradesh">Andhra Pradesh</option>
                  <option value="Telangana">Telangana</option>
                  <option value="Odisha">Odisha</option>
                  <option value="Delhi">Delhi</option>
                  <option value="Uttarakhand">Uttarakhand</option>
                  <option value="Himachal Pradesh">Himachal Pradesh</option>
                  <option value="Jammu & Kashmir">Jammu &amp; Kashmir</option>
                  <option value="Other">Other State / UT</option>
                </select>
                <div id="err-grv-state" class="field-error-msg" aria-live="polite"></div>
              </div>

              <div class="form-group">
                <label for="grv-category" class="form-label">
                  Grievance Category (शिकायत की श्रेणी) <span class="required-indicator" aria-hidden="true">*</span>
                </label>
                <select name="category" id="grv-category" class="form-control" required>
                  <option value="">-- Select Grievance Category --</option>
                  <option value="Seed Quality / Germination Failure">Seed Quality / Germination Failure</option>
                  <option value="Spurious / Counterfeit Seed Reporting">Spurious / Counterfeit Seed Reporting</option>
                  <option value="Breeder / Foundation Seed Availability">Breeder / Foundation Seed Availability</option>
                  <option value="Overcharging Above MRP / Black Marketing">Overcharging Above MRP / Black Marketing</option>
                  <option value="KVK Demonstration & Technical Guidance">KVK Demonstration &amp; Technical Guidance</option>
                  <option value="General Query / Other">General Query / Other</option>
                </select>
                <div id="err-grv-category" class="field-error-msg" aria-live="polite"></div>
              </div>
            </div>

            <!-- Row 3: Subject -->
            <div class="form-group">
              <label for="grv-subject" class="form-label">
                Subject / Seed Lot Reference (विषय एवं लॉट विवरण) <span class="required-indicator" aria-hidden="true">*</span>
              </label>
              <input type="text" name="subject" id="grv-subject" class="form-control" placeholder="e.g. Low germination observed in certified hybrid maize lot PB-26-441" required>
              <div id="err-grv-subject" class="field-error-msg" aria-live="polite"></div>
            </div>

            <!-- Row 4: Detailed Description -->
            <div class="form-group">
              <label for="grv-description" class="form-label">
                Detailed Description &amp; Dealer Details (विस्तृत विवरण) <span class="required-indicator" aria-hidden="true">*</span>
              </label>
              <textarea name="detailed_description" id="grv-description" rows="5" class="form-control" placeholder="Provide complete facts including date of purchase, dealer name, bag tag number, variety, and nature of grievance..." required></textarea>
              <div id="err-grv-description" class="field-error-msg" aria-live="polite"></div>
            </div>

            <!-- Row 5: Math Anti-Spam Security Challenge -->
            <div class="form-group">
              <label for="grv-captcha" class="form-label">
                <span id="captcha-question">Security Math Challenge: What is 7 + 5?</span> <span class="required-indicator" aria-hidden="true">*</span>
              </label>
              <input type="number" id="grv-captcha" class="form-control" style="max-width: 200px;" placeholder="Answer in digits" required>
              <small class="text-muted">Accessible mathematical challenge to prevent automated spam.</small>
              <div id="err-grv-captcha" class="field-error-msg" aria-live="polite"></div>
            </div>

            <!-- Row 6: Consent -->
            <div class="form-group">
              <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
                <input type="checkbox" id="grv-privacy-consent" required style="margin-top: 4px;">
                <span style="font-size: 0.85rem;">
                  I hereby declare that the information provided is true to the best of my knowledge. I agree to the <a href="policies.php#privacy" target="_blank">Privacy Policy</a> and authorize ICAR grievance officers to contact me regarding this submission.
                </span>
              </label>
              <div id="err-grv-privacy-consent" class="field-error-msg" aria-live="polite"></div>
            </div>

            <!-- Submit Button -->
            <div style="margin-top: 24px;">
              <button type="submit" id="btn-submit-grievance" class="btn btn-primary" style="padding: 12px 28px; font-size: 1rem;">
                Submit Official Grievance (शिकायत दर्ज करें)
              </button>
            </div>
          </form>
        </div>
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
