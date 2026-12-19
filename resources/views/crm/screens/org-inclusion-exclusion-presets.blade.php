@extends('layouts.travelcrm')

@section('title', 'Inc/Exclusion Presets | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
@endpush

@section('content')
    @php
        $records = $items ?? collect();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'inclusions-exclusions'])
        <div class="org-toolbar">
            <h2 class="org-page-title">Inc/Exclusion Presets</h2>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.inclusions-exclusions') }}" style="margin:0;">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <a href="{{ route('crm.organization.inclusions-exclusions.create') }}" style="display:inline-flex;align-items:center;gap:8px;height:36px;padding:0 14px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;text-decoration:none;">
                    <span>Add New</span>
                    <span class="org-new-badge">NEW</span>
                </a>
            </div>
        </div>

        <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
            Showing {{ $records->count() }} {{ $records->count() === 1 ? 'Item' : 'Items' }}
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Destinations</th>
                        <th>Created On</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td>
                                <strong style="color:#0284c7;">{{ $record->title }}</strong>
                                <div style="font-size:11.5px;color:#64748b;margin-top:2px;">{{ $record->description }}</div>
                            </td>
                            <td>{{ $record->meta['destinations'] ?? ($record->code ?: 'All Destinations') }}</td>
                            <td>on {{ optional($record->created_at)->format('d M, Y') }}</td>
                            <td style="text-align:right;">
                                <form method="POST" action="{{ route('crm.organization.items.destroy', $record) }}" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding:28px;text-align:center;color:#64748b;">
                                No inclusion/exclusion presets added yet. Click <strong>Add New</strong> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endcomponent
@endsection
