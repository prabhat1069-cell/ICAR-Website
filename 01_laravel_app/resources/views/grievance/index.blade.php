@extends('layouts.app')

@section('title', 'Citizen Grievance Redressal & Farmer Support | ICAR')
@section('description', 'Lodge and track complaints or request advisory regarding certified seed quality, breeder seed availability, and spurious seed reporting under ICAR Citizen Charter.')

@section('breadcrumbs')
  <li class="breadcrumb-item active" aria-current="page">Citizen Grievance Redressal</li>
@endsection

@section('content')
  <!-- MAIN CONTENT -->
  <main id="main-content" class="content-section" role="main">
    <div class="content-container">
      <div class="section-header">
        <h1 class="section-title">Citizen Grievance &amp; Farmer Redressal Portal</h1>
        <p class="section-subtitle">Lodge complaints or check status regarding seed availability, authentic certification tags, germination standards, or spurious seeds under the ICAR Citizen Charter.</p>
      </div>

      <!-- TRACKING LOOKUP STRIP -->
      <div class="form-card mb-4" style="background: #f8fafc; border-left: 4px solid var(--gov-navy); max-width: 100%;">
        <h3 style="font-size: 1.1rem; color: var(--gov-navy); margin-bottom: 8px;">🔍 Track Existing Grievance Status</h3>
        <p style="font-size: 0.875rem; color: #475569; margin-bottom: 12px;">Enter your official ICAR Tracking ID (e.g. <code>GRV-MAZ-2026-40196</code>):</p>
        <form method="GET" action="{{ route('grievance.index') }}" style="display: flex; gap: 10px; max-width: 600px;">
          <input type="text" name="track_id" class="form-control" placeholder="GRV-MAZ-2026-XXXXX" value="{{ request('track_id') }}" required>
          <button type="submit" class="btn btn-primary" style="white-space: nowrap;">Track Status</button>
        </form>

        @if ($lookupError)
          <div class="alert alert-danger mt-3" style="font-size: 0.9rem; padding: 12px; margin-top: 14px; background: #fee2e2; color: #991b1b; border-radius: 4px;">
            ⚠ {{ $lookupError }}
          </div>
        @endif

        @if ($lookupResult)
          <div class="mt-3 p-3" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; margin-top: 16px; padding: 16px;">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; margin-bottom: 12px;">
              <strong style="font-size: 1.1rem; color: var(--gov-navy);">Tracking ID: {{ $lookupResult->tracking_id }}</strong>
              <span class="badge {{ $lookupResult->status === 'RESOLVED' ? 'badge-biofortified' : 'badge-primary' }}">
                Status: {{ $lookupResult->status }}
              </span>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; font-size: 0.875rem;">
              <div><strong>Complainant:</strong> {{ $lookupResult->complainant_name }} ({{ $lookupResult->state_region }})</div>
              <div><strong>Date Lodged:</strong> {{ $lookupResult->created_at ? $lookupResult->created_at->format('d M Y, h:i A') : 'N/A' }}</div>
              <div><strong>Category:</strong> {{ $lookupResult->category }}</div>
              <div><strong>Assigned Officer:</strong> {{ $lookupResult->assigned_nodal_officer ?: 'Under Initial Scrutiny' }}</div>
            </div>
            <div style="margin-top: 12px; font-size: 0.875rem;">
              <strong>Subject:</strong> {{ $lookupResult->subject }}
            </div>
            <div style="margin-top: 8px; font-size: 0.875rem; color: #475569;">
              <strong>Details:</strong> {{ $lookupResult->detailed_description }}
            </div>
            @if ($lookupResult->resolution_notes)
              <div style="margin-top: 14px; background: #ecfdf5; border: 1px solid #10b981; padding: 12px; border-radius: 4px; font-size: 0.875rem; color: #065f46;">
                <strong>Official Investigation / Resolution Note:</strong><br>
                {{ $lookupResult->resolution_notes }}
              </div>
            @endif
          </div>
        @endif
      </div>

      <!-- Grievance Form Card -->
      <div class="form-card" style="max-width: 100%;">
        <h2 style="font-size: 1.3rem; color: var(--gov-blue-dark); margin-bottom: 16px;">Lodge a New Grievance / Substandard Seed Report</h2>

        @if ($errors->any())
          <div class="alert-box alert-danger" role="alert" style="margin-bottom: 16px; background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 4px;">
            <ul style="margin: 0; padding-left: 20px;">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form id="form-grievance" method="POST" action="{{ route('grievance.store') }}" novalidate aria-label="Citizen Grievance Submission Form">
          @csrf

          <!-- Row 1: Name & Contact -->
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 16px;">
            <div class="form-group">
              <label for="grv-name" class="form-label">
                Complainant / Farmer Name (शिकायतकर्ता का नाम) <span class="required-indicator" aria-hidden="true">*</span>
              </label>
              <input type="text" name="complainant_name" id="grv-name" class="form-control" value="{{ old('complainant_name') }}" placeholder="e.g. Ramesh Kumar" required>
            </div>

            <div class="form-group">
              <label for="grv-contact" class="form-label">
                Mobile Number or Email (मोबाइल नंबर या ईमेल) <span class="required-indicator" aria-hidden="true">*</span>
              </label>
              <input type="text" name="contact_info" id="grv-contact" class="form-control" value="{{ old('contact_info') }}" placeholder="10-digit mobile or email" required>
            </div>
          </div>

          <!-- Row 2: State & Category -->
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 16px;">
            <div class="form-group">
              <label for="grv-state" class="form-label">
                State / Union Territory (राज्य / केंद्र शासित प्रदेश) <span class="required-indicator" aria-hidden="true">*</span>
              </label>
              <select name="state_region" id="grv-state" class="form-control" required>
                <option value="">-- Select State / UT --</option>
                <option value="Punjab" {{ old('state_region') === 'Punjab' ? 'selected' : '' }}>Punjab</option>
                <option value="Haryana" {{ old('state_region') === 'Haryana' ? 'selected' : '' }}>Haryana</option>
                <option value="Uttar Pradesh" {{ old('state_region') === 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                <option value="Madhya Pradesh" {{ old('state_region') === 'Madhya Pradesh' ? 'selected' : '' }}>Madhya Pradesh</option>
                <option value="Rajasthan" {{ old('state_region') === 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                <option value="Bihar" {{ old('state_region') === 'Bihar' ? 'selected' : '' }}>Bihar</option>
                <option value="Gujarat" {{ old('state_region') === 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                <option value="Maharashtra" {{ old('state_region') === 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                <option value="Karnataka" {{ old('state_region') === 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                <option value="Andhra Pradesh" {{ old('state_region') === 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                <option value="Telangana" {{ old('state_region') === 'Telangana' ? 'selected' : '' }}>Telangana</option>
                <option value="Odisha" {{ old('state_region') === 'Odisha' ? 'selected' : '' }}>Odisha</option>
                <option value="Delhi" {{ old('state_region') === 'Delhi' ? 'selected' : '' }}>Delhi</option>
                <option value="Uttarakhand" {{ old('state_region') === 'Uttarakhand' ? 'selected' : '' }}>Uttarakhand</option>
                <option value="Himachal Pradesh" {{ old('state_region') === 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                <option value="Jammu & Kashmir" {{ old('state_region') === 'Jammu & Kashmir' ? 'selected' : '' }}>Jammu &amp; Kashmir</option>
                <option value="Other" {{ old('state_region') === 'Other' ? 'selected' : '' }}>Other State / UT</option>
              </select>
            </div>

            <div class="form-group">
              <label for="grv-category" class="form-label">
                Grievance Category (शिकायत की श्रेणी) <span class="required-indicator" aria-hidden="true">*</span>
              </label>
              <select name="category" id="grv-category" class="form-control" required>
                <option value="">-- Select Grievance Category --</option>
                <option value="Seed Quality / Germination Failure" {{ old('category') === 'Seed Quality / Germination Failure' ? 'selected' : '' }}>Seed Quality / Germination Failure</option>
                <option value="Spurious / Counterfeit Seed Reporting" {{ old('category') === 'Spurious / Counterfeit Seed Reporting' ? 'selected' : '' }}>Spurious / Counterfeit Seed Reporting</option>
                <option value="Breeder / Foundation Seed Availability" {{ old('category') === 'Breeder / Foundation Seed Availability' ? 'selected' : '' }}>Breeder / Foundation Seed Availability</option>
                <option value="Overcharging Above MRP / Black Marketing" {{ old('category') === 'Overcharging Above MRP / Black Marketing' ? 'selected' : '' }}>Overcharging Above MRP / Black Marketing</option>
                <option value="General Technical Advisory" {{ old('category') === 'General Technical Advisory' ? 'selected' : '' }}>General Technical Advisory</option>
              </select>
            </div>
          </div>

          <!-- Subject -->
          <div class="form-group" style="margin-bottom: 16px;">
            <label for="grv-subject" class="form-label">
              Subject Summary (विषय संक्षेप) <span class="required-indicator" aria-hidden="true">*</span>
            </label>
            <input type="text" name="subject" id="grv-subject" class="form-control" value="{{ old('subject') }}" placeholder="Brief title of the issue" required>
          </div>

          <!-- Detailed Description -->
          <div class="form-group" style="margin-bottom: 20px;">
            <label for="grv-desc" class="form-label">
              Detailed Description &amp; Lot / Tag Number (विस्तृत विवरण एवं लॉट नंबर) <span class="required-indicator" aria-hidden="true">*</span>
            </label>
            <textarea name="detailed_description" id="grv-desc" rows="5" class="form-control" placeholder="Provide complete facts: seed vendor name, purchase date, lot number, batch number, and observed field symptoms..." required>{{ old('detailed_description') }}</textarea>
          </div>

          <div style="display: flex; gap: 12px; align-items: center;">
            <button type="submit" class="btn btn-primary">Lodge Official Grievance</button>
            <button type="reset" class="btn btn-secondary">Clear Form</button>
          </div>
        </form>
      </div>

    </div>
  </main>
@endsection

