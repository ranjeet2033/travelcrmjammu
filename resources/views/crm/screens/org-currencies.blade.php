@extends('layouts.travelcrm')

@section('title', 'Currencies | Settings')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .cur-page-title {
            margin: 0 0 18px;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .cur-sec-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 10px;
        }
        .cur-sec-title {
            margin: 0;
            font-size: 16.5px;
            font-weight: 700;
            color: #0f172a;
        }
        .cur-btn-outline-blue {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 14px;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            background: #ffffff;
            color: #2563eb;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .cur-btn-outline-blue:hover {
            background: #eff6ff;
        }
        .cur-solidus-bar {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #475569;
            margin-bottom: 12px;
        }
        .cur-solidus-bar strong {
            color: #0f172a;
        }
        .cur-menu-wrap {
            position: relative;
            display: inline-block;
        }
        .cur-menu-btn {
            background: transparent;
            border: 0;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            color: #475569;
        }
        .cur-menu-btn:hover {
            background: #f1f5f9;
        }
        .cur-menu-pop {
            display: none;
            position: absolute;
            right: 0;
            top: 30px;
            min-width: 130px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            z-index: 30;
            padding: 5px;
        }
        .cur-menu-pop.open {
            display: block;
        }
        .cur-menu-item {
            display: block;
            width: 100%;
            text-align: left;
            padding: 6px 10px;
            border: 0;
            background: transparent;
            border-radius: 6px;
            font-size: 12.5px;
            cursor: pointer;
            color: #0f172a;
        }
        .cur-menu-item:hover {
            background: #f8fafc;
        }
        .cur-search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            min-width: 250px;
        }
        .cur-search-box input {
            border: 0;
            outline: none;
            width: 100%;
            font-size: 13px;
        }
        .cur-fixed-badge {
            display: inline-block;
            margin-left: 6px;
            padding: 1px 6px;
            border-radius: 4px;
            border: 1px solid #fcd34d;
            background: #fef3c7;
            color: #92400e;
            font-size: 11px;
            font-weight: 600;
        }
        .cur-icon-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 6px;
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #2563eb;
            font-size: 13px;
        }
        .cur-icon-btn.danger {
            border-color: transparent;
            color: #d97706;
        }
        .cur-round-row {
            display: grid;
            grid-template-columns: 190px 190px minmax(0, 1fr) 28px;
            gap: 14px;
            align-items: start;
            margin-bottom: 12px;
        }
        @media (max-width: 720px) {
            .cur-round-row {
                grid-template-columns: 1fr;
            }
        }
        .cur-select {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 10px;
            font-size: 13px;
            background: #ffffff;
        }
    </style>
@endpush

@section('content')
    @php
        $currencyList = $currencies ?? collect();
        $configs = $currencyConfigs ?? collect();
        $rates = $exchangeRates ?? collect();
        $totalRates = $rates->count();
        $catalogKeys = array_keys($currencyCatalog ?? ['INR' => [], 'USD' => [], 'EUR' => [], 'THB' => [], 'AED' => [], 'GBP' => [], 'SGD' => []]);
        $formats = [
            'Indian Standard (1,00,00,000.00)',
            'International Standard (10,000,000.00)',
        ];
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'settings', 'activeItem' => 'currencies'])
        <h2 class="cur-page-title">Currencies</h2>

        {{-- Currencies and Rounding --}}
        <div class="cur-sec-head">
            <h3 class="cur-sec-title">Currencies and Rounding</h3>
            <button type="button" class="cur-btn-outline-blue" onclick="document.getElementById('currenciesRoundingModal').style.display='flex'">
                + Add Currencies
            </button>
        </div>

        <div class="cur-solidus-bar">
            <span>Solidus (/-):</span>
            <strong>{{ ($solidusEnabled ?? true) ? 'Enabled' : 'Disabled' }}</strong>
            <form method="POST" action="{{ route('crm.organization.currencies.solidus') }}" style="display:inline;margin:0;">
                @csrf
                <button type="submit" title="Toggle Solidus (/-)" style="background:transparent;border:0;color:#475569;cursor:pointer;font-size:13px;padding:2px 4px;">&#9998;</button>
            </form>
        </div>

        <div class="org-table-card" style="margin-bottom:28px;">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Currencies</th>
                        <th>Quotation Rounding</th>
                        <th>Format</th>
                        <th style="text-align:right;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($currencyList as $currency)
                        @php
                            $cfg = $configs->get($currency->code);
                            $cfgMeta = is_array($cfg?->meta ?? null) ? $cfg->meta : [];
                            $rounding = $cfgMeta['rounding'] ?? ($currency->code === 'INR' ? 10 : 1);
                            $format = $cfgMeta['format'] ?? ($currency->code === 'USD' ? 'International Standard (10,000,000.00)' : 'Indian Standard (1,00,00,000.00)');
                        @endphp
                        <tr>
                            <td><strong>{{ $currency->code }}</strong></td>
                            <td>{{ $rounding }}</td>
                            <td>{{ $format }}</td>
                            <td style="text-align:right;">
                                <div class="cur-menu-wrap">
                                    <button type="button" class="cur-menu-btn" onclick="toggleCurrencyMenu(this)">&#8942;</button>
                                    <div class="cur-menu-pop">
                                        <button type="button" class="cur-menu-item" onclick="document.getElementById('currenciesRoundingModal').style.display='flex'">Edit Rounding</button>
                                        <form method="POST" action="{{ route('crm.organization.currencies.destroy', $currency) }}" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cur-menu-item" style="color:#dc2626;">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="padding:24px;text-align:center;color:#64748b;">No currencies added yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Exchange Rates --}}
        <div class="cur-sec-head">
            <h3 class="cur-sec-title">Exchange Rates</h3>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <form method="GET" action="{{ route('crm.organization.currencies') }}" class="cur-search-box">
                    <span style="color:#94a3b8;font-size:13px;">&#128269;</span>
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Search...">
                </form>
                <button type="button" class="cur-btn-outline-blue" onclick="openAddRateModal()">Add Rates</button>
            </div>
        </div>

        <div style="display:flex;align-items:center;gap:10px;font-size:12.5px;color:#64748b;margin-bottom:10px;">
            <span>Showing {{ $totalRates > 0 ? 1 : 0 }} - {{ $totalRates }} of {{ $totalRates }} Items</span>
            <a href="{{ route('crm.organization.currencies') }}" title="Refresh" style="color:#64748b;text-decoration:none;font-size:14px;">&#8635;</a>
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>From</th>
                        <th>To</th>
                        <th>Global Rate</th>
                        <th>Markup %</th>
                        <th>Rate</th>
                        <th>Last Updated</th>
                        <th style="text-align:right;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rates as $rateItem)
                        @php
                            $rm = is_array($rateItem->meta) ? $rateItem->meta : [];
                            $isFixed = ! empty($rm['is_fixed']);
                        @endphp
                        <tr>
                            <td><strong>{{ $rm['from'] ?? '' }}</strong></td>
                            <td><strong>{{ $rm['to'] ?? '' }}</strong></td>
                            <td>
                                <div>{{ $rm['global_rate'] ?? '0' }}</div>
                                <div style="font-size:11.5px;color:#64748b;">{{ optional($rateItem->updated_at)->diffForHumans() ?? 'recently' }}</div>
                            </td>
                            <td>{{ $isFixed ? '-' : (($rm['markup'] ?? '0.00') . '%') }}</td>
                            <td>
                                <span>{{ $rm['rate'] ?? $rateItem->description }}</span>
                                @if ($isFixed)
                                    <span class="cur-fixed-badge">Fixed</span>
                                @endif
                            </td>
                            <td>
                                <div>on {{ optional($rateItem->updated_at)->format('d M, Y') ?? date('d M, Y') }}</div>
                                <div style="font-size:11.5px;color:#64748b;">by {{ $rateItem->created_by ?: 'Company Admin' }}</div>
                            </td>
                            <td style="text-align:right;white-space:nowrap;">
                                <button
                                    type="button"
                                    class="cur-icon-btn"
                                    title="Edit Rate"
                                    onclick="openEditRateModal({{ $rateItem->id }}, @js($rm['from'] ?? 'USD'), @js($rm['to'] ?? 'INR'), @js($rm['global_rate'] ?? ''), @js($rm['markup'] ?? ''), @js($rm['rate'] ?? ''), {{ $isFixed ? 'true' : 'false' }})"
                                >&#9998;</button>
                                <form method="POST" action="{{ route('crm.organization.items.destroy', $rateItem) }}" style="display:inline;margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cur-icon-btn danger" title="Delete Rate">&#128465;</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="padding:24px;text-align:center;color:#64748b;">No exchange rates configured yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Currencies and Rounding Multi-Row Modal --}}
        <div id="currenciesRoundingModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal" style="max-width:740px;max-height:90vh;overflow-y:auto;">
                <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;">
                    <h3 style="margin:0;font-size:16px;font-weight:700;">Currencies and Rounding</h3>
                    <button type="button" onclick="document.getElementById('currenciesRoundingModal').style.display='none'" style="border:0;background:transparent;font-size:18px;cursor:pointer;color:#64748b;">&times;</button>
                </div>
                <form method="POST" action="{{ route('crm.organization.currencies.store') }}">
                    @csrf
                    <div id="currencyRoundingRows">
                        @foreach ($currencyList as $idx => $currency)
                            @php
                                $cfg = $configs->get($currency->code);
                                $cfgMeta = is_array($cfg?->meta ?? null) ? $cfg->meta : [];
                                $rounding = (int) ($cfgMeta['rounding'] ?? ($currency->code === 'INR' ? 10 : 1));
                                $format = $cfgMeta['format'] ?? ($currency->code === 'USD' ? 'International Standard (10,000,000.00)' : 'Indian Standard (1,00,00,000.00)');
                            @endphp
                            <div class="cur-round-row">
                                <div>
                                    <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Currencies</label>
                                    <select name="rows[{{ $idx }}][code]" class="cur-select">
                                        @foreach ($catalogKeys as $cCode)
                                            <option value="{{ $cCode }}" @selected($currency->code === $cCode)>{{ $cCode }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Quotation Rounding</label>
                                    <select name="rows[{{ $idx }}][rounding]" class="cur-select">
                                        @foreach ([1, 10, 50, 100] as $rVal)
                                            <option value="{{ $rVal }}" @selected($rounding === $rVal)>{{ $rVal }}</option>
                                        @endforeach
                                    </select>
                                    @if ($idx === 0)
                                        <div style="font-size:10.5px;color:#64748b;margin-top:4px;">e.g.- 36,803.20 &rarr; Rounded (10) &rarr; 36,810</div>
                                    @endif
                                </div>
                                <div>
                                    <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Format</label>
                                    <select name="rows[{{ $idx }}][format]" class="cur-select">
                                        @foreach ($formats as $fmt)
                                            <option value="{{ $fmt }}" @selected($format === $fmt)>{{ $fmt }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="button" onclick="this.parentElement.remove()" style="margin-top:24px;border:0;background:none;color:#64748b;font-size:16px;cursor:pointer;">&times;</button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" onclick="addCurrencyRoundingRow()" style="height:34px;padding:0 12px;border:1px solid #bfdbfe;border-radius:6px;background:#ffffff;color:#2563eb;font-size:12.5px;font-weight:600;cursor:pointer;margin-top:4px;">
                        + Add More
                    </button>

                    <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:20px;padding-top:14px;border-top:1px solid #e2e8f0;">
                        <button type="button" onclick="document.getElementById('currenciesRoundingModal').style.display='none'" style="height:36px;padding:0 14px;border:0;background:transparent;color:#475569;font-size:13px;cursor:pointer;">Cancel</button>
                        <button type="submit" class="org-btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Add / Edit Exchange Rate Modal --}}
        <div id="exchangeRateModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal" style="max-width:480px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 id="rateModalTitle" style="margin:0;font-size:16px;font-weight:700;">Add Exchange Rate</h3>
                    <button type="button" onclick="document.getElementById('exchangeRateModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">&times;</button>
                </div>
                <form id="exchangeRateForm" method="POST" action="{{ route('crm.organization.exchange-rates.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="rateFormMethod" value="POST">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">From</label>
                            <select id="rateFrom" name="from" class="cur-select">
                                @foreach ($catalogKeys as $cCode)
                                    <option value="{{ $cCode }}">{{ $cCode }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">To</label>
                            <select id="rateTo" name="to" class="cur-select">
                                @foreach ($catalogKeys as $cCode)
                                    <option value="{{ $cCode }}">{{ $cCode }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Global Rate</label>
                            <input id="rateGlobal" name="global_rate" type="number" step="0.000000000001" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Markup %</label>
                            <input id="rateMarkup" name="markup" type="number" step="0.01" value="0" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                    </div>
                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;margin-bottom:10px;">
                        <input id="rateFixedCheck" type="checkbox" name="is_fixed" value="1" onchange="document.getElementById('fixedRateBox').style.display = this.checked ? 'block' : 'none'"> Use Fixed Rate (override markup)
                    </label>
                    <div id="fixedRateBox" style="display:none;margin-bottom:14px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Fixed Rate</label>
                        <input id="rateFixedVal" name="rate" type="number" step="0.000000000001" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="display:flex;gap:10px;justify-content:flex-end;">
                        <button type="button" onclick="document.getElementById('exchangeRateModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                        <button type="submit" class="org-btn-primary">Save Rate</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent

    <script>
        let curRowIdx = {{ $currencyList->count() }};
        const catalogCodes = @json($catalogKeys);

        function toggleCurrencyMenu(btn) {
            const pop = btn.nextElementSibling;
            document.querySelectorAll('.cur-menu-pop').forEach(function (p) {
                if (p !== pop) p.classList.remove('open');
            });
            pop.classList.toggle('open');
        }

        function addCurrencyRoundingRow() {
            const container = document.getElementById('currencyRoundingRows');
            const idx = curRowIdx++;
            const opts = catalogCodes.map(function (c) { return '<option value="' + c + '">' + c + '</option>'; }).join('');
            const row = document.createElement('div');
            row.className = 'cur-round-row';
            row.innerHTML = '<div><select name="rows[' + idx + '][code]" class="cur-select">' + opts + '</select></div><div><select name="rows[' + idx + '][rounding]" class="cur-select"><option value="1">1</option><option value="10">10</option><option value="50">50</option><option value="100">100</option></select></div><div><select name="rows[' + idx + '][format]" class="cur-select"><option value="Indian Standard (1,00,00,000.00)">Indian Standard (1,00,00,000.00)</option><option value="International Standard (10,000,000.00)">International Standard (10,000,000.00)</option></select></div><button type="button" onclick="this.parentElement.remove()" style="margin-top:8px;border:0;background:none;color:#64748b;font-size:16px;cursor:pointer;">&times;</button>';
            container.appendChild(row);
        }

        function openAddRateModal() {
            document.getElementById('exchangeRateForm').action = @js(route('crm.organization.exchange-rates.store'));
            document.getElementById('rateFormMethod').value = 'POST';
            document.getElementById('rateModalTitle').textContent = 'Add Exchange Rate';
            document.getElementById('rateFrom').value = 'USD';
            document.getElementById('rateTo').value = 'INR';
            document.getElementById('rateGlobal').value = '';
            document.getElementById('rateMarkup').value = '0';
            document.getElementById('rateFixedCheck').checked = false;
            document.getElementById('fixedRateBox').style.display = 'none';
            document.getElementById('rateFixedVal').value = '';
            document.getElementById('exchangeRateModal').style.display = 'flex';
        }

        function openEditRateModal(id, from, to, globalRate, markup, rate, isFixed) {
            document.getElementById('exchangeRateForm').action = @js(route('crm.organization.exchange-rates.update', '__id__')).replace('__id__', id);
            document.getElementById('rateFormMethod').value = 'PUT';
            document.getElementById('rateModalTitle').textContent = 'Edit Exchange Rate';
            document.getElementById('rateFrom').value = from;
            document.getElementById('rateTo').value = to;
            document.getElementById('rateGlobal').value = globalRate;
            document.getElementById('rateMarkup').value = markup || '0';
            document.getElementById('rateFixedCheck').checked = Boolean(isFixed);
            document.getElementById('fixedRateBox').style.display = isFixed ? 'block' : 'none';
            document.getElementById('rateFixedVal').value = rate || '';
            document.getElementById('exchangeRateModal').style.display = 'flex';
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.cur-menu-wrap')) {
                document.querySelectorAll('.cur-menu-pop').forEach(function (p) { p.classList.remove('open'); });
            }
        });
    </script>
@endsection
