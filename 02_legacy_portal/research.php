<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * Cutting-Edge Seed Research & Innovation (PHP)
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Seed Research & Technological Innovation | ICAR – High Yielding Seeds';
$pageDescription = 'Pioneering molecular genomics, speed breeding, biofortification, and multi-location AICRP trial frameworks.';
$activeNav = 'research';
$breadcrumbs = [
    'Research & Innovation' => null
];

include __DIR__ . '/includes/header.php';
?>

  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">Cutting-Edge Seed Research &amp; Technological Innovation</h1>
        <p class="section-subtitle">Pioneering molecular genomics, speed breeding, and biofortification to future-proof Indian agriculture against emerging climate adversities.</p>
      </div>

      <!-- Core Research Programs -->
      <div class="pillars-grid mb-4">
        <div class="pillar-card" style="border-left-color: #0b3b60;">
          <div class="pillar-icon">🧬</div>
          <h3>Genomic-Assisted Heat &amp; Drought Breeding</h3>
          <p>Utilizing high-density SNP arrays and marker-assisted recurrent selection (MARS) to breed maize, wheat, and pulses resilient to +3°C terminal heat shock during critical flowering and grain filling stages.</p>
          <small class="text-muted mt-2">Lead: ICAR-IARI New Delhi &amp; ICAR-IIMR Ludhiana</small>
        </div>

        <div class="pillar-card" style="border-left-color: var(--agri-green);">
          <div class="pillar-icon">⚡</div>
          <h3>Speed Breeding &amp; Rapid Generation Advancement</h3>
          <p>Deploying specialized climate-controlled LED photoperiod facilities to accelerate plant life cycles from 1-2 generations per year to 4-6 generations per year, cutting cultivar release timelines by 60%.</p>
          <small class="text-muted mt-2">Lead: ICAR-IIMR Ludhiana &amp; ICAR-IARI</small>
        </div>

        <div class="pillar-card" style="border-left-color: var(--saffron);">
          <div class="pillar-icon">🥗</div>
          <h3>National Biofortification Mission</h3>
          <p>Institutionalizing minimum nutrient thresholds (Provitamin-A &ge; 6.0 ppm, Lysine &ge; 0.35%, Tryptophan &ge; 0.80% in maize cultivars) across all central varietal release panels.</p>
          <small class="text-muted mt-2">Lead: ICAR-IIMR Ludhiana &amp; Consortium of 14 Institutes</small>
        </div>

        <div class="pillar-card" style="border-left-color: #7c3aed;">
          <div class="pillar-icon">🔒</div>
          <h3>Digital Traceability &amp; SATHI Integration</h3>
          <p>End-to-end QR code tagging of certified seed bags linked with real-time lot germination certification, combating counterfeiting and spurious seed distribution.</p>
          <small class="text-muted mt-2">Lead: DARE &amp; National Informatics Centre (NIC)</small>
        </div>
      </div>

      <!-- Multi-Location Trial Framework -->
      <div class="form-card mb-4" style="max-width: 100%;">
        <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 12px;">All India Coordinated Research Projects (AICRP) Evaluation Matrix</h2>
        <p class="mb-3">Every candidate variety undergoes rigorous 3-year multi-location trials across distinct agro-ecological zones before official Gazette notification:</p>

        <div class="table-responsive">
          <table class="table table-bordered table-striped" aria-label="AICRP Evaluation Steps">
            <thead>
              <tr>
                <th scope="col">Trial Phase</th>
                <th scope="col">Evaluation Parameters</th>
                <th scope="col">Testing Locations</th>
                <th scope="col">Verification Authority</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th scope="row">Initial Varietal Trial (IVT)</th>
                <td>Yield, cob quality, initial disease &amp; borer reactions</td>
                <td>25-30 Coordinated Centers across India</td>
                <td>AICRP Project Coordinator (Maize)</td>
              </tr>
              <tr>
                <th scope="row">Advanced Varietal Trial - I (AVT-I)</th>
                <td>Agronomic response to variable nitrogen, water stress, Maydis blight artificial epiphytotics</td>
                <td>35-40 Testing Stations</td>
                <td>Multi-disciplinary Zonal Monitoring Team</td>
              </tr>
              <tr>
                <th scope="row">Advanced Varietal Trial - II (AVT-II)</th>
                <td>Multi-locational yield verification, amino acid profiling, DNA fingerprinting</td>
                <td>Over 50 Research Stations &amp; KVKs</td>
                <td>Central Sub-Committee on Crop Standards</td>
              </tr>
            </tbody>
          </table>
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
