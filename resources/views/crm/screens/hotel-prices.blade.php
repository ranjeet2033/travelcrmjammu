@extends('layouts.travelcrm')

@section('title', 'Hotel Prices')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@include('crm.partials.services-styles')
@endpush

@section('content')
@php
  $prices = $prices ?? collect();
  $search = $search ?? '';
  $hotelId = $hotelId ?? '';
  $hotels = $hotels ?? collect();
@endphp
<div class="srv-shell">
  @include('crm.partials.services-sidebar', ['active' => 'hotel-prices'])

  <main class="srv-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ $errors->first() }}</div>
    @endif

    <div class="srv-header">
      <h1 class="srv-title">Hotel Prices</h1>
      <div class="srv-toolbar">
        <form method="GET" action="{{ route('crm.services.hotel-prices') }}" style="display:flex;gap:8px;align-items:center;">
          <div class="srv-search-box">
            <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
            <input type="text" name="q" value="{{ $search }}" placeholder="Search hotel, room type, meal plan...">
          </div>
          <select name="hotel_id" class="srv-select" onchange="this.form.submit()">
            <option value="">All Hotels</option>
            @foreach($hotels as $h)
              <option value="{{ $h->id }}" {{ (string) $hotelId === (string) $h->id ? 'selected' : '' }}>{{ $h->name }}</option>
            @endforeach
          </select>
        </form>
        <button type="button" class="srv-btn-blue" onclick="document.getElementById('addHotelPriceModal').classList.add('open')">+ Add Price</button>
      </div>
    </div>

    <div class="srv-subbar">
      <div>Showing {{ $prices->count() ? '1 - ' . $prices->count() : '0' }} of {{ $prices->count() }} Rate Cards</div>
    </div>

    <div class="srv-card">
      <table class="srv-table">
        <thead>
          <tr>
            <th>Hotel</th>
            <th>Room Type</th>
            <th>Meal Plan</th>
            <th>Season</th>
            <th>Rate</th>
            <th>Extra Bed</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($prices as $price)
            <tr>
              <td style="font-weight:600;">{{ $price->hotel?->name ?: '—' }}</td>
              <td>{{ $price->room_type ?: '—' }}</td>
              <td>{{ $price->meal_plan ?: '—' }}</td>
              <td>
                {{ $price->season_start ? $price->season_start->format('d M Y') : 'Any' }}
                – {{ $price->season_end ? $price->season_end->format('d M Y') : 'Any' }}
              </td>
              <td style="font-weight:700;color:#1d4ed8;">{{ $price->currency }} {{ number_format((float) $price->rate, 2) }}</td>
              <td>{{ $price->currency }} {{ number_format((float) $price->extra_bed_rate, 2) }}</td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $payload = [
                    'action' => route('crm.services.hotel-prices.update', $price),
                    'hotel_id' => $price->hotel_id,
                    'room_type' => $price->room_type ?? '',
                    'meal_plan' => $price->meal_plan ?? '',
                    'season_start' => $price->season_start?->format('Y-m-d') ?? '',
                    'season_end' => $price->season_end?->format('Y-m-d') ?? '',
                    'rate' => (float) $price->rate,
                    'extra_bed_rate' => (float) $price->extra_bed_rate,
                    'currency' => $price->currency ?? 'INR',
                  ];
                @endphp
                <button type="button" class="srv-btn-outline" data-payload="{{ json_encode($payload) }}" onclick="openEditHotelPrice(JSON.parse(this.dataset.payload))">Edit</button>
                <form method="POST" action="{{ route('crm.services.hotel-prices.destroy', $price) }}" style="display:inline;" onsubmit="return confirm('Delete this price?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="srv-btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;padding:36px;color:#64748b;">No hotel prices configured yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<div id="addHotelPriceModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Add Hotel Price</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.services.hotel-prices.store') }}">
      @csrf
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field">
            <label>Hotel *</label>
            <select name="hotel_id" required>
              <option value="">Select Hotel</option>
              @foreach($hotels as $h)<option value="{{ $h->id }}">{{ $h->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field"><label>Room Type *</label><input type="text" name="room_type" placeholder="Deluxe / Suite" required></div>
          <div class="srv-field"><label>Meal Plan</label><input type="text" name="meal_plan" placeholder="MAP / CP"></div>
          <div class="srv-field"><label>Currency *</label><input type="text" name="currency" value="INR" maxlength="10" required></div>
          <div class="srv-field"><label>Season Start</label><input type="date" name="season_start"></div>
          <div class="srv-field"><label>Season End</label><input type="date" name="season_end"></div>
          <div class="srv-field"><label>Rate *</label><input type="number" step="0.01" min="0" name="rate" required></div>
          <div class="srv-field"><label>Extra Bed Rate</label><input type="number" step="0.01" min="0" name="extra_bed_rate" value="0"></div>
        </div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Save Price</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="editHotelPriceModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Edit Hotel Price</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form id="editHotelPriceForm" method="POST">
      @csrf
      @method('PUT')
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field">
            <label>Hotel *</label>
            <select name="hotel_id" id="ehpHotel" required>
              @foreach($hotels as $h)<option value="{{ $h->id }}">{{ $h->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field"><label>Room Type *</label><input type="text" name="room_type" id="ehpRoom" required></div>
          <div class="srv-field"><label>Meal Plan</label><input type="text" name="meal_plan" id="ehpMeal"></div>
          <div class="srv-field"><label>Currency *</label><input type="text" name="currency" id="ehpCurrency" maxlength="10" required></div>
          <div class="srv-field"><label>Season Start</label><input type="date" name="season_start" id="ehpStart"></div>
          <div class="srv-field"><label>Season End</label><input type="date" name="season_end" id="ehpEnd"></div>
          <div class="srv-field"><label>Rate *</label><input type="number" step="0.01" min="0" name="rate" id="ehpRate" required></div>
          <div class="srv-field"><label>Extra Bed Rate</label><input type="number" step="0.01" min="0" name="extra_bed_rate" id="ehpExtra"></div>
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
function openEditHotelPrice(d) {
  document.getElementById('editHotelPriceForm').action = d.action;
  document.getElementById('ehpHotel').value = d.hotel_id;
  document.getElementById('ehpRoom').value = d.room_type;
  document.getElementById('ehpMeal').value = d.meal_plan;
  document.getElementById('ehpCurrency').value = d.currency;
  document.getElementById('ehpStart').value = d.season_start;
  document.getElementById('ehpEnd').value = d.season_end;
  document.getElementById('ehpRate').value = d.rate;
  document.getElementById('ehpExtra').value = d.extra_bed_rate;
  document.getElementById('editHotelPriceModal').classList.add('open');
}
</script>
@endpush
