@extends('layouts.travelcrm')

@section('title', 'Quotations | Trips')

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
            <a href="{{ route('crm.trips.quotes') }}" class="trp-side-link is-active"><span>Quotations</span></a>
            <a href="{{ route('crm.trips.plan-requests') }}" class="trp-side-link"><span>Plan Requests</span></a>
            <a href="{{ route('crm.trips.mail-messages') }}" class="trp-side-link"><span>Mail Messages</span></a>
            <a href="{{ route('crm.trips.sales-reports') }}" class="trp-side-link"><span>Sales Reports</span></a>
            <a href="{{ route('crm.trips.check-in-out-reports') }}" class="trp-side-link"><span>Check-In / Out</span></a>
            <a href="{{ route('crm.trips.quote-bookings-diff') }}" class="trp-side-link"><span>Quote vs Bookings</span></a>
        </aside>

        <main class="trp-main">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap;">
                <h2 style="margin:0;font-size:20px;font-weight:700;">Packages &amp; Quotations</h2>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <form method="GET" action="{{ route('crm.trips.quotes') }}" style="margin:0;">
                        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search packages &amp; quotes..." style="height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 12px;font-size:13px;">
                    </form>
                    <a href="{{ route('crm.trips.quotes.builder') }}" style="display:inline-flex;align-items:center;height:36px;padding:0 14px;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;text-decoration:none;">+ Create Package &amp; Itinerary</a>
                    <button type="button" onclick="document.getElementById('newQuoteModal').style.display='flex'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#334155;font-size:13px;font-weight:600;cursor:pointer;">+ Quick Quote</button>
                </div>
            </div>

            @if(session('status'))
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:13px;">{{ session('status') }}</div>
            @endif

            <div class="trp-card">
                <table class="trp-table">
                    <thead>
                        <tr><th>Quote Code</th><th>Package / Title</th><th>Itinerary Days</th><th>Trip / Guest</th><th>Amount</th><th>Status</th><th style="text-align:right;">Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse (($quotes ?? collect()) as $qt)
                            @php $dayCount = is_array($qt->itinerary) ? count($qt->itinerary['days'] ?? []) : 0; @endphp
                            <tr>
                                <td><strong>{{ $qt->quote_code }}</strong></td>
                                <td>{{ $qt->title }}</td>
                                <td>{{ $dayCount > 0 ? $dayCount . ' Days' : 'Not built yet' }}</td>
                                <td>
                                    @if ($qt->trip)
                                        <a href="{{ route('crm.trips.show', $qt->trip->id) }}" style="color:#0284c7;font-weight:600;text-decoration:none;">{{ $qt->trip->trip_code }}</a>
                                        <span style="color:#64748b;">— {{ $qt->trip->guest_name }}</span>
                                    @endif
                                </td>
                                <td>INR {{ number_format((float) $qt->total_amount, 0) }}</td>
                                <td><span style="padding:2px 8px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11.5px;font-weight:600;">{{ ucfirst($qt->status) }}</span></td>
                                <td style="text-align:right;white-space:nowrap;">
                                    <a href="{{ route('crm.trips.quotes.edit-itinerary', $qt) }}" style="border:1px solid #cbd5e1;background:#fff;color:#334155;border-radius:5px;padding:4px 9px;font-size:12px;text-decoration:none;margin-right:4px;">Edit Itinerary</a>
                                    <a href="{{ route('crm.trips.quotes.preview', $qt) }}" style="border:1px solid #cbd5e1;background:#fff;color:#0284c7;border-radius:5px;padding:4px 9px;font-size:12px;text-decoration:none;margin-right:4px;">Proposal</a>
                                    @if ($qt->status !== 'accepted')
                                        <form method="POST" action="{{ route('crm.trips.quotes.status', $qt) }}" style="display:inline;margin:0;">
                                            @csrf
                                            <input type="hidden" name="status" value="accepted">
                                            <button type="submit" style="border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;border-radius:5px;padding:4px 9px;font-size:12px;cursor:pointer;margin-right:4px;">Accept</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('crm.trips.quotes.destroy', $qt) }}" style="display:inline;margin:0;" onsubmit="return confirm('Delete this package/quotation?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="border:1px solid #fecaca;background:#fef2f2;color:#dc2626;border-radius:5px;padding:4px 9px;font-size:12px;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" style="padding:28px;text-align:center;color:#64748b;">No packages or quotations created yet. Click <strong>+ Create Package &amp; Itinerary</strong> above.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="newQuoteModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:16px;">
                <div style="width:100%;max-width:460px;background:#fff;border-radius:10px;padding:22px;">
                    <h3 style="margin:0 0 14px;font-size:16px;font-weight:700;">New Quotation</h3>
                    <form method="POST" action="{{ route('crm.trips.quotes.store') }}">
                        @csrf
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Trip</label>
                            <select name="trip_id" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;background:#fff;">
                                @foreach (($trips ?? collect()) as $tr)
                                    <option value="{{ $tr->id }}">{{ $tr->trip_code }} — {{ $tr->guest_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Title</label>
                            <input name="title" type="text" required placeholder="e.g. Deluxe Package" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Total Amount</label>
                            <input name="total_amount" type="number" step="0.01" min="0" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('newQuoteModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                            <button type="submit" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-weight:600;cursor:pointer;">Save Quote</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
@endsection
