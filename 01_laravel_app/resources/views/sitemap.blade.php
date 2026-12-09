@extends('layouts.app')

@section('title', 'Portal Hierarchical Sitemap | ICAR – High Yielding Seeds')
@section('description', 'Complete navigational index of all sections, databases, documents, and policies published on this portal.')

@section('breadcrumbs')
  <li class="breadcrumb-item active" aria-current="page">Portal Sitemap</li>
@endsection

@section('content')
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
            <li><a href="{{ route('home') }}">Portal Homepage</a></li>
            <li><a href="{{ route('about') }}">About the Mission</a> (Vision, Objectives, Implementation Framework, Apex Institutes)</li>
            <li><a href="{{ route('varieties.index') }}">National Seed Variety Database</a> (Filterable database of notified cultivars)</li>
            <li><a href="{{ route('research') }}">Research &amp; Innovation</a> (Genomics, Speed Breeding, Biofortification)</li>
            <li><a href="{{ route('documents.index') }}">Official Documents &amp; Circulars</a> (Notifications, Tenders, Guidelines)</li>
            <li><a href="{{ route('dashboard') }}">Public Statistics Dashboard</a> (Production indicators, Crop distribution, Zone maps)</li>
            <li><a href="{{ route('grievance.index') }}">Citizen Grievance Redressal</a> (Farmer complaint lodging &amp; tracking)</li>
          </ul>
        </li>

        <li class="sitemap-section form-card mb-4" style="max-width: 100%;">
          <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 12px;">2. Crop Variety Categories</h2>
          <ul class="sitemap-sublist" style="margin-left: 20px; line-height: 2;">
            <li><a href="{{ route('varieties.index', ['category' => 'grain_hybrids']) }}">Grain / Field Hybrids</a> (High-yielding single cross hybrids)</li>
            <li><a href="{{ route('varieties.index', ['category' => 'qpm']) }}">Quality Protein Maize (QPM)</a> (Lysine &amp; Tryptophan enriched)</li>
            <li><a href="{{ route('varieties.index', ['category' => 'biofortified_vitA']) }}">Biofortified Provitamin-A</a> (Beta-carotene enriched cultivars)</li>
            <li><a href="{{ route('varieties.index', ['category' => 'specialty_sweet']) }}">Sweet Corn</a> (High TSS fresh culinary cultivars)</li>
            <li><a href="{{ route('varieties.index', ['category' => 'specialty_baby']) }}">Baby Corn</a> (Prolific early dehusked harvest)</li>
            <li><a href="{{ route('varieties.index', ['category' => 'specialty_pop']) }}">Popcorn</a> (High popping expansion flint grains)</li>
          </ul>
        </li>

        <li class="sitemap-section form-card mb-4" style="max-width: 100%;">
          <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 12px;">3. Mandatory Government Website Policies</h2>
          <ul class="sitemap-sublist" style="margin-left: 20px; line-height: 2;">
            <li><a href="{{ route('policies') }}#accessibility">Accessibility Statement</a></li>
            <li><a href="{{ route('policies') }}#copyright">Copyright Policy</a></li>
            <li><a href="{{ route('policies') }}#privacy">Privacy Policy</a></li>
            <li><a href="{{ route('policies') }}#hyperlink">Hyperlinking Policy</a></li>
            <li><a href="{{ route('policies') }}#terms">Terms of Use</a></li>
            <li><a href="{{ route('policies') }}#archival">Content Archival Policy (CAP)</a></li>
            <li><a href="{{ route('policies') }}#review">Content Review Policy (CRP)</a></li>
            <li><a href="{{ route('policies') }}#security">Security &amp; Vulnerability Disclosure Policy</a></li>
          </ul>
        </li>

        <li class="sitemap-section form-card mb-4" style="max-width: 100%;">
          <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 12px;">4. External Apex Portals &amp; Resources</h2>
          <ul class="sitemap-sublist" style="margin-left: 20px; line-height: 2;">
            <li><a href="https://icar.org.in" target="_blank" rel="noopener noreferrer">Indian Council of Agricultural Research (ICAR)</a></li>
            <li><a href="https://agricoop.nic.in" target="_blank" rel="noopener noreferrer">Department of Agriculture &amp; Farmers Welfare (DA&amp;FW)</a></li>
            <li><a href="https://seednet.gov.in" target="_blank" rel="noopener noreferrer">SeedNet India Portal</a></li>
            <li><a href="https://sathi.cagri.gov.in" target="_blank" rel="noopener noreferrer">SATHI (Seed Authentication, Traceability &amp; Holistic Inventory)</a></li>
            <li><a href="{{ route('sitemap.xml') }}" target="_blank">Machine-Readable XML Sitemap (sitemap.xml)</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </main>
@endsection

