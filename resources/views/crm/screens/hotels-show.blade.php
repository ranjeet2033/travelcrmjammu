@extends('layouts.travelcrm')

@section('title', (($hotel->name ?? 'Hotel') . ' | Hotel Details'))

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
  $h = $hotel ?? null;
  $recentBookings = $recentBookings ?? collect();
@endphp
<div class="dt-page">
  <div class="dt-topbar">
    <div style="display:flex;align-items:center;gap:12px;">
      <a href="{{ route('crm.services.hotels') }}" style="font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">&larr; {{ $h?->name ?? 'Hotel Details' }}</a>
      @if($h && $h->star_rating)
        <span class="dt-badge">{{ $h->star_rating }} Star</span>
      @endif
      @if($h)
        <span class="dt-badge" style="{{ $h->is_active ? 'background:#f0fdf4;color:#16a34a;' : 'background:#f1f5f9;color:#64748b;' }}">{{ $h->is_active ? 'Active' : 'Inactive' }}</span>
      @endif
    </div>
    <a href="{{ route('crm.services.hotel-prices', ['hotel_id' => $h?->id]) }}" style="padding:7px 14px;border-radius:6px;background:#2563eb;color:#fff;font-size:12.5px;font-weight:600;text-decoration:none;">Manage Rate Cards</a>
  </div>

  @if($h)
    <div class="dt-wrap">
      <div class="dt-grid">
        <div>
          <div class="dt-card">
            <h3 style="margin:0 0 12px;font-size:15px;font-weight:700;">Hotel Profile</h3>
            <div style="display:grid;gap:8px;font-size:13px;">
              <div><span style="color:#64748b;">Destination:</span> <strong>{{ $h->destination?->name ?: '—' }}</strong></div>
              <div><span style="color:#64748b;">City:</span> {{ $h->city ?: '—' }}</div>
              <div>
                <span style="color:#64748b;">Supplier:</span>
                @if($h->supplier)
                  <a href="{{ route('crm.suppliers.show', $h->supplier) }}" style="color:#0284c7;font-weight:600;text-decoration:none;">{{ $h->supplier->name }}</a>
                @else
                  Direct
                @endif
              </div>
              <div><span style="color:#64748b;">Meal Plan:</span> {{ $h->meal_plan ?: '—' }}</div>
              <div><span style="color:#64748b;">Phone:</span> {{ $h->phone ?: '—' }}</div>
              <div><span style="color:#64748b;">Email:</span> {{ $h->email ?: '—' }}</div>
              <div><span style="color:#64748b;">Address:</span> {{ $h->address ?: '—' }}</div>
            </div>
          </div>
        </div>

        <div>
          <div class="dt-card">
            <h3 style="margin:0;font-size:15px;font-weight:700;">Room Rate Cards ({{ $h->prices->count() }})</h3>
            <table class="dt-table">
              <thead><tr><th>Room Type</th><th>Meal Plan</th><th>Season</th><th>Rate</th><th>Extra Bed</th></tr></thead>
              <tbody>
                @forelse($h->prices as $pr)
                  <tr>
                    <td style="font-weight:600;">{{ $pr->room_type }}</td>
                    <td>{{ $pr->meal_plan ?: '—' }}</td>
                    <td>{{ optional($pr->season_start)->format('d M Y') ?? 'Any' }} – {{ optional($pr->season_end)->format('d M Y') ?? 'Any' }}</td>
                    <td style="font-weight:700;color:#1d4ed8;">{{ $pr->currency }} {{ number_format((float) $pr->rate, 2) }}</td>
                    <td>{{ $pr->currency }} {{ number_format((float) $pr->extra_bed_rate, 2) }}</td>
                  </tr>
                @empty
                  <tr><td colspan="5" style="text-align:center;color:#64748b;padding:18px;">No room rates configured for this hotel yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="dt-card">
            <h3 style="margin:0;font-size:15px;font-weight:700;">Recent Hotel Bookings ({{ $recentBookings->count() }})</h3>
            <table class="dt-table">
              <thead><tr><th>Booking</th><th>Trip</th><th>Check-in / Out</th><th>Status</th></tr></thead>
              <tbody>
                @forelse($recentBookings as $bk)
                  <tr>
                    <td><a href="{{ route('crm.bookings.show', $bk) }}" style="font-weight:600;color:#0284c7;text-decoration:none;">{{ $bk->booking_code ?: '#' . $bk->id }} - {{ $bk->service_name }}</a></td>
                    <td>@if($bk->trip)<a href="{{ route('crm.trips.show', $bk->trip) }}" style="color:#0284c7;">{{ $bk->trip->trip_code }}</a>@else — @endif</td>
                    <td>{{ optional($bk->check_in_date)->format('d M') ?? '—' }} – {{ optional($bk->check_out_date)->format('d M') ?? '—' }}</td>
                    <td><span class="dt-badge">{{ ucfirst($bk->status) }}</span></td>
                  </tr>
                @empty
                  <tr><td colspan="4" style="text-align:center;color:#64748b;padding:18px;">No recent bookings matched this hotel.</td></tr>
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
