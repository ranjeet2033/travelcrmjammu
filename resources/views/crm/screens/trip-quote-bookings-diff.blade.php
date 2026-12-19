@extends('layouts.travelcrm')

@section('title', 'Trip Quote & Booking Diffs | Bookings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .qd-shell { display: grid; grid-template-columns: 185px minmax(0, 1fr); min-height: calc(100vh - 96px); background: #f8fafc; }
        @media (max-width: 840px) { .qd-shell { grid-template-columns: 1fr; } }
        .qd-sidebar { background: #fff; border-right: 1px solid #e2e8f0; padding: 16px 0; }
        .qd-side-link { display: block; padding: 10px 18px; font-size: 13px; font-weight: 500; color: #334155; text-decoration: none; border-right: 3px solid transparent; }
        .qd-side-link.is-active { background: #eff6ff; color: #1d4ed8; font-weight: 700; border-right-color: #2563eb; }
        .qd-main { padding: 24px 28px 48px; }
        .qd-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
        .qd-table { width: 100%; border-collapse: collapse; }
        .qd-table th { text-align: left; padding: 11px 14px; font-size: 12px; color: #475569; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        .qd-table td { padding: 12px 14px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
        .qd-diff-badge { display: inline-block; padding: 2px 9px; border-radius: 4px; border: 1px solid #fcd34d; background: #fef3c7; color: #92400e; font-size: 11.5px; font-weight: 600; }
    </style>
@endpush

@section('content')
    @php
        $tab = request()->query('tab', 'upcoming');
        $today = now()->toDateString();
        $list = ($trips ?? collect())->filter(function ($tr) use ($tab, $today) {
            $start = optional($tr->start_date)->toDateString();
            $end = optional($tr->end_date)->toDateString();

            return match ($tab) {
                'upcoming' => ! $start || $start > $today,
                'on_trip' => $start && $start <= $today && (! $end || $end >= $today),
                'past' => $end && $end < $today,
                default => true,
            };
        })->values();
    @endphp

    <div class="qd-shell">
        <aside class="qd-sidebar" aria-label="Diffs Menu">
            @foreach (['upcoming' => 'Upcoming', 'on_trip' => 'On Trip', 'past' => 'Past', 'all' => 'All'] as $k => $label)
                <a href="{{ route('crm.trips.quote-bookings-diff', ['tab' => $k]) }}" class="qd-side-link {{ $tab === $k ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </aside>

        <main class="qd-main">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap;">
                <h2 style="margin:0;font-size:20px;font-weight:700;">Trip Quote &amp; Booking Diffs</h2>
                <form method="GET" action="{{ route('crm.trips.quote-bookings-diff') }}" style="margin:0;">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <input type="search" name="q" value="{{ request()->query('q', '') }}" placeholder="Search..." style="height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 12px;font-size:13px;">
                </form>
            </div>

            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
                Showing {{ $list->count() > 0 ? 1 : 0 }} - {{ $list->count() }} of {{ $list->count() }} Items
            </div>

            <div class="qd-card">
                <table class="qd-table">
                    <thead>
                        <tr><th>Trip ID</th><th>Details</th><th>Team</th><th>Reservations</th><th>Operations</th><th>Last Change</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($list as $tr)
                            @php
                                $quoted = (float) ($tr->quotes->max('total_amount') ?: $tr->total_amount);
                                $hotelBooked = (float) $tr->bookings->where('type', 'hotel')->sum('amount');
                                $opsBooked = (float) $tr->bookings->where('type', '!=', 'hotel')->sum('amount');
                                $hasResDiff = abs($quoted - $hotelBooked) > 0.01;
                                $hasOpsDiff = $opsBooked > 0 && abs($quoted - $opsBooked) > 0.01;
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('crm.trips.show', $tr->id) }}" style="color:#0284c7;font-weight:700;text-decoration:none;">{{ $tr->trip_code }} &rsaquo;</a>
                                </td>
                                <td>
                                    <div style="font-weight:600;">{{ $tr->destination ?: 'Custom' }} <span style="font-weight:400;color:#64748b;">({{ $tr->guest_name }})</span></div>
                                    <div style="font-size:11.5px;color:#64748b;">
                                        {{ optional($tr->start_date)->format('d M') ?? 'Flexible' }} &bull; {{ $tr->nights }}N &bull; {{ $tr->adults }}A{{ $tr->children > 0 ? ', ' . $tr->children . 'C' : '' }}
                                    </div>
                                </td>
                                <td>{{ $tr->assignedUser?->name ?? 'Company Owner' }}</td>
                                <td>
                                    @if ($hasResDiff)
                                        <span class="qd-diff-badge">Diff</span>
                                    @else
                                        <span style="color:#16a34a;font-weight:700;">&#10003;</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($hasOpsDiff)
                                        <span class="qd-diff-badge">Diff</span>
                                    @else
                                        <span style="color:#16a34a;font-weight:700;">&#10003;</span>
                                    @endif
                                </td>
                                <td style="font-size:12.5px;color:#475569;">{{ optional($tr->updated_at)->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="padding:28px;text-align:center;color:#64748b;">No trips in this view.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>
@endsection
