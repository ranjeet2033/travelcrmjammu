@extends('layouts.travelcrm')

@section('title', 'Terms and Conditions | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
@endpush

@section('content')
    @php
        $records = $items ?? collect();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'terms'])
        <div class="org-toolbar">
            <h2 class="org-page-title">Terms and Conditions</h2>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.terms') }}" style="margin:0;">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <a href="{{ route('crm.organization.terms.create') }}" style="display:inline-flex;align-items:center;height:36px;padding:0 16px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;text-decoration:none;">
                    Add TnC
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
                        <th>By</th>
                        <th>On</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td><strong style="color:#0284c7;">{{ $record->title }}</strong></td>
                            <td>{{ $record->created_by ?: 'Company Admin' }}</td>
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
                                No terms and conditions added yet. Click <strong>Add TnC</strong> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endcomponent
@endsection
