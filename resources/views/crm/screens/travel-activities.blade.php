@extends('layouts.travelcrm')

@section('title', 'Travel Activities')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@include('crm.partials.services-styles')
@endpush

@section('content')
@php
  $activities = $activities ?? collect();
  $search = $search ?? '';
  $suppliers = $suppliers ?? collect();
  $destinations = $destinations ?? collect();
@endphp
<div class="srv-shell">
  @include('crm.partials.services-sidebar', ['active' => 'activities'])

  <main class="srv-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif

    <div class="srv-header">
      <h1 class="srv-title">Travel Activities</h1>
      <div class="srv-toolbar">
        <form method="GET" action="{{ route('crm.services.activities') }}" class="srv-search-box">
          <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
          <input type="text" name="q" value="{{ $search }}" placeholder="Search activities...">
        </form>
        <button type="button" class="srv-btn-blue" onclick="document.getElementById('addActivityModal').classList.add('open')">+ Add Activity</button>
      </div>
    </div>

    <div class="srv-subbar">
      <div>Showing {{ $activities->count() ? '1 - ' . $activities->count() : '0' }} of {{ $activities->count() }} Items</div>
      <a href="{{ route('crm.services.activity-prices') }}" class="srv-btn-outline">Manage Activity Prices &rarr;</a>
    </div>

    <div class="srv-card">
      <table class="srv-table">
        <thead>
          <tr>
            <th>Activity Title</th>
            <th>Destination</th>
            <th>Duration</th>
            <th>Supplier</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($activities as $act)
            <tr>
              <td>
                <div style="font-weight:600;color:#0f172a;">{{ $act->title }}</div>
                @if($act->description)<div class="srv-sub">{{ Str::limit($act->description, 55) }}</div>@endif
              </td>
              <td>{{ $act->destination?->name ?: '—' }}</td>
              <td>{{ $act->duration ?: '—' }}</td>
              <td>{{ $act->supplier?->name ?: 'Direct' }}</td>
              <td><span class="{{ $act->is_active ? 'srv-badge-on' : 'srv-badge-off' }}">{{ $act->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $payload = [
                    'action' => route('crm.services.activities.update', $act),
                    'title' => $act->title,
                    'destination_id' => $act->destination_id,
                    'supplier_id' => $act->supplier_id,
                    'duration' => $act->duration ?? '',
                    'description' => $act->description ?? '',
                    'is_active' => (bool) $act->is_active,
                  ];
                @endphp
                <button type="button" class="srv-btn-outline" data-payload="{{ json_encode($payload) }}" onclick="openEditActivity(JSON.parse(this.dataset.payload))">Edit</button>
                <form method="POST" action="{{ route('crm.services.activities.destroy', $act) }}" style="display:inline;" onsubmit="return confirm('Delete this activity?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="srv-btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;padding:36px;color:#64748b;">No activities found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<div id="addActivityModal" class="srv-modal-backdrop{{ request()->routeIs('travelcrm.create.*') && ! session('success') && ! $errors->any() ? ' open' : '' }}">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Add Activity</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.services.activities.store') }}">
      @csrf
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field"><label>Title *</label><input type="text" name="title" placeholder="Gondola Ride Phase 1" required></div>
          <div class="srv-field"><label>Duration</label><input type="text" name="duration" placeholder="e.g. 2 Hours"></div>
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
        </div>
        <div class="srv-field"><label>Description</label><textarea name="description" rows="2"></textarea></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Save Activity</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div id="editActivityModal" class="srv-modal-backdrop">
  <div class="srv-modal">
    <div class="srv-modal-hd">
      <h3>Edit Activity</h3>
      <button type="button" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form id="editActivityForm" method="POST">
      @csrf
      @method('PUT')
      <div class="srv-modal-bd">
        <div class="srv-form-grid">
          <div class="srv-field"><label>Title *</label><input type="text" name="title" id="eaTitle" required></div>
          <div class="srv-field"><label>Duration</label><input type="text" name="duration" id="eaDur"></div>
          <div class="srv-field">
            <label>Destination</label>
            <select name="destination_id" id="eaDest">
              <option value="">Select Destination</option>
              @foreach($destinations as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
            </select>
          </div>
          <div class="srv-field">
            <label>Supplier</label>
            <select name="supplier_id" id="eaSup">
              <option value="">Direct / None</option>
              @foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
            </select>
          </div>
        </div>
        <div class="srv-field"><label>Description</label><textarea name="description" id="eaDesc" rows="2"></textarea></div>
        <div class="srv-field"><label><input type="checkbox" name="is_active" value="1" id="eaActive" style="width:auto;margin-right:6px;"> Active</label></div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="srv-btn-blue">Update Activity</button>
          <button type="button" class="srv-btn-outline" onclick="this.closest('.srv-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openEditActivity(d) {
  document.getElementById('editActivityForm').action = d.action;
  document.getElementById('eaTitle').value = d.title;
  document.getElementById('eaDur').value = d.duration;
  document.getElementById('eaDest').value = d.destination_id || '';
  document.getElementById('eaSup').value = d.supplier_id || '';
  document.getElementById('eaDesc').value = d.description;
  document.getElementById('eaActive').checked = d.is_active;
  document.getElementById('editActivityModal').classList.add('open');
}
</script>
@endpush
