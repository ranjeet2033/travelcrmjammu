@extends('layouts.travelcrm')

@section('title', (($editingRule ?? null) ? 'Edit Markup' : 'Add Markup') . ' | Markup Settings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .am-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .am-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .am-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .am-wrap {
            max-width: 1120px;
            margin: 24px auto 48px;
            padding: 0 20px;
        }
        .am-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 22px 26px;
            margin-bottom: 18px;
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
            gap: 28px;
        }
        @media (max-width: 820px) {
            .am-card {
                grid-template-columns: 1fr;
            }
        }
        .am-card-title {
            margin: 0 0 6px;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }
        .am-card-desc {
            margin: 0;
            font-size: 12.5px;
            line-height: 1.5;
            color: #64748b;
        }
        .am-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 5px;
        }
        .am-label span {
            font-weight: 400;
            color: #64748b;
        }
        .am-input, .am-select {
            width: 100%;
            height: 36px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 10px;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            box-sizing: border-box;
        }
        .am-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        .am-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .am-table-box {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 12px;
        }
        .am-table {
            width: 100%;
            border-collapse: collapse;
        }
        .am-table th {
            text-align: left;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .am-table td {
            padding: 12px 14px;
            font-size: 13px;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        .am-table tr:last-child td {
            border-bottom: 0;
        }
        .am-copy-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 30px;
            padding: 0 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .am-btn-save {
            height: 38px;
            padding: 0 18px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .am-btn-cancel {
            display: inline-flex;
            align-items: center;
            height: 38px;
            padding: 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            text-decoration: none;
        }
    </style>
@endpush

@section('content')
    @php
        $rule = $editingRule ?? null;
        $meta = is_array($rule?->meta ?? null) ? $rule->meta : [];
        $selectedDests = $meta['destinations'] ?? [];
        $selectedStrategies = $meta['strategies'] ?? ['Overall', 'Per-Person', 'Per-Component', 'Per-Component Per-Person'];
        $components = ['Hotel', 'Transport', 'Activities', 'Extras', 'Visas'];
        $actionUrl = $rule
            ? route('crm.organization.markup.update-rule', $rule)
            : route('crm.organization.markup.store');
    @endphp

    <div class="am-page">
        <div class="am-topbar">
            <a href="{{ route('crm.organization.markup') }}" class="am-back">
                <span aria-hidden="true">&larr;</span>
                <span>{{ $rule ? 'Edit Markup' : 'Add Markup' }}</span>
            </a>
        </div>

        <div class="am-wrap">
            <form method="POST" action="{{ $actionUrl }}">
                @csrf
                @if ($rule)
                    @method('PUT')
                @endif

                {{-- Basic Details --}}
                <div class="am-card">
                    <div>
                        <h2 class="am-card-title">Basic Details</h2>
                        <p class="am-card-desc">Name this rule and choose where it applies</p>
                        <p class="am-card-desc" style="margin-top:6px;">*Minimum markup validation runs only when the quote's costing currency matches the primary destination's currency.</p>
                    </div>
                    <div>
                        <div style="margin-bottom:14px;max-width:340px;">
                            <label class="am-label">Name</label>
                            <input name="name" type="text" required value="{{ old('name', $rule?->title ?? '') }}" placeholder="e.g. Peak season markup" class="am-input">
                        </div>
                        <div style="max-width:340px;position:relative;">
                            <label class="am-label">Destinations <span>(This markup applies only to destinations marked as primary in the quotation.)</span></label>
                            <div id="mkDestPills" style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:6px;"></div>
                            <input id="mkDestSearch" name="destinations_text" type="text" value="{{ old('destinations_text', implode(', ', $selectedDests)) }}" placeholder="Type to search..." autocomplete="off" onfocus="document.getElementById('mkDestMenu').style.display='block'" oninput="filterMkDest(this.value)" class="am-input">
                            <div id="mkDestMenu" style="display:none;position:absolute;left:0;right:0;background:#fff;border:1px solid #cbd5e1;border-radius:6px;box-shadow:0 8px 20px rgba(15,23,42,.12);max-height:170px;overflow-y:auto;z-index:40;margin-top:4px;padding:4px 0;">
                                @foreach (($destinations ?? collect()) as $destItem)
                                    <label class="mk-dest-opt" data-label="{{ strtolower($destItem->name) }}" style="display:flex;align-items:center;gap:8px;padding:7px 10px;font-size:13px;cursor:pointer;">
                                        <input type="checkbox" name="destinations[]" value="{{ $destItem->name }}" @checked(in_array($destItem->name, $selectedDests)) onchange="renderMkDestPills()">
                                        <span>{{ $destItem->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div style="font-size:11.5px;color:#64748b;margin-top:4px;">Selecting a destination restricts other destinations to the same currency.</div>
                        </div>
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="am-card">
                    <div>
                        <h2 class="am-card-title">Pricing</h2>
                        <p class="am-card-desc">Pick the strategies to use, then configure the markup for each</p>
                    </div>
                    <div>
                        <label class="am-label">Pricing Strategies</label>
                        <input type="text" placeholder="Type to search..." oninput="filterStrategies(this.value)" class="am-input" style="max-width:340px;">
                        <div class="am-chip-row">
                            @foreach ([
                                'Overall' => 'cardOverall',
                                'Per-Person' => 'cardPerPerson',
                                'Per-Component' => 'cardPerComponent',
                                'Per-Component Per-Person' => 'cardPerComponentPerPerson',
                            ] as $stLabel => $targetCard)
                                <label class="am-chip" data-strategy="{{ strtolower($stLabel) }}">
                                    <input type="checkbox" name="strategies[]" value="{{ $stLabel }}" @checked(in_array($stLabel, $selectedStrategies)) onchange="toggleStrategyCard('{{ $targetCard }}', this.checked)">
                                    <span>{{ $stLabel }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Overall --}}
                <div class="am-card" id="cardOverall" style="{{ in_array('Overall', $selectedStrategies) ? '' : 'display:none;' }}">
                    <div>
                        <h2 class="am-card-title">Overall</h2>
                        <p class="am-card-desc">Applies to the quote total</p>
                    </div>
                    <div>
                        <div style="max-width:320px;">
                            <label class="am-label">Markup Type</label>
                            <select name="overall_type" class="am-select">
                                <option value="% of Cost" @selected(($meta['overall']['type'] ?? '') === '% of Cost')>% of Cost</option>
                                <option value="Fixed Amount" @selected(($meta['overall']['type'] ?? '') === 'Fixed Amount')>Fixed Amount</option>
                            </select>
                        </div>
                        <div class="am-table-box">
                            <table class="am-table">
                                <thead>
                                    <tr>
                                        <th>Applies to</th>
                                        <th>Markup</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Whole quote</td>
                                        <td>
                                            <label class="am-label" style="font-size:11.5px;">Percentage (%)</label>
                                            <input name="overall_percentage" type="number" step="0.01" min="0" value="{{ old('overall_percentage', $meta['overall']['percentage'] ?? '') }}" placeholder="e.g. 10" class="am-input" style="max-width:260px;">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Per-Person --}}
                <div class="am-card" id="cardPerPerson" style="{{ in_array('Per-Person', $selectedStrategies) ? '' : 'display:none;' }}">
                    <div>
                        <h2 class="am-card-title">Per-Person</h2>
                        <p class="am-card-desc">Applies per person. Child follow adult unless set separately.</p>
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap;">
                            <div style="max-width:320px;flex:1;">
                                <label class="am-label">Markup Type</label>
                                <select name="per_person_type" class="am-select">
                                    <option value="% of Cost" @selected(($meta['per_person']['type'] ?? '') === '% of Cost')>% of Cost</option>
                                    <option value="Fixed Amount" @selected(($meta['per_person']['type'] ?? '') === 'Fixed Amount')>Fixed Amount</option>
                                </select>
                            </div>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;color:#334155;">
                                    <input type="checkbox" name="per_person_separate_child" value="1" @checked(! empty($meta['per_person']['separate_child']))> Separate for Child
                                </label>
                                <button type="button" class="am-copy-btn" onclick="copyPerPersonToChild()">Copy to Child</button>
                            </div>
                        </div>
                        <div class="am-table-box">
                            <table class="am-table">
                                <thead>
                                    <tr>
                                        <th>Applies to</th>
                                        <th>Adult</th>
                                        <th>Child</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Per person</td>
                                        <td>
                                            <label class="am-label" style="font-size:11.5px;">Percentage (%)</label>
                                            <input id="ppAdult" name="per_person_adult" type="number" step="0.01" min="0" value="{{ old('per_person_adult', $meta['per_person']['adult'] ?? '') }}" placeholder="e.g. 10" class="am-input">
                                        </td>
                                        <td>
                                            <label class="am-label" style="font-size:11.5px;">Percentage (%)</label>
                                            <input id="ppChild" name="per_person_child" type="number" step="0.01" min="0" value="{{ old('per_person_child', $meta['per_person']['child'] ?? '') }}" placeholder="e.g. 10" class="am-input">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Per-Component --}}
                <div class="am-card" id="cardPerComponent" style="{{ in_array('Per-Component', $selectedStrategies) ? '' : 'display:none;' }}">
                    <div>
                        <h2 class="am-card-title">Per-Component</h2>
                        <p class="am-card-desc">Applies to each component total</p>
                    </div>
                    <div>
                        <div style="max-width:320px;">
                            <label class="am-label">Markup Type</label>
                            <select name="per_component_type" class="am-select">
                                <option value="% of Cost" @selected(($meta['per_component']['type'] ?? '') === '% of Cost')>% of Cost</option>
                                <option value="Fixed Amount" @selected(($meta['per_component']['type'] ?? '') === 'Fixed Amount')>Fixed Amount</option>
                            </select>
                        </div>
                        <div class="am-table-box">
                            <table class="am-table">
                                <thead>
                                    <tr>
                                        <th>Component</th>
                                        <th>Markup</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($components as $comp)
                                        <tr>
                                            <td>{{ $comp }}</td>
                                            <td>
                                                <label class="am-label" style="font-size:11.5px;">Percentage (%)</label>
                                                <input name="per_component[{{ $comp }}]" type="number" step="0.01" min="0" value="{{ $meta['per_component']['components'][$comp] ?? '' }}" placeholder="e.g. 10" class="am-input" style="max-width:260px;">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Per-Component Per-Person --}}
                <div class="am-card" id="cardPerComponentPerPerson" style="{{ in_array('Per-Component Per-Person', $selectedStrategies) ? '' : 'display:none;' }}">
                    <div>
                        <h2 class="am-card-title">Per-Component Per-Person</h2>
                        <p class="am-card-desc">Applies to each component, per person. Child follow adult unless set separately.</p>
                    </div>
                    <div>
                        <div style="display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap;">
                            <div style="max-width:320px;flex:1;">
                                <label class="am-label">Markup Type</label>
                                <select name="per_component_per_person_type" class="am-select">
                                    <option value="% of Cost" @selected(($meta['per_component_per_person']['type'] ?? '') === '% of Cost')>% of Cost</option>
                                    <option value="Fixed Amount" @selected(($meta['per_component_per_person']['type'] ?? '') === 'Fixed Amount')>Fixed Amount</option>
                                </select>
                            </div>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12.5px;color:#334155;">
                                    <input type="checkbox" name="per_component_per_person_separate_child" value="1" @checked(! empty($meta['per_component_per_person']['separate_child']))> Separate for Child
                                </label>
                                <button type="button" class="am-copy-btn" onclick="copyPcppToChild()">Copy to Child</button>
                            </div>
                        </div>
                        <div class="am-table-box">
                            <table class="am-table">
                                <thead>
                                    <tr>
                                        <th>Component</th>
                                        <th>Adult</th>
                                        <th>Child</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($components as $comp)
                                        <tr>
                                            <td>{{ $comp }}</td>
                                            <td>
                                                <label class="am-label" style="font-size:11.5px;">Percentage (%)</label>
                                                <input name="pcpp_adult[{{ $comp }}]" data-pcpp-adult="{{ $comp }}" type="number" step="0.01" min="0" value="{{ $meta['per_component_per_person']['adult'][$comp] ?? '' }}" placeholder="e.g. 10" class="am-input">
                                            </td>
                                            <td>
                                                <label class="am-label" style="font-size:11.5px;">Percentage (%)</label>
                                                <input name="pcpp_child[{{ $comp }}]" data-pcpp-child="{{ $comp }}" type="number" step="0.01" min="0" value="{{ $meta['per_component_per_person']['child'][$comp] ?? '' }}" placeholder="e.g. 10" class="am-input">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:12px;align-items:center;justify-content:center;padding-top:8px;">
                    <button type="submit" class="am-btn-save">Save</button>
                    <a href="{{ route('crm.organization.markup') }}" class="am-btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleStrategyCard(cardId, show) {
            const el = document.getElementById(cardId);
            if (el) el.style.display = show ? 'grid' : 'none';
        }

        function filterStrategies(term) {
            const q = term.trim().toLowerCase();
            document.querySelectorAll('.am-chip').forEach(function (chip) {
                chip.style.display = (chip.dataset.strategy || '').includes(q) ? 'inline-flex' : 'none';
            });
        }

        function copyPerPersonToChild() {
            document.getElementById('ppChild').value = document.getElementById('ppAdult').value;
        }

        function copyPcppToChild() {
            document.querySelectorAll('[data-pcpp-adult]').forEach(function (adultInput) {
                const comp = adultInput.dataset.pcppAdult;
                const childInput = document.querySelector('[data-pcpp-child="' + comp + '"]');
                if (childInput) childInput.value = adultInput.value;
            });
        }

        function filterMkDest(term) {
            const q = term.trim().toLowerCase();
            document.getElementById('mkDestMenu').style.display = 'block';
            document.querySelectorAll('.mk-dest-opt').forEach(function (opt) {
                opt.style.display = (opt.dataset.label || '').includes(q) ? 'flex' : 'none';
            });
        }

        function renderMkDestPills() {
            const pills = document.getElementById('mkDestPills');
            if (!pills) return;
            pills.innerHTML = '';
            document.querySelectorAll('#mkDestMenu input[type="checkbox"]:checked').forEach(function (cb) {
                const pill = document.createElement('span');
                pill.style.cssText = 'display:inline-flex;align-items:center;gap:6px;padding:2px 8px;border-radius:999px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-size:12px;';
                pill.textContent = cb.value;
                const x = document.createElement('button');
                x.type = 'button';
                x.innerHTML = '&times;';
                x.style.cssText = 'border:0;background:none;color:#1d4ed8;cursor:pointer;padding:0;font-size:13px;';
                x.onclick = function () { cb.checked = false; renderMkDestPills(); };
                pill.appendChild(x);
                pills.appendChild(pill);
            });
        }

        renderMkDestPills();

        document.addEventListener('click', function (e) {
            const menu = document.getElementById('mkDestMenu');
            if (menu && !menu.parentElement.contains(e.target)) {
                menu.style.display = 'none';
            }
        });
    </script>
@endsection
