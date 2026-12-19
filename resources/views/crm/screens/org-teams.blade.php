@extends('layouts.travelcrm')

@section('title', 'Teams | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
@endpush

@section('content')
    @php
        $teamList = $teams ?? collect();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'users', 'activeItem' => 'teams'])
        <div class="org-toolbar">
            <h2 class="org-page-title">Teams</h2>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.teams') }}" style="margin:0;">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <a href="{{ route('crm.organization.teams.create') }}" style="display:inline-flex;align-items:center;height:36px;padding:0 16px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;text-decoration:none;">
                    New Team
                </a>
            </div>
        </div>

        <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
            Showing {{ $teamList->count() }} {{ $teamList->count() === 1 ? 'Item' : 'Items' }}
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Members</th>
                        <th>Created On</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teamList as $team)
                        <tr>
                            <td>
                                <strong style="color:#0284c7;">{{ $team->name }}</strong>
                                @if ($team->description)
                                    <div style="font-size:11.5px;color:#64748b;">{{ $team->description }}</div>
                                @endif
                            </td>
                            <td>{{ count($team->members ?? []) }}</td>
                            <td>{{ optional($team->created_at)->format('d M, Y') }}</td>
                            <td style="text-align:right;">
                                <form method="POST" action="{{ route('crm.organization.teams.destroy', $team) }}" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="padding:24px;text-align:center;color:#64748b;">No teams created yet. Click <strong>New Team</strong> to create one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="newTeamModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 style="margin:0;font-size:16px;font-weight:700;">New Team</h3>
                    <button type="button" onclick="document.getElementById('newTeamModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">×</button>
                </div>
                <form method="POST" action="{{ route('crm.organization.teams.store') }}">
                    @csrf
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Team Name</label>
                        <input name="name" type="text" required placeholder="e.g. FIT Team" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="margin-bottom:16px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Description</label>
                        <textarea name="description" rows="3" placeholder="Team responsibilities..." style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;"></textarea>
                    </div>
                    <div style="display:flex;gap:10px;justify-content:flex-end;">
                        <button type="button" onclick="document.getElementById('newTeamModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                        <button type="submit" class="org-btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent
@endsection
