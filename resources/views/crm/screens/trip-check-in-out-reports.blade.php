@extends('layouts.travelcrm')

@section('title', 'Check-In / Out Reports | Trips')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .trp-shell { display: grid; grid-template-columns: 235px minmax(0, 1fr); min-height: calc(100vh - 96px); background: #f8fafc; }
        @media (max-width: 840px) { .trp-shell { grid-template-columns: 1fr; } }
        .trp-sidebar { background: #fff; border-right: 1px solid #e2e8f0; padding: 18px 12px; }
        .trp-side-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #94a3b8; padding: 6px 12px; }
        .trp-side-link { display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; border-radius: 6px; font-size: 13px; font-weight: 500; color: #334155; text-decoration: none; margin-bottom: 2px; }
        .trp-side-link.is-active { background: #eff6ff; color: #1d4ed8; font-weight: 600; }
        .trp-main { padding: 24px 28px 48px; }
        .trp-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
        .trp-table { width: 100%; border-collapse: collapse; }
        .trp-table th { text-align: left; padding: 11px 14px; font-size: 12px; color: #475569; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        .trp-table td { padding: 12px 14px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
    </style>
@endpush

@section('content')
    <div class="trp-shell">
        <aside class="trp-sidebar">
            <div class="trp-side-label">Trips Modules</div>
            <a href="{{ route('crm.trips.index') }}" class="trp-side-link"><span>All Trips</span></a>
            <a href="{{ route('crm.trips.quotes') }}" class="trp-side-link"><span>Quotations</span></a>
            <a href="{{ route('crm.trips.plan-requests') }}" class="trp-side-link"><span>Plan Requests</span></a>
            <a href="{{ route('crm.trips.mail-messages') }}" class="trp-side-link"><span>Mail Messages</span></a>
            <a href="{{ route('crm.trips.sales-reports') }}" class="trp-side-link"><span>Sales Reports</span></a>
            <a href="{{ route('crm.trips.check-in-out-reports') }}" class="trp-side-link is-active"><span>Check-In / Out</span></a>
            <a href="{{ route('crm.trips.quote-bookings-diff') }}" class="trp-side-link"><span>Quote vs Bookings</span></a>
        </aside>

        <main class="trp-main">
            <h2 style="margin:0 0 16px;font-size:20px;font-weight:700;">Check-In / Check-Out Reports</h2>
            <div class="trp-card">
                <table class="trp-table">
                    <thead>
                        <tr><th>Booking</th><th>Service / Hotel</th><th>Trip</th><th>Check-In</th><th>Check-Out</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse (($bookings ?? collect()) as $bk)
                            <tr>
                                <td><strong>{{ $bk->booking_code ?: '#' . $bk->id }}</strong></td>
                                <td>{{ $bk->service_name ?: ucfirst($bk->type) }}</td>
                                <td>{{ $bk->trip?->trip_code ?? '—' }}</td>
                                <td>{{ optional($bk->check_in_date)->format('d M, Y') ?? '—' }}</td>
                                <td>{{ optional($bk->check_out_date)->format('d M, Y') ?? '—' }}</td>
                                <td>{{ ucfirst($bk->status) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="padding:28px;text-align:center;color:#64748b;">No check-in/check-out records available.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
@endsection
