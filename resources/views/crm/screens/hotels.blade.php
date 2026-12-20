@extends('layouts.travelcrm')

@section('title', 'Hotels')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@include('crm.partials.services-styles')
@endpush

@section('content')
@php
  $hotels = $hotels ?? collect();
  $search = $search ?? '';
  $destinationId = $destinationId ?? '';
  $suppliers = $suppliers ?? collect();
  $destinations = $destinations ?? collect();
@endphp
<div class="srv-shell">
  @include('crm.partials.services-sidebar', ['active' => 'hotels'])

  <main class="srv-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ $errors->first() }}</div>
    @endif

    <div class="srv-header">
      <h1 class="srv-title">Hotels</h1>
      <div class="srv-toolbar">
        <form method="GET" action="{{ route('crm.services.hotels') }}" style="display:flex;gap:8px;align-items:center;">
          <div class="srv-search-box">
            <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
            <input type="text" name="q" value="{{ $search }}" placeholder="Search hotels, city, meal plan...">
          </div>
          <select name="destination_id" class="srv-select" onchange="this.form.submit()">
            <option value="">All Destinations</option>
            @foreach($destinations as $dest)
              <option value="{{ $dest->id }}" {{ (string) $destinationId === (string) $dest->id ? 'selected' : '' }}>{{ $dest->name }}</option>
            @endforeach
          </select>
        </form>
        <button type="button" class="srv-btn-blue" onclick="document.getElementById('addHotelModal').classList.add('open')">+ Add Hotel</button>
      </div>
    </div>

    <div class="srv-subbar">
      <div>Showing {{ $hotels->count() ? '1 - ' . $hotels->count() : '0' }} of {{ $hotels->count() }} Items</div>
      <a href="{{ route('crm.services.hotel-prices') }}" class="srv-btn-outline">Manage Hotel Prices &rarr;</a>
    </div>

    <div class="srv-card">
      <table class="srv-table">
        <thead>
          <tr>
            <th>Hotel Name</th>
            <th>Destination / City</th>
            <th>Supplier</th>
            <th>Meal Plan</th>
            <th>Contact</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($hotels as $hotel)
            <tr>
              <td>
                <a href="{{ route('crm.services.hotels.show', $hotel) }}" style="font-weight:600;color:#0284c7;text-decoration:none;">{{ $hotel->name }}</a>
                @if($hotel->star_rating)
                  <div class="srv-sub">{{ $hotel->star_rating }} Star</div>
                @endif
              </td>
              <td>
                <div>{{ $hotel->destination?->name ?: '—' }}</div>
                @if($hotel->city)<div class="srv-sub">{{ $hotel->city }}</div>@endif
              </td>
              <td>{{ $hotel->supplier?->name ?: 'Direct' }}</td>
              <td>{{ $hotel->meal_plan ?: '—' }}</td>
              <td>
                <div>{{ $hotel->phone ?: '—' }}</div>
                @if($hotel->email)<div class="srv-sub">{{ $hotel->email }}</div>@endif
              </td>
              <td><span class="{{ $hotel->is_active ? 'srv-badge-on' : 'srv-badge-off' }}">{{ $hotel->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $payload = [
                    'action' => route('crm.services.hotels.update', $hotel),
                    'name' => $hotel->name,
                    'destination_id' => $hotel->destination_id,
                    'supplier_id' => $hotel->supplier_id,
                    'star_rating' => $hotel->star_rating,
                    'city' => $hotel->city ?? '',
                    'address' => $hotel->address ?? '',
                    'meal_plan' => $hotel->meal_plan ?? '',
                    'phone' => $hotel->phone ?? '',
                    'email' => $hotel->email ?? '',
                    'is_active' => (bool) $hotel->is_active,
                  ];
                @endphp
                <button type="button" class="srv-btn-outline" data-payload="{{ json_encode($payload) }}" onclick="openEditHotel(JSON.parse(this.dataset.payload))">Edit</button>
                <form method="POST" action="{{ route('crm.services.hotels.destroy', $hotel) }}" style="display:inline;" onsubmit="return confirm('Delete this hotel?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="srv-btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;padding:36px;color:#64748b;">No hotels found. Click "+ Add Hotel" to create one.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<div id="addHotelModal" class="srv-modal-backdrop{{ request()->routeIs('travelcrm.create.*') && ! session('success') && ! $errors->any() ? ' open' : '' }}">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Add Hotel</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.services.hotels.store') }}">
      @csrf
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field"><label>Hotel Name *</label><input type="text" name="name" required></div>
          <div class="srv-field"><label>Star Rating (1-7)</label><input type="number" min="1" max="7" name="star_rating"></div>
          <div class="srv-field">
            <label>Destination</label>
            <select name="destination_id">
              <option value="">Select Destination</option>
              @foreach($destinations as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field">
            <label>Supplier</label>
            <select name="supplier_id">
              <option value="">Direct / None</option>
              @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field"><label>City</label><input type="text" name="city"></div>
          <div class="srv-field"><label>Default Meal Plan</label><input type="text" name="meal_plan" placeholder="e.g. MAP / CP / EPAI"></div>
          <div class="srv-field"><label>Phone</label><input type="text" name="phone"></div>
          <div class="srv-field"><label>Email</label><input type="email" name="email"></div>
        </div>
        <div class="srv-field"><label>Address</label><textarea name="address" rows="2"></textarea></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Save Hotel</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="editHotelModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Edit Hotel</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form id="editHotelForm" method="POST">
      @csrf
      @method('PUT')
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field"><label>Hotel Name *</label><input type="text" name="name" id="ehName" required></div>
          <div class="srv-field"><label>Star Rating (1-7)</label><input type="number" min="1" max="7" name="star_rating" id="ehStar"></div>
          <div class="srv-field">
            <label>Destination</label>
            <select name="destination_id" id="ehDest">
              <option value="">Select Destination</option>
              @foreach($destinations as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field">
            <label>Supplier</label>
            <select name="supplier_id" id="ehSupplier">
              <option value="">Direct / None</option>
              @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field"><label>City</label><input type="text" name="city" id="ehCity"></div>
          <div class="srv-field"><label>Default Meal Plan</label><input type="text" name="meal_plan" id="ehMeal"></div>
          <div class="srv-field"><label>Phone</label><input type="text" name="phone" id="ehPhone"></div>
          <div class="srv-field"><label>Email</label><input type="email" name="email" id="ehEmail"></div>
        </div>
        <div class="srv-field"><label>Address</label><textarea name="address" id="ehAddress" rows="2"></textarea></div>
        <div class="srv-field"><label><input type="checkbox" name="is_active" value="1" id="ehActive" style="width:auto;margin-right:6px;"> Active</label></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Update Hotel</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openEditHotel(d) {
  document.getElementById('editHotelForm').action = d.action;
  document.getElementById('ehName').value = d.name;
  document.getElementById('ehStar').value = d.star_rating || '';
  document.getElementById('ehDest').value = d.destination_id || '';
  document.getElementById('ehSupplier').value = d.supplier_id || '';
  document.getElementById('ehCity').value = d.city;
  document.getElementById('ehMeal').value = d.meal_plan;
  document.getElementById('ehPhone').value = d.phone;
  document.getElementById('ehEmail').value = d.email;
  document.getElementById('ehAddress').value = d.address;
  document.getElementById('ehActive').checked = d.is_active;
  document.getElementById('editHotelModal').classList.add('open');
}
</script>
@endpush
