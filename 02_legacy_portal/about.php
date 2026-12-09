<?php
/**
 * ICAR - National Mission on High Yielding Seeds
 * About Mission & Governance Framework (PHP)
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'About the National Mission on High Yielding Seeds | ICAR';
$pageDescription = 'Vision, strategic objectives, seed multiplication chain, and participating apex ICAR research institutes.';
$activeNav = 'about';
$breadcrumbs = [
    'About Mission' => null
];

include __DIR__ . '/includes/header.php';
?>

  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">About the National Mission on High Yielding Seeds</h1>
        <p class="section-subtitle">A strategic national flagship initiative under ICAR and DARE to secure self-reliance, yield maximization, and climate resilience in Indian agriculture.</p>
      </div>

      <!-- Vision & Mission Overview Grid -->
      <div class="pillars-grid mb-4">
        <div class="pillar-card" style="border-left-color: var(--gov-blue);">
          <div class="pillar-icon">🎯</div>
          <h3>Mission Vision</h3>
          <p>To establish India as a global leader in climate-resilient, nutritionally enriched, and highly productive seed systems, ensuring every farmer has access to scientifically certified seeds tailored to their local agro-climatic ecosystem.</p>
        </div>
        <div class="pillar-card" style="border-left-color: var(--agri-green);">
          <div class="pillar-icon">🌱</div>
          <h3>Strategic Objectives</h3>
          <p>1. Accelerate varietal replacement rate (VRR) to exceed 40% across major crop belts.<br>
             2. Develop heat, moisture, and salinity tolerant cultivars.<br>
             3. Biofortify staple foodgrains to eradicate hidden micronutrient malnutrition.</p>
        </div>
        <div class="pillar-card" style="border-left-color: var(--saffron);">
          <div class="pillar-icon">🏛️</div>
          <h3>Apex Governance</h3>
          <p>The mission operates under the policy guidance of the Governing Body of ICAR, chaired by the Hon'ble Union Minister of Agriculture, with execution led by the Director General, ICAR and Secretary, DARE.</p>
        </div>
      </div>

      <!-- Governance Structure & Implementation Framework -->
      <div class="form-card mb-4" style="max-width: 100%;">
        <h2 style="color: var(--gov-blue-dark); font-size: 1.4rem; margin-bottom: 16px;">Implementation Framework &amp; Seed Multiplication Chain</h2>
        <p class="mb-3">The mission establishes a fail-safe digital pipeline ensuring strict genetic purity from breeder seed production to certified seed distribution:</p>
        
        <div class="table-responsive">
          <table class="table table-bordered table-striped" aria-label="Seed Multiplication Framework">
            <thead>
              <tr>
                <th scope="col">Stage of Multiplication</th>
                <th scope="col">Responsible Agency</th>
                <th scope="col">Genetic Purity Standard</th>
                <th scope="col">Certification Tag Color</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th scope="row">1. Breeder Seed (प्रजनक बीज)</th>
                <td>Originating ICAR Institute / SAU Plant Breeder</td>
                <td>100% Genetic Purity (Mandatory grow-out test)</td>
                <td>Golden Yellow Tag</td>
              </tr>
              <tr>
                <th scope="row">2. Foundation Seed (आधार बीज)</th>
                <td>National Seeds Corporation (NSC) &amp; State Seed Corporations</td>
                <td>99.5% Minimum Genetic Purity</td>
                <td>White Tag</td>
              </tr>
              <tr>
                <th scope="row">3. Certified Seed (प्रमाणित बीज)</th>
                <td>Recognized Seed Agencies &amp; Registered Farmer Hubs</td>
                <td>99.0% Genetic Purity &amp; Prescribed Germination Standard</td>
                <td>Azur Blue Tag (नीला टैग)</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Participating Apex Institutions -->
      <h2 style="color: var(--gov-blue-dark); font-size: 1.4rem; margin-bottom: 18px;">Participating Apex ICAR Research Institutes</h2>
      <div class="variety-cards-grid mb-4">
        <!-- Inst 1 -->
        <article class="variety-card">
          <span class="badge badge-primary mb-2">Maize Nodal Institute</span>
          <h3 class="variety-title">ICAR-IIMR, Ludhiana</h3>
          <p class="variety-institute">Indian Institute of Maize Research, Punjab</p>
          <p class="variety-traits">Apex national institute for maize genetic enhancement. Developed benchmark biofortified provitamin-A cultivars, HQPM hybrids, and specialty sweet/baby corn lines.</p>
        </article>

        <!-- Inst 2 -->
        <article class="variety-card">
          <span class="badge badge-primary mb-2">Genomics &amp; Food Crops</span>
          <h3 class="variety-title">ICAR-IARI, New Delhi</h3>
          <p class="variety-institute">Indian Agricultural Research Institute (Pusa)</p>
          <p class="variety-traits">Pioneered landmark biofortified hybrids like Pusa Vivek QPM 9, provitamin-A enriched sweet corns, and climate-resilient field crops.</p>
        </article>

        <!-- Inst 3 -->
        <article class="variety-card">
          <span class="badge badge-primary mb-2">Hill Agricultural Ecosystems</span>
          <h3 class="variety-title">ICAR-VPKAS, Almora</h3>
          <p class="variety-institute">Vivekananda Parvatiya Krishi Anusandhan Sansthan, Uttarakhand</p>
          <p class="variety-traits">Specializes in cold-tolerant, hill-adapted cultivars, prolific baby corns (VL Baby Corn 2), and early-duration hybrids for high altitudes.</p>
        </article>

        <!-- Inst 4 -->
        <article class="variety-card">
          <span class="badge badge-primary mb-2">Central &amp; Eastern Plains</span>
          <h3 class="variety-title">RPCAU, Pusa (Samastipur)</h3>
          <p class="variety-institute">Dr. Rajendra Prasad Central Agricultural University, Bihar</p>
          <p class="variety-traits">Collaborating center for Rabi maize expansion, winter hardiness, and provitamin-A dual-purpose maize breeding (Shaktiman series).</p>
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
