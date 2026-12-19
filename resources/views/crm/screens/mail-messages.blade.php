@extends('layouts.travelcrm')

@section('title', 'Mail Messages | Trips')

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
            <a href="{{ route('crm.trips.mail-messages') }}" class="trp-side-link is-active"><span>Mail Messages</span></a>
            <a href="{{ route('crm.trips.sales-reports') }}" class="trp-side-link"><span>Sales Reports</span></a>
            <a href="{{ route('crm.trips.check-in-out-reports') }}" class="trp-side-link"><span>Check-In / Out</span></a>
            <a href="{{ route('crm.trips.quote-bookings-diff') }}" class="trp-side-link"><span>Quote vs Bookings</span></a>
        </aside>

        <main class="trp-main">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap;">
                <h2 style="margin:0;font-size:20px;font-weight:700;">Mail Messages</h2>
                <button type="button" onclick="document.getElementById('composeMailModal').style.display='flex'" style="height:36px;padding:0 14px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">+ Compose Email</button>
            </div>

            <div class="trp-card">
                <table class="trp-table">
                    <thead>
                        <tr><th>Subject</th><th>To</th><th>Trip</th><th>Sent At</th></tr>
                    </thead>
                    <tbody>
                        @forelse (($messages ?? collect()) as $msg)
                            <tr>
                                <td>
                                    <strong>{{ $msg->subject }}</strong>
                                    <div style="font-size:12px;color:#64748b;">{{ \Illuminate\Support\Str::limit($msg->body, 80) }}</div>
                                </td>
                                <td>{{ $msg->to_email }}</td>
                                <td>
                                    @if ($msg->trip)
                                        <a href="{{ route('crm.trips.show', $msg->trip->id) }}" style="color:#0284c7;text-decoration:none;font-weight:600;">{{ $msg->trip->trip_code }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ optional($msg->sent_at ?? $msg->created_at)->format('d M, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="padding:28px;text-align:center;color:#64748b;">No mail messages sent yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div id="composeMailModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:16px;">
                <div style="width:100%;max-width:480px;background:#fff;border-radius:10px;padding:22px;">
                    <h3 style="margin:0 0 14px;font-size:16px;font-weight:700;">Compose Email</h3>
                    <form method="POST" action="{{ route('crm.trips.mail-messages.store') }}">
                        @csrf
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Trip (optional)</label>
                            <select name="trip_id" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;background:#fff;">
                                <option value="">None</option>
                                @foreach (($trips ?? collect()) as $tr)
                                    <option value="{{ $tr->id }}">{{ $tr->trip_code }} — {{ $tr->guest_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">To Email</label>
                            <input name="to_email" type="email" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Subject</label>
                            <input name="subject" type="text" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Message</label>
                            <textarea name="body" rows="4" required style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;"></textarea>
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('composeMailModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                            <button type="submit" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-weight:600;cursor:pointer;">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
@endsection
