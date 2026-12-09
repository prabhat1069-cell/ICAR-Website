@extends('layouts.app')

@section('title', $variety->variety_name . ' | ICAR Notified Variety Details')
@section('description', $variety->special_traits)

@section('breadcrumbs')
  <li class="breadcrumb-item"><a href="{{ route('varieties.index') }}">National Variety Database</a></li>
  <li class="breadcrumb-item active" aria-current="page">{{ $variety->variety_name }}</li>
@endsection

@section('content')
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <span class="badge {{ $variety->is_biofortified ? 'badge-biofortified' : 'badge-primary' }}" style="font-size: 0.9rem; padding: 6px 14px;">
          {{ $variety->category }}
        </span>
        <h1 class="section-title" style="margin-top: 10px;">{{ $variety->variety_name }}</h1>
        <p class="section-subtitle">{{ $variety->code }}</p>
      </div>

      <div class="form-card mb-4" style="max-width: 100%;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 24px;">
          <div style="background: #f8fafc; padding: 16px; border-radius: 6px; border-left: 4px solid var(--gov-blue);">
            <div style="font-size: 0.85rem; color: #64748b;">Breeder Institute</div>
            <div style="font-weight: 700; color: #0f172a; margin-top: 4px;">{{ $variety->breeder_institute }}</div>
          </div>
          <div style="background: #f8fafc; padding: 16px; border-radius: 6px; border-left: 4px solid var(--agri-green);">
            <div style="font-size: 0.85rem; color: #64748b;">Yield Potential / Average Yield</div>
            <div style="font-weight: 700; color: #0f172a; margin-top: 4px;">{{ $variety->yield_potential }} / {{ $variety->average_yield }}</div>
          </div>
          <div style="background: #f8fafc; padding: 16px; border-radius: 6px; border-left: 4px solid var(--saffron);">
            <div style="font-size: 0.85rem; color: #64748b;">Maturity &amp; Season</div>
            <div style="font-weight: 700; color: #0f172a; margin-top: 4px;">{{ $variety->maturity_days }} Days ({{ $variety->maturity_category }}) | {{ $variety->growing_season }}</div>
          </div>
          <div style="background: #f8fafc; padding: 16px; border-radius: 6px; border-left: 4px solid #7c3aed;">
            <div style="font-size: 0.85rem; color: #64748b;">Notification Order</div>
            <div style="font-weight: 700; color: #0f172a; margin-top: 4px;">{{ $variety->notification_number }} ({{ $variety->notification_date ? $variety->notification_date->format('d M Y') : 'N/A' }})</div>
          </div>
        </div>

        <h3 style="color: var(--gov-blue-dark); margin-bottom: 10px;">Agronomic Traits &amp; Characteristics</h3>
        <p style="line-height: 1.7; margin-bottom: 20px;">{{ $variety->special_traits }}</p>

        @if ($variety->disease_resistance)
          <h3 style="color: var(--gov-blue-dark); margin-bottom: 10px;">Disease &amp; Pest Resistance</h3>
          <p style="line-height: 1.7; margin-bottom: 20px;">🛡️ {{ $variety->disease_resistance }}</p>
        @endif

        @if ($variety->protein_content)
          <h3 style="color: var(--gov-blue-dark); margin-bottom: 10px;">Nutritional &amp; Biofortification Profile</h3>
          <p style="line-height: 1.7; margin-bottom: 20px;">🌿 {{ $variety->protein_content }}</p>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
          <div>
            <h4 style="color: #334155; margin-bottom: 8px;">Agro-Climatic Zone Adaptation:</h4>
            <p>{{ $variety->agro_climatic_zone }}</p>
          </div>
          <div>
            <h4 style="color: #334155; margin-bottom: 8px;">Recommended States:</h4>
            <p>{{ $variety->recommended_states }}</p>
          </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 12px;">
          <a href="{{ route('varieties.index') }}" class="btn btn-secondary">&larr; Back to Variety Database</a>
          <button onclick="window.print()" class="btn btn-primary">Print Cultivar Sheet</button>
        </div>
      </div>
    </div>
  </main>
@endsection

