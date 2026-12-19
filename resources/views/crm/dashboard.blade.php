@extends('layouts.travelcrm')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .dash-hero {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 18px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .dash-hero-title {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }
        .dash-hero-sub {
            margin: 3px 0 0;
            font-size: 12.5px;
            color: #64748b;
        }
        .dash-quick-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .dash-qa-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 14px;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }
        .dash-qa-primary:hover {
            background: #1d4ed8;
        }
        .dash-qa-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
        }
        .dash-qa-btn:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }
        .dash-ops-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 20px;
        }
        @media (max-width: 900px) {
            .dash-ops-grid {
                grid-template-columns: 1fr;
            }
        }
        .dash-ops-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .dash-ops-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 16px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .dash-ops-head h3 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }
        .dash-ops-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }
        .dash-ops-row:last-child {
            border-bottom: 0;
        }
        .dash-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }
        .dash-badge.high {
            background: #fef2f2;
            color: #b91c1c;
        }
        .dash-badge.normal {
            background: #eff6ff;
            color: #1d4ed8;
        }
        .dash-badge.confirmed {
            background: #ecfdf5;
            color: #047857;
        }
        .dash-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }
        .dash-done-btn {
            height: 26px;
            padding: 0 10px;
            border: 1px solid #bfdbfe;
            border-radius: 5px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .dash-done-btn:hover {
            background: #dbeafe;
        }
        .dash-empty {
            padding: 22px 16px;
            text-align: center;
            font-size: 12.5px;
            color: #64748b;
        }
    </style>
@endpush

@section('content')
    @php
        $curr = $currency ?? 'INR';
        $salesData = $sales ?? [
            'today' => ['revenue' => 0, 'leads' => 0, 'quotes' => 0, 'conversions' => 0],
            'week' => ['revenue' => 0, 'leads' => 0, 'quotes' => 0, 'conversions' => 0],
            'month' => ['revenue' => 0, 'leads' => 0, 'quotes' => 0, 'conversions' => 0],
        ];
        $follow = $followUps ?? ['today' => 0, 'yesterday' => 0, 'next7' => 0, 'total' => 0];
        $pay = $payments ?? ['incoming_today' => 0, 'incoming_yesterday' => 0, 'outgoing_today' => 0, 'outgoing_yesterday' => 0];
        $timeline = $tripTimeline ?? ['starting_today' => 0, 'starting_yesterday' => 0, 'starting_next7' => 0, 'ending_today' => 0, 'ending_tomorrow' => 0, 'ending_prev7' => 0];

        $formatMoney = function (float|int|string $amount): string {
            $num = (int) round((float) $amount);
            $str = (string) abs($num);
            if (strlen($str) > 3) {
                $last3 = substr($str, -3);
                $rest = substr($str, 0, -3);
                $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
                $formatted = $rest . ',' . $last3;
            } else {
                $formatted = $str;
            }

            return $num < 0 ? '-' . $formatted : $formatted;
        };

        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
        $userName = auth()->user()?->name ?? 'Travel Admin';
        $orgName = $organization?->name ?? 'Sembark';
    @endphp

    <main class="dashboard">
        <div class="dash-hero">
            <div>
                <h1 class="dash-hero-title">{{ $greeting }}, {{ $userName }}</h1>
                <p class="dash-hero-sub">
                    {{ $orgName }} &bull; {{ now()->format('l, d M Y') }} &bull; {{ $follow['total'] }} Pending Follow-ups
                </p>
            </div>
            <div class="dash-quick-actions">
                <a href="{{ url('/crm/trips/new') }}" class="dash-qa-primary">+ New Trip</a>
                <a href="{{ url('/crm/trips') }}" class="dash-qa-btn">All Trips</a>
                <a href="{{ url('/crm/tasks') }}" class="dash-qa-btn">Follow-ups</a>
                <a href="{{ url('/crm/payments/incoming') }}" class="dash-qa-btn">Payments</a>
                <a href="{{ url('/crm/bookings/hotels') }}" class="dash-qa-btn">Bookings</a>
                <a href="{{ route('crm.organization.profile') }}" class="dash-qa-btn">Settings</a>
            </div>
        </div>

        <div class="grid2">
            <section class="box set">
                <input class="hidden-radio" type="radio" name="sales" id="sales0" checked>
                <input class="hidden-radio" type="radio" name="sales" id="sales1">
                <input class="hidden-radio" type="radio" name="sales" id="sales2">
                <div class="dashhead">
                    <h2>Trip Sales Stats</h2>
                    <a class="go" href="{{ url('/crm/trips/sales-reports') }}" title="View Sales Reports">&rarr;</a>
                    <div class="tabs">
                        <label for="sales0">Today</label>
                        <label for="sales1">Week</label>
                        <label for="sales2">Month</label>
                    </div>
                </div>
                @foreach (['v1' => 'today', 'v2' => 'week', 'v3' => 'month'] as $viewClass => $periodKey)
                    @php $p = $salesData[$periodKey]; @endphp
                    <div class="view {{ $viewClass }}">
                        <div class="metrics">
                            <a href="{{ url('/crm/trips/sales-reports') }}">
                                <small>Revenue</small>
                                <b><sup>{{ $curr }}</sup>{{ $formatMoney($p['revenue']) }}</b>
                            </a>
                            <a href="{{ url('/crm/trips') }}">
                                <small>Leads</small>
                                <b>{{ $p['leads'] }}</b>
                            </a>
                            <a href="{{ url('/crm/trips/quotes') }}">
                                <small>Quotes</small>
                                <b>{{ $p['quotes'] }}</b>
                            </a>
                            <a href="{{ url('/crm/trips?status=converted') }}">
                                <small>Conversion</small>
                                <b>{{ $p['conversions'] }}</b>
                            </a>
                        </div>
                    </div>
                @endforeach
            </section>

            <section class="box">
                <div class="dashhead">
                    <h2>Pending Follow-ups</h2>
                    <a class="go" href="{{ url('/crm/tasks') }}" title="View All Tasks">&rarr;</a>
                </div>
                <div class="metrics">
                    <a href="{{ url('/crm/tasks') }}">
                        <small>Today &rsaquo;</small>
                        <b>{{ $follow['today'] }}</b>
                    </a>
                    <a href="{{ url('/crm/tasks') }}">
                        <small>Yesterday &rsaquo;</small>
                        <b>{{ $follow['yesterday'] }}</b>
                    </a>
                    <a href="{{ url('/crm/tasks') }}">
                        <small>Next 7 Days &rsaquo;</small>
                        <b>{{ $follow['next7'] }}</b>
                    </a>
                </div>
            </section>
        </div>

        <div class="grid2 sectionrow">
            <section>
                <h3>Payments</h3>
                <div class="grid2">
                    <section class="box">
                        <div class="dashhead">
                            <h2>Due Incoming</h2>
                            <a class="go" href="{{ url('/crm/payments/incoming') }}" title="Incoming Payments">&rarr;</a>
                        </div>
                        <div class="metrics">
                            <a href="{{ url('/crm/payments/incoming') }}">
                                <small>Today &rsaquo;</small>
                                <b><sup>{{ $curr }}</sup>{{ $formatMoney($pay['incoming_today']) }}</b>
                            </a>
                            <a href="{{ url('/crm/payments/incoming') }}">
                                <small>Yesterday &rsaquo;</small>
                                <b><sup>{{ $curr }}</sup>{{ $formatMoney($pay['incoming_yesterday']) }}</b>
                            </a>
                        </div>
                    </section>
                    <section class="box">
                        <div class="dashhead">
                            <h2>Due Outgoing</h2>
                            <a class="go" href="{{ url('/crm/payments/outgoing') }}" title="Outgoing Payments">&rarr;</a>
                        </div>
                        <div class="metrics">
                            <a href="{{ url('/crm/payments/outgoing') }}">
                                <small>Today &rsaquo;</small>
                                <b><sup>{{ $curr }}</sup>{{ $formatMoney($pay['outgoing_today']) }}</b>
                            </a>
                            <a href="{{ url('/crm/payments/outgoing') }}">
                                <small>Yesterday &rsaquo;</small>
                                <b><sup>{{ $curr }}</sup>{{ $formatMoney($pay['outgoing_yesterday']) }}</b>
                            </a>
                        </div>
                    </section>
                </div>
            </section>

            <section>
                <h3>Trip Starting and Endings</h3>
                <div class="grid2">
                    <section class="box">
                        <div class="dashhead">
                            <h2>Trips Starting</h2>
                            <a class="go" href="{{ url('/crm/trips') }}" title="All Trips">&rarr;</a>
                        </div>
                        <div class="metrics">
                            <a href="{{ url('/crm/trips') }}">
                                <small>Today &rsaquo;</small>
                                <b>{{ $timeline['starting_today'] }}</b>
                            </a>
                            <a href="{{ url('/crm/trips') }}">
                                <small>Yesterday &rsaquo;</small>
                                <b>{{ $timeline['starting_yesterday'] }}</b>
                            </a>
                            <a href="{{ url('/crm/trips') }}">
                                <small>Next 7 Days &rsaquo;</small>
                                <b>{{ $timeline['starting_next7'] }}</b>
                            </a>
                        </div>
                    </section>
                    <section class="box">
                        <div class="dashhead">
                            <h2>Trips Ending</h2>
                            <a class="go" href="{{ url('/crm/trips') }}" title="All Trips">&rarr;</a>
                        </div>
                        <div class="metrics">
                            <a href="{{ url('/crm/trips') }}">
                                <small>Today &rsaquo;</small>
                                <b>{{ $timeline['ending_today'] }}</b>
                            </a>
                            <a href="{{ url('/crm/trips') }}">
                                <small>Tomorrow &rsaquo;</small>
                                <b>{{ $timeline['ending_tomorrow'] }}</b>
                            </a>
                            <a href="{{ url('/crm/trips') }}">
                                <small>Prev 7 Days &rsaquo;</small>
                                <b>{{ $timeline['ending_prev7'] }}</b>
                            </a>
                        </div>
                    </section>
                </div>
            </section>
        </div>

        <section class="listsection">
            <h3>Live Trips with Due Payments</h3>
            <div class="box set">
                <input class="hidden-radio" type="radio" name="dues" id="dues0" checked>
                <input class="hidden-radio" type="radio" name="dues" id="dues1">
                <input class="hidden-radio" type="radio" name="dues" id="dues2">
                <div class="dashhead">
                    <h2>Trips with Due Payments</h2>
                    <a class="go" href="{{ url('/crm/payments/incoming') }}" title="Incoming Payments">&rarr;</a>
                    <div class="tabs">
                        <label for="dues0">Live ({{ ($liveDueTrips ?? collect())->count() }})</label>
                        <label for="dues1">Ended Yesterday ({{ ($endedYesterdayDueTrips ?? collect())->count() }})</label>
                        <label for="dues2">Starts in 7 Days ({{ ($startsIn7DaysDueTrips ?? collect())->count() }})</label>
                    </div>
                </div>

                @foreach ([
                    'v1' => ['items' => $liveDueTrips ?? collect(), 'empty' => 'No live trips with pending due payments.'],
                    'v2' => ['items' => $endedYesterdayDueTrips ?? collect(), 'empty' => 'No trips ended yesterday with due payments.'],
                    'v3' => ['items' => $startsIn7DaysDueTrips ?? collect(), 'empty' => 'No upcoming trips in the next 7 days with due payments.'],
                ] as $vClass => $group)
                    <div class="view {{ $vClass }}">
                        <div class="triplist">
                            @forelse ($group['items'] as $trip)
                                <div class="tripline">
                                    <div>
                                        <strong>{{ $trip->guest_name }}</strong>
                                        @if ($trip->phone)
                                            <span class="phone" title="{{ $trip->phone }}">&#9742;</span>
                                        @endif
                                        <small>
                                            {{ $trip->email ?: 'Direct Query' }} &bull;
                                            <a href="{{ url('/crm/trips/' . $trip->id) }}">{{ $trip->trip_code }}</a>
                                        </small>
                                    </div>
                                    <div>
                                        {{ $trip->destination ?: 'Custom Destination' }}
                                        <small>
                                            {{ optional($trip->start_date)->format('d M') ?? 'Flexible' }}
                                            &bull; {{ $trip->nights }}N, {{ $trip->nights + 1 }}D
                                            &bull; {{ $trip->adults }}A{{ $trip->children > 0 ? '+' . $trip->children . 'C' : '' }}
                                        </small>
                                    </div>
                                    <div class="balance">
                                        <a href="{{ url('/crm/payments/incoming') }}">{{ $formatMoney($trip->due_amount) }}</a>
                                        <br>/ {{ $formatMoney($trip->total_amount) }}
                                    </div>
                                </div>
                            @empty
                                <div class="dash-empty">{{ $group['empty'] }}</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="dash-ops-grid">
            <section class="dash-ops-card">
                <div class="dash-ops-head">
                    <h3>Upcoming Follow-up Tasks</h3>
                    <a href="{{ url('/crm/tasks') }}" style="font-size:12px;color:#2563eb;text-decoration:none;font-weight:600;">View All &rarr;</a>
                </div>
                @forelse (($pendingTasks ?? collect()) as $task)
                    <div class="dash-ops-row">
                        <div>
                            <div style="font-weight:600;color:#0f172a;">{{ $task->title }}</div>
                            <div style="font-size:11.5px;color:#64748b;margin-top:2px;">
                                @if ($task->trip)
                                    <a href="{{ url('/crm/trips/' . $task->trip->id) }}" style="color:#0284c7;text-decoration:none;">{{ $task->trip->trip_code }}</a> &bull;
                                @endif
                                {{ optional($task->due_at)->format('d M, h:i A') ?? 'No due time' }}
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span class="dash-badge {{ $task->priority === 'high' ? 'high' : 'normal' }}">{{ ucfirst($task->priority) }}</span>
                            <form method="POST" action="{{ route('crm.dashboard.tasks.complete', $task) }}" style="margin:0;">
                                @csrf
                                <button type="submit" class="dash-done-btn">&#10003; Done</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="dash-empty">All follow-up tasks are caught up.</div>
                @endforelse
            </section>

            <section class="dash-ops-card">
                <div class="dash-ops-head">
                    <h3>Recent Hotel &amp; Service Bookings</h3>
                    <a href="{{ url('/crm/bookings/hotels') }}" style="font-size:12px;color:#2563eb;text-decoration:none;font-weight:600;">View All &rarr;</a>
                </div>
                @forelse (($upcomingBookings ?? collect()) as $booking)
                    <div class="dash-ops-row">
                        <div>
                            <div style="font-weight:600;color:#0f172a;">{{ $booking->service_name ?: ucfirst($booking->type) . ' Booking' }}</div>
                            <div style="font-size:11.5px;color:#64748b;margin-top:2px;">
                                {{ $booking->booking_code ?: '#' . $booking->id }}
                                @if ($booking->check_in_date)
                                    &bull; {{ optional($booking->check_in_date)->format('d M') }}
                                @endif
                            </div>
                        </div>
                        <div style="text-align:right;">
                            <span class="dash-badge {{ $booking->status === 'confirmed' ? 'confirmed' : 'pending' }}">{{ ucfirst($booking->status) }}</span>
                            <div style="font-size:12px;font-weight:600;color:#0f172a;margin-top:3px;">{{ $curr }} {{ $formatMoney($booking->amount) }}</div>
                        </div>
                    </div>
                @empty
                    <div class="dash-empty">No bookings recorded yet.</div>
                @endforelse
            </section>
        </div>
    </main>
@endsection
