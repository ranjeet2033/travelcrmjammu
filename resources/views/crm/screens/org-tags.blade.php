@extends('layouts.travelcrm')

@section('title', 'Tags | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
@endpush

@section('content')
    @php
        $records = $tags ?? collect();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'tags'])
        <h2 class="org-page-title" style="margin-bottom:12px;">Tags</h2>

        <div style="border-bottom:1px solid #e2e8f0;margin-bottom:18px;">
            <span style="display:inline-block;padding:8px 2px;font-size:13.5px;font-weight:600;color:#1d4ed8;border-bottom:2px solid #2563eb;margin-bottom:-1px;">Trips</span>
        </div>

        <div class="org-toolbar">
            <h3 style="margin:0;font-size:17px;font-weight:700;color:#0f172a;">Trips Tags ⓘ</h3>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.tags') }}" style="margin:0;">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <a href="{{ route('crm.organization.tags.create') }}" class="org-btn-primary">Add New</a>
            </div>
        </div>

        <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
            Showing {{ $records->count() }} {{ $records->count() === 1 ? 'Item' : 'Items' }}
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Usage ⓘ</th>
                        <th>Created By</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $tag)
                        <tr>
                            <td>
                                <span style="display:inline-block;padding:3px 10px;border-radius:5px;font-size:12px;font-weight:600;color:#fff;background:{{ $tag->color ?: '#2563eb' }};">
                                    {{ $tag->name }}
                                </span>
                                @if ($tag->description)
                                    <div style="font-size:12px;color:#64748b;margin-top:4px;">{{ $tag->description }}</div>
                                @endif
                            </td>
                            <td>0</td>
                            <td>
                                <div>Company Admin</div>
                                <div style="font-size:11.5px;color:#64748b;">on {{ optional($tag->created_at)->format('d M, Y') }}</div>
                            </td>
                            <td style="text-align:right;">
                                <form method="POST" action="{{ route('crm.organization.tags.destroy', $tag) }}" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete tag" style="background:transparent;border:0;color:#b45309;font-size:14px;cursor:pointer;">🗑</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="padding:24px;text-align:center;color:#64748b;">No tags added yet. Click <strong>Add New</strong> to create one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endcomponent
@endsection
