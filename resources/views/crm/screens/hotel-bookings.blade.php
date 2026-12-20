@extends('layouts.travelcrm')

@section('title', 'Hotel Bookings | Bookings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .hb-shell {
            display: grid;
            grid-template-columns: 185px minmax(0, 1fr);
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        @media (max-width: 860px) {
            .hb-shell { grid-template-columns: 1fr; }
        }
        .hb-sidebar {
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            padding: 16px 0;
        }
        .hb-side-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            border-right: 3px solid transparent;
        }
        .hb-side-link:hover { background: #f8fafc; color: #0f172a; }
        .hb-side-link.is-active {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 700;
            border-right-color: #2563eb;
        }
        .hb-main { padding: 20px 24px 48px; }
        .hb-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }
        .hb-title { margin: 0; font-size: 20px; font-weight: 700; color: #0f172a; }
        .hb-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .hb-search {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            min-width: 240px;
        }
        .hb-search input { border: 0; outline: none; width: 100%; font-size: 13px; }
        .hb-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .hb-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 14px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .hb-alert-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #fcd34d;
            border-radius: 6px;
            background: #fffbeb;
            color: #b45309;
            font-size: 13px;
            font-weight: 600;
        }
        .hb-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow-x: auto;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .hb-table { width: 100%; border-collapse: collapse; }
        .hb-table th {
            text-align: left;
            padding: 11px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .hb-table td {
            padding: 12px 14px;
            font-size: 13px;
            color: #0f172a;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .hb-cal-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(125px, 1fr));
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow-x: auto;
        }
        .hb-cal-col {
            border-right: 1px solid #e2e8f0;
            min-height: 420px;
        }
        .hb-cal-col:last-child { border-right: 0; }
        .hb-cal-head {
            text-align: center;
            padding: 10px 6px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .hb-cal-daynum {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-size: 15px;
            font-weight: 700;
            margin: 3px 0;
        }
        .hb-cal-daynum.today { background: #2563eb; color: #ffffff; }
        .hb-cal-item {
            margin: 6px;
            padding: 7px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            border: 1px solid #cbd5e1;
            background: #f1f5f9;
            cursor: pointer;
        }
        .hb-cal-item.booked { background: #dcfce7; border-color: #86efac; color: #14532d; }
        .hb-cal-item.on_hold { background: #dbeafe; border-color: #93c5fd; color: #1e3a8a; }
        .hb-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 60;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .hb-modal {
            width: 100%;
            max-width: 500px;
            background: #ffffff;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22);
        }
    </style>
@endpush

@section('content')
    @php
        $activeTab = $tab ?? 'new';
        $mode = $viewMode ?? 'list';
        $list = $bookings ?? collect();
        $calDays = $calendarDays ?? [];
        $grouped = $list->groupBy(fn ($b) => $b->trip_id ? 'trip-' . $b->trip_id : 'standalone-' . $b->id);
        $total = $list->count();
    @endphp

    <div class="{{ $mode === 'calendar' ? '' : 'hb-shell' }}">
        @if ($mode !== 'calendar')
            <aside class="hb-sidebar" aria-label="Hotel Bookings Menu">
                @foreach ([
                    'new' => 'New',
                    'in_progress' => 'In Progress',
                    'on_hold' => 'On Hold',
                    'booked' => 'Booked',
                    'on_trip' => 'On Trip',
                    'past' => 'Past',
                    'dropped' => 'Dropped',
                    'all' => 'All',
                ] as $tKey => $tLabel)
                    <a href="{{ route('crm.bookings.hotels', ['tab' => $tKey, 'q' => $search ?? '']) }}" class="hb-side-link {{ $activeTab === $tKey ? 'is-active' : '' }}">
                        <span>{{ $tLabel }}</span>
                    </a>
                @endforeach

                <div style="border-top:1px solid #e2e8f0;margin:12px 14px;padding-top:10px;font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;">More Bookings</div>
                <a href="{{ route('crm.bookings.check-in-outs') }}" class="hb-side-link">Check-In / Out</a>
                <a href="{{ route('crm.bookings.operational') }}" class="hb-side-link">Operational</a>
                <a href="{{ route('crm.bookings.visa') }}" class="hb-side-link">Visa Bookings</a>
                <a href="{{ route('crm.trips.quote-bookings-diff') }}" class="hb-side-link">Quote Diffs</a>
            </aside>
        @endif

        <main class="hb-main">
            <div class="hb-head">
                <h2 class="hb-title">Hotel Bookings</h2>
                <div class="hb-toolbar">
                    <form method="GET" action="{{ route('crm.bookings.hotels') }}" class="hb-search">
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <input type="hidden" name="view" value="{{ $mode }}">
                        <span style="color:#94a3b8;font-size:13px;">&#128269;</span>
                        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search by id, destination...">
                    </form>

                    @if ($mode === 'calendar')
                        <a href="{{ route('crm.bookings.hotels', ['tab' => $activeTab, 'view' => 'calendar', 'offset' => ($offset ?? 0) - 1]) }}" class="hb-btn-outline">&lsaquo;</a>
                        <a href="{{ route('crm.bookings.hotels', ['tab' => $activeTab, 'view' => 'calendar', 'offset' => ($offset ?? 0) + 1]) }}" class="hb-btn-outline">&rsaquo;</a>
                        <a href="{{ route('crm.bookings.hotels', ['tab' => $activeTab, 'view' => 'list', 'q' => $search ?? '']) }}" class="hb-btn-primary">List</a>
                    @else
                        <a href="{{ route('crm.bookings.hotels', ['tab' => $activeTab, 'view' => 'calendar', 'q' => $search ?? '']) }}" class="hb-btn-outline">&#128197; Calendar</a>
                    @endif

                    <span class="hb-alert-pill" title="Pending Bookings">&#9888; {{ $pendingAlertCount ?? 0 }}</span>
                    <button type="button" class="hb-btn-primary" onclick="openAddBookingModal()">+ Add Booking</button>
                </div>
            </div>

            @if (session('status'))
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:13px;">
                    {{ session('status') }}
                </div>
            @endif

            @if ($mode === 'calendar')
                <div class="hb-cal-grid">
                    @foreach ($calDays as $dayCol)
                        <div class="hb-cal-col">
                            <div class="hb-cal-head">
                                <div style="font-size:11px;color:#64748b;">{{ $dayCol['date']->format('D') }}</div>
                                <div class="hb-cal-daynum {{ $dayCol['is_today'] ? 'today' : '' }}">{{ $dayCol['date']->format('d') }}</div>
                                <div style="font-size:10.5px;color:#64748b;">{{ $dayCol['date']->format('M, Y') }}</div>
                                <div style="font-size:10.5px;margin-top:6px;color:#475569;">
                                    IN <strong>{{ $dayCol['in'] }}</strong> &nbsp; OUT <strong>{{ $dayCol['out'] }}</strong>
                                </div>
                                <div style="font-size:11px;margin-top:2px;">
                                    <span style="color:#16a34a;font-weight:700;">{{ $dayCol['booked'] }}</span> +
                                    <span style="color:#dc2626;font-weight:700;">{{ $dayCol['pending'] }}</span> =
                                    <strong>{{ $dayCol['total'] }}</strong>
                                </div>
                            </div>
                            <div>
                                @foreach ($dayCol['items'] as $calItem)
                                    @php
                                        $cls = in_array($calItem->status, ['booked', 'confirmed'], true) ? 'booked' : ($calItem->status === 'on_hold' ? 'on_hold' : '');
                                    @endphp
                                    <div class="hb-cal-item {{ $cls }}" onclick="openEditBookingModal({{ $calItem->id }}, @js($calItem->service_name), @js($calItem->status), @js($calItem->voucher_status ?? 'pending'), @js(optional($calItem->check_in_date)->format('Y-m-d') ?? ''), {{ (int) $calItem->nights }}, @js($calItem->amount), @js($calItem->notes ?? ''))">
                                        <div style="font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $calItem->service_name }}</div>
                                        <div style="font-size:10.5px;margin-top:2px;">
                                            {{ $calItem->hotel?->star_rating ? $calItem->hotel->star_rating . '★ • ' : '' }}
                                            {{ $calItem->hotel?->city ?? ($calItem->trip?->destination ?? 'India') }} &bull; {{ $calItem->nights }}N
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="display:flex;align-items:center;gap:10px;font-size:12.5px;color:#64748b;margin-bottom:10px;">
                    <span>Showing {{ $total > 0 ? 1 : 0 }} - {{ $total }} of {{ $total }} Items</span>
                    <a href="{{ route('crm.bookings.hotels', ['tab' => $activeTab]) }}" title="Refresh" style="color:#64748b;text-decoration:none;font-size:14px;">&#8635;</a>
                </div>

                <div class="hb-card">
                    <table class="hb-table">
                        <thead>
                            <tr>
                                <th>Basic Details</th>
                                <th>Hotel</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Tag</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($grouped as $groupItems)
                                @php
                                    $first = $groupItems->first();
                                    $tr = $first->trip;
                                    $bookedCnt = $groupItems->filter(fn ($i) => in_array($i->status, ['booked', 'confirmed'], true))->count();
                                    $voucherCnt = $groupItems->filter(fn ($i) => $i->voucher_status === 'sent')->count();
                                    $totalCnt = $groupItems->count();
                                @endphp
                                @foreach ($groupItems as $idx => $bk)
                                    <tr>
                                        @if ($idx === 0)
                                            <td rowspan="{{ $totalCnt }}" style="min-width:220px;border-right:1px solid #f1f5f9;">
                                                @if ($tr)
                                                    <a href="{{ route('crm.trips.show', $tr->id) }}" style="color:#0284c7;font-weight:700;text-decoration:none;font-size:14px;">
                                                        {{ $tr->guest_name }} &bull; {{ $tr->destination ?: 'Trip' }}
                                                    </a>
                                                    <div style="font-size:12px;color:#475569;margin-top:3px;">
                                                        # {{ $tr->trip_code }} &bull; {{ $tr->source?->name ?? 'Direct Call' }} &bull; INR {{ number_format((float) $tr->total_amount, 0) }}
                                                    </div>
                                                    <div style="font-size:12px;color:#0f172a;margin-top:3px;">
                                                        {{ optional($tr->start_date)->format('d M, Y') ?? 'Flexible' }} &bull; {{ $tr->nights + 1 }}D &bull; {{ $tr->adults }}A{{ $tr->children > 0 ? ', ' . $tr->children . 'C' : '' }}
                                                    </div>
                                                    <div style="font-size:11.5px;color:#64748b;margin-top:6px;">
                                                        {{ $tr->assignedUser?->name ?? 'Unassigned' }}
                                                    </div>
                                                @else
                                                    <strong>{{ $bk->booking_code }}</strong>
                                                    <div style="font-size:12px;color:#64748b;">Standalone Booking</div>
                                                @endif
                                            </td>
                                        @endif

                                        <td>
                                            @if ($idx === 0)
                                                <div style="font-weight:700;font-size:13.5px;margin-bottom:6px;">
                                                    {{ $bookedCnt }} / {{ $totalCnt }} Booked &bull; {{ $voucherCnt }} / {{ $totalCnt }} Voucher Sent
                                                </div>
                                            @endif
                                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                                <div>
                                                    <span style="color:#0284c7;font-weight:600;">{{ $bk->service_name }}</span>
                                                    @if ($bk->hotel)
                                                        <span style="font-size:11.5px;color:#64748b;">{{ $bk->hotel->city }}{{ $bk->hotel->star_rating ? ', ' . $bk->hotel->star_rating . ' Star' : '' }}</span>
                                                    @endif
                                                </div>
                                                <button type="button" onclick="openEditBookingModal({{ $bk->id }}, @js($bk->service_name), @js($bk->status), @js($bk->voucher_status ?? 'pending'), @js(optional($bk->check_in_date)->format('Y-m-d') ?? ''), {{ (int) $bk->nights }}, @js($bk->amount), @js($bk->notes ?? ''))" style="border:0;background:none;color:#64748b;cursor:pointer;" title="Edit">&#9998;</button>
                                            </div>
                                        </td>
                                        <td style="white-space:nowrap;">
                                            {{ optional($bk->check_in_date)->format('d M') ?? 'Flexible' }} &bull; {{ $bk->nights }}N
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <button type="button" onclick="openEditBookingModal({{ $bk->id }}, @js($bk->service_name), @js($bk->status), @js($bk->voucher_status ?? 'pending'), @js(optional($bk->check_in_date)->format('Y-m-d') ?? ''), {{ (int) $bk->nights }}, @js($bk->amount), @js($bk->notes ?? ''))" style="border:0;background:none;padding:0;font-weight:600;color:#0f172a;cursor:pointer;">
                                                {{ ucwords(str_replace('_', ' ', $bk->status)) }} &#9998;
                                            </button>
                                            <form method="POST" action="{{ route('crm.bookings.destroy', $bk) }}" style="display:inline;margin-left:6px;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="border:0;background:none;color:#dc2626;font-size:11.5px;cursor:pointer;">Delete</button>
                                            </form>
                                        </td>
                                        <td>
                                            @foreach (($tr?->tags ?? []) as $tg)
                                                <span style="padding:2px 6px;border-radius:4px;background:#0284c7;color:#fff;font-size:11px;font-weight:600;">{{ $tg }}</span>
                                            @endforeach
                                        </td>
                                        <td style="font-size:12px;color:#475569;">{{ $bk->notes ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="6" style="padding:32px;text-align:center;color:#64748b;">
                                        No hotel bookings in this tab. Click <strong>+ Add Booking</strong> to create one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </main>
    </div>

    {{-- Add / Edit Booking Modal --}}
    <div id="bookingModal" class="hb-modal-backdrop" role="dialog" aria-modal="true">
        <div class="hb-modal">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <h3 id="bkModalTitle" style="margin:0;font-size:16px;font-weight:700;">Add Hotel Booking</h3>
                <button type="button" onclick="document.getElementById('bookingModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">&times;</button>
            </div>
            <form id="bookingForm" method="POST" action="{{ route('crm.bookings.store') }}">
                @csrf
                <input type="hidden" name="_method" id="bkMethod" value="POST">
                <input type="hidden" name="type" value="hotel">

                <div id="bkTripRow" style="margin-bottom:10px;">
                    <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Linked Trip (optional)</label>
                    <select name="trip_id" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;background:#fff;">
                        <option value="">None</option>
                        @foreach (($trips ?? collect()) as $tr)
                            <option value="{{ $tr->id }}">{{ $tr->trip_code }} — {{ $tr->guest_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Hotel / Service Name</label>
                    <input id="bkServiceName" name="service_name" type="text" required placeholder="e.g. Four Points by Sheraton" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;box-sizing:border-box;">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Check-In</label>
                        <input id="bkCheckIn" name="check_in_date" type="date" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 8px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Nights</label>
                        <input id="bkNights" name="nights" type="number" min="0" value="1" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 8px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Amount</label>
                        <input id="bkAmount" name="amount" type="number" step="0.01" min="0" value="0" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 8px;">
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Booking Status</label>
                        <select id="bkStatus" name="status" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 8px;background:#fff;">
                            <option value="initialized">Initialized</option>
                            <option value="in_progress">In Progress</option>
                            <option value="on_hold">On Hold</option>
                            <option value="booked">Booked</option>
                            <option value="dropped">Dropped</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Voucher Status</label>
                        <select id="bkVoucher" name="voucher_status" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 8px;background:#fff;">
                            <option value="pending">Pending</option>
                            <option value="sent">Voucher Sent</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Comments / Notes</label>
                    <textarea id="bkNotes" name="notes" rows="2" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;box-sizing:border-box;"></textarea>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="document.getElementById('bookingModal').style.display='none'" class="hb-btn-outline">Cancel</button>
                    <button type="submit" class="hb-btn-primary">Save Booking</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddBookingModal() {
            document.getElementById('bookingForm').action = @js(route('crm.bookings.store'));
            document.getElementById('bkMethod').value = 'POST';
            document.getElementById('bkModalTitle').textContent = 'Add Hotel Booking';
            document.getElementById('bkTripRow').style.display = 'block';
            document.getElementById('bkServiceName').value = '';
            document.getElementById('bkCheckIn').value = '';
            document.getElementById('bkNights').value = '1';
            document.getElementById('bkAmount').value = '0';
            document.getElementById('bkStatus').value = 'initialized';
            document.getElementById('bkVoucher').value = 'pending';
            document.getElementById('bkNotes').value = '';
            document.getElementById('bookingModal').style.display = 'flex';
        }

        function openEditBookingModal(id, name, status, voucher, checkIn, nights, amount, notes) {
            document.getElementById('bookingForm').action = @js(route('crm.bookings.update', '__id__')).replace('__id__', id);
            document.getElementById('bkMethod').value = 'PUT';
            document.getElementById('bkModalTitle').textContent = 'Update Booking';
            document.getElementById('bkTripRow').style.display = 'none';
            document.getElementById('bkServiceName').value = name || '';
            document.getElementById('bkStatus').value = status || 'initialized';
            document.getElementById('bkVoucher').value = voucher || 'pending';
            document.getElementById('bkCheckIn').value = checkIn || '';
            document.getElementById('bkNights').value = nights ?? 1;
            document.getElementById('bkAmount').value = amount ?? 0;
            document.getElementById('bkNotes').value = notes || '';
            document.getElementById('bookingModal').style.display = 'flex';
        }
    </script>
@endsection
