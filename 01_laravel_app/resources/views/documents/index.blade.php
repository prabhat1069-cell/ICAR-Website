@extends('layouts.app')

@section('title', 'Official Documents & Circulars | ICAR – High Yielding Seeds')
@section('description', 'Official repository of ICAR Gazette notifications, office memorandums, annual seed production reports, technical guidelines, and procurement tenders.')

@section('breadcrumbs')
  <li class="breadcrumb-item active" aria-current="page">Documents &amp; Circulars</li>
@endsection

@section('content')
  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">Official Document Repository &amp; Circulars</h1>
        <p class="section-subtitle">Access certified Gazette notifications, standard operating procedures, seed quality standards, annual reports, and tenders with CERT-In anti-tampering hash verification.</p>
      </div>

      <!-- Filter Form -->
      <form action="{{ route('documents.index') }}" method="GET" class="variety-filter-bar mb-4">
        <div class="filter-group" style="flex: 1;">
          <label for="filter-category">Filter by Document Type</label>
          <select name="category" id="filter-category" class="form-select" onchange="this.form.submit()">
            <option value="all">All Document Categories</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                {{ $cat }}
              </option>
            @endforeach
          </select>
        </div>
        <div style="align-self: flex-end;">
          <a href="{{ route('documents.index') }}" class="btn btn-secondary btn-sm">Clear Filter</a>
        </div>
      </form>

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
              @forelse ($documents as $doc)
                <tr>
                  <td>
                    <span class="badge badge-primary">{{ $doc->category }}</span><br>
                    <small>{{ $doc->publication_date ? $doc->publication_date->format('d M Y') : '' }}</small>
                  </td>
                  <td>
                    <strong>{{ $doc->title_en }}</strong><br>
                    @if ($doc->title_hi)
                      <div style="font-size: 0.85rem; color: #475569;">{{ $doc->title_hi }}</div>
                    @endif
                    <small class="text-muted">Ref No: <code>{{ $doc->doc_reference_no }}</code></small>
                  </td>
                  <td>
                    <div style="font-weight: 500;">{{ $doc->issuing_authority }}</div>
                    <small class="text-muted" style="word-break: break-all;" title="SHA-256 Checksum">
                      <strong>SHA-256:</strong> {{ substr($doc->sha256_checksum, 0, 16) }}...
                    </small>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="alert('Verified Official Document:\nRef: {{ $doc->doc_reference_no }}\nSize: {{ $doc->formatted_size }}\nSHA256: {{ $doc->sha256_checksum }}')">
                      {{ $doc->file_format }} ({{ $doc->formatted_size }})
                    </button>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center py-4 text-muted">No documents found in registry matching criteria.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- Key Publications & Technical Manuals -->
      <h2 style="font-size: 1.25rem; color: var(--gov-blue-dark); margin-bottom: 16px;">Key Publications &amp; Technical Manuals</h2>
      <div class="variety-cards-grid">
        <article class="variety-card">
          <span class="badge badge-primary mb-2">Compendium</span>
          <h3 class="variety-title" style="font-size: 1.15rem;">Compendium of High Yielding Maize Cultivars (2020-2026)</h3>
          <p class="variety-institute">Crop Science Division, ICAR &amp; ICAR-IIMR</p>
          <p class="variety-traits">Complete registry of all 245 notified cultivars including yield trials, genetic parentage, and agro-climatic adaptability maps.</p>
          <div class="variety-footer" style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px;">
            <small class="text-muted">PDF | 14.2 MB | Tagged Accessible</small>
            <button class="btn btn-sm btn-primary" onclick="alert('Accessing Compendium (14.2 MB)')">Download Document</button>
          </div>
        </article>

        <article class="variety-card">
          <span class="badge badge-primary mb-2">Technical Report</span>
          <h3 class="variety-title" style="font-size: 1.15rem;">Biofortified Provitamin-A Maize: Nutritional Manual</h3>
          <p class="variety-institute">Maize Science Division, ICAR</p>
          <p class="variety-traits">Technical specifications for biofortified cultivars containing enhanced beta-carotene, high lysine (0.36%), and tryptophan.</p>
          <div class="variety-footer" style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px;">
            <small class="text-muted">PDF | 8.6 MB | Tagged Accessible</small>
            <button class="btn btn-sm btn-primary" onclick="alert('Accessing Nutrition Manual (8.6 MB)')">Download Document</button>
          </div>
        </article>
      </div>

    </div>
  </main>
@endsection

