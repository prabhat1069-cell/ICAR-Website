<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'ICAR – National Mission on High Yielding Seeds | Government of India')</title>
  <meta name="description" content="@yield('description', 'Official portal of the ICAR National Mission on High Yielding Seeds under Ministry of Agriculture and Farmers Welfare, Government of India. Database of notified crop varieties, breeder seed allocation, and farmer advisory.')">
  <meta name="keywords" content="ICAR, National Mission on High Yielding Seeds, high yielding varieties, certified seeds, breeder seeds, DARE, agriculture India, climate resilient crops, biofortification">
  <meta name="author" content="Indian Council of Agricultural Research (ICAR), New Delhi">
  
  <!-- Open Graph Meta -->
  <meta property="og:title" content="@yield('title', 'ICAR – National Mission on High Yielding Seeds')">
  <meta property="og:description" content="@yield('description', 'Official portal of the ICAR National Mission on High Yielding Seeds')">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url()->current() }}">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/accessibility.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/print.css') }}" media="print">
  @stack('styles')
</head>
<body>

  <!-- Skip to Main Content Link (GIGW 3.0 Mandatory Requirement) -->
  <a href="#main-content" class="skip-link" data-i18n="skipToMain">Skip to Main Content (मुख्य विषयवस्तु पर जाएं)</a>

  <!-- HISTORIC ICAR CAMPUS WATERMARK BACKDROP WITH PARALLAX SCROLL -->
  <div class="icar-heritage-backdrop" aria-hidden="true">
    <div class="icar-heritage-sketch icar-heritage-sketch-right" id="heritageParallaxRight"></div>
    <div class="icar-heritage-sketch icar-heritage-sketch-left" id="heritageParallaxLeft"></div>
    <div class="icar-heritage-tint-overlay"></div>
  </div>

  <!-- TOP GOVERNMENT IDENTITY & ACCESSIBILITY TOOLBAR -->
  <header class="gov-identity-bar" role="region" aria-label="Government of India Identity and Accessibility Controls">
    <div class="gov-bar-container">
      <div class="gov-identity-left">
        <div class="national-flag-icon" aria-hidden="true"></div>
        <span class="gov-india-title" data-i18n="govIndia">GOVERNMENT OF INDIA</span>
        <span aria-hidden="true" style="color: #64748b;">|</span>
        <span class="gov-dept-name" data-i18n="ministryTitle">MINISTRY OF AGRICULTURE &amp; FARMERS WELFARE</span>
      </div>
      <div class="gov-accessibility-tools">
        <!-- Text Size Controls -->
        <div class="tool-group" role="group" aria-label="Text Size Adjustment">
          <button id="btn-font-decrease" class="tool-btn" aria-label="Decrease text font size">A-</button>
          <button id="btn-font-reset" class="tool-btn" aria-label="Reset text font size to normal">A</button>
          <button id="btn-font-increase" class="tool-btn" aria-label="Increase text font size">A+</button>
        </div>

        <!-- Color Contrast Theme Switchers -->
        <div class="tool-group" role="group" aria-label="Color Contrast Modes">
          <button id="btn-theme-normal" class="tool-btn" aria-label="Standard visual theme" title="Standard Theme">Normal</button>
          <button id="btn-theme-high-contrast" class="tool-btn" aria-label="High contrast theme (Yellow on Black)" title="High Contrast">High Contrast</button>
          <button id="btn-theme-dark" class="tool-btn" aria-label="Dark mode theme" title="Dark Mode">Dark</button>
        </div>

        <!-- Dyslexia Font Toggle -->
        <button id="btn-dyslexic-toggle" class="tool-btn" aria-label="Toggle dyslexia-friendly typography" title="Dyslexia Font">Dyslexia Font</button>

        <!-- Screen Reader Speech Helper -->
        <button id="btn-speech-toggle" class="tool-btn" aria-label="Screen reader text-to-speech audio helper" aria-pressed="false" title="Audio Narrator">
          <span aria-hidden="true">🔊</span> Voice Helper
        </button>

        <!-- Language Switcher (English / हिन्दी) -->
        <button id="btn-language-toggle" class="tool-btn btn-lang" onclick="window.I18N && window.I18N.toggleLanguage ? window.I18N.toggleLanguage() : null" aria-label="Switch language between English and Hindi">
          हिन्दी
        </button>

        <!-- Portal Link -->
        <a href="{{ route('home') }}" class="tool-btn" style="background: #002244; color: #ffd700; border: 1px solid #ffd700; text-decoration: none; font-weight: bold;" title="National Seed Mission Portal">
          🌱 ICAR Portal
        </a>
      </div>
    </div>
  </header>

  <!-- MAIN INSTITUTIONAL HEADER -->
  <div class="main-header" role="banner">
    <div class="header-container">
      <a href="{{ route('home') }}" class="brand-wrapper" aria-label="ICAR National Mission on High Yielding Seeds - Home">
        <img src="{{ asset('assets/icons/emblem.svg') }}" alt="State Emblem of India" class="brand-emblem-svg" width="46" height="58">
        <img src="{{ asset('assets/icons/icar-logo.png') }}" alt="Indian Council of Agricultural Research (ICAR) Logo" class="brand-logo-img" width="46" height="58">
        <img src="{{ asset('assets/icons/iari-logo.png') }}" alt="ICAR - Indian Agricultural Research Institute (IARI) Logo" class="brand-logo-img" width="58" height="58">
        <div class="brand-titles">
          <span class="brand-apex" data-i18n="icarTitle">Indian Council of Agricultural Research (ICAR)</span>
          <h1 class="brand-portal-title" data-i18n="portalTitle">National Mission on High Yielding Seeds</h1>
          <span class="brand-tagline" data-i18n="portalSubtitle">Empowering Indian Agriculture through Certified High-Yielding, Climate-Resilient and Biofortified Crop Varieties</span>
        </div>
      </a>

      <div class="header-actions">
        <button id="btn-site-search-open" class="btn-header-search" aria-label="Open portal search dialog" onclick="window.location.href='{{ route('varieties.index') }}'">
          <span aria-hidden="true">🔍</span> Search Portal (खोजें)
        </button>
        <button id="btn-nav-toggle" class="btn-hamburger" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="main-nav-menu">
          ☰
        </button>
      </div>
    </div>
  </div>

  <!-- MAIN NAVIGATION BAR -->
  <nav class="main-navigation" role="navigation" aria-label="Primary Navigation">
    <div class="nav-container">
      <ul id="main-nav-menu" class="nav-menu" role="menubar">
        <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}" role="none">
          <a href="{{ route('home') }}" class="nav-link" role="menuitem" data-i18n="navHome">Home</a>
        </li>
        <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}" role="none">
          <a href="{{ route('about') }}" class="nav-link" role="menuitem" data-i18n="navAbout">About Mission</a>
        </li>
        <li class="nav-item {{ request()->routeIs('varieties.*') ? 'active' : '' }}" role="none">
          <a href="{{ route('varieties.index') }}" class="nav-link" role="menuitem" data-i18n="navVarieties">Variety Database</a>
        </li>
        <li class="nav-item {{ request()->routeIs('research') ? 'active' : '' }}" role="none">
          <a href="{{ route('research') }}" class="nav-link" role="menuitem" data-i18n="navResearch">Research &amp; Innovation</a>
        </li>
        <li class="nav-item {{ request()->routeIs('documents.*') ? 'active' : '' }}" role="none">
          <a href="{{ route('documents.index') }}" class="nav-link" role="menuitem" data-i18n="navDocuments">Documents &amp; Circulars</a>
        </li>
        <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" role="none">
          <a href="{{ route('dashboard') }}" class="nav-link" role="menuitem" data-i18n="navDashboard">Statistics Dashboard</a>
        </li>
        <li class="nav-item {{ request()->routeIs('grievance.*') ? 'active' : '' }}" role="none">
          <a href="{{ route('grievance.index') }}" class="nav-link" role="menuitem" data-i18n="navGrievance">Citizen Grievance</a>
        </li>
        <li class="nav-item {{ request()->routeIs('policies') ? 'active' : '' }}" role="none">
          <a href="{{ route('policies') }}" class="nav-link" role="menuitem" data-i18n="navPolicies">Policies</a>
        </li>
        <li class="nav-item {{ request()->routeIs('sitemap') ? 'active' : '' }}" role="none">
          <a href="{{ route('sitemap') }}" class="nav-link" role="menuitem" data-i18n="navSitemap">Sitemap</a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- BREADCRUMB (IF PRESENT) -->
  @hasSection('breadcrumbs')
    <div class="breadcrumb-bar" role="navigation" aria-label="Breadcrumb">
      <div class="breadcrumb-container">
        <ol class="breadcrumb-list">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          @yield('breadcrumbs')
        </ol>
      </div>
    </div>
  @endif

  <!-- FLASH MESSAGES -->
  @if (session('success'))
    <div style="background-color: #dcfce7; color: #166534; padding: 12px 24px; border-bottom: 2px solid #86efac; text-align: center; font-weight: 600;">
      ✓ {{ session('success') }}
    </div>
  @endif

  @if (session('error'))
    <div style="background-color: #fee2e2; color: #991b1b; padding: 12px 24px; border-bottom: 2px solid #fca5a5; text-align: center; font-weight: 600;">
      ⚠ {{ session('error') }}
    </div>
  @endif

  <!-- MAIN PAGE CONTENT -->
  @yield('content')

  <!-- INSTITUTIONAL FOOTER (GIGW 3.0 & CERT-In COMPLIANT) -->
  <footer class="portal-footer main-footer" role="contentinfo">
    <div class="footer-top">
      <div class="footer-grid footer-container">
        <!-- Col 1: Portal Mission -->
        <div class="footer-col footer-col-mission">
          <div class="footer-brand">
            <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
              <img src="{{ asset('assets/icons/emblem.svg') }}" alt="Emblem of India" width="36" height="44" style="filter: brightness(0) invert(1);">
              <img src="{{ asset('assets/icons/icar-logo.png') }}" alt="ICAR Logo" width="34" height="44" style="object-fit: contain;">
              <img src="{{ asset('assets/icons/iari-logo.png') }}" alt="ICAR-IARI Logo" width="42" height="44" style="object-fit: contain;">
            </div>
            <div style="margin-left: 6px;">
              <span class="footer-brand-title" data-i18n="portalTitle">National Mission on High Yielding Seeds</span>
              <span class="footer-brand-sub" data-i18n="icarTitle">Indian Council of Agricultural Research (ICAR)</span>
            </div>
          </div>
          <p class="footer-desc" data-i18n="footerMissionDesc">
            Apex portal for national release notifications, breeder seed allocation, climate-resilient cultivar database, and farmer advisory in compliance with GIGW 3.0 and CERT-In security standards.
          </p>
        </div>

        <!-- Col 2: Government Website Policies (GIGW 3.0 Mandatory) -->
        <div class="footer-col footer-col-policies">
          <h4 data-i18n="footerPolicies">Government Website Policies</h4>
          <ul class="footer-links">
            <li><a href="{{ route('policies') }}#accessibility">Accessibility Statement</a></li>
            <li><a href="{{ route('policies') }}#copyright">Copyright Policy</a></li>
            <li><a href="{{ route('policies') }}#privacy">Privacy Policy</a></li>
            <li><a href="{{ route('policies') }}#hyperlink">Hyperlinking Policy</a></li>
            <li><a href="{{ route('policies') }}#terms">Terms of Use</a></li>
            <li><a href="{{ route('policies') }}#archival">Content Archival Policy (CAP)</a></li>
            <li><a href="{{ route('policies') }}#review">Content Review Policy (CRP)</a></li>
            <li><a href="{{ route('policies') }}#security">Security Policy</a></li>
          </ul>
        </div>

        <!-- Col 3: Portals & Discoverability -->
        <div class="footer-col">
          <h4 data-i18n="footerQuickLinks">Important Links</h4>
          <ul class="footer-links">
            <li><a href="https://icar.org.in" target="_blank" rel="noopener noreferrer">ICAR Apex Portal</a></li>
            <li><a href="https://agricoop.nic.in" target="_blank" rel="noopener noreferrer">Ministry of Agriculture &amp; Farmers Welfare</a></li>
            <li><a href="https://seednet.gov.in" target="_blank" rel="noopener noreferrer">SeedNet India Portal</a></li>
            <li><a href="https://sathi.cagri.gov.in" target="_blank" rel="noopener noreferrer">SATHI Seed Traceability Portal</a></li>
            <li><a href="{{ route('sitemap') }}">Portal HTML Sitemap</a></li>
            <li><a href="{{ route('grievance.index') }}">Citizen Grievance Redressal</a></li>
            <li><a href="{{ route('varieties.index') }}">National Variety Database</a></li>
          </ul>
        </div>

        <!-- Col 4: Contact & Nodal -->
        <div class="footer-col">
          <h4 data-i18n="footerContact">Contact &amp; Nodal Information</h4>
          <p style="color: #cbd5e1; font-size: 0.85rem; line-height: 1.6;">
            <strong>Nodal Officer:</strong><br>
            <span class="dynamic-nodal-officer">Assistant Director General (Seeds)</span><br>
            Krishi Bhavan, Dr. Rajendra Prasad Road,<br>
            New Delhi - 110 001, India.<br><br>
            <strong>Helpline:</strong> <span class="dynamic-helpline">1800-180-1551 (Kisan Call Centre)</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Bottom Bar with Last Updated and Compliance -->
    <div class="footer-bottom">
      <div class="footer-bottom-container">
        <div class="footer-meta-text">
          <span data-i18n="copyrightNotice">Content on this website is published and managed by the Indian Council of Agricultural Research, Government of India.</span><br>
          <span data-i18n="lastUpdatedText">Page Last Updated:</span> <strong class="dynamic-last-updated">@yield('lastUpdated', '05 November 2026')</strong>
        </div>
        <div class="footer-compliance-tag" data-i18n="designedForGIGW">
          Designed strictly in compliance with GIGW 3.0 &amp; CERT-In Guidelines
        </div>
      </div>
    </div>
  </footer>

  <!-- Core JavaScript Bundles -->
  <script src="{{ asset('assets/js/data.js') }}"></script>
  <script src="{{ asset('assets/js/i18n.js') }}"></script>
  <script src="{{ asset('assets/js/accessibility.js') }}"></script>
  <script src="{{ asset('assets/js/dashboard.js') }}"></script>
  <script src="{{ asset('assets/js/forms.js') }}"></script>
  <script src="{{ asset('assets/js/app.js') }}"></script>
  <script src="{{ asset('assets/js/ai-nav-bot.js') }}"></script>
  @stack('scripts')
</body>
</html>

