@extends('layouts.app')

@section('title', 'ICAR – National Mission on High Yielding Seeds | Government of India')
@section('description', 'Official portal of the ICAR National Mission on High Yielding Seeds under Ministry of Agriculture and Farmers Welfare, Government of India.')

@section('content')
  <!-- LATEST UPDATES TICKER -->
  <div class="notice-ticker-bar" role="region" aria-label="Latest Mission Announcements Ticker">
    <div class="ticker-container">
      <span class="ticker-label" data-i18n="updatesTitle">Latest Updates</span>
      <div id="notice-ticker-content" class="ticker-content" aria-live="off">
        @if ($announcements->isNotEmpty())
          @foreach ($announcements as $notice)
            <span class="ticker-item" style="margin-right: 30px;">
              <strong>[{{ $notice->category }}]</strong> {{ $notice->text_en }}
            </span>
          @endforeach
        @else
          <span>Loading latest official circulars and notifications...</span>
        @endif
      </div>
      <button id="btn-ticker-pause" class="btn-ticker-pause" aria-label="Pause or play moving notices ticker" aria-pressed="false">
        <span aria-hidden="true">⏸</span> Pause
      </button>
    </div>
  </div>

  <!-- MAIN CONTENT AREA -->
  <main id="main-content" class="main-wrapper" role="main">

    <!-- HERO SECTION -->
    <section class="hero-section" aria-labelledby="hero-heading">
      <div class="hero-bg-slider" aria-hidden="true">
        <img src="{{ asset('assets/images/hero-slide-1.jpg') }}" alt="" class="hero-bg-slide is-active">
        <img src="{{ asset('assets/images/hero-slide-2.jpg') }}" alt="" class="hero-bg-slide">
        <img src="{{ asset('assets/images/hero-slide-3.jpg') }}" alt="" class="hero-bg-slide">
        <img src="{{ asset('assets/images/hero-slide-4.jpg') }}" alt="" class="hero-bg-slide">
        <div class="hero-bg-scrim"></div>
      </div>
      <div class="content-container hero-grid">
        <div class="hero-content">
          <h2 id="hero-heading" class="hero-title" data-i18n="portalTitle">National Mission on High Yielding Seeds</h2>
          <p class="hero-subtitle" data-i18n="portalSubtitle">
            Accelerating India's agricultural productivity and climate resilience through the development, production, and pan-India distribution of scientifically certified high-yielding, pest-resistant, and biofortified crop varieties.
          </p>
          <div class="hero-actions">
            <a href="{{ route('about') }}" class="btn btn-primary">Mission Overview</a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Mission Statistics</a>
            <a href="{{ route('varieties.index') }}" class="btn btn-secondary">Search Seed Registry</a>
          </div>
        </div>
      </div>
      <button type="button" class="hero-slide-arrow hero-slide-arrow--prev" aria-label="Previous slide">&#10094;</button>
      <button type="button" class="hero-slide-arrow hero-slide-arrow--next" aria-label="Next slide">&#10095;</button>
      <div class="hero-slide-dots" role="tablist" aria-label="Hero background slides">
        <button type="button" class="hero-slide-dot is-active" data-slide="0" aria-label="Slide 1"></button>
        <button type="button" class="hero-slide-dot" data-slide="1" aria-label="Slide 2"></button>
        <button type="button" class="hero-slide-dot" data-slide="2" aria-label="Slide 3"></button>
        <button type="button" class="hero-slide-dot" data-slide="3" aria-label="Slide 4"></button>
      </div>
    </section>

    <nav class="home-shortcuts content-container" aria-label="Popular portal sections">
      <a class="home-shortcut" href="{{ route('research') }}"><span aria-hidden="true">🔬</span><strong>Research &amp; Innovation</strong><small>Discover new developments</small></a>
      <a class="home-shortcut" href="{{ route('about') }}"><span aria-hidden="true">🌾</span><strong>Farmer Resources</strong><small>Guidance and advisories</small></a>
      <a class="home-shortcut" href="{{ route('varieties.index') }}"><span aria-hidden="true">🌱</span><strong>Variety Registry</strong><small>Explore notified varieties</small></a>
      <a class="home-shortcut" href="{{ route('grievance.index') }}"><span aria-hidden="true">🤝</span><strong>Citizen Grievance</strong><small>Get help and follow up</small></a>
      <a class="home-shortcut" href="{{ route('documents.index') }}"><span aria-hidden="true">📄</span><strong>Documents</strong><small>Orders and circulars</small></a>
      <a class="home-shortcut" href="{{ route('dashboard') }}"><span aria-hidden="true">📊</span><strong>Mission Dashboard</strong><small>View national indicators</small></a>
    </nav>

    <section class="home-news content-container" aria-label="Mission message and latest announcements">
      <div class="home-message">
        <span class="home-eyebrow">Our mission</span>
        <blockquote>Better seeds, stronger harvests, and a resilient future for Indian agriculture.</blockquote>
        <p>Connecting agricultural research, quality seed systems, and practical knowledge for farmers.</p>
        <a href="{{ route('about') }}" class="home-text-link">Explore the mission <span aria-hidden="true">→</span></a>
      </div>
      <div class="home-latest">
        <div class="home-section-heading">
          <div><span class="home-eyebrow">From the mission</span><h2>News &amp; Highlights</h2></div>
          <a href="{{ route('documents.index') }}">All updates <span aria-hidden="true">→</span></a>
        </div>
        @forelse ($announcements->take(3) as $notice)
          <article class="home-news-item">
            <span class="home-news-date">{{ optional($notice->created_date)->format('d M') ?? 'Update' }}</span>
            <div><span class="home-news-category">{{ $notice->category }}</span><p>{{ $notice->text_en }}</p></div>
          </article>
        @empty
          <p class="home-empty-news">New mission announcements will appear here.</p>
        @endforelse
      </div>
    </section>

    <!-- KEY MISSION STATISTICS STRIP -->
    <section class="stats-strip" aria-labelledby="stats-heading">
      <div class="content-container">
        <div class="section-header">
          <span class="home-section-pill">National Impact</span>
          <h2 id="stats-heading" class="section-title" data-i18n="statsHeading">Mission Milestones at a Glance</h2>
          <p class="section-subtitle">Real-time indicators across crop development, seed multiplication, and farmer adoption.</p>
        </div>

        <div class="stats-grid">
          <div class="stat-box">
            <div id="stat-num-varieties" class="stat-number">{{ number_format($totalVarieties) }}</div>
            <div class="stat-label" data-i18n="statVarieties">Notified Varieties</div>
          </div>
          <div class="stat-box">
            <div id="stat-num-crops" class="stat-number">{{ $totalCategories }}</div>
            <div class="stat-label" data-i18n="statCrops">Maize Types Covered</div>
          </div>
          <div class="stat-box">
            <div id="stat-num-institutes" class="stat-number">34</div>
            <div class="stat-label" data-i18n="statInstitutes">ICAR Institutes &amp; SAUs</div>
          </div>
          <div class="stat-box">
            <div id="stat-num-kvk" class="stat-number">731</div>
            <div class="stat-label" data-i18n="statKvk">KVKs for Extension</div>
          </div>
          <div class="stat-box">
            <div id="stat-num-production" class="stat-number">24.8 Lakh</div>
            <div class="stat-label" data-i18n="statSeedTarget">Lakh Quintals Target</div>
          </div>
          <div class="stat-box">
            <div id="stat-num-states" class="stat-number">26</div>
            <div class="stat-label" data-i18n="statStates">States &amp; UTs Covered</div>
          </div>
        </div>
        <p class="stats-disclaimer">
          <span class="badge badge-info">Source: ICAR National Seed Registry (Laravel Eloquent DB)</span>
          <span data-i18n="statsDisclaimer">Connected to ICAR-IIMR National Maize Registry</span>
        </p>
      </div>
    </section>

    <!-- FEATURED VARIETIES PREVIEW SECTION -->
    @if ($featuredVarieties->isNotEmpty())
    <div class="home-section-divider" aria-hidden="true">
      <span class="home-section-divider-badge">🌾 Certified Maize Germplasm</span>
    </div>
    <section class="content-section featured-cultivars-section" aria-labelledby="featured-heading">
      <div class="content-container">
        <div class="section-header">
          <span class="home-section-pill home-section-pill--gold">Certified Cultivars</span>
          <h2 id="featured-heading" class="section-title">Featured High-Yielding &amp; Biofortified Maize Cultivars</h2>
          <p class="section-subtitle">Scientifically validated cultivars released through Central Sub-Committee on Crop Standards.</p>
        </div>

        <div class="pillars-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
          @foreach ($featuredVarieties as $var)
            <div class="pillar-card" style="border-left-color: {{ $var->is_biofortified ? 'var(--agri-green)' : 'var(--gov-navy)' }};">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                <span class="badge {{ $var->is_biofortified ? 'badge-biofortified' : 'badge-primary' }}">
                  {{ $var->code }}
                </span>
                <span class="badge badge-info">{{ $var->growing_season }}</span>
              </div>
              <h3 style="margin-top: 6px; font-size: 1.15rem; color: var(--gov-navy);">{{ $var->variety_name }}</h3>
              <p style="font-size: 0.875rem; color: #475569; margin: 8px 0; line-height: 1.5;">
                {{ $var->special_traits }}
              </p>
              <div style="background: #f1f5f9; padding: 8px 12px; border-radius: 4px; font-size: 0.8125rem; margin-top: 10px;">
                <strong>Yield Potential:</strong> {{ $var->yield_potential }} | <strong>Maturity:</strong> {{ $var->maturity_days }} days
              </div>
              <div style="margin-top: 12px;">
                <a href="{{ route('varieties.show', $var->id) }}" class="btn btn-sm btn-secondary" style="width: 100%; text-align: center;">View Cultivar Details &rarr;</a>
              </div>
            </div>
          @endforeach
        </div>

        <div style="text-align: center; margin-top: 24px;">
          <a href="{{ route('varieties.index') }}" class="btn btn-primary">Browse Complete Variety Database &rarr;</a>
        </div>
      </div>
    </section>
    @endif

    <!-- COLLABORATING ICAR CENTRES & SAUs (INTERACTIVE GIS MAP) -->
    <section class="icar-centres-section" aria-labelledby="icar-centres-heading">
      <div class="content-container">
        
        <div class="section-header text-center" style="margin-bottom: 24px;">
          <h2 id="icar-centres-heading" class="section-title">🏛️ Collaborating ICAR Centres &amp; SAUs</h2>
          <p class="section-subtitle">
            Pan-India Network of National Agricultural Research System (NARS) Institutions, Lead PIs &amp; Crop Breeding Facilities.
          </p>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="map-filter-bar">
          <div class="map-filter-pills" role="toolbar" aria-label="Filter centres by crop component">
            <button class="map-pill active" data-filter="all" onclick="filterMapComponent('all', this)">🌟 All Components</button>
            <button class="map-pill" data-filter="maize" onclick="filterMapComponent('maize', this)">🌽 Maize &amp; DH Facilities</button>
            <button class="map-pill" data-filter="pulses" onclick="filterMapComponent('pulses', this)">🫘 Pulses (Chickpea, Lentil...)</button>
            <button class="map-pill" data-filter="oilseeds" onclick="filterMapComponent('oilseeds', this)">🌻 Oilseeds (Mustard, Soybean...)</button>
            <button class="map-pill" data-filter="horticulture" onclick="filterMapComponent('horticulture', this)">🥦 Vegetables &amp; Fruits</button>
            <button class="map-pill" data-filter="lead" onclick="filterMapComponent('lead', this)">★ Lead PIs Only</button>
          </div>
          <div class="map-search-wrap">
            <label for="map-state-select" class="visually-hidden">Filter by State</label>
            <select id="map-state-select" class="map-state-select" aria-label="Select State to highlight on map">
              <option value="">-- Jump to State / UT --</option>
            </select>
          </div>
        </div>

        <!-- Map & Info Panel Grid -->
        <div class="icar-map-grid">
          <div class="mapwrap" id="wrap">
            <!-- Floating Zoom & Canvas Controls -->
            <div class="map-controls-floating" id="map-zoom-controls" role="toolbar" aria-label="Map Navigation Controls">
              <button type="button" class="map-ctrl-btn" id="btn-zoom-in" title="Zoom In" aria-label="Zoom in on map">+</button>
              <button type="button" class="map-ctrl-btn" id="btn-zoom-out" title="Zoom Out" aria-label="Zoom out of map">−</button>
              <button type="button" class="map-ctrl-btn" id="btn-zoom-reset" title="Reset View" aria-label="Reset map zoom">⟲</button>
              <button type="button" class="map-ctrl-btn" id="btn-fullscreen" title="Fullscreen" aria-label="Toggle map fullscreen">⛶</button>
            </div>

            <svg id="map" role="group" aria-label="Interactive Map of India showing collaborating ICAR centres"></svg>
            <div class="tip" id="tip"></div>
            <div class="card" id="card" role="dialog" aria-label="Centre details"></div>

            <!-- Cartographic Watermark & Compass -->
            <div class="map-watermark" aria-hidden="true">
              <span>🧭 N ↑</span> &nbsp;|&nbsp; <span>India NARS Network</span> &nbsp;|&nbsp; <span>ICAR-IIMR</span>
            </div>

            <!-- Agricultural Infographic Explanatory Banner (Identical to Major Crops Poster) -->
            <div class="agro-info-banner" role="note" aria-label="Agriculture in India Explanatory Note">
              <div class="agro-info-header">
                <span>🌾</span> <strong>भारत में कृषि | Agriculture in India — Major Crop Zones</strong>
              </div>
              <p class="agro-info-text">
                <strong>Meaning:</strong> भारत की अलग-अलग जलवायु और उपजाऊ मिट्टी के कारण विभिन्न क्षेत्रों में अलग-अलग फसलें उगाई जाती हैं।
              </p>
              <p class="agro-info-text" style="color: #64748b; font-size: 0.775rem;">
                <strong>Example:</strong> Punjab और Haryana को भारत का "Wheat Bowl" कहा जाता है &bull; Uttar Pradesh को "Sugarcane Belt" कहा जाता है।
              </p>
            </div>
          </div>
          
          <div class="map-info-panel">
            <!-- Synchronized Searchable Centres Directory -->
            <div class="directory-box" role="region" aria-label="Collaborating Research Centres Directory">
              <div class="directory-header">
                <h3>🗂️ Research Centres Directory</h3>
                <span id="dir-count-badge" class="badge badge-primary" style="font-size: 0.75rem;">34 Centres</span>
              </div>
              <div class="directory-search">
                <label for="dir-search" class="visually-hidden">Search research centres, states, or crops</label>
                <input type="search" class="directory-search-input" id="dir-search" placeholder="Search centre, state, or crop..." aria-label="Search research centres directory">
              </div>
              <div class="directory-list" id="dir-list" role="list" aria-label="List of ICAR research centres"></div>
            </div>
            
            <div class="icar-stats-grid">
              <div class="icar-stat-card">
                <b id="nS">0</b>
                <span>States &amp; UTs</span>
              </div>
              <div class="icar-stat-card">
                <b id="nC">0</b>
                <span>ICAR Centres</span>
              </div>
              <div class="icar-stat-card">
                <b id="nK">0</b>
                <span>Components</span>
              </div>
            </div>

            <div class="map-legend-box">
              <strong style="color: var(--gov-blue-dark); font-size: 0.9rem;">🌾 Major Crops of India | भारत की प्रमुख फसलें</strong>
              
              <div class="crop-legend-grid">
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#e5a93c;"></span> <span><strong>गेहूं (Wheat):</strong> PB, HR</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#eab308;"></span> <span><strong>सरसों (Mustard):</strong> RJ</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#388e3c;"></span> <span><strong>गन्ना (Sugarcane):</strong> UP</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#7cb342;"></span> <span><strong>मक्का (Maize):</strong> BR, JH</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#1b5e20;"></span> <span><strong>चाय (Tea):</strong> AS &amp; NE</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#43a047;"></span> <span><strong>चावल (Rice):</strong> WB, OD, CG</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#c67d38;"></span> <span><strong>कपास (Cotton):</strong> GJ, MH</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#66bb6a;"></span> <span><strong>सोयाबीन (Soybean):</strong> MP</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#557a39;"></span> <span><strong>कॉफ़ी (Coffee):</strong> KA</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#1b5e20;"></span> <span><strong>मसाले/नारियल:</strong> KL, TN</span></div>
                <div class="legend-crop-item"><span class="legend-crop-color" style="background:#457b54;"></span> <span><strong>सेब (Apple):</strong> JK, HP, UK</span></div>
              </div>

              <div style="border-top: 1px dashed #cbd5e1; margin-top: 6px; padding-top: 8px;">
                <strong style="color: var(--gov-blue-dark); font-size: 0.825rem;">ICAR Network Pins:</strong>
                <div style="display:flex; flex-wrap:wrap; gap:14px; margin-top:4px;">
                  <div class="legend-item">
                    <span class="legend-badge" style="background: #d97706; border: 2px solid #fff;"></span>
                    <span style="font-size:0.8rem;"><strong>★ Gold:</strong> Nodal Lead Institution</span>
                  </div>
                  <div class="legend-item">
                    <span class="legend-badge" style="background: #ea580c; border: 2px solid #fff;"></span>
                    <span style="font-size:0.8rem;"><strong>📍 Orange:</strong> Collaborating Centre</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- CORE MISSION PILLARS -->
    <section class="content-section" style="background-color: #f8fafc;" aria-labelledby="pillars-heading">
      <div class="content-container">
        <div class="section-header">
          <h2 id="pillars-heading" class="section-title" data-i18n="sectionHighlights">Mission Pillars &amp; Core Strategic Priorities</h2>
          <p class="section-subtitle" data-i18n="sectionHighlightsSub">
            End-to-end framework from genomic laboratory innovation to certified seed distribution in farmers' fields.
          </p>
        </div>

        <div class="pillars-grid">
          <div class="pillar-card">
            <div class="pillar-icon" aria-hidden="true">🌱</div>
            <h3 data-i18n="pillar1Title">High-Yielding Varieties</h3>
            <p data-i18n="pillar1Desc">Targeted breeding for yield acceleration, pest immunity, and quality traits across agro-climatic zones.</p>
          </div>
          <div class="pillar-card">
            <div class="pillar-icon" aria-hidden="true">📜</div>
            <h3 data-i18n="pillar2Title">Breeder to Certified Chain</h3>
            <p data-i18n="pillar2Desc">100% digital tracking of breeder seed indenting, foundation multiplication, and certified bag tagging.</p>
          </div>
          <div class="pillar-card">
            <div class="pillar-icon" aria-hidden="true">🌾</div>
            <h3 data-i18n="pillar3Title">Climate-Resilient Breeding</h3>
            <p data-i18n="pillar3Desc">Developing varieties resistant to terminal heat, drought, waterlogging, and soil salinity.</p>
          </div>
          <div class="pillar-card">
            <div class="pillar-icon" aria-hidden="true">🔬</div>
            <h3 data-i18n="pillar4Title">National Biofortification</h3>
            <p data-i18n="pillar4Desc">Infusing essential micronutrients (Iron, Zinc, Protein, Provitamin-A) into staple food crops to counter hidden hunger.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- FARMER ADVISORY & GENUINE SEED VERIFICATION -->
    <section class="content-section" aria-labelledby="farmer-heading">
      <div class="content-container">
        <div class="section-header">
          <h2 id="farmer-heading" class="section-title" data-i18n="farmerTitle">Farmer Advisory &amp; Quality Assurance</h2>
          <p class="section-subtitle" data-i18n="farmerSub">
            Essential guidelines for authentic seed verification, certification tags, and grievance redressal.
          </p>
        </div>

        <div class="pillars-grid">
          <div class="pillar-card" style="border-left-color: #0284c7;">
            <div class="pillar-icon">🏷️</div>
            <h3>Verify Seed Certification Tag</h3>
            <p><strong>Blue Tag:</strong> Certified Seed (प्रमाणित बीज)<br>
               <strong>White Tag:</strong> Foundation Seed (आधारिय बीज)<br>
               Always check for the official Government Lot Number and date of validity before purchase.</p>
          </div>
          <div class="pillar-card" style="border-left-color: var(--agri-green);">
            <div class="pillar-icon">📱</div>
            <h3>SATHI Portal QR Verification</h3>
            <p>Scan the digital QR code on certified seed packages to verify authenticity directly from the national seed traceability database.</p>
          </div>
          <div class="pillar-card" style="border-left-color: var(--saffron);">
            <div class="pillar-icon">📢</div>
            <h3>Report Spurious / Substandard Seeds</h3>
            <p>Encountered poor germination or uncertified seed sellers? File a direct complaint with the District Agriculture Officer or via our online grievance cell.</p>
            <a href="{{ route('grievance.index') }}" class="btn btn-sm btn-primary" style="margin-top: 10px;">Lodge Grievance &rarr;</a>
          </div>
        </div>
      </div>
    </section>

  </main>
@endsection

@push('scripts')
  <script>
    // Inject database-driven sites from Laravel into GIS Map
    window.ICAR_SITES = {!! json_encode($sitesData) !!};

    // Hero background image slider
    (function () {
      const slides = document.querySelectorAll('.hero-bg-slide');
      const dots = document.querySelectorAll('.hero-slide-dot');
      const prevBtn = document.querySelector('.hero-slide-arrow--prev');
      const nextBtn = document.querySelector('.hero-slide-arrow--next');
      if (!slides.length) return;
      let idx = 0;
      const show = (next) => {
        slides[idx].classList.remove('is-active');
        if (dots[idx]) dots[idx].classList.remove('is-active');
        idx = (next + slides.length) % slides.length;
        slides[idx].classList.add('is-active');
        if (dots[idx]) dots[idx].classList.add('is-active');
      };
      let timer = setInterval(() => show(idx + 1), 5000);
      const resetTimer = () => {
        clearInterval(timer);
        timer = setInterval(() => show(idx + 1), 5000);
      };
      if (prevBtn) {
        prevBtn.addEventListener('click', () => {
          show(idx - 1);
          resetTimer();
        });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', () => {
          show(idx + 1);
          resetTimer();
        });
      }
      dots.forEach((btn, i) => {
        btn.addEventListener('click', () => {
          show(i);
          resetTimer();
        });
      });
    })();
  </script>
  <script src="{{ asset('assets/js/icar-gis-map.js') }}"></script>
@endpush

