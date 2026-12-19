@extends('layouts.travelcrm')

@section('title', 'Tourists | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .tour-tabs {
            display: flex;
            gap: 24px;
            border-bottom: 1px solid #e2e8f0;
            margin: 12px 0 20px;
            padding: 0;
            list-style: none;
        }
        .tour-tab {
            display: inline-block;
            padding: 10px 2px;
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        .tour-tab.is-active {
            color: #1d4ed8;
            font-weight: 600;
            border-bottom-color: #2563eb;
        }
    </style>
@endpush

@section('content')
    @php
        $tab = $activeTab ?? 'all';
        $tripList = $trips ?? collect();
        $profileList = $items ?? collect();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'tourists'])
        <h2 class="org-page-title">Tourists</h2>

        <ul class="tour-tabs" role="tablist">
            <li>
                <a class="tour-tab {{ $tab === 'all' ? 'is-active' : '' }}" href="{{ route('crm.organization.tourists', ['tab' => 'all']) }}">All</a>
            </li>
            <li>
                <a class="tour-tab {{ $tab === 'profiles' ? 'is-active' : '' }}" href="{{ route('crm.organization.tourists', ['tab' => 'profiles']) }}">Tourist Profiles</a>
            </li>
        </ul>

        @if ($tab === 'profiles')
            <div class="org-toolbar">
                <h3 style="margin:0;font-size:17px;font-weight:700;color:#0f172a;">Tourist Profiles</h3>
                <div class="org-toolbar-actions">
                    <form method="GET" action="{{ route('crm.organization.tourists') }}" style="margin:0;">
                        <input type="hidden" name="tab" value="profiles">
                        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                    </form>
                    <a href="{{ route('crm.organization.tourists.create') }}" class="org-btn-primary">+ New Tourist Profile</a>
                </div>
            </div>

            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
                Showing {{ $profileList->count() }} {{ $profileList->count() === 1 ? 'Item' : 'Items' }}
            </div>

            <div class="org-table-card">
                <table class="org-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Preferences</th>
                            <th>Company / Tax</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($profileList as $profile)
                            @php($m = $profile->meta ?? [])
                            <tr>
                                <td>
                                    <strong style="color:#0284c7;">{{ $profile->title }}</strong>
                                    <div style="font-size:11.5px;color:#64748b;margin-top:2px;">
                                        {{ !empty($m['origin_city']) ? $m['origin_city'] . ' • ' : '' }}on {{ optional($profile->created_at)->format('d M, Y') }}
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $profile->code ?: '—' }}</div>
                                    @if (!empty($m['email']))
                                        <div style="font-size:11.5px;color:#64748b;">{{ $m['email'] }}</div>
                                    @endif
                                </td>
                                <td style="font-size:12.5px;">
                                    <div>Meal: <strong>{{ $m['meal_pref'] ?? 'N/A' }}</strong></div>
                                    <div>Stay: <strong>{{ $m['preferred_stay'] ?? 'N/A' }}</strong></div>
                                    <div>Language: <strong>{{ $m['language_pref'] ?? 'N/A' }}</strong></div>
                                </td>
                                <td style="font-size:12.5px;">
                                    <div>{{ $m['company_name'] ?? '—' }}</div>
                                    <div style="color:#64748b;">{{ $m['tax_details'] ?? '' }}</div>
                                </td>
                                <td style="text-align:right;">
                                    <form method="POST" action="{{ route('crm.organization.items.destroy', $profile) }}" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:28px;text-align:center;color:#64748b;">
                                    No tourist profiles added yet. Click <strong>+ New Tourist Profile</strong> to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="org-toolbar">
                <h3 style="margin:0;font-size:17px;font-weight:700;color:#0f172a;">All Tourists</h3>
                <div class="org-toolbar-actions">
                    <form method="GET" action="{{ route('crm.organization.tourists') }}" style="margin:0;">
                        <input type="hidden" name="tab" value="all">
                        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                    </form>
                    <a href="{{ route('crm.organization.tourists.create') }}" class="org-btn-primary">+ New Tourist Profile</a>
                </div>
            </div>

            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
                Showing {{ $tripList->count() + $profileList->count() }} Items
            </div>

            <div class="org-table-card">
                <table class="org-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Destinations</th>
                            <th>Quotation / Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tripList as $trip)
                            <tr>
                                <td>
                                    <strong style="color:#0284c7;">{{ $trip->guest_name }}</strong>
                                    <div style="font-size:11.5px;color:#64748b;"># {{ $trip->trip_code }} • {{ optional($trip->created_at)->diffForHumans() }}</div>
                                </td>
                                <td>
                                    <div>{{ $trip->phone ?: '—' }}</div>
                                    <div style="font-size:11.5px;color:#64748b;">{{ $trip->email ?: '' }}</div>
                                </td>
                                <td>{{ $trip->destination ?: '—' }}</td>
                                <td>
                                    <div><strong>{{ number_format((float) $trip->total_amount, 0) }}</strong></div>
                                    <div style="font-size:11.5px;color:#64748b;text-transform:capitalize;">{{ str_replace('_', ' ', $trip->status) }}</div>
                                </td>
                            </tr>
                        @empty
                            @forelse ($profileList as $profile)
                                <tr>
                                    <td><strong style="color:#0284c7;">{{ $profile->title }}</strong></td>
                                    <td>{{ $profile->code ?: '—' }}</td>
                                    <td>{{ $profile->description ?: '—' }}</td>
                                    <td>Profile Saved</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding:28px;text-align:center;color:#64748b;">
                                        No tourists found yet.
                                    </td>
                                </tr>
                            @endforelse
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    @endcomponent
@endsection
