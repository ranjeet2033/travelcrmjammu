@extends('layouts.travelcrm')

@section('title', 'Trip Source Tags | Trip Sources')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    @include('partials.travelcrm.org-styles')
@endpush

@section('content')
    @php
        $tagList = $tags ?? collect();
        $counts = $sourceCounts ?? [];
    @endphp

    <div style="min-height:calc(100vh - 96px);background:#f8fafc;">
        <div style="display:flex;align-items:center;gap:14px;padding:14px 28px;background:#fff;border-bottom:1px solid #e2e8f0;">
            <a href="{{ route('crm.organization.trip-sources') }}" style="display:inline-flex;align-items:center;gap:8px;font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">
                <span aria-hidden="true">←</span>
                <span>Tags</span>
            </a>
            <div style="font-size:13px;color:#64748b;border-left:1px solid #e2e8f0;padding-left:14px;">
                <a href="{{ route('crm.organization.trip-sources') }}" style="color:#64748b;text-decoration:none;">Trip Sources</a> &rsaquo; Tags
            </div>
        </div>

        <div style="max-width:1100px;margin:24px auto;padding:0 20px;">
            @if (session('status'))
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:13px;">
                    {{ session('status') }}
                </div>
            @endif

            <div class="org-toolbar">
                <h2 class="org-page-title">Trip Source Tags</h2>
                <div class="org-toolbar-actions">
                    <form method="GET" action="{{ route('crm.organization.trip-sources.tags') }}" style="margin:0;">
                        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                    </form>
                    <button type="button" onclick="document.getElementById('newSourceTagModal').style.display='flex'" style="height:36px;padding:0 16px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;cursor:pointer;">New Tag</button>
                </div>
            </div>

            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
                Showing {{ $tagList->count() }} {{ $tagList->count() === 1 ? 'Item' : 'Items' }}
            </div>

            <div class="org-table-card">
                <table class="org-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Source Count</th>
                            <th>Created By</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tagList as $tag)
                            <tr>
                                <td><strong>{{ $tag->name }}</strong></td>
                                <td>{{ $counts[$tag->name] ?? 0 }}</td>
                                <td>
                                    <div>Company Owner</div>
                                    <div style="font-size:11.5px;color:#64748b;">{{ optional($tag->created_at)->format('d M, Y') }}</div>
                                </td>
                                <td style="text-align:right;">
                                    <form method="POST" action="{{ route('crm.organization.tags.destroy', $tag) }}" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding:28px;text-align:center;color:#64748b;">
                                    No trip source tags found. Click <strong>New Tag</strong> to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="newSourceTagModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
        <div class="org-modal">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <h3 style="margin:0;font-size:16px;font-weight:700;">New Trip Source Tag</h3>
                <button type="button" onclick="document.getElementById('newSourceTagModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">×</button>
            </div>
            <form method="POST" action="{{ route('crm.organization.tags.store') }}">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Tag Name</label>
                    <input name="name" type="text" required placeholder="e.g. VIP, A+, Corporate" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                </div>
                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="document.getElementById('newSourceTagModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                    <button type="submit" class="org-btn-primary">Save Tag</button>
                </div>
            </form>
        </div>
    </div>
@endsection
