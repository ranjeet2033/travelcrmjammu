@extends('layouts.travelcrm')

@section('title', 'Transport Prices')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@include('crm.partials.services-styles')
@endpush

@section('content')
@php
  $prices = $prices ?? collect();
  $search = $search ?? '';
  $services = $services ?? collect();
@endphp
<div class="srv-shell">
  @include('crm.partials.services-sidebar', ['active' => 'transport-prices'])

  <main class="srv-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif

    <div class="srv-header">
      <h1 class="srv-title">Transport Service Prices</h1>
      <div class="srv-toolbar">
        <form method="GET" action="{{ route('crm.services.transport-prices') }}" class="srv-search-box">
          <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
          <input type="text" name="q" value="{{ $search }}" placeholder="Search transport prices...">
        </form>
        <button type="button" class="srv-btn-blue" onclick="document.getElementById('addTpModal').classList.add('open')">+ Add Price</button>
      </div>
    </div>

    <div class="srv-card">
      <table class="srv-table">
        <thead>
          <tr>
            <th>Transport Service</th>
            <th>Season</th>
            <th>Rate</th>
            <th>Notes</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($prices as $price)
            <tr>
              <td style="font-weight:600;">{{ $price->transportService?->title ?: '—' }}</td>
              <td>
                {{ $price->season_start ? $price->season_start->format('d M Y') : 'Any' }}
                – {{ $price->season_end ? $price->season_end->format('d M Y') : 'Any' }}
              </td>
              <td style="font-weight:700;color:#1d4ed8;">{{ $price->currency }} {{ number_format((float) $price->rate, 2) }}</td>
              <td>{{ $price->notes ?: '—' }}</td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $payload = [
                    'action' => route('crm.services.transport-prices.update', $price),
                    'transport_service_id' => $price->transport_service_id,
                    'season_start' => $price->season_start?->format('Y-m-d') ?? '',
                    'season_end' => $price->season_end?->format('Y-m-d') ?? '',
                    'rate' => (float) $price->rate,
                    'currency' => $price->currency ?? 'INR',
                    'notes' => $price->notes ?? '',
                  ];
                @endphp
                <button type="button" class="srv-btn-outline" data-payload="{{ json_encode($payload) }}" onclick="openEditTp(JSON.parse(this.dataset.payload))">Edit</button>
                <form method="POST" action="{{ route('crm.services.transport-prices.destroy', $price) }}" style="display:inline;" onsubmit="return confirm('Delete this price?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="srv-btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;padding:36px;color:#64748b;">No transport prices configured yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<div id="addTpModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Add Transport Price</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.services.transport-prices.store') }}">
      @csrf
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field">
            <label>Transport Service *</label>
            <select name="transport_service_id" required>
              <option value="">Select Service</option>
              @foreach($services as $s)<option value="{{ $s->id }}">{{ $s->title }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field"><label>Currency *</label><input type="text" name="currency" value="INR" maxlength="10" required></div>
          <div class="srv-field"><label>Season Start</label><input type="date" name="season_start"></div>
          <div class="srv-field"><label>Season End</label><input type="date" name="season_end"></div>
          <div class="srv-field"><label>Rate *</label><input type="number" step="0.01" min="0" name="rate" required></div>
        </div>
        <div class="srv-field"><label>Notes</label><textarea name="notes" rows="2"></textarea></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Save Price</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="editTpModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Edit Transport Price</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form id="editTpForm" method="POST">
      @csrf
      @method('PUT')
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field">
            <label>Transport Service *</label>
            <select name="transport_service_id" id="etpService" required>
              @foreach($services as $s)<option value="{{ $s->id }}">{{ $s->title }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field"><label>Currency *</label><input type="text" name="currency" id="etpCurrency" maxlength="10" required></div>
          <div class="srv-field"><label>Season Start</label><input type="date" name="season_start" id="etpStart"></div>
          <div class="srv-field"><label>Season End</label><input type="date" name="season_end" id="etpEnd"></div>
          <div class="srv-field"><label>Rate *</label><input type="number" step="0.01" min="0" name="rate" id="etpRate" required></div>
        </div>
        <div class="srv-field"><label>Notes</label><textarea name="notes" id="etpNotes" rows="2"></textarea></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Update Price</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openEditTp(d) {
  document.getElementById('editTpForm').action = d.action;
  document.getElementById('etpService').value = d.transport_service_id;
  document.getElementById('etpCurrency').value = d.currency;
  document.getElementById('etpStart').value = d.season_start;
  document.getElementById('etpEnd').value = d.season_end;
  document.getElementById('etpRate').value = d.rate;
  document.getElementById('etpNotes').value = d.notes;
  document.getElementById('editTpModal').classList.add('open');
}
</script>
@endpush
