@extends('layouts.travelcrm')

@section('title', 'Automations | Settings')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .auto-title {
            margin: 0 0 12px;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .auto-tabs {
            display: flex;
            gap: 24px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }
        .auto-tab {
            padding: 10px 2px;
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        .auto-tab.is-active {
            color: #1d4ed8;
            font-weight: 600;
            border-bottom-color: #2563eb;
        }
        .auto-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }
        .auto-search {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            min-width: 260px;
        }
        .auto-search input {
            border: 0;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #0f172a;
        }
        .auto-btn-new {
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
        }
        .auto-btn-new:hover {
            background: #1d4ed8;
        }
        .auto-empty-wrap {
            padding: 14px 0 8px;
        }
        .auto-empty-lead {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            padding-bottom: 18px;
            margin-bottom: 18px;
            border-bottom: 1px solid #e2e8f0;
        }
        .auto-empty-sub {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 6px;
        }
        .auto-empty-desc {
            font-size: 13px;
            color: #475569;
            margin: 0;
        }
        .auto-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }
        .auto-badge.active {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .auto-badge.paused {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }
        .auto-mini-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            border-radius: 5px;
            padding: 3px 9px;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
        }
        .auto-mini-btn:hover {
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .auto-mini-btn.danger:hover {
            border-color: #fecaca;
            color: #dc2626;
        }
    </style>
@endpush

@section('content')
    @php
        $activeTab = $tab ?? 'definitions';
        $list = $items ?? collect();
        $scheduleList = $schedules ?? collect();
        $runList = $runs ?? collect();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'settings', 'activeItem' => 'automations'])
        <h2 class="auto-title">Automations</h2>

        <div class="auto-tabs" role="tablist">
            <a href="{{ route('crm.organization.automations', ['tab' => 'definitions']) }}" class="auto-tab {{ $activeTab === 'definitions' ? 'is-active' : '' }}">Definitions</a>
            <a href="{{ route('crm.organization.automations', ['tab' => 'schedules']) }}" class="auto-tab {{ $activeTab === 'schedules' ? 'is-active' : '' }}">Schedules</a>
            <a href="{{ route('crm.organization.automations', ['tab' => 'runs']) }}" class="auto-tab {{ $activeTab === 'runs' ? 'is-active' : '' }}">Runs</a>
        </div>

        @if ($activeTab === 'definitions')
            <div class="auto-head">
                <h3 style="margin:0;font-size:17px;font-weight:700;color:#0f172a;">Automations</h3>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <form method="GET" action="{{ route('crm.organization.automations') }}" class="auto-search">
                        <input type="hidden" name="tab" value="definitions">
                        <span style="color:#94a3b8;font-size:13px;">&#128269;</span>
                        <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search...">
                    </form>
                    <a href="{{ route('crm.organization.automations.create') }}" class="auto-btn-new">+ New Automation</a>
                </div>
            </div>

            @if ($list->isEmpty())
                <div class="auto-empty-wrap">
                    <div class="auto-empty-lead">Automations help you turn business events and scheduled checkpoints into repeatable action flows.</div>
                    <h4 class="auto-empty-sub">What you can manage here</h4>
                    <p class="auto-empty-desc">Create automation definitions, edit their communication setup, and remove ones you no longer need.</p>
                </div>
            @else
                <div class="org-table-card">
                    <table class="org-table">
                        <thead>
                            <tr>
                                <th>Automation</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($list as $auto)
                                @php $meta = is_array($auto->meta) ? $auto->meta : []; @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('crm.organization.automations.edit', $auto) }}" style="color:#0284c7;font-weight:600;text-decoration:none;">{{ $auto->title }}</a>
                                        @if ($auto->description)
                                            <div style="font-size:12px;color:#64748b;margin-top:2px;">{{ $auto->description }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $meta['category'] ?? 'Custom' }}</td>
                                    <td>
                                        <span class="auto-badge {{ $auto->is_active ? 'active' : 'paused' }}">
                                            {{ $auto->is_active ? 'Active' : 'Paused' }}
                                        </span>
                                    </td>
                                    <td>{{ $auto->created_by ?: 'Company Admin' }}</td>
                                    <td style="text-align:right;white-space:nowrap;">
                                        <form method="POST" action="{{ route('crm.organization.automations.run', $auto) }}" style="display:inline;margin:0;">
                                            @csrf
                                            <button type="submit" class="auto-mini-btn">Run Now</button>
                                        </form>
                                        <a href="{{ route('crm.organization.automations.edit', $auto) }}" class="auto-mini-btn">Edit</a>
                                        <form method="POST" action="{{ route('crm.organization.items.toggle', $auto) }}" style="display:inline;margin:0;">
                                            @csrf
                                            <button type="submit" class="auto-mini-btn">{{ $auto->is_active ? 'Pause' : 'Resume' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('crm.organization.items.destroy', $auto) }}" style="display:inline;margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="auto-mini-btn danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @elseif ($activeTab === 'schedules')
            @if ($scheduleList->isEmpty())
                <div class="auto-empty-wrap">
                    <div class="auto-empty-lead">No scheduled automations configured yet.</div>
                    <p class="auto-empty-desc">Create a schedule-based automation such as Trip Day Plan to Customer or Instalment Payment Reminder.</p>
                </div>
            @else
                <div class="org-table-card">
                    <table class="org-table">
                        <thead>
                            <tr>
                                <th>Automation</th>
                                <th>Schedule</th>
                                <th>Status</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($scheduleList as $sched)
                                @php $meta = is_array($sched->meta) ? $sched->meta : []; @endphp
                                <tr>
                                    <td><strong>{{ $sched->title }}</strong></td>
                                    <td>{{ ($meta['send_on'] ?? 'Scheduled') . ' at ' . ($meta['send_time'] ?? '09:00') }}</td>
                                    <td>
                                        <span class="auto-badge {{ $sched->is_active ? 'active' : 'paused' }}">{{ $sched->is_active ? 'Active' : 'Paused' }}</span>
                                    </td>
                                    <td style="text-align:right;">
                                        <form method="POST" action="{{ route('crm.organization.automations.run', $sched) }}" style="display:inline;margin:0;">
                                            @csrf
                                            <button type="submit" class="auto-mini-btn">Run Now</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @else
            @if ($runList->isEmpty())
                <div class="auto-empty-wrap">
                    <div class="auto-empty-lead">No automation runs recorded yet.</div>
                    <p class="auto-empty-desc">Trigger an automation manually or wait for an event/schedule to execute.</p>
                </div>
            @else
                <div class="org-table-card">
                    <table class="org-table">
                        <thead>
                            <tr>
                                <th>Automation</th>
                                <th>Trigger</th>
                                <th>Status</th>
                                <th>Executed By</th>
                                <th style="text-align:right;">Executed At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($runList as $run)
                                @php $meta = is_array($run->meta) ? $run->meta : []; @endphp
                                <tr>
                                    <td><strong>{{ $run->title }}</strong></td>
                                    <td>{{ $meta['trigger'] ?? 'Event' }}</td>
                                    <td><span class="auto-badge {{ $run->is_active ? 'active' : 'paused' }}">{{ $meta['status'] ?? 'Success' }}</span></td>
                                    <td>{{ $run->created_by ?: 'System' }}</td>
                                    <td style="text-align:right;">{{ optional($run->created_at)->format('d M, Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    @endcomponent
@endsection
