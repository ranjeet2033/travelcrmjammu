@extends('layouts.travelcrm')

@section('title', 'Integrations | Settings')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .int-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
        }
        .int-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .int-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .int-search-box {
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
        .int-search-box input {
            border: 0;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #0f172a;
        }
        .int-btn-new {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 0 16px;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .int-btn-new:hover {
            background: #1d4ed8;
        }
        .int-subbar {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            color: #64748b;
            margin-bottom: 10px;
        }
        .int-name-cell {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .int-icon {
            width: 26px;
            height: 26px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 2px;
        }
        .int-link {
            color: #0284c7;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            background: transparent;
            border: 0;
            padding: 0;
            cursor: pointer;
            text-align: left;
        }
        .int-link:hover {
            text-decoration: underline;
        }
        .int-desc {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }
        .int-paused-badge {
            display: inline-block;
            margin-top: 4px;
            padding: 1px 7px;
            border-radius: 4px;
            border: 1px solid #fcd34d;
            background: #fef3c7;
            color: #92400e;
            font-size: 11px;
            font-weight: 600;
        }
        .int-row-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: 8px;
        }
        .int-mini-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            border-radius: 5px;
            padding: 2px 8px;
            font-size: 11.5px;
            cursor: pointer;
        }
        .int-mini-btn:hover {
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .int-mini-btn.danger:hover {
            border-color: #fecaca;
            color: #dc2626;
        }
    </style>
@endpush

@section('content')
    @php
        $list = $items ?? collect();
        $total = $list->count();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'settings', 'activeItem' => 'integrations'])
        <div class="int-head">
            <h2 class="int-title">Integrations</h2>
            <div class="int-toolbar">
                <form method="GET" action="{{ route('crm.organization.integrations') }}" class="int-search-box">
                    <span style="color:#94a3b8;font-size:13px;">&#128269;</span>
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search...">
                </form>
                <a href="{{ route('crm.organization.integrations.create') }}" class="int-btn-new">New Integration</a>
            </div>
        </div>

        <div class="int-subbar">
            <span>Showing {{ $total > 0 ? 1 : 0 }} - {{ $total }} of {{ $total }} Items</span>
            <a href="{{ route('crm.organization.integrations') }}" title="Refresh" style="color:#64748b;text-decoration:none;font-size:14px;">&#8635;</a>
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Created By</th>
                        <th style="text-align:right;">Created On</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $item)
                        @php
                            $meta = is_array($item->meta) ? $item->meta : [];
                            $provider = $meta['provider'] ?? match (strtoupper((string) $item->code)) {
                                'META' => 'meta',
                                'GADS' => 'google_ads',
                                'MAILBOX' => 'mailbox',
                                default => 'api',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="int-name-cell">
                                    <span class="int-icon" aria-hidden="true">
                                        @if ($provider === 'meta')
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0081fb" stroke-width="2.2"><path d="M12 12c-2-3.2-4.2-5-6.2-5C3.5 7 2 8.9 2 11.5 2 14.2 3.7 16 6 16c2 0 4-1.8 6-4zm0 0c2 3.2 4.2 5 6.2 5 2.3 0 3.8-1.9 3.8-4.5C22 9.8 20.3 8 18 8c-2 0-4 1.8-6 4z"/></svg>
                                        @elseif ($provider === 'google_ads')
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M14.5 3.5L5.2 19.6a2 2 0 0 0 3.5 2L18 5.5a2 2 0 0 0-3.5-2z" fill="#fbbc04"/><path d="M14.5 3.5a2 2 0 0 1 3.5 2l3.8 14.1a2 2 0 0 1-3.8 1.1L14.5 3.5z" fill="#4285f4"/><circle cx="6.5" cy="18.5" r="2.5" fill="#34a853"/></svg>
                                        @elseif ($provider === 'mailbox')
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0f766e" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                                        @else
                                            <span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:5px;background:#0369a1;color:#fff;font-size:10px;font-weight:700;">&lt;&gt;</span>
                                        @endif
                                    </span>
                                    <div>
                                        <button
                                            type="button"
                                            class="int-link"
                                            onclick="openEditIntegrationModal({{ $item->id }}, @js($item->title), @js($item->description ?? ''), @js($meta['endpoint'] ?? ''), @js($meta['token'] ?? ''), {{ $item->is_active ? 'true' : 'false' }})"
                                        >
                                            {{ $item->title }}
                                        </button>
                                        @if ($item->description)
                                            <div class="int-desc">{{ $item->description }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:13px;color:#0f172a;">{{ $item->created_by ?: 'Company Owner' }}</div>
                                @if (! $item->is_active)
                                    <span class="int-paused-badge">Paused</span>
                                @endif
                            </td>
                            <td style="text-align:right;white-space:nowrap;">
                                <span style="font-size:12.5px;color:#475569;">
                                    on {{ optional($item->created_at)->format('d M, Y') ?? date('d M, Y') }}
                                </span>
                                <span class="int-row-actions">
                                    <form method="POST" action="{{ route('crm.organization.items.toggle', $item) }}" style="display:inline;margin:0;">
                                        @csrf
                                        <button type="submit" class="int-mini-btn">{{ $item->is_active ? 'Pause' : 'Resume' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('crm.organization.items.destroy', $item) }}" style="display:inline;margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="int-mini-btn danger">Delete</button>
                                    </form>
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center;padding:28px;color:#64748b;">No integrations configured yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Edit Integration Modal --}}
        <div id="editIntegrationModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal" style="max-width:520px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 style="margin:0;font-size:16px;font-weight:700;">Configure Integration</h3>
                    <button type="button" onclick="document.getElementById('editIntegrationModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">×</button>
                </div>
                <form id="editIntegrationForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Integration Name</label>
                        <input id="editIntTitle" name="title" type="text" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Description</label>
                        <textarea id="editIntDesc" name="description" rows="2" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;"></textarea>
                    </div>
                    <div style="margin-bottom:10px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Webhook / Endpoint / Mailbox / Page ID</label>
                        <input id="editIntEndpoint" name="endpoint" type="text" placeholder="e.g. https://crm.example.com/webhook/leads" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">API Token / Secret Key</label>
                        <input id="editIntToken" name="token" type="text" placeholder="Optional API token or app password" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;margin-bottom:16px;">
                        <input type="hidden" name="is_active" value="0"><input id="editIntActive" type="checkbox" name="is_active" value="1"> Active (uncheck to Pause)
                    </label>
                    <div style="display:flex;gap:10px;justify-content:flex-end;">
                        <button type="button" onclick="document.getElementById('editIntegrationModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                        <button type="submit" class="org-btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent

    <script>
        function openEditIntegrationModal(id, title, desc, endpoint, token, isActive) {
            document.getElementById('editIntegrationForm').action = @js(route('crm.organization.integrations.update', '__id__')).replace('__id__', id);
            document.getElementById('editIntTitle').value = title || '';
            document.getElementById('editIntDesc').value = desc || '';
            document.getElementById('editIntEndpoint').value = endpoint || '';
            document.getElementById('editIntToken').value = token || '';
            document.getElementById('editIntActive').checked = Boolean(isActive);
            document.getElementById('editIntegrationModal').style.display = 'flex';
        }
    </script>
@endsection
