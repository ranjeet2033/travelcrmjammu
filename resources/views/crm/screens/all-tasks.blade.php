@extends('layouts.travelcrm')

@section('title', 'All Tasks | TravelCRM')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .tsk-shell {
            display: grid;
            grid-template-columns: 235px minmax(0, 1fr);
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        @media (max-width: 820px) {
            .tsk-shell {
                grid-template-columns: 1fr;
            }
        }
        .tsk-sidebar {
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            padding: 18px 12px;
        }
        .tsk-side-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            padding: 6px 12px;
        }
        .tsk-side-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            margin-bottom: 2px;
        }
        .tsk-side-link:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .tsk-side-link.is-active {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
        }
        .tsk-count {
            padding: 1px 7px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
        }
        .tsk-side-link.is-active .tsk-count {
            background: #dbeafe;
            color: #1d4ed8;
        }
        .tsk-main {
            padding: 24px 28px 48px;
        }
        .tsk-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
        }
        .tsk-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .tsk-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .tsk-search-box {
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
        .tsk-search-box input {
            border: 0;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #0f172a;
        }
        .tsk-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .tsk-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 16px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .tsk-btn-primary:hover {
            background: #1d4ed8;
        }
        .tsk-filters {
            display: none;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 14px;
        }
        .tsk-filters.open {
            display: block;
        }
        .tsk-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .tsk-table {
            width: 100%;
            border-collapse: collapse;
        }
        .tsk-table th {
            text-align: left;
            padding: 11px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .tsk-table td {
            padding: 12px 14px;
            font-size: 13px;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        .tsk-table tr:last-child td {
            border-bottom: 0;
        }
        .tsk-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }
        .tsk-badge.high { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .tsk-badge.normal { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .tsk-badge.low { background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; }
        .tsk-badge.pending { background: #fef3c7; color: #92400e; }
        .tsk-badge.completed { background: #ecfdf5; color: #047857; }
        .tsk-mini-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            border-radius: 5px;
            padding: 4px 9px;
            font-size: 12px;
            cursor: pointer;
        }
        .tsk-mini-btn:hover {
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .tsk-mini-btn.danger:hover {
            border-color: #fecaca;
            color: #dc2626;
        }
        .tsk-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 60;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .tsk-modal {
            width: 100%;
            max-width: 540px;
            background: #ffffff;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2);
        }
    </style>
@endpush

@section('content')
    @php
        $activeTab = $tab ?? 'all';
        $tabCounts = $counts ?? ['all' => 0, 'today' => 0, 'yesterday' => 0, 'overdue' => 0, 'upcoming' => 0, 'completed' => 0];
        $taskList = $tasks ?? collect();
        $total = $taskList->count();
        $filtersOpen = ($priority ?? '') !== '' || ($assignedUserId ?? '') !== '';
    @endphp

    <div class="tsk-shell">
        <aside class="tsk-sidebar" aria-label="Tasks Menu">
            <div class="tsk-side-label">Task Views</div>
            @foreach ([
                'all' => 'All Tasks',
                'today' => 'Today',
                'yesterday' => 'Yesterday',
                'overdue' => 'Overdue',
                'upcoming' => 'Upcoming',
                'completed' => 'Completed',
            ] as $tabKey => $tabLabel)
                <a href="{{ route('crm.tasks.index', ['tab' => $tabKey]) }}" class="tsk-side-link {{ $activeTab === $tabKey ? 'is-active' : '' }}">
                    <span>{{ $tabLabel }}</span>
                    <span class="tsk-count">{{ $tabCounts[$tabKey] ?? 0 }}</span>
                </a>
            @endforeach

            <div class="tsk-side-label" style="margin-top:16px;">Workspace</div>
            <a href="{{ route('crm.notifications.index') }}" class="tsk-side-link">
                <span>Notifications</span>
            </a>
            <a href="{{ route('crm.tasks.release-notes') }}" class="tsk-side-link">
                <span>What's New</span>
            </a>
        </aside>

        <main class="tsk-main">
            <div class="tsk-head">
                <h2 class="tsk-title">All Tasks</h2>
                <div class="tsk-toolbar">
                    <form method="GET" action="{{ route('crm.tasks.index') }}" class="tsk-search-box">
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <span style="color:#94a3b8;font-size:13px;">&#128269;</span>
                        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search tasks, guests, trip codes...">
                    </form>
                    <button type="button" class="tsk-btn-outline" onclick="document.getElementById('tskFilters').classList.toggle('open')">
                        Filters
                    </button>
                    <button type="button" class="tsk-btn-primary" onclick="openNewTaskModal()">+ New Task</button>
                </div>
            </div>

            <div id="tskFilters" class="tsk-filters {{ $filtersOpen ? 'open' : '' }}">
                <form method="GET" action="{{ route('crm.tasks.index') }}" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    <input type="hidden" name="q" value="{{ $search ?? '' }}">
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Priority</label>
                        <select name="priority" style="height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="">All Priorities</option>
                            <option value="high" @selected(($priority ?? '') === 'high')>High</option>
                            <option value="normal" @selected(($priority ?? '') === 'normal')>Normal</option>
                            <option value="low" @selected(($priority ?? '') === 'low')>Low</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Assigned To</label>
                        <select name="assigned_user_id" style="height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="">Everyone</option>
                            @foreach (($users ?? collect()) as $u)
                                <option value="{{ $u->id }}" @selected((string) ($assignedUserId ?? '') === (string) $u->id)>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="tsk-btn-primary" style="height:34px;">Apply</button>
                    <a href="{{ route('crm.tasks.index', ['tab' => $activeTab]) }}" class="tsk-btn-outline" style="height:34px;">Reset</a>
                </form>
            </div>

            <div style="display:flex;align-items:center;gap:10px;font-size:12.5px;color:#64748b;margin-bottom:10px;">
                <span>Showing {{ $total > 0 ? 1 : 0 }} - {{ $total }} of {{ $total }} Items</span>
                <a href="{{ route('crm.tasks.index', ['tab' => $activeTab]) }}" title="Refresh" style="color:#64748b;text-decoration:none;font-size:14px;">&#8635;</a>
            </div>

            <div class="tsk-card">
                <table class="tsk-table">
                    <thead>
                        <tr>
                            <th>Due At</th>
                            <th>Task / Description</th>
                            <th>Trip Source</th>
                            <th>Guest</th>
                            <th>Assigned To</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($taskList as $task)
                            @php
                                $isOverdue = $task->status === 'pending' && $task->due_at && $task->due_at->lt(now()->startOfDay());
                            @endphp
                            <tr>
                                <td style="white-space:nowrap;">
                                    <div style="font-weight:600;">{{ optional($task->due_at)->format('d M, Y') ?? 'No Due Date' }}</div>
                                    <div style="font-size:11.5px;color:#64748b;">{{ optional($task->due_at)->format('h:i A') }}</div>
                                    @if ($isOverdue)
                                        <span class="tsk-badge high" style="margin-top:4px;">Overdue</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight:600;color:#0f172a;{{ $task->status === 'completed' ? 'text-decoration:line-through;color:#64748b;' : '' }}">
                                        {{ $task->title }}
                                    </div>
                                    @if ($task->description)
                                        <div style="font-size:12px;color:#64748b;margin-top:2px;">{{ $task->description }}</div>
                                    @endif
                                    <span class="tsk-badge {{ $task->priority }}" style="margin-top:4px;">{{ ucfirst($task->priority) }}</span>
                                </td>
                                <td>Direct</td>
                                <td>
                                    @if ($task->trip)
                                        <div style="font-weight:500;">{{ $task->trip->guest_name }}</div>
                                        <a href="{{ url('/crm/trips/' . $task->trip->id) }}" style="font-size:12px;color:#0284c7;text-decoration:none;">
                                            {{ $task->trip->trip_code }}
                                        </a>
                                    @else
                                        <span style="color:#94a3b8;">General Task</span>
                                    @endif
                                </td>
                                <td>{{ $task->assignedUser?->name ?? 'Unassigned' }}</td>
                                <td>
                                    <span class="tsk-badge {{ $task->status === 'completed' ? 'completed' : 'pending' }}">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </td>
                                <td style="text-align:right;white-space:nowrap;">
                                    <form method="POST" action="{{ route('crm.tasks.toggle', $task) }}" style="display:inline;margin:0;">
                                        @csrf
                                        <button type="submit" class="tsk-mini-btn">
                                            {{ $task->status === 'completed' ? 'Reopen' : '✓ Done' }}
                                        </button>
                                    </form>
                                    <button
                                        type="button"
                                        class="tsk-mini-btn"
                                        onclick="openEditTaskModal({{ $task->id }}, @js($task->title), @js($task->description ?? ''), @js(optional($task->due_at)->format('Y-m-d\TH:i') ?? ''), @js($task->priority), {{ $task->trip_id ?? 'null' }}, {{ $task->assigned_user_id ?? 'null' }}, @js($task->status))"
                                    >Edit</button>
                                    <form method="POST" action="{{ route('crm.tasks.destroy', $task) }}" style="display:inline;margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tsk-mini-btn danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:32px;text-align:center;color:#64748b;">
                                    No tasks found in this view. Click <strong>+ New Task</strong> to create a follow-up.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    {{-- New / Edit Task Modal --}}
    <div id="taskModal" class="tsk-modal-backdrop" role="dialog" aria-modal="true">
        <div class="tsk-modal">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <h3 id="taskModalTitle" style="margin:0;font-size:16px;font-weight:700;">New Task</h3>
                <button type="button" onclick="document.getElementById('taskModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">&times;</button>
            </div>
            <form id="taskForm" method="POST" action="{{ route('crm.tasks.store') }}">
                @csrf
                <input type="hidden" name="_method" id="taskFormMethod" value="POST">
                <input type="hidden" name="redirect_tab" value="{{ $activeTab }}">

                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Task Title</label>
                    <input id="tskTitle" name="title" type="text" required placeholder="e.g. Call customer for advance payment" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                </div>
                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Description</label>
                    <textarea id="tskDesc" name="description" rows="2" placeholder="Optional follow-up notes..." style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;"></textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Due Date &amp; Time</label>
                        <input id="tskDueAt" name="due_at" type="datetime-local" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Priority</label>
                        <select id="tskPriority" name="priority" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Linked Trip (optional)</label>
                        <select id="tskTripId" name="trip_id" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="">None</option>
                            @foreach (($trips ?? collect()) as $tr)
                                <option value="{{ $tr->id }}">{{ $tr->trip_code }} — {{ $tr->guest_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Assign To</label>
                        <select id="tskUserId" name="assigned_user_id" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="">Default (Me)</option>
                            @foreach (($users ?? collect()) as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="document.getElementById('taskModal').style.display='none'" class="tsk-btn-outline">Cancel</button>
                    <button type="submit" class="tsk-btn-primary">Save Task</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openNewTaskModal() {
            document.getElementById('taskForm').action = @js(route('crm.tasks.store'));
            document.getElementById('taskFormMethod').value = 'POST';
            document.getElementById('taskModalTitle').textContent = 'New Task';
            document.getElementById('tskTitle').value = '';
            document.getElementById('tskDesc').value = '';
            document.getElementById('tskDueAt').value = '';
            document.getElementById('tskPriority').value = 'normal';
            document.getElementById('tskTripId').value = '';
            document.getElementById('tskUserId').value = '';
            document.getElementById('taskModal').style.display = 'flex';
        }

        function openEditTaskModal(id, title, desc, dueAt, priority, tripId, userId) {
            document.getElementById('taskForm').action = @js(route('crm.tasks.update', '__id__')).replace('__id__', id);
            document.getElementById('taskFormMethod').value = 'PUT';
            document.getElementById('taskModalTitle').textContent = 'Edit Task';
            document.getElementById('tskTitle').value = title || '';
            document.getElementById('tskDesc').value = desc || '';
            document.getElementById('tskDueAt').value = dueAt || '';
            document.getElementById('tskPriority').value = priority || 'normal';
            document.getElementById('tskTripId').value = tripId || '';
            document.getElementById('tskUserId').value = userId || '';
            document.getElementById('taskModal').style.display = 'flex';
        }
    </script>
@endsection
