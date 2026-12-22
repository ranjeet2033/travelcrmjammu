@extends('layouts.travelcrm')

@section('title', ((($quote ?? null)?->title ?? 'Package Proposal') . ' | JustGroup'))

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .pr-page { min-height: calc(100vh - 96px); background: #f1f5f9; padding: 20px 16px 56px; }
  .pr-actions { max-width: 940px; margin: 0 auto 16px; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
  .pr-sheet { max-width: 940px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 10px 30px rgba(15,23,42,.08); }
  .pr-hero { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%); color: #fff; padding: 30px 34px; }
  .pr-hero-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
  .pr-brand-row { display: flex; align-items: center; gap: 10px; }
  .pr-status-pill { display: inline-flex; align-items: center; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; letter-spacing: .03em; background: rgba(255,255,255,.16); color: #fff; border: 1px solid rgba(255,255,255,.28); }
  .pr-body { padding: 28px 34px; }
  .pr-meta-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 22px; }
  .pr-meta-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 13px 15px; }
  .pr-meta-box.is-price { background: #eff6ff; border-color: #bfdbfe; }
  .pr-meta-lbl { font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
  .pr-meta-val { font-size: 15px; font-weight: 700; color: #0f172a; margin-top: 4px; }
  .pr-glance { display: flex; flex-wrap: wrap; gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 16px; margin-bottom: 24px; font-size: 12.5px; color: #334155; }
  .pr-day-card { display: grid; grid-template-columns: 44px minmax(0, 1fr); gap: 14px; background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 18px; margin-bottom: 14px; }
  .pr-day-num { width: 44px; height: 44px; border-radius: 10px; background: #eff6ff; color: #1d4ed8; font-weight: 800; font-size: 14px; display: flex; align-items: center; justify-content: center; border: 1px solid #bfdbfe; }
  .pr-pill { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 999px; background: #f1f5f9; color: #1e293b; font-size: 11.5px; font-weight: 600; margin-right: 6px; margin-top: 8px; }
  .pr-pill.is-hotel { background: #eff6ff; color: #1d4ed8; }
  .pr-pill.is-meal { background: #fef3c7; color: #92400e; }
  .pr-pill.is-cab { background: #ecfdf5; color: #047857; }
  .pr-pill.is-act { background: #f3e8ff; color: #6d28d9; }
  .pr-inc-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-top: 24px; }
  .pr-inc-box { border-radius: 10px; padding: 16px 18px; }
  .pr-inc-box.is-in { background: #f0fdf4; border: 1px solid #bbf7d0; }
  .pr-inc-box.is-ex { background: #fef2f2; border: 1px solid #fecaca; }
  .pr-foot { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 16px 34px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; font-size: 12px; color: #64748b; }
  .pr-btn { display: inline-flex; align-items: center; gap: 6px; height: 36px; padding: 0 14px; border-radius: 6px; background: #2563eb; color: #fff; font-size: 13px; font-weight: 600; border: 0; cursor: pointer; text-decoration: none; }
  .pr-btn-green { display: inline-flex; align-items: center; gap: 6px; height: 36px; padding: 0 14px; border-radius: 6px; background: #16a34a; color: #fff; font-size: 13px; font-weight: 600; border: 0; cursor: pointer; }
  .pr-btn-outline { display: inline-flex; align-items: center; gap: 6px; height: 36px; padding: 0 14px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; }
  @media (max-width: 720px) {
    .pr-meta-grid, .pr-inc-grid { grid-template-columns: 1fr; }
    .pr-body, .pr-hero, .pr-foot { padding: 18px; }
    .pr-day-card { grid-template-columns: 1fr; }
  }
  @media print { .appbar, .basefoot, .pr-actions { display: none !important; } .pr-page { padding: 0; background: #fff; } .pr-sheet { box-shadow: none; border: 0; } }
</style>
@endpush

@section('content')
@php
  $quote = $quote ?? null;
  $organization = $organization ?? null;
  $trip = $quote?->trip;
  $itinerary = is_array($quote?->itinerary) ? $quote->itinerary : [];
  $days = $itinerary['days'] ?? [];
  $orgName = $organization?->name ?: 'JustGroup Holidays Pvt. Ltd.';
  $orgPhone = $organization?->phone ?: '+91-94191-00100';
  $orgEmail = $organization?->email ?: 'hello@justgroup.in';
  $orgAddress = $organization?->address ?: 'Residency Road, Jammu';

  $hotelsUsed = collect($days)->pluck('hotel')->filter()->unique()->values();
  $cabsUsed = collect($days)->pluck('transport')->filter()->unique()->values();
@endphp

<div class="pr-page">
  <div class="pr-actions">
    <a href="{{ route('crm.trips.quotes') }}" class="pr-btn-outline">&larr; Back to Packages &amp; Quotes</a>
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
      @if($quote)
        <a href="{{ route('crm.trips.quotes.edit-itinerary', $quote) }}" class="pr-btn-outline">Edit Itinerary</a>
        <button type="button" class="pr-btn-outline" onclick="copyProposalLink(this)">Copy Link</button>
        @if($quote->status !== 'accepted')
          <form method="POST" action="{{ route('crm.trips.quotes.status', $quote) }}" style="margin:0;">
            @csrf
            <input type="hidden" name="status" value="accepted">
            <button type="submit" class="pr-btn-green">&#10003; Accept Quote</button>
          </form>
        @endif
      @endif
      <button type="button" class="pr-btn" onclick="window.print()">Print / Save PDF</button>
    </div>
  </div>

  @if(session('status'))
    <div style="max-width:940px;margin:0 auto 14px;padding:10px 14px;border-radius:8px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:13px;">
      {{ session('status') }}
    </div>
  @endif

  <div class="pr-sheet">
    <div class="pr-hero">
      <div class="pr-hero-top">
        <div class="pr-brand-row">
          <svg width="32" height="32" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect width="32" height="32" rx="8" fill="#ffffff" fill-opacity="0.16"/>
            <path d="M18 8v10.5a4.5 4.5 0 0 1-9 0h3a1.5 1.5 0 0 0 3 0V8h3Zm6 8.5c0 4.14-3.36 7.5-7.5 7.5H15v-3h1.5a4.5 4.5 0 0 0 4.5-4.5V14h3v2.5Z" fill="#fff"/>
          </svg>
          <div>
            <div style="font-size:14px;font-weight:700;color:#fff;">{{ $orgName }}</div>
            <div style="font-size:11.5px;color:#bfdbfe;">{{ $orgPhone }} &bull; {{ $orgEmail }}</div>
          </div>
        </div>
        @if($quote)
          <div style="display:flex;gap:8px;align-items:center;">
            <span class="pr-status-pill">{{ $quote->quote_code }}</span>
            <span class="pr-status-pill" style="{{ $quote->status === 'accepted' ? 'background:#16a34a;border-color:#22c55e;' : '' }}">{{ ucfirst($quote->status) }}</span>
          </div>
        @endif
      </div>

      <h1 style="margin:0 0 8px;font-size:26px;font-weight:800;line-height:1.25;">{{ $quote?->title ?? 'Holiday Package Proposal' }}</h1>
      <div style="font-size:13.5px;color:#e2e8f0;">
        Prepared exclusively for <strong>{{ $trip?->guest_name ?? 'Valued Guest' }}</strong>
        @if($trip?->trip_code) &bull; Trip #{{ $trip->trip_code }} @endif
        @if($quote?->valid_until) &bull; Valid until {{ $quote->valid_until->format('d M, Y') }} @endif
      </div>
    </div>

    <div class="pr-body">
      <div class="pr-meta-grid">
        <div class="pr-meta-box">
          <div class="pr-meta-lbl">Destination</div>
          <div class="pr-meta-val">{{ $trip?->destination ?: 'Custom' }}</div>
        </div>
        <div class="pr-meta-box">
          <div class="pr-meta-lbl">Duration</div>
          <div class="pr-meta-val">{{ ($trip?->nights ?? max(0, count($days) - 1)) }} Nights / {{ ($trip?->nights ?? max(0, count($days) - 1)) + 1 }} Days</div>
        </div>
        <div class="pr-meta-box">
          <div class="pr-meta-lbl">Travelers</div>
          <div class="pr-meta-val">{{ ($trip?->adults ?? 2) }} Adults{{ ($trip?->children ?? 0) > 0 ? ', ' . $trip->children . ' Child' : '' }}</div>
        </div>
        <div class="pr-meta-box is-price">
          <div class="pr-meta-lbl" style="color:#1d4ed8;">Total Package Cost</div>
          <div class="pr-meta-val" style="color:#1d4ed8;font-size:18px;">INR {{ number_format((float) ($quote?->total_amount ?? 0), 0) }}</div>
        </div>
      </div>

      @if($hotelsUsed->isNotEmpty() || $cabsUsed->isNotEmpty() || $trip?->start_date)
        <div class="pr-glance">
          @if($trip?->start_date)
            <div><strong>Travel Date:</strong> {{ $trip->start_date->format('d M, Y') }}</div>
          @endif
          @if($hotelsUsed->isNotEmpty())
            <div><strong>Stays:</strong> {{ $hotelsUsed->implode(', ') }}</div>
          @endif
          @if($cabsUsed->isNotEmpty())
            <div><strong>Transport:</strong> {{ $cabsUsed->implode(', ') }}</div>
          @endif
        </div>
      @endif

      <h2 style="margin:0 0 14px;font-size:18px;font-weight:700;color:#0f172a;">Day-by-Day Itinerary</h2>
      @forelse($days as $day)
        <div class="pr-day-card">
          <div class="pr-day-num">{{ str_pad((string) ($day['day'] ?? $loop->iteration), 2, '0', STR_PAD_LEFT) }}</div>
          <div>
            <div style="font-weight:700;font-size:15px;color:#0f172a;">{{ $day['title'] ?: ('Day ' . ($day['day'] ?? $loop->iteration) . ' Schedule') }}</div>
            @if(!empty($day['description']))
              <div style="font-size:13.5px;color:#475569;margin-top:5px;line-height:1.6;">{{ $day['description'] }}</div>
            @endif
            <div>
              @if(!empty($day['hotel']))<span class="pr-pill is-hotel">&#127976; {{ $day['hotel'] }}</span>@endif
              @if(!empty($day['meal_plan']))<span class="pr-pill is-meal">&#127869; {{ $day['meal_plan'] }}</span>@endif
              @if(!empty($day['transport']))<span class="pr-pill is-cab">&#128663; {{ $day['transport'] }}</span>@endif
              @if(!empty($day['activity']))<span class="pr-pill is-act">&#127915; {{ $day['activity'] }}</span>@endif
            </div>
          </div>
        </div>
      @empty
        <div style="padding:20px;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:10px;color:#64748b;font-size:13px;margin-bottom:20px;">
          No day-by-day schedule added yet. Click <strong>Edit Itinerary</strong> to build the schedule.
        </div>
      @endforelse

      @if(!empty($itinerary['inclusions']) || !empty($itinerary['exclusions']))
        <div class="pr-inc-grid">
          @if(!empty($itinerary['inclusions']))
            <div class="pr-inc-box is-in">
              <h3 style="margin:0 0 10px;font-size:14.5px;font-weight:700;color:#15803d;">&#10003; Package Inclusions</h3>
              <ul style="margin:0;padding-left:18px;font-size:13px;color:#1e293b;line-height:1.7;">
                @foreach(array_filter(array_map('trim', explode("\n", $itinerary['inclusions']))) as $inc)
                  <li>{{ $inc }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          @if(!empty($itinerary['exclusions']))
            <div class="pr-inc-box is-ex">
              <h3 style="margin:0 0 10px;font-size:14.5px;font-weight:700;color:#b91c1c;">&#10005; Package Exclusions</h3>
              <ul style="margin:0;padding-left:18px;font-size:13px;color:#1e293b;line-height:1.7;">
                @foreach(array_filter(array_map('trim', explode("\n", $itinerary['exclusions']))) as $exc)
                  <li>{{ $exc }}</li>
                @endforeach
              </ul>
            </div>
          @endif
        </div>
      @endif
    </div>

    <div class="pr-foot">
      <div><strong>{{ $orgName }}</strong> &bull; {{ $orgAddress }}</div>
      <div>For bookings &amp; assistance: {{ $orgPhone }} &bull; {{ $orgEmail }}</div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function copyProposalLink(btn) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(window.location.href).then(function () {
      const orig = btn.textContent;
      btn.textContent = 'Copied!';
      setTimeout(function () { btn.textContent = orig; }, 2000);
    });
  }
}
</script>
@endpush
