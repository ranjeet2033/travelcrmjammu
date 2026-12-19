@extends('layouts.travelcrm')

@section('title', (($booking->booking_code ?? 'Booking') . ' | Booking Details'))

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .dt-page { min-height: calc(100vh - 96px); background: #f8fafc; }
  .dt-topbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 28px; background: #fff; border-bottom: 1px solid #e2e8f0; }
  .dt-wrap { max-width: 1100px; margin: 22px auto 48px; padding: 0 20px; }
  .dt-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  @media (max-width: 900px) { .dt-grid { grid-template-columns: 1fr; } }
  .dt-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px; margin-bottom: 16px; box-shadow: 0 1px 3px rgba(15,23,42,.04); }
  .dt-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; background: #eff6ff; color: #1d4ed8; }
</style>
@endpush

@section('content')
@php
  $b = $booking ?? null;
  $suppliers = $suppliers ?? collect();
@endphp
<div class="dt-page">
  <div class="dt-topbar">
    <div style="display:flex;align-items:center;gap:12px;">
      <a href="{{ route('crm.bookings.hotels') }}" style="font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">&larr; {{ $b?->booking_code ?? 'Booking Details' }}</a>
      @if($b)
        <span class="dt-badge">{{ ucfirst($b->type) }}</span>
        <span class="dt-badge" style="{{ $b->status === 'booked' ? 'background:#f0fdf4;color:#16a34a;' : '' }}">{{ ucfirst($b->status) }}</span>
      @endif
    </div>
    <a href="{{ route('crm.bookings.hotels') }}" style="padding:7px 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#334155;font-size:12.5px;font-weight:600;text-decoration:none;">Back to Bookings</a>
  </div>

  @if($b)
    <div class="dt-wrap">
      @if(session('status'))
        <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:13px;">{{ session('status') }}</div>
      @endif

      <div class="dt-grid">
        <div class="dt-card">
          <h3 style="margin:0 0 12px;font-size:15px;font-weight:700;">Booking Information</h3>
          <div style="display:grid;gap:8px;font-size:13px;">
            <div><span style="color:#64748b;">Service Title:</span> <strong>{{ $b->title }}</strong></div>
            <div><span style="color:#64748b;">Check-in:</span> {{ optional($b->check_in)->format('d M, Y') ?? '—' }}</div>
            <div><span style="color:#64748b;">Check-out:</span> {{ optional($b->check_out)->format('d M, Y') ?? '—' }}</div>
            <div>
              <span style="color:#64748b;">Trip:</span>
              @if($b->trip)
                <a href="{{ route('crm.trips.show', $b->trip) }}" style="color:#0284c7;font-weight:600;text-decoration:none;">{{ $b->trip->trip_code }} - {{ $b->trip->guest_name }}</a>
              @else
                —
              @endif
            </div>
            <div>
              <span style="color:#64748b;">Supplier:</span>
              @if($b->supplier)
                <a href="{{ route('crm.suppliers.show', $b->supplier) }}" style="color:#0284c7;font-weight:600;text-decoration:none;">{{ $b->supplier->name }}</a>
              @else
                —
              @endif
            </div>
            <div><span style="color:#64748b;">Confirmation No:</span> {{ $b->confirmation_no ?: '—' }}</div>
            <div><span style="color:#64748b;">Voucher Sent:</span> {{ $b->voucher_sent ? 'Yes' : 'No' }}</div>
          </div>
        </div>

        <div class="dt-card">
          <h3 style="margin:0 0 12px;font-size:15px;font-weight:700;">Financials &amp; Quick Update</h3>
          <div style="display:grid;gap:8px;font-size:13px;margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid #e2e8f0;">
            <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Cost Amount:</span><strong>INR {{ number_format((float) $b->cost_amount, 2) }}</strong></div>
            <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Sell Amount:</span><strong style="color:#1d4ed8;">INR {{ number_format((float) $b->sell_amount, 2) }}</strong></div>
            <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Margin:</span><strong style="color:#16a34a;">INR {{ number_format((float) $b->sell_amount - (float) $b->cost_amount, 2) }}</strong></div>
          </div>

          <form method="POST" action="{{ route('crm.bookings.update', $b) }}" style="display:grid;gap:10px;">
            @csrf
            @method('PUT')
            <div>
              <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Status</label>
              <select name="status" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                @foreach(['new', 'in_progress', 'on_hold', 'booked', 'on_trip', 'past', 'dropped', 'cancelled'] as $st)
                  <option value="{{ $st }}" @selected($b->status === $st)>{{ ucwords(str_replace('_', ' ', $st)) }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Confirmation No</label>
              <input type="text" name="confirmation_no" value="{{ $b->confirmation_no }}" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;box-sizing:border-box;">
            </div>
            <label style="font-size:13px;"><input type="checkbox" name="voucher_sent" value="1" @checked($b->voucher_sent)> Voucher Sent</label>
            <button type="submit" style="height:36px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">Save Booking Update</button>
          </form>
        </div>
      </div>
    </div>
  @endif
</div>
@endsection
