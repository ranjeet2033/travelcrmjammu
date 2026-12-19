@extends('layouts.travelcrm')

@section('title', 'Users | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
@endpush

@section('content')
    @php
        $userList = $users ?? collect();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'users', 'activeItem' => 'users'])
        <div class="org-toolbar">
            <h2 class="org-page-title">Users</h2>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.users') }}" style="margin:0;">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <a href="{{ route('crm.organization.users.create') }}" class="org-btn-primary">Invite Member</a>
            </div>
        </div>

        <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
            Showing {{ $userList->count() }} {{ $userList->count() === 1 ? 'Item' : 'Items' }}
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Roles</th>
                        <th>User Since</th>
                        <th>Recent Activity</th>
                        <th>Status</th>
                        <th>Billing Impact</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($userList as $orgUser)
                        @php
                            $initials = collect(explode(' ', trim((string) $orgUser->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($p) => strtoupper(substr($p, 0, 1)))
                                ->implode('') ?: 'U';
                        @endphp
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="width:36px;height:36px;border-radius:6px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $initials }}</span>
                                    <div>
                                        <strong style="color:#0284c7;">{{ $orgUser->name }}</strong>
                                        <div style="font-size:12px;color:#64748b;">{{ $orgUser->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $orgUser->role ?: 'Admin' }}</td>
                            <td>
                                <div>{{ optional($orgUser->created_at)->format('d M, Y') }}</div>
                                <div style="font-size:11.5px;color:#64748b;">Invited on {{ optional($orgUser->created_at)->format('d M, Y') }}</div>
                            </td>
                            <td>{{ optional($orgUser->updated_at)->diffForHumans() }}</td>
                            <td>
                                <span style="padding:2px 9px;border-radius:4px;border:1px solid #a7f3d0;background:#ecfdf5;color:#15803d;font-size:11.5px;font-weight:600;">Active</span>
                            </td>
                            <td>
                                <span style="padding:2px 9px;border-radius:4px;border:1px solid #a7f3d0;background:#ecfdf5;color:#15803d;font-size:11.5px;font-weight:600;">Included</span>
                            </td>
                            <td style="text-align:right;">
                                @if (Auth::id() !== $orgUser->id)
                                    <form method="POST" action="{{ route('crm.organization.users.destroy', $orgUser) }}" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Remove</button>
                                    </form>
                                @else
                                    <span style="font-size:12px;color:#64748b;">You</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="padding:24px;text-align:center;color:#64748b;">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endcomponent
@endsection
