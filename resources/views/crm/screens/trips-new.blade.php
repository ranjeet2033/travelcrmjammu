@extends('layouts.travelcrm')

@section('title', 'New Query | Trips')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .nq-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .nq-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .nq-top-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .nq-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .nq-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nq-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .nq-csv-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 0;
            background: transparent;
            color: #334155;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }
        .nq-csv-btn:hover {
            color: #2563eb;
        }
        .nq-wrap {
            max-width: 960px;
            margin: 28px auto 48px;
            padding: 0 18px;
        }
        .nq-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .nq-section {
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr);
            gap: 28px;
            padding: 26px 30px;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 780px) {
            .nq-section {
                grid-template-columns: 1fr;
            }
        }
        .nq-sec-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 6px;
        }
        .nq-sec-desc {
            margin: 0;
            font-size: 12.5px;
            line-height: 1.5;
            color: #64748b;
        }
        .nq-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 5px;
        }
        .nq-label span {
            font-weight: 400;
            color: #64748b;
        }
        .nq-input, .nq-select {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 11px;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            box-sizing: border-box;
        }
        .nq-input:focus, .nq-select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .nq-helper {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 4px;
        }
        .nq-dropdown-wrap {
            position: relative;
        }
        .nq-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            max-height: 190px;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            z-index: 40;
            padding: 4px 0;
        }
        .nq-dropdown.open {
            display: block;
        }
        .nq-opt {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            text-align: left;
            padding: 7px 12px;
            border: 0;
            background: #ffffff;
            font-size: 13px;
            color: #0f172a;
            cursor: pointer;
        }
        .nq-opt:hover {
            background: #f8fafc;
        }
        .nq-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 6px;
        }
        .nq-pills:empty {
            display: none;
        }
        .nq-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 500;
        }
        .nq-pill button {
            border: 0;
            background: none;
            color: #1d4ed8;
            cursor: pointer;
            padding: 0;
            font-size: 13px;
        }
        .nq-you-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #2563eb;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .nq-icon-sq {
            width: 38px;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 15px;
            flex-shrink: 0;
        }
        .nq-icon-sq:hover {
            background: #eff6ff;
            border-color: #bfdbfe;
        }
        .nq-info-box {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 6px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1e40af;
            font-size: 12.5px;
        }
        .nq-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 20px 30px;
            background: #ffffff;
            border-radius: 0 0 8px 8px;
        }
        .nq-btn-save {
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
        .nq-btn-save:hover {
            background: #1d4ed8;
        }
        .nq-btn-cancel {
            font-size: 13px;
            color: #475569;
            text-decoration: none;
        }
    </style>
@endpush

@section('content')
    @php
        $profileList = ($touristProfiles ?? collect())->map(function ($p) {
            $m = is_array($p->meta) ? $p->meta : [];
            return [
                'name' => $p->title,
                'phone' => $m['phone'] ?? '',
                'email' => $m['email'] ?? '',
            ];
        })->values();
    @endphp

    <div class="nq-page">
        <div class="nq-topbar">
            <div class="nq-top-left">
                <a href="{{ route('crm.trips.index') }}" class="nq-back">
                    <span aria-hidden="true">&larr;</span>
                    <span>New Query</span>
                </a>
                <div class="nq-crumb">
                    <a href="{{ route('crm.trips.index') }}">Trips</a>
                    <span>&rsaquo;</span>
                    <span>New Query</span>
                </div>
            </div>
            <button type="button" class="nq-csv-btn" onclick="document.getElementById('csvImportModal').style.display='flex'">
                <span>&#8679;</span>
                <span>Upload Via CSV</span>
            </button>
        </div>

        <div class="nq-wrap">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;font-size:13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('crm.trips.store') }}" class="nq-card">
                @csrf

                {{-- Query Source --}}
                <div class="nq-section">
                    <div>
                        <h2 class="nq-sec-title">Query Source</h2>
                        <p class="nq-sec-desc">Please specify the query source, e.g., whether it came via B2B or from another source.</p>
                    </div>
                    <div>
                        <div style="margin-bottom:14px;max-width:340px;" class="nq-dropdown-wrap">
                            <label class="nq-label">Query Source</label>
                            <input type="hidden" name="trip_source_id" id="nqSourceId" value="{{ old('trip_source_id') }}">
                            <input type="text" id="nqSourceSearch" value="{{ ($sources ?? collect())->firstWhere('id', old('trip_source_id'))?->name }}" class="nq-input" placeholder="Type to search..." autocomplete="off" onfocus="openDropdown('nqSourceMenu')" oninput="document.getElementById('nqSourceId').value='';filterDropdown('nqSourceMenu', this.value)">
                            <div id="nqSourceMenu" class="nq-dropdown">
                                @forelse (($sources ?? collect()) as $src)
                                    <button type="button" class="nq-opt" data-label="{{ strtolower($src->name) }}" onclick="selectSource({{ $src->id }}, @js($src->name))">{{ $src->name }}</button>
                                @empty
                                    <div style="padding:8px 12px;font-size:12px;color:#94a3b8;">Direct Query</div>
                                @endforelse
                            </div>
                        </div>

                        <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-start;margin-bottom:14px;">
                            <div style="flex:1;min-width:220px;max-width:270px;">
                                <label class="nq-label">Reference ID <span>(optional)</span></label>
                                <input name="reference_id" type="text" value="{{ old('reference_id') }}" placeholder="1231231" class="nq-input">
                                <div class="nq-helper">A custom id for your reference regarding the query</div>
                            </div>
                            <div>
                                <label class="nq-label">Sales Team</label>
                                <button type="button" id="salesTeamBtn" class="nq-you-btn" onclick="document.getElementById('salesTeamSelectWrap').style.display='block';this.style.display='none';">
                                    <span>{{ ($users ?? collect())->firstWhere('id', old('assigned_user_id'))?->name ?? 'You' }}</span>
                                    <span>&#9998;</span>
                                </button>
                                <div id="salesTeamSelectWrap" style="display:none;min-width:190px;">
                                    <select name="assigned_user_id" class="nq-select">
                                        <option value="">You ({{ auth()->user()?->name ?? 'Admin' }})</option>
                                        @foreach (($users ?? collect()) as $u)
                                            <option value="{{ $u->id }}" @selected(old('assigned_user_id') == $u->id)>{{ $u->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div style="max-width:340px;" class="nq-dropdown-wrap">
                            <label class="nq-label">Tags <span>(optional)</span></label>
                            <div id="nqTagPills" class="nq-pills"></div>
                            <input type="text" class="nq-input" placeholder="Search &amp; select tags(s)..." autocomplete="off" onfocus="openDropdown('nqTagMenu')" oninput="filterDropdown('nqTagMenu', this.value)">
                            <div id="nqTagMenu" class="nq-dropdown">
                                @forelse (($tags ?? collect()) as $tg)
                                    <label class="nq-opt" data-label="{{ strtolower($tg->name) }}">
                                        <input type="checkbox" name="tags[]" value="{{ $tg->name }}" @checked(in_array($tg->name, (array) old('tags', []), true)) onchange="renderCheckboxPills('nqTagMenu', 'nqTagPills')">
                                        <span>{{ $tg->name }}</span>
                                    </label>
                                @empty
                                    <div style="padding:8px 12px;font-size:12px;color:#94a3b8;">No tags configured.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Destination and Duration --}}
                <div class="nq-section">
                    <div>
                        <h2 class="nq-sec-title">Destination and Duration</h2>
                        <p class="nq-sec-desc">Please provide basic details such as destination, duration etc. along with number of adults and children with ages</p>
                    </div>
                    <div>
                        <div class="nq-grid-3" style="display:grid;grid-template-columns:1fr 1fr 130px;gap:12px;margin-bottom:14px;">
                            <div class="nq-dropdown-wrap">
                                <label class="nq-label">Destinations</label>
                                <div id="nqDestPills" class="nq-pills"></div>
                                <input type="text" name="destination" value="{{ old('destination') }}" class="nq-input" placeholder="Type to search..." autocomplete="off" onfocus="openDropdown('nqDestMenu')" oninput="filterDropdown('nqDestMenu', this.value)">
                                <div id="nqDestMenu" class="nq-dropdown">
                                    @foreach (($destinations ?? collect()) as $dest)
                                        <label class="nq-opt" data-label="{{ strtolower($dest->name) }}">
                                            <input type="checkbox" name="destinations[]" value="{{ $dest->name }}" @checked(in_array($dest->name, (array) old('destinations', []), true)) onchange="renderCheckboxPills('nqDestMenu', 'nqDestPills')">
                                            <span>{{ $dest->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <label class="nq-label">Start Date</label>
                                <input name="start_date" type="date" value="{{ old('start_date') }}" class="nq-input">
                            </div>
                            <div>
                                <label class="nq-label">No. of Nights</label>
                                <input id="nqNightsInput" name="nights" type="number" min="0" value="{{ old('nights', 1) }}" oninput="updateDurationText()" class="nq-input">
                                <div id="nqDurationText" class="nq-helper">1 Night, 2 Days</div>
                            </div>
                        </div>

                        <div style="display:flex;flex-wrap:wrap;gap:16px;align-items:flex-start;">
                            <div style="width:110px;">
                                <label class="nq-label">No. of Adults</label>
                                <input name="adults" type="number" min="1" value="{{ old('adults', 1) }}" class="nq-input">
                            </div>
                            <div>
                                <label class="nq-label">Add Children and their Ages</label>
                                <div id="nqChildrenAges" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                                    <button type="button" class="nq-icon-sq" onclick="addChildAgeInput()" title="Add Child">+</button>
                                </div>
                            </div>
                            <div style="width:130px;">
                                <label class="nq-label">Total FOC</label>
                                <input name="foc_count" type="number" min="0" value="{{ old('foc_count', 0) }}" class="nq-input">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Guest Details --}}
                <div class="nq-section">
                    <div>
                        <h2 class="nq-sec-title">Guest Details</h2>
                        <p class="nq-sec-desc">Please provide name and phone number(s).</p>
                    </div>
                    <div>
                        <div class="nq-grid-2" style="display:grid;grid-template-columns:160px minmax(0,1fr);gap:12px;margin-bottom:14px;max-width:420px;">
                            <div>
                                <label class="nq-label">Salutation</label>
                                <input name="salutation" type="text" value="{{ old('salutation') }}" placeholder="e.g. Mr." class="nq-input">
                            </div>
                            <div>
                                <label class="nq-label">Name</label>
                                <input id="nqGuestName" name="guest_name" type="text" required value="{{ old('guest_name') }}" placeholder="Anoop Rai" oninput="checkExistingProfiles()" class="nq-input">
                            </div>
                        </div>

                        <div>
                            <label class="nq-label">Phone Number(s)</label>
                            <div id="nqPhonesWrap" style="display:flex;flex-direction:column;gap:8px;">
                                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                    <select name="phone_code" class="nq-select" style="width:95px;">
                                        <option value="91-IN" @selected(old('phone_code', '91-IN') === '91-IN')>91-IN</option>
                                        <option value="971-AE" @selected(old('phone_code', '91-IN') === '971-AE')>971-AE</option>
                                        <option value="1-US" @selected(old('phone_code', '91-IN') === '1-US')>1-US</option>
                                        <option value="44-UK" @selected(old('phone_code', '91-IN') === '44-UK')>44-UK</option>
                                    </select>
                                    <input id="nqGuestPhone" name="phone" type="text" value="{{ old('phone') }}" placeholder="e.g. 9779212232" oninput="checkExistingProfiles()" class="nq-input" style="width:170px;">
                                    <button type="button" class="nq-icon-sq" onclick="addExtraPhoneField()" title="Add another phone">+</button>
                                    <button type="button" class="nq-icon-sq" onclick="document.getElementById('nqEmailRow').style.display='block'" title="Add email">&#9993;</button>
                                    <button type="button" class="nq-icon-sq" onclick="document.getElementById('nqLocationRow').style.display='block'" title="Add city/location">&#128205;</button>
                                </div>
                            </div>

                            <div id="nqEmailRow" style="display:{{ old('email') ? 'block' : 'none' }};margin-top:10px;max-width:340px;">
                                <label class="nq-label">Email <span>(optional)</span></label>
                                <input id="nqGuestEmail" name="email" type="email" value="{{ old('email') }}" placeholder="guest@example.com" oninput="checkExistingProfiles()" class="nq-input">
                            </div>

                            <div id="nqLocationRow" style="display:{{ old('guest_location') ? 'block' : 'none' }};margin-top:10px;max-width:340px;">
                                <label class="nq-label">City / Location <span>(optional)</span></label>
                                <input name="guest_location" type="text" value="{{ old('guest_location') }}" placeholder="e.g. Delhi, Mumbai" class="nq-input">
                            </div>
                        </div>

                        <div id="nqProfileInfo" class="nq-info-box">
                            <span>&#9432;</span>
                            <span id="nqProfileInfoText">Enter a name, phone number or email address to check for existing tourist profiles.</span>
                        </div>
                    </div>
                </div>

                {{-- Comments or Notes --}}
                <div class="nq-section">
                    <div>
                        <h2 class="nq-sec-title">Comments or Notes</h2>
                        <p class="nq-sec-desc">Please provide any comments or notes regarding this query which may be useful for sales process.</p>
                    </div>
                    <div>
                        <label class="nq-label">Comments <span>(optional)</span></label>
                        <textarea name="notes" rows="3" placeholder="Only 5 star hotels" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:10px 12px;font-size:13px;box-sizing:border-box;">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="nq-actions">
                    <button type="submit" class="nq-btn-save">Save Details</button>
                    <a href="{{ route('crm.trips.index') }}" class="nq-btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Upload Via CSV Modal --}}
    <div id="csvImportModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:16px;">
        <div style="width:100%;max-width:460px;background:#fff;border-radius:10px;padding:22px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <h3 style="margin:0;font-size:16px;font-weight:700;">Upload Queries Via CSV</h3>
                <button type="button" onclick="document.getElementById('csvImportModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">&times;</button>
            </div>
            <form method="POST" action="{{ route('crm.trips.import-csv') }}" enctype="multipart/form-data">
                @csrf
                <p style="font-size:12.5px;color:#64748b;margin:0 0 12px;">CSV columns: <code>guest_name, email, phone, destination, nights, adults</code></p>
                <input type="file" name="csv_file" accept=".csv,text/csv" required style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px;margin-bottom:16px;">
                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="document.getElementById('csvImportModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                    <button type="submit" class="nq-btn-save" style="height:36px;">Import CSV</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const existingProfiles = @json($profileList);

        function openDropdown(id) {
            document.querySelectorAll('.nq-dropdown').forEach(function (d) {
                if (d.id !== id) d.classList.remove('open');
            });
            document.getElementById(id).classList.add('open');
        }

        function filterDropdown(id, term) {
            const q = term.trim().toLowerCase();
            const menu = document.getElementById(id);
            menu.classList.add('open');
            menu.querySelectorAll('.nq-opt').forEach(function (opt) {
                opt.style.display = (opt.dataset.label || '').includes(q) ? 'flex' : 'none';
            });
        }

        function selectSource(id, name) {
            document.getElementById('nqSourceId').value = id;
            document.getElementById('nqSourceSearch').value = name;
            document.getElementById('nqSourceMenu').classList.remove('open');
        }

        function renderCheckboxPills(menuId, pillsId) {
            const pills = document.getElementById(pillsId);
            pills.innerHTML = '';
            document.querySelectorAll('#' + menuId + ' input[type="checkbox"]:checked').forEach(function (cb) {
                const pill = document.createElement('span');
                pill.className = 'nq-pill';
                pill.textContent = cb.value;
                const x = document.createElement('button');
                x.type = 'button';
                x.innerHTML = '&times;';
                x.onclick = function () { cb.checked = false; renderCheckboxPills(menuId, pillsId); };
                pill.appendChild(x);
                pills.appendChild(pill);
            });
        }

        function updateDurationText() {
            const n = Math.max(0, parseInt(document.getElementById('nqNightsInput').value || '1', 10));
            const d = n + 1;
            document.getElementById('nqDurationText').textContent = n + ' ' + (n === 1 ? 'Night' : 'Nights') + ', ' + d + ' Days';
        }

        function addChildAgeInput(value = '') {
            const wrap = document.getElementById('nqChildrenAges');
            const box = document.createElement('div');
            box.style.cssText = 'display:inline-flex;align-items:center;gap:4px;';
            box.innerHTML = '<input type="number" name="child_ages[]" min="0" max="18" placeholder="Age" class="nq-input" style="width:68px;"><button type="button" onclick="this.parentElement.remove()" style="border:0;background:none;color:#dc2626;cursor:pointer;">&times;</button>';
            box.querySelector('input').value = value;
            wrap.insertBefore(box, wrap.lastElementChild);
        }

        function addExtraPhoneField(value = '') {
            const wrap = document.getElementById('nqPhonesWrap');
            const row = document.createElement('div');
            row.style.cssText = 'display:flex;gap:8px;align-items:center;';
            row.innerHTML = '<input type="tel" name="extra_phones[]" maxlength="40" placeholder="Additional phone" class="nq-input" style="width:273px;"><button type="button" onclick="this.parentElement.remove()" style="border:0;background:none;color:#dc2626;cursor:pointer;">&times;</button>';
            row.querySelector('input').value = value;
            wrap.appendChild(row);
        }

        function checkExistingProfiles() {
            const qName = (document.getElementById('nqGuestName').value || '').trim().toLowerCase();
            const qPhone = (document.getElementById('nqGuestPhone').value || '').trim().toLowerCase();
            const qEmail = (document.getElementById('nqGuestEmail').value || '').trim().toLowerCase();
            const infoText = document.getElementById('nqProfileInfoText');

            if (!qName && !qPhone && !qEmail) {
                infoText.textContent = 'Enter a name, phone number or email address to check for existing tourist profiles.';
                return;
            }

            const match = existingProfiles.find(function (p) {
                return (qName && (p.name || '').toLowerCase().includes(qName))
                    || (qPhone && (p.phone || '').toLowerCase().includes(qPhone))
                    || (qEmail && (p.email || '').toLowerCase().includes(qEmail));
            });

            infoText.textContent = match
                ? ('Matched existing tourist profile: ' + match.name + (match.phone ? ' (' + match.phone + ')' : ''))
                : 'No matching existing tourist profile found yet.';
        }

        const previousPhones = @js(array_values((array) old('extra_phones', [])));
        const previousAges = @js(array_values((array) old('child_ages', [])));
        previousPhones.forEach(addExtraPhoneField);
        previousAges.forEach(addChildAgeInput);
        renderCheckboxPills('nqTagMenu', 'nqTagPills');
        renderCheckboxPills('nqDestMenu', 'nqDestPills');
        updateDurationText();

        document.addEventListener('click', function (e) {
            document.querySelectorAll('.nq-dropdown-wrap').forEach(function (wrap) {
                if (!wrap.contains(e.target)) {
                    const dd = wrap.querySelector('.nq-dropdown');
                    if (dd) dd.classList.remove('open');
                }
            });
        });
    </script>
@endsection
