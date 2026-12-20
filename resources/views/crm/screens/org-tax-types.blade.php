@extends('layouts.travelcrm')

@section('title', 'Tax Types | Settings')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .tax-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 12px;
        }
        .tax-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .tax-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .tax-search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            min-width: 260px;
        }
        .tax-search-box input {
            border: 0;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #0f172a;
        }
        .tax-btn-add {
            height: 36px;
            padding: 0 14px;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            background: #ffffff;
            color: #2563eb;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .tax-btn-add:hover {
            background: #eff6ff;
        }
        .tax-subbar {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            color: #64748b;
            margin-bottom: 10px;
        }
        .tax-name-btn {
            background: transparent;
            border: 0;
            padding: 0;
            font-size: 13.5px;
            font-weight: 500;
            color: #0f172a;
            cursor: pointer;
            text-align: left;
        }
        .tax-name-btn:hover {
            color: #2563eb;
            text-decoration: underline;
        }
    </style>
@endpush

@section('content')
    @php
        $list = $taxTypes ?? collect();
        $total = $list->count();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'settings', 'activeItem' => 'tax-types'])
        <div class="tax-head">
            <h2 class="tax-title">Tax Types</h2>
            <div class="tax-toolbar">
                <form method="GET" action="{{ route('crm.organization.tax-types') }}" class="tax-search-box">
                    <span style="color:#94a3b8;font-size:13px;">&#128269;</span>
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search...">
                </form>
                <button type="button" class="tax-btn-add" onclick="openAddTaxModal()">Add Tax Type</button>
            </div>
        </div>

        <div class="tax-subbar">
            <span>Showing {{ $total > 0 ? 1 : 0 }} - {{ $total }} of {{ $total }} Items</span>
            <a href="{{ route('crm.organization.tax-types') }}" title="Refresh" style="color:#64748b;text-decoration:none;font-size:14px;">&#8635;</a>
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Display Name</th>
                        <th>Default Value</th>
                        <th>Last Updated</th>
                        <th style="text-align:right;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $tax)
                        @php
                            $pct = rtrim(rtrim(number_format((float) $tax->percentage, 2, '.', ''), '0'), '.');
                        @endphp
                        <tr>
                            <td>
                                <button
                                    type="button"
                                    class="tax-name-btn"
                                    onclick="openEditTaxModal({{ $tax->id }}, @js($tax->name), @js($tax->display_name ?? ''), @js($pct))"
                                >
                                    {{ $tax->name }}
                                </button>
                            </td>
                            <td>{{ $tax->display_name ?: '—' }}</td>
                            <td>{{ $pct }}<span style="color:#64748b;font-size:12px;">%</span></td>
                            <td>
                                <div>on {{ optional($tax->updated_at)->format('d M, Y') ?? date('d M, Y') }}</div>
                                <div style="font-size:11.5px;color:#64748b;">by {{ $tax->updated_by ?: 'Company Admin' }}</div>
                            </td>
                            <td style="text-align:right;">
                                <form method="POST" action="{{ route('crm.organization.tax-types.destroy', $tax) }}" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete" style="background:transparent;border:0;color:#d97706;font-size:14px;cursor:pointer;">&#128465;</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="padding:24px;text-align:center;color:#64748b;">No tax types configured yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Set/Update Tax Types Modal --}}
        <div id="taxTypeModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal" style="max-width:460px;">
                <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;">
                    <h3 style="margin:0;font-size:16px;font-weight:700;">Set/Update Tax Types</h3>
                    <button type="button" onclick="document.getElementById('taxTypeModal').style.display='none'" style="border:0;background:transparent;font-size:18px;cursor:pointer;color:#64748b;">&times;</button>
                </div>
                <form id="taxTypeForm" method="POST" action="{{ route('crm.organization.tax-types.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="taxFormMethod" value="POST">
                    <div style="display:grid;grid-template-columns:1fr 120px;gap:12px;margin-bottom:14px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">
                                Name <span style="font-weight:400;color:#64748b;">(Internal Label)</span>
                            </label>
                            <input id="taxName" name="name" type="text" required placeholder="e.g. VAT" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Default Value</label>
                            <div style="display:flex;align-items:center;gap:6px;">
                                <input id="taxPercentage" name="percentage" type="number" step="0.01" min="0" max="100" required placeholder="00.00" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                                <span style="font-size:13px;font-weight:600;color:#475569;">%</span>
                            </div>
                        </div>
                    </div>
                    <div style="margin-bottom:18px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">
                            Display Name <span style="font-weight:400;color:#64748b;">(optional)</span>
                        </label>
                        <input id="taxDisplayName" name="display_name" type="text" placeholder="e.g. Taxes" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        <div style="font-size:11.5px;color:#64748b;margin-top:5px;line-height:1.4;">
                            Used when sharing the taxation details with clients. Leave blank to hide tax details from clients
                        </div>
                    </div>
                    <div style="display:flex;gap:10px;align-items:center;">
                        <button type="submit" class="org-btn-primary">Save Tax Type</button>
                        <button type="button" onclick="document.getElementById('taxTypeModal').style.display='none'" style="height:36px;padding:0 16px;border:1px solid #e2e8f0;border-radius:6px;background:#fff;color:#475569;font-size:13px;cursor:pointer;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent

    <script>
        function openAddTaxModal() {
            document.getElementById('taxTypeForm').action = @js(route('crm.organization.tax-types.store'));
            document.getElementById('taxFormMethod').value = 'POST';
            document.getElementById('taxName').value = '';
            document.getElementById('taxPercentage').value = '';
            document.getElementById('taxDisplayName').value = '';
            document.getElementById('taxTypeModal').style.display = 'flex';
        }

        function openEditTaxModal(id, name, displayName, percentage) {
            document.getElementById('taxTypeForm').action = @js(route('crm.organization.tax-types.update', '__id__')).replace('__id__', id);
            document.getElementById('taxFormMethod').value = 'PUT';
            document.getElementById('taxName').value = name || '';
            document.getElementById('taxDisplayName').value = displayName || '';
            document.getElementById('taxPercentage').value = percentage || '0';
            document.getElementById('taxTypeModal').style.display = 'flex';
        }
    </script>
@endsection
