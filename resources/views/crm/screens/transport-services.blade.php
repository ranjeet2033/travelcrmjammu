@extends('layouts.travelcrm')

@section('title', 'Transport Services')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@include('crm.partials.services-styles')
@endpush

@section('content')
@php
  $services = $services ?? collect();
  $search = $search ?? '';
  $suppliers = $suppliers ?? collect();
  $destinations = $destinations ?? collect();
  $cabTypes = $cabTypes ?? collect();
@endphp
<div class="srv-shell">
  @include('crm.partials.services-sidebar', ['active' => 'transport'])

  <main class="srv-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif

    <div class="srv-header">
      <h1 class="srv-title">Transport Services</h1>
      <div class="srv-toolbar">
        <form method="GET" action="{{ route('crm.services.transport') }}" class="srv-search-box">
          <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
          <input type="text" name="q" value="{{ $search }}" placeholder="Search transport services...">
        </form>
        <button type="button" class="srv-btn-blue" onclick="document.getElementById('addTransportModal').classList.add('open')">+ Add Transport</button>
      </div>
    </div>

    <div class="srv-subbar">
      <div>Showing {{ $services->count() ? '1 - ' . $services->count() : '0' }} of {{ $services->count() }} Items</div>
      <a href="{{ route('crm.services.transport-prices') }}" class="srv-btn-outline">Manage Transport Prices &rarr;</a>
    </div>

    <div class="srv-card">
      <table class="srv-table">
        <thead>
          <tr>
            <th>Service Title</th>
            <th>Destination</th>
            <th>Cab Type</th>
            <th>Capacity</th>
            <th>Supplier</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($services as $srv)
            <tr>
              <td>
                <div style="font-weight:600;color:#0f172a;">{{ $srv->title }}</div>
                @if($srv->description)<div class="srv-sub">{{ Str::limit($srv->description, 55) }}</div>@endif
              </td>
              <td>{{ $srv->destination?->name ?: '—' }}</td>
              <td>{{ $srv->cabType?->name ?: '—' }}</td>
              <td>{{ $srv->capacity }} Pax</td>
              <td>{{ $srv->supplier?->name ?: 'Direct' }}</td>
              <td><span class="{{ $srv->is_active ? 'srv-badge-on' : 'srv-badge-off' }}">{{ $srv->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $payload = [
                    'action' => route('crm.services.transport.update', $srv),
                    'title' => $srv->title,
                    'destination_id' => $srv->destination_id,
                    'supplier_id' => $srv->supplier_id,
                    'cab_type_id' => $srv->cab_type_id,
                    'capacity' => $srv->capacity,
                    'description' => $srv->description ?? '',
                    'is_active' => (bool) $srv->is_active,
                  ];
                @endphp
                <button type="button" class="srv-btn-outline" data-payload="{{ json_encode($payload) }}" onclick="openEditTransport(JSON.parse(this.dataset.payload))">Edit</button>
                <form method="POST" action="{{ route('crm.services.transport.destroy', $srv) }}" style="display:inline;" onsubmit="return confirm('Delete this transport service?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="srv-btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;padding:36px;color:#64748b;">No transport services found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<div id="addTransportModal" class="srv-modal-backdrop{{ request()->routeIs('travelcrm.create.*') && ! session('success') && ! $errors->any() ? ' open' : '' }}">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Add Transport Service</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.services.transport.store') }}">
      @csrf
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field"><label>Title *</label><input type="text" name="title" placeholder="Innova Crysta Full Day" required></div>
          <div class="srv-field"><label>Capacity (Pax)</label><input type="number" min="1" name="capacity" value="4"></div>
          <div class="srv-field">
            <label>Destination</label>
            <select name="destination_id">
              <option value="">Select Destination</option>
              @foreach($destinations as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field">
            <label>Cab Type</label>
            <select name="cab_type_id">
              <option value="">Select Cab Type</option>
              @foreach($cabTypes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field">
            <label>Supplier</label>
            <select name="supplier_id">
              <option value="">Direct / None</option>
              @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
            </select>
          </div>
        </div>
        <div class="srv-field"><label>Description</label><textarea name="description" rows="2"></textarea></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Save Transport</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="editTransportModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Edit Transport Service</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form id="editTransportForm" method="POST">
      @csrf
      @method('PUT')
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field"><label>Title *</label><input type="text" name="title" id="etTitle" required></div>
          <div class="srv-field"><label>Capacity (Pax)</label><input type="number" min="1" name="capacity" id="etCap"></div>
          <div class="srv-field">
            <label>Destination</label>
            <select name="destination_id" id="etDest">
              <option value="">Select Destination</option>
              @foreach($destinations as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field">
            <label>Cab Type</label>
            <select name="cab_type_id" id="etCab">
              <option value="">Select Cab Type</option>
              @foreach($cabTypes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field">
            <label>Supplier</label>
            <select name="supplier_id" id="etSup">
              <option value="">Direct / None</option>
              @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
            </select>
          </div>
        </div>
        <div class="srv-field"><label>Description</label><textarea name="description" id="etDesc" rows="2"></textarea></div>
        <div class="srv-field"><label><input type="checkbox" name="is_active" value="1" id="etActive" style="width:auto;margin-right:6px;"> Active</label></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Update Transport</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openEditTransport(d) {
  document.getElementById('editTransportForm').action = d.action;
  document.getElementById('etTitle').value = d.title;
  document.getElementById('etCap').value = d.capacity || 4;
  document.getElementById('etDest').value = d.destination_id || '';
  document.getElementById('etCab').value = d.cab_type_id || '';
  document.getElementById('etSup').value = d.supplier_id || '';
  document.getElementById('etDesc').value = d.description;
  document.getElementById('etActive').checked = d.is_active;
  document.getElementById('editTransportModal').classList.add('open');
}
</script>
@endpush
