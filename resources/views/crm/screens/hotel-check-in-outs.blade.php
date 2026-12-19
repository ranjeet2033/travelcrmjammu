@extends('layouts.travelcrm')

@section('title', 'Hotel Check-In / Outs | Bookings')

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
            <a href="{{ route('crm.bookings.check-in-outs') }}" class="hb-side-link is-active">Check-In / Out</a>
            <a href="{{ route('crm.bookings.operational') }}" class="hb-side-link">Operational</a>
            <a href="{{ route('crm.bookings.visa') }}" class="hb-side-link">Visa Bookings</a>
            <a href="{{ route('crm.trips.quote-bookings-diff') }}" class="hb-side-link">Quote Diffs</a>
        </aside>

        <main class="hb-main">
            <h2 style="margin:0 0 16px;font-size:20px;font-weight:700;">Hotel Check-In / Check-Outs</h2>
            <div class="hb-card">
                <table class="hb-table">
                    <thead>
                        <tr><th>Booking</th><th>Hotel</th><th>Trip / Guest</th><th>Check-In</th><th>Check-Out</th><th>Nights</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse (($bookings ?? collect()) as $bk)
                            <tr>
                                <td><strong>{{ $bk->booking_code ?: '#' . $bk->id }}</strong></td>
                                <td>{{ $bk->service_name }}</td>
                                <td>{{ $bk->trip?->trip_code }} {{ $bk->trip?->guest_name ? '— ' . $bk->trip->guest_name : '' }}</td>
                                <td>{{ optional($bk->check_in_date)->format('d M, Y') ?? '—' }}</td>
                                <td>{{ optional($bk->check_out_date)->format('d M, Y') ?? '—' }}</td>
                                <td>{{ $bk->nights }}N</td>
                                <td>{{ ucwords(str_replace('_', ' ', $bk->status)) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" style="padding:28px;text-align:center;color:#64748b;">No hotel check-in/out records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
@endsection
