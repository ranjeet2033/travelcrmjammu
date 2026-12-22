@extends('layouts.travelcrm')

@section('title', 'Trip Plan Requests | Trips')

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
            <a href="{{ route('crm.trips.plan-requests') }}" class="trp-side-link is-active"><span>Plan Requests</span></a>
            <a href="{{ route('crm.trips.mail-messages') }}" class="trp-side-link"><span>Mail Messages</span></a>
            <a href="{{ route('crm.trips.sales-reports') }}" class="trp-side-link"><span>Sales Reports</span></a>
            <a href="{{ route('crm.trips.check-in-out-reports') }}" class="trp-side-link"><span>Check-In / Out</span></a>
            <a href="{{ route('crm.trips.quote-bookings-diff') }}" class="trp-side-link"><span>Quote vs Bookings</span></a>
        </aside>

        <main class="trp-main">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap;">
                <h2 style="margin:0;font-size:20px;font-weight:700;">Trip Plan Requests</h2>
                <button type="button" onclick="document.getElementById('newPlanReqModal').style.display='flex'" style="height:36px;padding:0 14px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">+ New Plan Request</button>
            </div>

            <div class="trp-card">
                <table class="trp-table">
                    <thead>
                        <tr><th>Request</th><th>Guest</th><th>Destination</th><th>Travel Date</th><th>Status</th><th style="text-align:right;">Action</th></tr>
                    </thead>
                    <tbody>
                        @forelse (($requests ?? collect()) as $req)
                            <tr>
                                <td><strong>{{ $req->request_code }}</strong></td>
                                <td>
                                    <div style="font-weight:600;">{{ $req->guest_name }}</div>
                                    <div style="font-size:11.5px;color:#64748b;">{{ $req->phone ?: $req->email }}</div>
                                </td>
                                <td>{{ $req->destination?->name ?? 'Flexible' }}</td>
                                <td>{{ optional($req->travel_date)->format('d M, Y') ?? 'Flexible' }} ({{ $req->nights }}N)</td>
                                <td><span style="padding:2px 8px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11.5px;font-weight:600;">{{ ucfirst($req->status) }}</span></td>
                                <td style="text-align:right;">
                                    @if ($req->status !== 'converted')
                                        <form method="POST" action="{{ route('crm.trips.plan-requests.convert', $req) }}" style="margin:0;">
                                            @csrf
                                            <button type="submit" style="border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;border-radius:5px;padding:4px 10px;font-size:12px;font-weight:600;cursor:pointer;">Convert to Trip</button>
                                        </form>
                                    @else
                                        <span style="color:#059669;font-size:12px;font-weight:600;">Converted</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="padding:28px;text-align:center;color:#64748b;">No trip plan requests yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="newPlanReqModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:16px;">
                <div style="width:100%;max-width:480px;background:#fff;border-radius:10px;padding:22px;">
                    <h3 style="margin:0 0 14px;font-size:16px;font-weight:700;">New Plan Request</h3>
                    <form method="POST" action="{{ route('crm.trips.plan-requests.store') }}">
                        @csrf
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Guest Name</label>
                            <input name="guest_name" type="text" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;box-sizing:border-box;">
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-bottom:10px;">
                            <input name="email" type="email" placeholder="Email" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;box-sizing:border-box;">
                            <input name="phone" type="text" placeholder="Phone" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;box-sizing:border-box;">
                        </div>
                        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-bottom:16px;">
                            <select name="destination_id" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;background:#fff;box-sizing:border-box;">
                                <option value="">Destination...</option>
                                @foreach (($destinations ?? collect()) as $dest)
                                    <option value="{{ $dest->id }}">{{ $dest->name }}</option>
                                @endforeach
                            </select>
                            <input name="travel_date" type="date" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;box-sizing:border-box;">
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('newPlanReqModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                            <button type="submit" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-weight:600;cursor:pointer;">Save Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
@endsection
