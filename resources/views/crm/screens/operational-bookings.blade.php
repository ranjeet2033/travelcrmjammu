@extends('layouts.travelcrm')

@section('title', 'Operational Bookings | Bookings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .hb-shell { display: grid; grid-template-columns: 185px minmax(0, 1fr); min-height: calc(100vh - 96px); background: #f8fafc; }
        @media (max-width: 860px) { .hb-shell { grid-template-columns: 1fr; } }
        .hb-sidebar { background: #fff; border-right: 1px solid #e2e8f0; padding: 16px 0; }
        .hb-side-link { display: block; padding: 10px 18px; font-size: 13px; font-weight: 500; color: #334155; text-decoration: none; border-right: 3px solid transparent; }
        .hb-side-link.is-active { background: #eff6ff; color: #1d4ed8; font-weight: 700; border-right-color: #2563eb; }
        .hb-main { padding: 24px 28px 48px; }
        .hb-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
        .hb-table { width: 100%; border-collapse: collapse; }
        .hb-table th { text-align: left; padding: 11px 14px; font-size: 12px; color: #475569; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        .hb-table td { padding: 12px 14px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
    </style>
@endpush

@section('content')
    <div class="hb-shell">
        <aside class="hb-sidebar">
            <a href="{{ route('crm.bookings.hotels') }}" class="hb-side-link">Hotel Bookings</a>
            <a href="{{ route('crm.bookings.check-in-outs') }}" class="hb-side-link">Check-In / Out</a>
            <a href="{{ route('crm.bookings.operational') }}" class="hb-side-link is-active">Operational</a>
            <a href="{{ route('crm.bookings.visa') }}" class="hb-side-link">Visa Bookings</a>
            <a href="{{ route('crm.trips.quote-bookings-diff') }}" class="hb-side-link">Quote Diffs</a>
        </aside>

        <main class="hb-main">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                <h2 style="margin:0;font-size:20px;font-weight:700;">Operational Bookings</h2>
                <button type="button" onclick="document.getElementById('newOpsModal').style.display='flex'" style="height:36px;padding:0 14px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">+ Add Operational Booking</button>
            </div>
            <div class="hb-card">
                <table class="hb-table">
                    <thead>
                        <tr><th>Code</th><th>Type</th><th>Service</th><th>Trip</th><th>Amount</th><th>Status</th><th style="text-align:right;">Action</th></tr>
                    </thead>
                    <tbody>
                        @forelse (($bookings ?? collect()) as $bk)
                            <tr>
                                <td><strong>{{ $bk->booking_code ?: '#' . $bk->id }}</strong></td>
                                <td>{{ ucfirst($bk->type) }}</td>
                                <td>{{ $bk->service_name }}</td>
                                <td>{{ $bk->trip?->trip_code ?? '—' }}</td>
                                <td>INR {{ number_format((float) $bk->amount, 0) }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $bk->status)) }}</td>
                                <td style="text-align:right;">
                                    <form method="POST" action="{{ route('crm.bookings.destroy', $bk) }}" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="border:0;background:none;color:#dc2626;font-size:12px;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" style="padding:28px;text-align:center;color:#64748b;">No operational bookings yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="newOpsModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:16px;">
                <div style="width:100%;max-width:460px;background:#fff;border-radius:10px;padding:22px;">
                    <h3 style="margin:0 0 14px;font-size:16px;font-weight:700;">Add Operational Booking</h3>
                    <form method="POST" action="{{ route('crm.bookings.store') }}">
                        @csrf
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Type</label>
                            <select name="type" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;background:#fff;">
                                <option value="transport">Transport / Cab</option>
                                <option value="activity">Activity</option>
                                <option value="operational">Operational</option>
                            </select>
                        </div>
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Service Name</label>
                            <input name="service_name" type="text" required placeholder="e.g. Innova Crysta Airport Pickup" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Amount</label>
                            <input name="amount" type="number" step="0.01" min="0" value="0" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('newOpsModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                            <button type="submit" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-weight:600;cursor:pointer;">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
@endsection
