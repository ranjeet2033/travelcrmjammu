@extends('layouts.travelcrm')

@section('title', 'Notifications | TravelCRM')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .ntf-shell {
            display: grid;
            grid-template-columns: 235px minmax(0, 1fr);
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        @media (max-width: 820px) {
            .ntf-shell {
                grid-template-columns: 1fr;
            }
        }
        .ntf-sidebar {
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            padding: 18px 12px;
        }
        .ntf-side-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            padding: 6px 12px;
        }
        .ntf-side-link {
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
        .ntf-side-link:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .ntf-side-link.is-active {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
        }
        .ntf-badge {
            padding: 1px 7px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
        }
        .ntf-side-link.is-active .ntf-badge {
            background: #dbeafe;
            color: #1d4ed8;
        }
        .ntf-main {
            padding: 24px 28px 48px;
        }
        .ntf-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }
        .ntf-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .ntf-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .ntf-search {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            min-width: 230px;
        }
        .ntf-search input {
            border: 0;
            outline: none;
            width: 100%;
            font-size: 13px;
        }
        .ntf-btn-primary {
            height: 36px;
            padding: 0 14px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .ntf-btn-outline {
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
            text-decoration: none;
            cursor: pointer;
        }
        .ntf-list-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .ntf-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding: 15px 18px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
        }
        .ntf-item:last-child {
            border-bottom: 0;
        }
        .ntf-item.is-unread {
            background: #f8fbff;
        }
        .ntf-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
            font-weight: 700;
        }
        .ntf-icon.info { background: #eff6ff; color: #2563eb; }
        .ntf-icon.success { background: #ecfdf5; color: #059669; }
        .ntf-icon.warning { background: #fef3c7; color: #d97706; }
        .ntf-icon.error { background: #fef2f2; color: #dc2626; }
        .ntf-mini-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            border-radius: 5px;
            padding: 4px 9px;
            font-size: 12px;
            cursor: pointer;
        }
        .ntf-mini-btn:hover {
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .ntf-mini-btn.danger:hover {
            border-color: #fecaca;
            color: #dc2626;
        }
    </style>
@endpush

@section('content')
    @php
        $activeTab = $tab ?? 'unread';
        $searchQuery = $search ?? '';
        $selectedType = $type ?? '';
        $items = $notifications ?? collect();
        $tCounts = $typeCounts ?? ['info' => 0, 'success' => 0, 'warning' => 0, 'error' => 0];
    @endphp

    <div class="ntf-shell">
        <aside class="ntf-sidebar" aria-label="Notifications Navigation">
            <div class="ntf-side-label">Inbox</div>
            <a href="{{ route('crm.notifications.index', ['tab' => 'unread', 'q' => $searchQuery, 'type' => $selectedType]) }}" class="ntf-side-link {{ $activeTab === 'unread' ? 'is-active' : '' }}">
                <span>Unread</span>
                <span class="ntf-badge">{{ $unreadCount ?? 0 }}</span>
            </a>
            <a href="{{ route('crm.notifications.index', ['tab' => 'all', 'q' => $searchQuery, 'type' => $selectedType]) }}" class="ntf-side-link {{ $activeTab === 'all' ? 'is-active' : '' }}">
                <span>All Notifications</span>
                <span class="ntf-badge">{{ $totalCount ?? 0 }}</span>
            </a>

            <div class="ntf-side-label" style="margin-top:14px;">Filter by Type</div>
            <a href="{{ route('crm.notifications.index', ['tab' => $activeTab, 'q' => $searchQuery]) }}" class="ntf-side-link {{ $selectedType === '' ? 'is-active' : '' }}">
                <span>All Types</span>
                <span class="ntf-badge">{{ $totalCount ?? 0 }}</span>
            </a>
            @foreach (['info' => 'Info', 'success' => 'Success', 'warning' => 'Warning', 'error' => 'Error'] as $tKey => $tLabel)
                <a href="{{ route('crm.notifications.index', ['tab' => $activeTab, 'q' => $searchQuery, 'type' => $tKey]) }}" class="ntf-side-link {{ $selectedType === $tKey ? 'is-active' : '' }}">
                    <span>{{ $tLabel }}</span>
                    <span class="ntf-badge">{{ $tCounts[$tKey] ?? 0 }}</span>
                </a>
            @endforeach

            <div class="ntf-side-label" style="margin-top:14px;">Workspace</div>
            <a href="{{ route('crm.tasks.index') }}" class="ntf-side-link">
                <span>All Tasks</span>
            </a>
            <a href="{{ route('crm.organization.settings') }}" class="ntf-side-link">
                <span>Notification Settings</span>
            </a>
        </aside>

        <main class="ntf-main">
            <div class="ntf-head">
                <h2 class="ntf-title">Notifications</h2>
                <div class="ntf-toolbar">
                    <form method="GET" action="{{ route('crm.notifications.index') }}" style="display:flex;gap:8px;align-items:center;margin:0;">
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <div class="ntf-search">
                            <span style="color:#94a3b8;font-size:13px;">&#128269;</span>
                            <input type="search" name="q" value="{{ $searchQuery }}" placeholder="Search notifications...">
                        </div>
                        <select name="type" onchange="this.form.submit()" aria-label="Filter by type" style="height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="">All types</option>
                            <option value="info" @selected($selectedType === 'info')>Info</option>
                            <option value="success" @selected($selectedType === 'success')>Success</option>
                            <option value="warning" @selected($selectedType === 'warning')>Warning</option>
                            <option value="error" @selected($selectedType === 'error')>Error</option>
                        </select>
                    </form>
                    <button type="button" id="toggleNewNotificationForm" class="ntf-btn-primary">+ New</button>
                    @if (($unreadCount ?? 0) > 0)
                        <form method="POST" action="{{ route('crm.notifications.read-all') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="ntf-btn-outline">Mark All Read</button>
                        </form>
                    @endif
                    @if (($totalCount ?? 0) > ($unreadCount ?? 0))
                        <form method="POST" action="{{ route('crm.notifications.clear-read') }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ntf-btn-outline">Clear Read</button>
                        </form>
                    @endif
                </div>
            </div>

            @if (session('status'))
                <div style="margin:0 0 14px;padding:10px 14px;border-radius:6px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:13px;">
                    {{ session('status') }}
                </div>
            @endif

            <div id="newNotificationPanel" style="display:none;margin:0 0 16px;padding:16px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;">
                <form method="POST" action="{{ route('crm.notifications.store') }}" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
                    @csrf
                    <div style="flex:1;min-width:190px;">
                        <label for="notif_title" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Title</label>
                        <input id="notif_title" name="title" type="text" required placeholder="e.g. Payment follow-up due" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="flex:2;min-width:220px;">
                        <label for="notif_message" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Message</label>
                        <input id="notif_message" name="message" type="text" placeholder="Optional details..." style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="min-width:110px;">
                        <label for="notif_type" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Type</label>
                        <select id="notif_type" name="type" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="info">Info</option>
                            <option value="success">Success</option>
                            <option value="warning">Warning</option>
                            <option value="error">Error</option>
                        </select>
                    </div>
                    <div style="min-width:160px;">
                        <label for="notif_trip" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Linked Trip (optional)</label>
                        <select id="notif_trip" name="trip_id" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="">None</option>
                            @foreach (($trips ?? collect()) as $tr)
                                <option value="{{ $tr->id }}">{{ $tr->trip_code }} — {{ $tr->guest_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" style="height:36px;background:#16a34a;color:#fff;border:0;border-radius:6px;padding:0 16px;font-size:13px;font-weight:600;cursor:pointer;">Save</button>
                </form>
            </div>

            <div class="ntf-list-card">
                @forelse ($items as $item)
                    @php
                        $isUnread = $item->read_at === null;
                        $typeIcon = match ($item->type) {
                            'success' => '✓',
                            'warning' => '!',
                            'error' => '✕',
                            default => 'i',
                        };
                    @endphp
                    <div class="ntf-item {{ $isUnread ? 'is-unread' : '' }}">
                        <div style="display:flex;gap:14px;align-items:flex-start;">
                            <span class="ntf-icon {{ $item->type ?: 'info' }}" aria-hidden="true">{{ $typeIcon }}</span>
                            <div>
                                <div style="display:flex;align-items:center;gap:8px;">
                                    @if ($isUnread)
                                        <span style="width:8px;height:8px;border-radius:50%;background:#2563eb;display:inline-block;" title="Unread"></span>
                                    @endif
                                    <strong style="font-size:14px;color:#0f172a;">{{ $item->title }}</strong>
                                    <span style="font-size:11px;padding:1px 7px;border-radius:999px;background:#f1f5f9;color:#475569;text-transform:capitalize;">{{ $item->type ?: 'info' }}</span>
                                </div>
                                @if ($item->message)
                                    <div style="font-size:13px;color:#475569;margin-top:4px;line-height:1.45;">{{ $item->message }}</div>
                                @endif
                                <div style="font-size:11.5px;color:#64748b;margin-top:6px;">
                                    {{ optional($item->created_at)->diffForHumans() ?? 'Just now' }}
                                    @if ($item->trip)
                                        &bull; <a href="{{ url('/crm/trips/' . $item->trip->id) }}" style="color:#0284c7;text-decoration:none;font-weight:600;">{{ $item->trip->trip_code }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div style="display:flex;gap:6px;align-items:center;flex-shrink:0;">
                            @if ($isUnread)
                                <form method="POST" action="{{ route('crm.notifications.read', $item) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="ntf-mini-btn">Mark Read</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('crm.notifications.unread', $item) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="ntf-mini-btn">Mark Unread</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('crm.notifications.destroy', $item) }}" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ntf-mini-btn danger">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div style="padding:38px 20px;text-align:center;color:#64748b;font-size:13.5px;">
                        @if ($activeTab === 'unread')
                            You are all caught up — no unread notifications.
                        @else
                            No notifications found. Click <strong>+ New</strong> to create one.
                        @endif
                    </div>
                @endforelse
            </div>
        </main>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('toggleNewNotificationForm');
            var panel = document.getElementById('newNotificationPanel');
            if (btn && panel) {
                btn.addEventListener('click', function () {
                    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
                });
            }
        })();
    </script>
@endsection
