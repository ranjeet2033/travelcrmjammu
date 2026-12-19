@extends('layouts.travelcrm')

@section('title', 'Activity Prices')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@include('crm.partials.services-styles')
@endpush

@section('content')
@php
  $prices = $prices ?? collect();
  $search = $search ?? '';
  $activities = $activities ?? collect();
@endphp
<div class="srv-shell">
  @include('crm.partials.services-sidebar', ['active' => 'activity-prices'])

  <main class="srv-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif

    <div class="srv-header">
      <h1 class="srv-title">Activity Prices</h1>
      <div class="srv-toolbar">
        <form method="GET" action="{{ route('crm.services.activity-prices') }}" class="srv-search-box">
          <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
          <input type="text" name="q" value="{{ $search }}" placeholder="Search activity prices...">
        </form>
        <button type="button" class="srv-btn-blue" onclick="document.getElementById('addApModal').classList.add('open')">+ Add Price</button>
      </div>
    </div>

    <div class="srv-card">
      <table class="srv-table">
        <thead>
          <tr>
            <th>Activity</th>
            <th>Season</th>
            <th>Adult Rate</th>
            <th>Child Rate</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($prices as $price)
            <tr>
              <td style="font-weight:600;">{{ $price->travelActivity?->title ?: '—' }}</td>
              <td>
                {{ $price->season_start ? $price->season_start->format('d M Y') : 'Any' }}
                – {{ $price->season_end ? $price->season_end->format('d M Y') : 'Any' }}
              </td>
              <td style="font-weight:700;color:#1d4ed8;">{{ $price->currency }} {{ number_format((float) $price->adult_rate, 2) }}</td>
              <td>{{ $price->currency }} {{ number_format((float) $price->child_rate, 2) }}</td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $payload = [
                    'action' => route('crm.services.activity-prices.update', $price),
                    'travel_activity_id' => $price->travel_activity_id,
                    'season_start' => $price->season_start?->format('Y-m-d') ?? '',
                    'season_end' => $price->season_end?->format('Y-m-d') ?? '',
                    'adult_rate' => (float) $price->adult_rate,
                    'child_rate' => (float) $price->child_rate,
                    'currency' => $price->currency ?? 'INR',
                  ];
                @endphp
                <button type="button" class="srv-btn-outline" data-payload="{{ json_encode($payload) }}" onclick="openEditAp(JSON.parse(this.dataset.payload))">Edit</button>
                <form method="POST" action="{{ route('crm.services.activity-prices.destroy', $price) }}" style="display:inline;" onsubmit="return confirm('Delete this price?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="srv-btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;padding:36px;color:#64748b;">No activity prices configured yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<div id="addApModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Add Activity Price</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.services.activity-prices.store') }}">
      @csrf
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field">
            <label>Activity *</label>
            <select name="travel_activity_id" required>
              <option value="">Select Activity</option>
              @foreach($activities as $a)<option value="{{ $a->id }}">{{ $a->title }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field"><label>Currency *</label><input type="text" name="currency" value="INR" maxlength="10" required></div>
          <div class="srv-field"><label>Season Start</label><input type="date" name="season_start"></div>
          <div class="srv-field"><label>Season End</label><input type="date" name="season_end"></div>
          <div class="srv-field"><label>Adult Rate *</label><input type="number" step="0.01" min="0" name="adult_rate" required></div>
          <div class="srv-field"><label>Child Rate</label><input type="number" step="0.01" min="0" name="child_rate" value="0"></div>
        </div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Save Price</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="editApModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Edit Activity Price</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form id="editApForm" method="POST">
      @csrf
      @method('PUT')
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field">
            <label>Activity *</label>
            <select name="travel_activity_id" id="eapActivity" required>
              @foreach($activities as $a)<option value="{{ $a->id }}">{{ $a->title }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field"><label>Currency *</label><input type="text" name="currency" id="eapCurrency" maxlength="10" required></div>
          <div class="srv-field"><label>Season Start</label><input type="date" name="season_start" id="eapStart"></div>
          <div class="srv-field"><label>Season End</label><input type="date" name="season_end" id="eapEnd"></div>
          <div class="srv-field"><label>Adult Rate *</label><input type="number" step="0.01" min="0" name="adult_rate" id="eapAdult" required></div>
          <div class="srv-field"><label>Child Rate</label><input type="number" step="0.01" min="0" name="child_rate" id="eapChild"></div>
        </div>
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
function openEditAp(d) {
  document.getElementById('editApForm').action = d.action;
  document.getElementById('eapActivity').value = d.travel_activity_id;
  document.getElementById('eapCurrency').value = d.currency;
  document.getElementById('eapStart').value = d.season_start;
  document.getElementById('eapEnd').value = d.season_end;
  document.getElementById('eapAdult').value = d.adult_rate;
  document.getElementById('eapChild').value = d.child_rate;
  document.getElementById('editApModal').classList.add('open');
}
</script>
@endpush
