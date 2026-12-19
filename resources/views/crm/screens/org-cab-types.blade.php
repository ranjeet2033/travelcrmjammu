@extends('layouts.travelcrm')

@section('title', 'Cab Types | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
@endpush

@section('content')
    @php
        $records = $cabTypes ?? collect();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'cab-types'])
        <div class="org-toolbar">
            <h2 class="org-page-title">Cab Types</h2>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.cab-types') }}" style="margin:0;">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <button type="button" class="org-btn-primary" onclick="document.getElementById('newCabModal').style.display='flex'">New Cab Type</button>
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
                        <th>Created By</th>
                        <th>Last Updated</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $cab)
                        <tr>
                            <td>
                                <strong>{{ $cab->name }}</strong>
                                <div style="font-size:12px;color:#64748b;margin-top:2px;">
                                    🚗 Cap: {{ $cab->seating_capacity }} Pax • {{ $cab->luggage_capacity }} Bags
                                </div>
                            </td>
                            <td>
                                <div>Company Admin</div>
                                <div style="font-size:11.5px;color:#64748b;">on {{ optional($cab->created_at)->format('d M, Y') }}</div>
                            </td>
                            <td>
                                <div>{{ optional($cab->updated_at)->format('d M, Y') }}</div>
                            </td>
                            <td style="text-align:right;">
                                <form method="POST" action="{{ route('crm.organization.cab-types.destroy', $cab) }}" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="padding:24px;text-align:center;color:#64748b;">No cab types added yet. Click <strong>New Cab Type</strong> to create one.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="newCabModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 style="margin:0;font-size:16px;font-weight:700;">New Cab Type</h3>
                    <button type="button" onclick="document.getElementById('newCabModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">×</button>
                </div>
                <form method="POST" action="{{ route('crm.organization.cab-types.store') }}">
                    @csrf
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Cab Name</label>
                        <input name="name" type="text" required placeholder="e.g. 17 Seater Tempo Traveller" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Seating Capacity</label>
                            <input name="seating_capacity" type="number" min="1" value="6" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Luggage Capacity</label>
                            <input name="luggage_capacity" type="number" min="0" value="4" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                    </div>
                    <div style="display:flex;gap:10px;justify-content:flex-end;">
                        <button type="button" onclick="document.getElementById('newCabModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                        <button type="submit" class="org-btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent
@endsection
