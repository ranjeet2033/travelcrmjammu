@extends('layouts.travelcrm')

@section('title', 'Report Activities | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
@endpush

@section('content')
    @php
        $records = $items ?? collect();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'report-activities'])
        <div class="org-toolbar">
            <h2 class="org-page-title">Report Activities</h2>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.report-activities') }}" style="margin:0;">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <button type="button" class="org-btn-primary" onclick="document.getElementById('newReportLogModal').style.display='flex'">+ Log Report</button>
            </div>
        </div>

        <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
            Showing {{ $records->count() }} {{ $records->count() === 1 ? 'Item' : 'Items' }}
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Report Name</th>
                        <th>Downloaded By</th>
                        <th>Filter Used</th>
                        <th>Created At</th>
                        <th>Download Type</th>
                        <th>Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td><strong>{{ $record->title }}</strong></td>
                            <td>{{ $record->created_by ?: 'Company Admin' }}</td>
                            <td style="max-width:300px;">{{ $record->description ?: 'All Records' }}</td>
                            <td>{{ optional($record->created_at)->diffForHumans() }}</td>
                            <td>{{ $record->code ?: 'Direct' }}</td>
                            <td>
                                <span style="display:inline-block;padding:3px 9px;border-radius:4px;background:#ecfdf5;border:1px solid #a7f3d0;color:#15803d;font-size:11.5px;font-weight:600;">
                                    Downloaded
                                </span>
                            </td>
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
                            <td colspan="7" style="padding:28px;text-align:center;color:#64748b;">
                                No report download activities logged yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="newReportLogModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 style="margin:0;font-size:16px;font-weight:700;">Log Report Activity</h3>
                    <button type="button" onclick="document.getElementById('newReportLogModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">×</button>
                </div>
                <form method="POST" action="{{ route('crm.organization.items.store', 'report-activities') }}">
                    @csrf
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Report Name</label>
                        <input name="title" type="text" required placeholder="e.g. Trip Check In Report" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Download Type</label>
                        <input name="code" type="text" value="Direct" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="margin-bottom:16px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Filter Used</label>
                        <textarea name="description" rows="2" placeholder="e.g. Created Between: 01 Dec 2026, 31 Dec 2026" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;"></textarea>
                    </div>
                    <div style="display:flex;gap:10px;justify-content:flex-end;">
                        <button type="button" onclick="document.getElementById('newReportLogModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                        <button type="submit" class="org-btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent
@endsection
