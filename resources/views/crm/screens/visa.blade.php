@extends('layouts.travelcrm')

@section('title', 'Visa Services')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@include('crm.partials.services-styles')
@endpush

@section('content')
@php
  $visas = $visas ?? collect();
  $search = $search ?? '';
  $suppliers = $suppliers ?? collect();
@endphp
<div class="srv-shell">
  @include('crm.partials.services-sidebar', ['active' => 'visa'])

  <main class="srv-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif

    <div class="srv-header">
      <h1 class="srv-title">Visa Services</h1>
      <div class="srv-toolbar">
        <form method="GET" action="{{ route('crm.services.visa') }}" class="srv-search-box">
          <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
          <input type="text" name="q" value="{{ $search }}" placeholder="Search country or visa type...">
        </form>
        <button type="button" class="srv-btn-blue" onclick="document.getElementById('addVisaModal').classList.add('open')">+ Add Visa</button>
      </div>
    </div>

    <div class="srv-card">
      <table class="srv-table">
        <thead>
          <tr>
            <th>Country</th>
            <th>Visa Type</th>
            <th>Processing</th>
            <th>Validity</th>
            <th>Rate</th>
            <th>Supplier</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($visas as $visa)
            <tr>
              <td style="font-weight:600;color:#0f172a;">{{ $visa->country }}</td>
              <td>{{ $visa->visa_type }}</td>
              <td>{{ $visa->processing_days }} Days</td>
              <td>{{ $visa->validity ?: '—' }}</td>
              <td style="font-weight:700;color:#1d4ed8;">{{ $visa->currency }} {{ number_format((float) $visa->rate, 2) }}</td>
              <td>{{ $visa->supplier?->name ?: 'Direct' }}</td>
              <td><span class="{{ $visa->is_active ? 'srv-badge-on' : 'srv-badge-off' }}">{{ $visa->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $payload = [
                    'action' => route('crm.services.visa.update', $visa),
                    'country' => $visa->country,
                    'visa_type' => $visa->visa_type,
                    'supplier_id' => $visa->supplier_id,
                    'processing_days' => $visa->processing_days,
                    'validity' => $visa->validity ?? '',
                    'rate' => (float) $visa->rate,
                    'currency' => $visa->currency ?? 'INR',
                    'is_active' => (bool) $visa->is_active,
                  ];
                @endphp
                <button type="button" class="srv-btn-outline" data-payload="{{ json_encode($payload) }}" onclick="openEditVisa(JSON.parse(this.dataset.payload))">Edit</button>
                <form method="POST" action="{{ route('crm.services.visa.destroy', $visa) }}" style="display:inline;" onsubmit="return confirm('Delete this visa?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="srv-btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" style="text-align:center;padding:36px;color:#64748b;">No visa services found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<div id="addVisaModal" class="srv-modal-backdrop{{ request()->routeIs('travelcrm.create.*') && ! session('success') && ! $errors->any() ? ' open' : '' }}">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Add Visa Service</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.services.visa.store') }}">
      @csrf
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field"><label>Country *</label><input type="text" name="country" placeholder="e.g. UAE / Thailand" required></div>
          <div class="srv-field"><label>Visa Type *</label><input type="text" name="visa_type" placeholder="e.g. 30 Days Tourist" required></div>
          <div class="srv-field"><label>Processing Days</label><input type="number" min="1" name="processing_days" value="7"></div>
          <div class="srv-field"><label>Validity</label><input type="text" name="validity" placeholder="e.g. 60 Days"></div>
          <div class="srv-field"><label>Rate *</label><input type="number" step="0.01" min="0" name="rate" required></div>
          <div class="srv-field"><label>Currency *</label><input type="text" name="currency" value="INR" maxlength="10" required></div>
          <div class="srv-field">
            <label>Supplier</label>
            <select name="supplier_id">
              <option value="">Direct / None</option>
              @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
            </select>
          </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Save Visa</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="editVisaModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Edit Visa Service</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form id="editVisaForm" method="POST">
      @csrf
      @method('PUT')
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field"><label>Country *</label><input type="text" name="country" id="evCountry" required></div>
          <div class="srv-field"><label>Visa Type *</label><input type="text" name="visa_type" id="evType" required></div>
          <div class="srv-field"><label>Processing Days</label><input type="number" min="1" name="processing_days" id="evDays"></div>
          <div class="srv-field"><label>Validity</label><input type="text" name="validity" id="evValidity"></div>
          <div class="srv-field"><label>Rate *</label><input type="number" step="0.01" min="0" name="rate" id="evRate" required></div>
          <div class="srv-field"><label>Currency *</label><input type="text" name="currency" id="evCurrency" maxlength="10" required></div>
          <div class="srv-field">
            <label>Supplier</label>
            <select name="supplier_id" id="evSup">
              <option value="">Direct / None</option>
              @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
            </select>
          </div>
        </div>
        <div class="srv-field"><label><input type="checkbox" name="is_active" value="1" id="evActive" style="width:auto;margin-right:6px;"> Active</label></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Update Visa</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openEditVisa(d) {
  document.getElementById('editVisaForm').action = d.action;
  document.getElementById('evCountry').value = d.country;
  document.getElementById('evType').value = d.visa_type;
  document.getElementById('evDays').value = d.processing_days;
  document.getElementById('evValidity').value = d.validity;
  document.getElementById('evRate').value = d.rate;
  document.getElementById('evCurrency').value = d.currency;
  document.getElementById('evSup').value = d.supplier_id || '';
  document.getElementById('evActive').checked = d.is_active;
  document.getElementById('editVisaModal').classList.add('open');
}
</script>
@endpush
