@extends('layouts.travelcrm')

@section('title', (($supplier->name ?? 'Supplier') . ' | Supplier Details'))

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .dt-page { min-height: calc(100vh - 96px); background: #f8fafc; }
  .dt-topbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 28px; background: #fff; border-bottom: 1px solid #e2e8f0; }
  .dt-wrap { max-width: 1200px; margin: 22px auto 48px; padding: 0 20px; }
  .dt-grid { display: grid; grid-template-columns: 330px minmax(0, 1fr); gap: 20px; align-items: start; }
  @media (max-width: 900px) { .dt-grid { grid-template-columns: 1fr; } }
  .dt-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px; margin-bottom: 16px; box-shadow: 0 1px 3px rgba(15,23,42,.04); }
  .dt-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; background: #eff6ff; color: #1d4ed8; }
  .dt-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 13px; }
  .dt-table th { text-align: left; padding: 8px 10px; font-size: 12px; color: #475569; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .dt-table td { padding: 10px; border-bottom: 1px solid #f1f5f9; }
</style>
@endpush

@section('content')
@php
  $s = $supplier ?? null;
  $backRoutes = [
    'tour_package' => 'crm.suppliers.tour-package',
    'transport' => 'crm.suppliers.transport',
    'activity' => 'crm.suppliers.activity',
    'hotel' => 'crm.suppliers.hotel',
    'visa' => 'crm.suppliers.visa',
  ];
  $backRoute = $s ? ($backRoutes[$s->category] ?? 'crm.suppliers.tour-package') : 'crm.suppliers.tour-package';
@endphp
<div class="dt-page">
  <div class="dt-topbar">
    <div style="display:flex;align-items:center;gap:12px;">
      <a href="{{ route($backRoute) }}" style="font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">&larr; {{ $s?->name ?? 'Supplier Details' }}</a>
      @if($s)
        <span class="dt-badge">{{ ucwords(str_replace('_', ' ', $s->category)) }}</span>
        <span class="dt-badge" style="{{ $s->is_active ? 'background:#f0fdf4;color:#16a34a;' : 'background:#f1f5f9;color:#64748b;' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span>
      @endif
    </div>
    <a href="{{ route($backRoute) }}" style="padding:7px 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#334155;font-size:12.5px;font-weight:600;text-decoration:none;">Back to List</a>
  </div>

  @if($s)
    <div class="dt-wrap">
      <div class="dt-grid">
        <div>
          <div class="dt-card">
            <h3 style="margin:0 0 12px;font-size:15px;font-weight:700;">Supplier Profile</h3>
            <div style="display:grid;gap:8px;font-size:13px;">
              <div><span style="color:#64748b;">Contact Person:</span> <strong>{{ $s->contact_person ?: '—' }}</strong></div>
              <div><span style="color:#64748b;">Phone:</span> {{ $s->phone ?: '—' }}</div>
              <div><span style="color:#64748b;">Email:</span> {{ $s->email ?: '—' }}</div>
              <div><span style="color:#64748b;">City:</span> {{ $s->city ?: '—' }}</div>
              <div><span style="color:#64748b;">GST Number:</span> {{ $s->gst_number ?: '—' }}</div>
              <div><span style="color:#64748b;">Address:</span> {{ $s->address ?: '—' }}</div>
            </div>
          </div>

          <div class="dt-card">
            <h3 style="margin:0 0 10px;font-size:15px;font-weight:700;">Summary</h3>
            <div style="display:grid;gap:8px;font-size:13px;">
              <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Hotels Linked:</span><strong>{{ $s->hotels->count() }}</strong></div>
              <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Transport Services:</span><strong>{{ $s->transportServices->count() }}</strong></div>
              <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Activities:</span><strong>{{ $s->travelActivities->count() }}</strong></div>
              <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Visas:</span><strong>{{ $s->visas->count() }}</strong></div>
              <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Bookings:</span><strong>{{ $s->bookings->count() }}</strong></div>
            </div>
          </div>
        </div>

        <div>
          <div class="dt-card">
            <h3 style="margin:0;font-size:15px;font-weight:700;">Linked Services</h3>
            <table class="dt-table">
              <thead><tr><th>Type</th><th>Service</th><th>Destination / Details</th><th>Status</th></tr></thead>
              <tbody>
                @foreach($s->hotels as $h)
                  <tr>
                    <td>Hotel</td>
                    <td><a href="{{ route('crm.services.hotels.show', $h) }}" style="font-weight:600;color:#0284c7;text-decoration:none;">{{ $h->name }}</a></td>
                    <td>{{ $h->destination?->name ?: $h->city ?: '—' }}</td>
                    <td>{{ $h->is_active ? 'Active' : 'Inactive' }}</td>
                  </tr>
                @endforeach
                @foreach($s->transportServices as $tr)
                  <tr>
                    <td>Transport</td>
                    <td><strong>{{ $tr->title }}</strong></td>
                    <td>{{ $tr->destination?->name ?: '—' }} ({{ $tr->capacity }} Pax)</td>
                    <td>{{ $tr->is_active ? 'Active' : 'Inactive' }}</td>
                  </tr>
                @endforeach
                @foreach($s->travelActivities as $act)
                  <tr>
                    <td>Activity</td>
                    <td><strong>{{ $act->title }}</strong></td>
                    <td>{{ $act->destination?->name ?: '—' }} {{ $act->duration ? '• ' . $act->duration : '' }}</td>
                    <td>{{ $act->is_active ? 'Active' : 'Inactive' }}</td>
                  </tr>
                @endforeach
                @foreach($s->visas as $v)
                  <tr>
                    <td>Visa</td>
                    <td><strong>{{ $v->country }} - {{ $v->visa_type }}</strong></td>
                    <td>{{ $v->currency }} {{ number_format((float) $v->rate, 0) }}</td>
                    <td>{{ $v->is_active ? 'Active' : 'Inactive' }}</td>
                  </tr>
                @endforeach
                @if($s->hotels->isEmpty() && $s->transportServices->isEmpty() && $s->travelActivities->isEmpty() && $s->visas->isEmpty())
                  <tr><td colspan="4" style="text-align:center;color:#64748b;padding:18px;">No services linked to this supplier yet.</td></tr>
                @endif
              </tbody>
            </table>
          </div>

          <div class="dt-card">
            <h3 style="margin:0;font-size:15px;font-weight:700;">Recent Bookings ({{ $s->bookings->count() }})</h3>
            <table class="dt-table">
              <thead><tr><th>Booking</th><th>Trip</th><th>Amount</th><th>Status</th></tr></thead>
              <tbody>
                @forelse($s->bookings as $bk)
                  <tr>
                    <td><a href="{{ route('crm.bookings.show', $bk) }}" style="font-weight:600;color:#0284c7;text-decoration:none;">{{ $bk->booking_code ?: '#' . $bk->id }} - {{ $bk->service_name }}</a></td>
                    <td>@if($bk->trip)<a href="{{ route('crm.trips.show', $bk->trip) }}" style="color:#0284c7;">{{ $bk->trip->trip_code }}</a>@else — @endif</td>
                    <td>INR {{ number_format((float) $bk->amount, 0) }}</td>
                    <td><span class="dt-badge">{{ ucfirst($bk->status) }}</span></td>
                  </tr>
                @empty
                  <tr><td colspan="4" style="text-align:center;color:#64748b;padding:18px;">No bookings recorded for this supplier.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  @endif
</div>
@endsection
