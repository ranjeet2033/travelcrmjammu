@extends('layouts.travelcrm')

@section('title', 'Supplier Payment Preferences | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .spp-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            border-bottom: 1px solid #e2e8f0;
            margin: 14px 0 22px;
            padding: 0;
            list-style: none;
        }
        .spp-tab {
            display: inline-block;
            padding: 10px 2px;
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        .spp-tab:hover {
            color: #0f172a;
        }
        .spp-tab.is-active {
            color: #1d4ed8;
            font-weight: 600;
            border-bottom-color: #2563eb;
        }
        .spp-empty {
            text-align: center;
            padding: 54px 20px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #ffffff;
        }
        .spp-empty-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid #0f172a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 14px;
        }
    </style>
@endpush

@section('content')
    @php
        $cat = $category ?? 'package';
        $catLabel = ucfirst($cat);
        $records = $items ?? collect();
        $tabs = [
            'package' => 'Package',
            'hotel' => 'Hotel',
            'activity' => 'Activity',
            'transport' => 'Transport',
        ];
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'supplier-payment-preferences'])
        <h2 class="org-page-title">Supplier Payment Preferences</h2>

        <ul class="spp-tabs" role="tablist">
            @foreach ($tabs as $key => $label)
                <li>
                    <a class="spp-tab {{ $cat === $key ? 'is-active' : '' }}" href="{{ route('crm.organization.supplier-payment-preferences', ['category' => $key]) }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="org-toolbar">
            <h3 style="margin:0;font-size:17px;font-weight:700;color:#0f172a;">{{ $catLabel }} Payment Preferences</h3>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.supplier-payment-preferences') }}" style="margin:0;">
                    <input type="hidden" name="category" value="{{ $cat }}">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <a href="{{ route('crm.organization.supplier-payment-preferences.create', ['category' => $cat]) }}" class="org-btn-primary">+ Add New</a>
            </div>
        </div>

        @if ($records->isEmpty())
            <div class="spp-empty">
                <div class="spp-empty-icon" aria-hidden="true">i</div>
                <div style="font-size:15px;color:#1e293b;margin-bottom:16px;">
                    There are currently no {{ $catLabel }} Payment Preferences.
                </div>
                <a href="{{ route('crm.organization.supplier-payment-preferences.create', ['category' => $cat]) }}" style="display:inline-flex;align-items:center;height:38px;padding:0 18px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13.5px;font-weight:600;text-decoration:none;">
                    + Add {{ $catLabel }} Payment Preference
                </a>
            </div>
        @else
            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
                Showing 1 - {{ $records->count() }} of {{ $records->count() }} {{ $records->count() === 1 ? 'Item' : 'Items' }}
            </div>

            <div class="org-table-card">
                <table class="org-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Suppliers</th>
                            <th>Created By</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($records as $record)
                            <tr>
                                <td><strong>{{ $record->description ?: $record->title }}</strong></td>
                                <td>{{ $record->meta['suppliers_count'] ?? 0 }}</td>
                                <td>
                                    <span>{{ $record->created_by ?: 'Company Admin' }}</span>
                                    <span style="color:#64748b;"> on {{ optional($record->created_at)->format('d M, Y') }}</span>
                                </td>
                                <td style="text-align:right;">
                                    <form method="POST" action="{{ route('crm.organization.items.destroy', $record) }}" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endcomponent
@endsection
