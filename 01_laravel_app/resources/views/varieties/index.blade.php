@extends('layouts.app')

@section('title', 'National Variety Database & Registry | ICAR – High Yielding Seeds')
@section('description', 'Search official notified high-yielding, biofortified, and climate-resilient maize cultivars developed by ICAR institutes and state agricultural universities.')

@section('breadcrumbs')
  <li class="breadcrumb-item active" aria-current="page">National Variety Database</li>
@endsection

@section('content')
  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">National Seed Variety Database &amp; Registry</h1>
        <p class="section-subtitle">Official ICAR-IIMR registry of notified High-Yielding Single Cross Hybrids, Quality Protein Maize (QPM), Provitamin-A Biofortified, Sweet Corn, Baby Corn, and Popcorn cultivars.</p>
      </div>

      <!-- Advanced Filter Form -->
      <form action="{{ route('varieties.index') }}" method="GET" class="variety-filter-bar" style="margin-bottom: 24px;">
        <div class="filter-group">
          <label for="variety-search-input">Search Maize Variety / Trait / Center</label>
          <input type="text" name="q" id="variety-search-input" class="form-input" value="{{ request('q') }}" placeholder="e.g. Pusa Vivek, HQPM 1, DMRH 1308, Sweet Corn, Lysine...">
        </div>
        <div class="filter-group">
          <label for="filter-crop-category">Maize Type / Category</label>
          <select name="category" id="filter-crop-category" class="form-select">
            <option value="all">All Maize Types</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat->id }}" {{ request('category') === $cat->id ? 'selected' : '' }}>
                {{ $cat->name_en }} ({{ $cat->name_hi }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="filter-group">
          <label for="filter-season">Growing Season</label>
          <select name="season" id="filter-season" class="form-select">
            <option value="all">All Seasons</option>
            <option value="Kharif" {{ request('season') === 'Kharif' ? 'selected' : '' }}>Kharif (खरीफ)</option>
            <option value="Rabi" {{ request('season') === 'Rabi' ? 'selected' : '' }}>Rabi (रबी)</option>
            <option value="Spring" {{ request('season') === 'Spring' ? 'selected' : '' }}>Spring / Summer (बसंत / ग्रीष्म)</option>
          </select>
        </div>
        <div class="filter-group">
          <label for="filter-biofortified">Biofortification Status</label>
          <select name="biofortified" id="filter-biofortified" class="form-select">
            <option value="all">All Maize Varieties</option>
            <option value="1" {{ request('biofortified') === '1' ? 'selected' : '' }}>Biofortified / QPM Only</option>
            <option value="0" {{ request('biofortified') === '0' ? 'selected' : '' }}>Standard Field Grain Hybrids</option>
          </select>
        </div>
        <div style="align-self: flex-end; display: flex; gap: 8px;">
          <button type="submit" class="btn btn-primary btn-sm">Filter</button>
          <a href="{{ route('varieties.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        </div>
      </form>

      <!-- Live Count Display -->
      <div id="variety-count-display" class="mb-3 font-weight-bold" style="font-size: 0.95rem; color: var(--gov-blue-dark);" aria-live="polite">
        Showing {{ $varieties->count() }} Notified High-Yielding Cultivars (Connected to Live Database)
      </div>

      <!-- Variety Cards Container -->
      <div id="variety-grid-container" class="variety-cards-grid">
        @forelse ($varieties as $item)
          <article class="variety-card" data-category="{{ $item->category }}" data-season="{{ $item->growing_season }}">
            <div class="card-header">
              <span class="card-category-badge {{ $item->is_biofortified ? 'badge-biofortified' : '' }}">{{ $item->category }}</span>
              <span class="card-season-badge">{{ $item->growing_season }}</span>
            </div>
            <div class="card-body">
              <h3 class="card-title">
                <a href="{{ route('varieties.show', $item->id) }}" style="text-decoration: none; color: inherit;">
                  {{ $item->code }}
                </a>
              </h3>
              <p class="card-institution">🏛️ {{ $item->breeder_institute }}</p>
              <div class="card-kpis">
                <div class="kpi-item">
                  <span class="kpi-label">Yield Potential</span>
                  <span class="kpi-val">{{ $item->yield_potential }}</span>
                </div>
                <div class="kpi-item">
                  <span class="kpi-label">Maturity</span>
                  <span class="kpi-val">{{ $item->maturity_days }} Days</span>
                </div>
              </div>
              <p class="card-traits">{{ $item->special_traits }}</p>
              @if ($item->is_biofortified)
                <div style="margin-top: 8px; font-size: 0.8rem; color: #15803d; font-weight: 600;">
                  🌿 {{ $item->protein_content }}
                </div>
              @endif
              <div style="margin-top: 14px; display: flex; gap: 8px;">
                <a href="{{ route('varieties.show', $item->id) }}" class="btn btn-sm btn-primary" style="flex: 1; text-align: center;">View Cultivar Details</a>
              </div>
            </div>
          </article>
        @empty
          <div class="form-card" style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <h3>No Notified Varieties Found</h3>
            <p>No seed varieties match the selected filter criteria. Try resetting the filters or modifying your search terms.</p>
            <a href="{{ route('varieties.index') }}" class="btn btn-primary" style="margin-top: 12px;">Reset All Filters</a>
          </div>
        @endforelse
      </div>
    </div>
  </main>
@endsection

