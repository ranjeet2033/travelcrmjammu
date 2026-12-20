@extends('layouts.travelcrm')

@section('title', 'Trips | TravelCRM')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .trp-shell {
            display: grid;
            grid-template-columns: 235px minmax(0, 1fr);
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        @media (max-width: 840px) {
            .trp-shell { grid-template-columns: 1fr; }
        }
        .trp-sidebar {
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            padding: 18px 12px;
        }
        .trp-side-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            padding: 6px 12px;
        }
        .trp-side-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            margin-bottom: 2px;
        }
        .trp-side-link:hover { background: #f8fafc; color: #0f172a; }
        .trp-side-link.is-active { background: #eff6ff; color: #1d4ed8; font-weight: 600; }
        .trp-count {
            padding: 1px 7px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
        }
        .trp-side-link.is-active .trp-count { background: #dbeafe; color: #1d4ed8; }
        .trp-main { padding: 24px 28px 48px; }
        .trp-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }
        .trp-title { margin: 0; font-size: 20px; font-weight: 700; color: #0f172a; }
        .trp-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .trp-search {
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
        .trp-search input { border: 0; outline: none; width: 100%; font-size: 13px; }
        .trp-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 16px;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 0;
            cursor: pointer;
        }
        .trp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: visible;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .trp-table { width: 100%; border-collapse: collapse; }
        .trp-table th {
            text-align: left;
            padding: 11px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .trp-table td {
            padding: 12px 14px;
            font-size: 13px;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        .trp-table tr:last-child td { border-bottom: 0; }
        .trp-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }
        .trp-badge.new_query { background: #eff6ff; color: #1d4ed8; }
        .trp-badge.quote_sent { background: #f5f3ff; color: #6d28d9; }
        .trp-badge.in_progress { background: #fef3c7; color: #92400e; }
        .trp-badge.converted { background: #ecfdf5; color: #047857; }
        .trp-badge.cancelled { background: #fef2f2; color: #b91c1c; }
        .trp-tag-pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            color: #ffffff;
            background: #0284c7;
            margin: 1px 3px 1px 0;
        }
        .trp-menu-wrap { position: relative; display: inline-block; }
        .trp-menu-btn {
            background: transparent;
            border: 0;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            color: #475569;
        }
        .trp-menu-btn:hover { background: #f1f5f9; }
        .trp-menu-pop {
            display: none;
            position: absolute;
            right: 0;
            top: 30px;
            min-width: 175px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14);
            z-index: 40;
            padding: 6px;
        }
        .trp-menu-pop.open { display: block; }
        .trp-menu-item {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            text-align: left;
            padding: 8px 10px;
            border: 0;
            background: transparent;
            border-radius: 6px;
            font-size: 13px;
            color: #0f172a;
            cursor: pointer;
            text-decoration: none;
        }
        .trp-menu-item:hover { background: #f8fafc; }
        .trp-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 60;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .trp-modal {
            width: 100%;
            background: #ffffff;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22);
        }
    </style>
@endpush

@section('content')
    @php
        $activeStatus = $status ?? 'all';
        $tabCounts = $counts ?? ['all' => 0, 'new_query' => 0, 'quote_sent' => 0, 'in_progress' => 0, 'converted' => 0, 'cancelled' => 0];
        $list = $trips ?? collect();
        $total = $list->count();
        $tagColors = ($tags ?? collect())->pluck('color', 'name')->all();
    @endphp

    <div class="trp-shell">
        <aside class="trp-sidebar" aria-label="Trips Menu">
            <div class="trp-side-label">Trip Stages</div>
            @foreach ([
                'all' => 'All Trips',
                'new_query' => 'New Query',
                'quote_sent' => 'Quote Sent',
                'in_progress' => 'In Progress',
                'converted' => 'Converted',
                'cancelled' => 'Cancelled',
            ] as $stKey => $stLabel)
                <a href="{{ route('crm.trips.index', ['status' => $stKey]) }}" class="trp-side-link {{ $activeStatus === $stKey ? 'is-active' : '' }}">
                    <span>{{ $stLabel }}</span>
                    <span class="trp-count">{{ $tabCounts[$stKey] ?? 0 }}</span>
                </a>
            @endforeach

            <div class="trp-side-label" style="margin-top:14px;">Trips Modules</div>
            <a href="{{ route('crm.trips.quotes') }}" class="trp-side-link"><span>Quotations</span></a>
            <a href="{{ route('crm.trips.plan-requests') }}" class="trp-side-link"><span>Plan Requests</span></a>
            <a href="{{ route('crm.trips.mail-messages') }}" class="trp-side-link"><span>Mail Messages</span></a>
            <a href="{{ route('crm.trips.sales-reports') }}" class="trp-side-link"><span>Sales Reports</span></a>
            <a href="{{ route('crm.trips.check-in-out-reports') }}" class="trp-side-link"><span>Check-In / Out</span></a>
            <a href="{{ route('crm.trips.quote-bookings-diff') }}" class="trp-side-link"><span>Quote vs Bookings</span></a>
        </aside>

        <main class="trp-main">
            <div class="trp-head">
                <h2 class="trp-title">Trips</h2>
                <div class="trp-toolbar">
                    <form method="GET" action="{{ route('crm.trips.index') }}" style="display:flex;gap:8px;align-items:center;margin:0;">
                        <input type="hidden" name="status" value="{{ $activeStatus }}">
                        <div class="trp-search">
                            <span style="color:#94a3b8;font-size:13px;">&#128269;</span>
                            <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search trip ID, guest, phone numbers...">
                        </div>
                        <select name="destination_id" onchange="this.form.submit()" style="height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="">All Destinations</option>
                            @foreach (($destinations ?? collect()) as $dest)
                                <option value="{{ $dest->id }}" @selected((string) ($destinationId ?? '') === (string) $dest->id)>{{ $dest->name }}</option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('crm.trips.create') }}" class="trp-btn-primary">Add New Query</a>
                </div>
            </div>

            @if (session('status'))
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:13px;">
                    {{ session('status') }}
                </div>
            @endif

            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
                Showing {{ $total > 0 ? 1 : 0 }} - {{ $total }} of {{ $total }} Items
            </div>

            <div class="trp-card">
                <table class="trp-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Contact</th>
                            <th>Destination</th>
                            <th>Amount</th>
                            <th>Sales Team</th>
                            <th>Tags</th>
                            <th>Follow-up</th>
                            <th style="text-align:right;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($list as $trip)
                            @php
                                $tripTags = is_array($trip->tags ?? null) ? $trip->tags : [];
                                $latestTask = $trip->tasks->where('status', 'pending')->sortByDesc('id')->first();
                                $isOverdue = $latestTask && $latestTask->due_at && $latestTask->due_at->lt(now());
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('crm.trips.show', $trip->id) }}" style="color:#0284c7;font-weight:700;text-decoration:none;">
                                        {{ $trip->trip_code }} &rsaquo;
                                    </a>
                                    <div style="margin-top:4px;">
                                        <span class="trp-badge {{ $trip->status }}">{{ ucwords(str_replace('_', ' ', $trip->status)) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight:600;">{{ $trip->source?->name ?? 'Direct Call' }}</div>
                                    <div style="font-size:12px;color:#475569;">{{ $trip->guest_name }}</div>
                                </td>
                                <td>
                                    <div>{{ $trip->destination ?: ($trip->tripDestination?->name ?? 'Custom') }}</div>
                                    <div style="font-size:11.5px;color:#64748b;">
                                        {{ optional($trip->start_date)->format('d M') ?? 'Flexible' }} &bull; {{ $trip->nights }}N &bull; {{ $trip->adults }}A{{ $trip->children > 0 ? '+' . $trip->children . 'C' : '' }}
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight:600;">INR {{ number_format((float) $trip->total_amount, 0) }}</div>
                                    <div style="font-size:11.5px;color:#64748b;">{{ optional($trip->created_at)->diffForHumans() }}</div>
                                </td>
                                <td>{{ $trip->assignedUser?->name ?? 'Unassigned' }}</td>
                                <td>
                                    @forelse ($tripTags as $tgName)
                                        <span class="trp-tag-pill" style="background:{{ $tagColors[$tgName] ?? '#0284c7' }};">{{ $tgName }}</span>
                                    @empty
                                        <span style="color:#94a3b8;font-size:12px;">—</span>
                                    @endforelse
                                </td>
                                <td>
                                    @if ($latestTask)
                                        <div style="font-size:12.5px;color:#0f172a;">{{ $latestTask->title }}</div>
                                        <div style="font-size:11.5px;color:{{ $isOverdue ? '#b91c1c' : '#64748b' }};margin-top:2px;">
                                            @if ($isOverdue)
                                                &#9888;
                                            @endif
                                            {{ optional($latestTask->due_at)->diffForHumans() ?? 'Scheduled' }}
                                        </div>
                                    @else
                                        <span style="font-size:12px;color:#64748b;">{{ optional($trip->updated_at)->diffForHumans() }}</span>
                                    @endif
                                </td>
                                <td style="text-align:right;">
                                    <div class="trp-menu-wrap">
                                        <button type="button" class="trp-menu-btn" onclick="toggleTripMenu(this)" aria-label="Trip Actions">&#8942;</button>
                                        <div class="trp-menu-pop">
                                            <button type="button" class="trp-menu-item" onclick="openFollowupModal({{ $trip->id }})">
                                                <span>&#128172;</span>
                                                <span>Add Follow-up</span>
                                            </button>
                                            <button type="button" class="trp-menu-item" onclick="openEditTagsModal({{ $trip->id }}, @js($tripTags))">
                                                <span>&#127991;</span>
                                                <span>Update Tags</span>
                                            </button>
                                            <hr style="border:0;border-top:1px solid #e2e8f0;margin:4px 0;">
                                            <form method="POST" action="{{ route('crm.trips.cancel', $trip) }}" style="margin:0;">
                                                @csrf
                                                <button type="submit" class="trp-menu-item" style="color:#b45309;">
                                                    <span>&#8856;</span>
                                                    <span>Cancel Query</span>
                                                </button>
                                            </form>
                                            <a href="{{ route('crm.trips.show', $trip->id) }}" class="trp-menu-item">View Details</a>
                                            <form method="POST" action="{{ route('crm.trips.destroy', $trip) }}" style="margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="trp-menu-item" style="color:#dc2626;">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="padding:32px;text-align:center;color:#64748b;">
                                    No trips found. Click <strong>Add New Query</strong> to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    {{-- Add Task/Comment Modal --}}
    <div id="followupModal" class="trp-modal-backdrop" role="dialog" aria-modal="true">
        <div class="trp-modal" style="max-width:600px;">
            <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;">
                <h3 style="margin:0;font-size:17px;font-weight:700;">Add Task/Comment</h3>
                <button type="button" onclick="document.getElementById('followupModal').style.display='none'" style="border:0;background:transparent;font-size:18px;cursor:pointer;color:#64748b;">&times;</button>
            </div>
            <form id="followupForm" method="POST" action="">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Comment</label>
                    <textarea name="comment" rows="3" required placeholder="Body of the comment here..." style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:10px;font-size:13px;box-sizing:border-box;"></textarea>
                </div>

                <label style="display:flex;align-items:flex-start;gap:10px;padding:12px;border-radius:6px;background:#f8fafc;border:1px solid #e2e8f0;margin-bottom:16px;cursor:pointer;">
                    <input type="checkbox" name="actionable" value="1" checked style="margin-top:3px;">
                    <div>
                        <div style="font-size:13px;font-weight:600;color:#0f172a;">Mark it as actionable comment</div>
                        <div style="font-size:12px;color:#64748b;">This will make it showup in the demanding comments section</div>
                    </div>
                </label>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Due Date <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                        <input name="due_at" type="datetime-local" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;box-sizing:border-box;">
                        <div style="font-size:11.5px;color:#64748b;margin-top:4px;">If it needs to be resolved at a specific time</div>
                    </div>
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Assign To Someone <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                        <select name="assigned_user_id" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;box-sizing:border-box;">
                            <option value="">Type to search...</option>
                            @foreach (($users ?? collect()) as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                        <div style="font-size:11.5px;color:#64748b;margin-top:4px;">Please leave empty if you want to work on it yourself.</div>
                    </div>
                </div>

                <div style="display:flex;gap:12px;align-items:center;">
                    <button type="submit" class="trp-btn-primary">Save</button>
                    <button type="button" onclick="document.getElementById('followupModal').style.display='none'" style="height:36px;padding:0 14px;border:0;background:transparent;color:#475569;font-size:13px;cursor:pointer;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Tags Modal --}}
    <div id="editTagsModal" class="trp-modal-backdrop" role="dialog" aria-modal="true">
        <div class="trp-modal" style="max-width:460px;">
            <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;">
                <h3 style="margin:0;font-size:17px;font-weight:700;">Edit Tags</h3>
                <button type="button" onclick="document.getElementById('editTagsModal').style.display='none'" style="border:0;background:transparent;font-size:18px;cursor:pointer;color:#64748b;">&times;</button>
            </div>
            <form id="editTagsForm" method="POST" action="">
                @csrf
                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px;">Select tags</label>
                <input type="text" placeholder="Type to search..." oninput="filterEditTags(this.value)" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;margin-bottom:10px;box-sizing:border-box;">
                <div id="editTagsChecklist" style="max-height:190px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:6px;padding:6px;margin-bottom:18px;">
                    @forelse (($tags ?? collect()) as $tg)
                        <label class="et-opt" data-label="{{ strtolower($tg->name) }}" style="display:flex;align-items:center;gap:8px;padding:6px 8px;font-size:13px;cursor:pointer;">
                            <input type="checkbox" name="tags[]" value="{{ $tg->name }}">
                            <span class="trp-tag-pill" style="background:{{ $tg->color ?: '#0284c7' }};">{{ $tg->name }}</span>
                        </label>
                    @empty
                        <div style="padding:8px;font-size:12px;color:#94a3b8;">No tags available.</div>
                    @endforelse
                </div>
                <div style="display:flex;gap:12px;align-items:center;">
                    <button type="submit" class="trp-btn-primary">Save</button>
                    <button type="button" onclick="document.getElementById('editTagsModal').style.display='none'" style="height:36px;padding:0 14px;border:0;background:transparent;color:#475569;font-size:13px;cursor:pointer;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleTripMenu(btn) {
            const pop = btn.nextElementSibling;
            document.querySelectorAll('.trp-menu-pop').forEach(function (p) {
                if (p !== pop) p.classList.remove('open');
            });
            pop.classList.toggle('open');
        }

        function openFollowupModal(tripId) {
            document.querySelectorAll('.trp-menu-pop').forEach(function (p) { p.classList.remove('open'); });
            document.getElementById('followupForm').action = @js(route('crm.trips.followup.store', '__id__')).replace('__id__', tripId);
            document.getElementById('followupModal').style.display = 'flex';
        }

        function openEditTagsModal(tripId, currentTags) {
            document.querySelectorAll('.trp-menu-pop').forEach(function (p) { p.classList.remove('open'); });
            document.getElementById('editTagsForm').action = @js(route('crm.trips.tags.update', '__id__')).replace('__id__', tripId);
            const active = Array.isArray(currentTags) ? currentTags : [];
            document.querySelectorAll('#editTagsChecklist input[type="checkbox"]').forEach(function (cb) {
                cb.checked = active.includes(cb.value);
            });
            document.getElementById('editTagsModal').style.display = 'flex';
        }

        function filterEditTags(term) {
            const q = term.trim().toLowerCase();
            document.querySelectorAll('.et-opt').forEach(function (opt) {
                opt.style.display = (opt.dataset.label || '').includes(q) ? 'flex' : 'none';
            });
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.trp-menu-wrap')) {
                document.querySelectorAll('.trp-menu-pop').forEach(function (p) { p.classList.remove('open'); });
            }
        });
    </script>
@endsection
