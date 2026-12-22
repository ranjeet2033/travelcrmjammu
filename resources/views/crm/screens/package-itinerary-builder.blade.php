@extends('layouts.travelcrm')

@section('title', ((($quote ?? null) ? 'Edit Package & Itinerary' : 'Create Package & Itinerary')) . ' | JustGroup')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .pb-page { min-height: calc(100vh - 96px); background: #f8fafc; }
  .pb-topbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 28px; background: #fff; border-bottom: 1px solid #e2e8f0; }
  .pb-wrap { max-width: 1080px; margin: 22px auto 48px; padding: 0 20px; }
  .pb-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px 24px; margin-bottom: 18px; box-shadow: 0 1px 3px rgba(15,23,42,.04); }
  .pb-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
  .pb-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
  @media (max-width: 780px) { .pb-grid-2, .pb-grid-3 { grid-template-columns: 1fr; } .pb-wrap { padding: 0 12px; } .pb-topbar { padding: 12px 14px; } }
  .pb-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
  .pb-input, .pb-select, .pb-textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 10px; font-size: 13px; color: #0f172a; background: #fff; box-sizing: border-box; }
  .pb-input, .pb-select { height: 38px; padding: 0 10px; }
  .pb-day-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 14px; background: #f8fafc; }
  .pb-day-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
  .pb-day-badge { background: #2563eb; color: #fff; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 999px; }
  .pb-btn { display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 16px; border: 0; border-radius: 6px; background: #2563eb; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; }
  .pb-btn-outline { display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #334155; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; }
  .pb-btn-danger { border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; border-radius: 6px; padding: 4px 10px; font-size: 12px; font-weight: 600; cursor: pointer; }
</style>
@endpush

@section('content')
@php
  $quote = $quote ?? null;
  $selectedTrip = $selectedTrip ?? null;
  $trips = $trips ?? collect();
  $hotels = $hotels ?? collect();
  $transports = $transports ?? collect();
  $activities = $activities ?? collect();

  $itineraryData = is_array($quote?->itinerary) ? $quote->itinerary : [];
  $days = old('days', $itineraryData['days'] ?? [
    ['day' => 1, 'title' => 'Arrival & Local Sightseeing', 'hotel' => '', 'meal_plan' => 'MAP', 'transport' => '', 'activity' => '', 'description' => 'Pickup from airport/station, hotel check-in and evening leisure.'],
    ['day' => 2, 'title' => 'Full Day Sightseeing Tour', 'hotel' => '', 'meal_plan' => 'MAP', 'transport' => '', 'activity' => '', 'description' => 'Breakfast at hotel followed by guided sightseeing and return in evening.'],
  ]);
  $defaultInclusions = "Accommodation on twin/double sharing basis\nDaily Breakfast & Dinner (MAP)\nPrivate AC Cab for all transfers & sightseeing\nAll toll, parking, driver allowance & GST";
  $defaultExclusions = "Airfare / Train tickets unless specified\nGondola / Entry tickets / Adventure sports\nPersonal expenses, tips & travel insurance";
@endphp

<div class="pb-page">
  <div class="pb-topbar">
    <div style="display:flex;align-items:center;gap:12px;">
      <a href="{{ route('crm.trips.quotes') }}" style="font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">&larr; {{ $quote ? 'Edit Package (' . $quote->quote_code . ')' : 'Create Package & Itinerary' }}</a>
    </div>
    <div style="display:flex;gap:8px;">
      @if($quote)
        <a href="{{ route('crm.trips.quotes.preview', $quote) }}" class="pb-btn-outline">View Client Proposal</a>
      @endif
      <a href="{{ route('crm.trips.quotes') }}" class="pb-btn-outline">All Packages &amp; Quotes</a>
    </div>
  </div>

  <div class="pb-wrap">
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $quote ? route('crm.trips.quotes.update-itinerary', $quote) : route('crm.trips.quotes.store') }}">
      @csrf
      @if($quote) @method('PUT') @endif
      <input type="hidden" name="redirect_to_preview" id="pbRedirectPreview" value="0">

      {{-- Package Overview --}}
      <div class="pb-card">
        <h2 style="margin:0 0 14px;font-size:16px;font-weight:700;color:#0f172a;">1. Package &amp; Quote Details</h2>
        <div class="pb-grid-2">
          <div class="pb-field">
            <label>Select Trip / Guest *</label>
            <select name="trip_id" class="pb-select" required>
              <option value="">Choose Trip...</option>
              @foreach($trips as $tr)
                <option value="{{ $tr->id }}" @selected((int) old('trip_id', $quote?->trip_id ?? $selectedTrip?->id) === $tr->id)>
                  {{ $tr->trip_code }} — {{ $tr->guest_name }} ({{ $tr->destination ?: 'Custom' }})
                </option>
              @endforeach
            </select>
          </div>
          <div class="pb-field">
            <label>Package Title *</label>
            <input type="text" name="title" class="pb-input" required value="{{ old('title', $quote?->title ?? ($selectedTrip ? ($selectedTrip->nights . 'N/' . ($selectedTrip->nights + 1) . 'D ' . ($selectedTrip->destination ?: 'Holiday') . ' Package') : '')) }}" placeholder="e.g. 5N/6D Kashmir Luxury Honeymoon">
          </div>
          <div class="pb-field">
            <label>Total Package Amount (INR) *</label>
            <input type="number" step="0.01" min="0" name="total_amount" class="pb-input" required value="{{ old('total_amount', $quote?->total_amount ?? 0) }}">
          </div>
          <div class="pb-grid-2">
            <div class="pb-field">
              <label>Valid Until</label>
              <input type="date" name="valid_until" class="pb-input" value="{{ old('valid_until', $quote?->valid_until?->format('Y-m-d') ?? now()->addDays(7)->format('Y-m-d')) }}">
            </div>
            <div class="pb-field">
              <label>Status</label>
              <select name="status" class="pb-select">
                @foreach(['draft' => 'Draft', 'sent' => 'Sent to Client', 'accepted' => 'Accepted', 'rejected' => 'Rejected'] as $st => $lbl)
                  <option value="{{ $st }}" @selected(old('status', $quote?->status ?? 'sent') === $st)>{{ $lbl }}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
      </div>

      {{-- Day-by-Day Itinerary --}}
      <div class="pb-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
          <div>
            <h2 style="margin:0;font-size:16px;font-weight:700;color:#0f172a;">2. Day-by-Day Itinerary</h2>
            <div style="font-size:12px;color:#64748b;margin-top:2px;">Add hotels, cabs, activities, and meal plans for each day of the trip.</div>
          </div>
          <button type="button" class="pb-btn-outline" onclick="addItineraryDay()">+ Add Day</button>
        </div>

        <datalist id="pbHotelsList">
          @foreach($hotels as $h)<option value="{{ $h->name }}{{ $h->city ? ' (' . $h->city . ')' : '' }}">@endforeach
        </datalist>
        <datalist id="pbTransportList">
          @foreach($transports as $tr)<option value="{{ $tr->title }}">@endforeach
        </datalist>
        <datalist id="pbActivityList">
          @foreach($activities as $ac)<option value="{{ $ac->title }}">@endforeach
        </datalist>

        <div id="pbDaysContainer">
          @foreach($days as $idx => $day)
            <div class="pb-day-card" data-day-card>
              <div class="pb-day-head">
                <span class="pb-day-badge" data-day-badge>Day {{ $idx + 1 }}</span>
                <button type="button" class="pb-btn-danger" onclick="removeItineraryDay(this)">Remove</button>
              </div>
              <div class="pb-grid-2" style="margin-bottom:10px;">
                <div class="pb-field">
                  <label>Day Title</label>
                  <input type="text" name="days[{{ $idx }}][title]" class="pb-input" value="{{ $day['title'] ?? '' }}" placeholder="e.g. Srinagar to Gulmarg Day Excursion">
                </div>
                <div class="pb-field">
                  <label>Hotel / Stay</label>
                  <input type="text" name="days[{{ $idx }}][hotel]" list="pbHotelsList" class="pb-input" value="{{ $day['hotel'] ?? '' }}" placeholder="Select or type hotel...">
                </div>
              </div>
              <div class="pb-grid-3" style="margin-bottom:10px;">
                <div class="pb-field">
                  <label>Meal Plan</label>
                  <select name="days[{{ $idx }}][meal_plan]" class="pb-select">
                    @foreach(['MAP', 'CP', 'AP', 'EPAI'] as $mp)
                      <option value="{{ $mp }}" @selected(($day['meal_plan'] ?? 'MAP') === $mp)>{{ $mp }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="pb-field">
                  <label>Cab / Transport</label>
                  <input type="text" name="days[{{ $idx }}][transport]" list="pbTransportList" class="pb-input" value="{{ $day['transport'] ?? '' }}" placeholder="Select or type cab...">
                </div>
                <div class="pb-field">
                  <label>Activity / Sightseeing</label>
                  <input type="text" name="days[{{ $idx }}][activity]" list="pbActivityList" class="pb-input" value="{{ $day['activity'] ?? '' }}" placeholder="Select or type activity...">
                </div>
              </div>
              <div class="pb-field">
                <label>Day Description</label>
                <textarea name="days[{{ $idx }}][description]" rows="2" class="pb-textarea" placeholder="Detailed sightseeing & transfer plan...">{{ $day['description'] ?? '' }}</textarea>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      {{-- Inclusions & Exclusions --}}
      <div class="pb-card">
        <h2 style="margin:0 0 14px;font-size:16px;font-weight:700;color:#0f172a;">3. Inclusions &amp; Exclusions</h2>
        <div class="pb-grid-2">
          <div class="pb-field">
            <label>Inclusions (one per line)</label>
            <textarea name="inclusions" rows="4" class="pb-textarea">{{ old('inclusions', $itineraryData['inclusions'] ?? $defaultInclusions) }}</textarea>
          </div>
          <div class="pb-field">
            <label>Exclusions (one per line)</label>
            <textarea name="exclusions" rows="4" class="pb-textarea">{{ old('exclusions', $itineraryData['exclusions'] ?? $defaultExclusions) }}</textarea>
          </div>
        </div>
      </div>

      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button type="submit" class="pb-btn" onclick="document.getElementById('pbRedirectPreview').value='0'">Save Package &amp; Itinerary</button>
        <button type="submit" class="pb-btn-outline" style="color:#2563eb;border-color:#93c5fd;" onclick="document.getElementById('pbRedirectPreview').value='1'">Save &amp; View Client Proposal</button>
        <a href="{{ route('crm.trips.quotes') }}" class="pb-btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function reindexItineraryDays() {
  const cards = document.querySelectorAll('#pbDaysContainer [data-day-card]');
  cards.forEach((card, idx) => {
    card.querySelector('[data-day-badge]').textContent = 'Day ' + (idx + 1);
    card.querySelectorAll('input, select, textarea').forEach(el => {
      if (el.name) {
        el.name = el.name.replace(/days\[\d+\]/, 'days[' + idx + ']');
      }
    });
  });
}
function addItineraryDay() {
  const container = document.getElementById('pbDaysContainer');
  const idx = container.querySelectorAll('[data-day-card]').length;
  const div = document.createElement('div');
  div.className = 'pb-day-card';
  div.setAttribute('data-day-card', '');
  div.innerHTML = `
    <div class="pb-day-head">
      <span class="pb-day-badge" data-day-badge>Day ${idx + 1}</span>
      <button type="button" class="pb-btn-danger" onclick="removeItineraryDay(this)">Remove</button>
    </div>
    <div class="pb-grid-2" style="margin-bottom:10px;">
      <div class="pb-field"><label>Day Title</label><input type="text" name="days[${idx}][title]" class="pb-input" placeholder="e.g. Sightseeing & Leisure"></div>
      <div class="pb-field"><label>Hotel / Stay</label><input type="text" name="days[${idx}][hotel]" list="pbHotelsList" class="pb-input" placeholder="Select or type hotel..."></div>
    </div>
    <div class="pb-grid-3" style="margin-bottom:10px;">
      <div class="pb-field"><label>Meal Plan</label><select name="days[${idx}][meal_plan]" class="pb-select"><option value="MAP">MAP</option><option value="CP">CP</option><option value="AP">AP</option><option value="EPAI">EPAI</option></select></div>
      <div class="pb-field"><label>Cab / Transport</label><input type="text" name="days[${idx}][transport]" list="pbTransportList" class="pb-input" placeholder="Select or type cab..."></div>
      <div class="pb-field"><label>Activity / Sightseeing</label><input type="text" name="days[${idx}][activity]" list="pbActivityList" class="pb-input" placeholder="Select or type activity..."></div>
    </div>
    <div class="pb-field"><label>Day Description</label><textarea name="days[${idx}][description]" rows="2" class="pb-textarea" placeholder="Detailed sightseeing & transfer plan..."></textarea></div>
  `;
  container.appendChild(div);
}
function removeItineraryDay(btn) {
  const container = document.getElementById('pbDaysContainer');
  if (container.querySelectorAll('[data-day-card]').length <= 1) return;
  btn.closest('[data-day-card]').remove();
  reindexItineraryDays();
}
</script>
@endpush
