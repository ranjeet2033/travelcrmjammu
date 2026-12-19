@extends('layouts.travelcrm')

@section('title', 'New Trip Source | Trip Sources')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .ts-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .ts-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .ts-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .ts-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
        }
        .ts-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .ts-container {
            max-width: 900px;
            margin: 28px auto 40px;
            padding: 0 16px;
        }
        .ts-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .ts-type-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 720px) {
            .ts-type-grid {
                grid-template-columns: 1fr;
            }
        }
        .ts-type-card {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 20px 24px;
            cursor: pointer;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            transition: background-color 0.15s ease;
        }
        .ts-type-card:last-child {
            border-right: 0;
        }
        .ts-type-card:has(input:checked) {
            background: #eff6ff;
        }
        .ts-type-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .ts-type-desc {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.5;
            margin: 0 0 6px;
        }
        .ts-type-ex {
            font-size: 12px;
            font-weight: 600;
            color: #334155;
        }
        .ts-section {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 24px;
            padding: 24px 28px;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 720px) {
            .ts-section {
                grid-template-columns: 1fr;
            }
        }
        .ts-sec-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 4px;
        }
        .ts-sec-sub {
            font-size: 12.5px;
            color: #64748b;
            margin: 0;
            line-height: 1.5;
        }
        .ts-grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            margin-bottom: 14px;
        }
        .ts-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 5px;
        }
        .ts-opt {
            font-weight: 400;
            color: #64748b;
        }
        .ts-input,
        .ts-select,
        .ts-textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
        }
        .ts-input,
        .ts-select {
            height: 38px;
            padding: 0 12px;
        }
        .ts-textarea {
            padding: 10px 12px;
            resize: vertical;
        }
        .ts-input:focus,
        .ts-select:focus,
        .ts-textarea:focus {
            border-color: #3b66f5;
            box-shadow: 0 0 0 3px rgba(59, 102, 245, 0.12);
        }
        .ts-team-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }
        .ts-team-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 6px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            font-size: 12.5px;
            cursor: pointer;
        }
        .ts-footer {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px 28px;
        }
        .ts-btn-save {
            height: 38px;
            padding: 0 20px;
            border: 0;
            border-radius: 6px;
            background: #3b66f5;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .ts-btn-save:hover {
            background: #2f56dc;
        }
        .ts-btn-cancel {
            font-size: 13.5px;
            color: #475569;
            text-decoration: none;
        }
    </style>
@endpush

@section('content')
    @php
        $teamList = $teams ?? collect();
        $selectedType = old('source_type', 'b2b');
    @endphp

    <div class="ts-page">
        <div class="ts-topbar">
            <a href="{{ route('crm.organization.trip-sources') }}" class="ts-back">
                <span aria-hidden="true">←</span>
                <span>New Trip Source</span>
            </a>
            <div class="ts-crumb">
                <a href="{{ route('crm.organization.trip-sources') }}">Trip Sources</a> &rsaquo; New
            </div>
        </div>

        <div class="ts-container">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="ts-card">
                <form method="POST" action="{{ route('crm.organization.trip-sources.store') }}">
                    @csrf

                    <div class="ts-type-grid">
                        <label class="ts-type-card">
                            <input type="radio" name="source_type" value="b2b" {{ $selectedType === 'b2b' ? 'checked' : '' }} style="margin-top:3px;">
                            <div>
                                <div class="ts-type-title">B2B Agent / Online Marketplace</div>
                                <p class="ts-type-desc">The source provides leads directly or via an Online Marketplace. Accounting should be managed for both guest and the source. The source acts as an agent/intermediator till the end of trip</p>
                                <div class="ts-type-ex">Ex: ABC Holidays, Travel Triangle, Thrillophilia etc.</div>
                            </div>
                        </label>

                        <label class="ts-type-card">
                            <input type="radio" name="source_type" value="direct" {{ $selectedType === 'direct' ? 'checked' : '' }} style="margin-top:3px;">
                            <div>
                                <div class="ts-type-title">Direct / Website / Referrals / Ads / Lead Sellers</div>
                                <p class="ts-type-desc">Leads from these sources are received directly or via portal but they don't act as agent/intermediator after lead generation. All the accounting should be managed for Guest only.</p>
                                <div class="ts-type-ex">Ex: Direct Call / WhatsApp / Email, Website / Landing Pages, Referrals, TripCrafters etc.</div>
                            </div>
                        </label>
                    </div>

                    <div class="ts-section">
                        <div>
                            <h2 class="ts-sec-title">Basic Details</h2>
                            <p class="ts-sec-sub">Provide basic details such as name and a short name.</p>
                        </div>
                        <div>
                            <div class="ts-grid-2">
                                <div>
                                    <label for="ts_name" class="ts-label">Agency / Company Full Name</label>
                                    <input id="ts_name" name="name" type="text" required value="{{ old('name') }}" placeholder="e.g. XYZ Travel Agency Pvt. Ltd." class="ts-input">
                                </div>
                                <div>
                                    <label for="ts_short" class="ts-label">Short Name</label>
                                    <input id="ts_short" name="short_name" type="text" value="{{ old('short_name') }}" placeholder="e.g. XYZ Travels" class="ts-input" maxlength="50">
                                </div>
                            </div>
                            <div>
                                <label for="ts_tags" class="ts-label">Trip Source Tags <span class="ts-opt">(optional)</span></label>
                                <input id="ts_tags" name="tags" type="text" value="{{ old('tags') }}" placeholder="Select Tags (comma separated)..." class="ts-input">
                            </div>
                        </div>
                    </div>

                    <div class="ts-section">
                        <div>
                            <h2 class="ts-sec-title">Teams</h2>
                            <p class="ts-sec-sub">Select teams to bind with this trip source.</p>
                        </div>
                        <div>
                            <label class="ts-label">Teams <span class="ts-opt">(optional)</span></label>
                            <input type="text" id="tsTeamFilter" placeholder="Type to search..." class="ts-input">
                            <div class="ts-team-pills" id="tsTeamPills">
                                @if ($teamList->isNotEmpty())
                                    @foreach ($teamList as $team)
                                        <label class="ts-team-pill" data-team-name="{{ strtolower($team->name) }}">
                                            <input type="checkbox" name="teams[]" value="{{ $team->name }}" {{ in_array($team->name, old('teams', []), true) ? 'checked' : '' }}>
                                            <span>{{ $team->name }}</span>
                                        </label>
                                    @endforeach
                                @else
                                    @foreach (['Sales Team', 'FIT Team', 'Sneha Team', 'B2B Operations'] as $defaultTeam)
                                        <label class="ts-team-pill" data-team-name="{{ strtolower($defaultTeam) }}">
                                            <input type="checkbox" name="teams[]" value="{{ $defaultTeam }}" {{ in_array($defaultTeam, old('teams', []), true) ? 'checked' : '' }}>
                                            <span>{{ $defaultTeam }}</span>
                                        </label>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="ts-section">
                        <div>
                            <h2 class="ts-sec-title">Contact Person</h2>
                            <p class="ts-sec-sub">Please provide the details of Contact/Enquiry Person</p>
                        </div>
                        <div>
                            <div class="ts-grid-2">
                                <div>
                                    <label for="ts_contact_name" class="ts-label">Name</label>
                                    <input id="ts_contact_name" name="contact_name" type="text" value="{{ old('contact_name') }}" placeholder="e.g. John doe" class="ts-input">
                                </div>
                                <div>
                                    <label for="ts_contact_email" class="ts-label">Email</label>
                                    <input id="ts_contact_email" name="contact_email" type="email" value="{{ old('contact_email') }}" placeholder="e.g. user@domain.com" class="ts-input">
                                </div>
                            </div>
                            <div>
                                <label class="ts-label">Phone Number(s)</label>
                                <div style="display:flex;gap:8px;max-width:340px;">
                                    <select name="phone_code" class="ts-select" style="width:105px;">
                                        <option value="91-IN" {{ old('phone_code', '91-IN') === '91-IN' ? 'selected' : '' }}>91-IN</option>
                                        <option value="971-AE" {{ old('phone_code') === '971-AE' ? 'selected' : '' }}>971-AE</option>
                                        <option value="1-US" {{ old('phone_code') === '1-US' ? 'selected' : '' }}>1-US</option>
                                        <option value="44-UK" {{ old('phone_code') === '44-UK' ? 'selected' : '' }}>44-UK</option>
                                    </select>
                                    <input name="contact_phone" type="text" value="{{ old('contact_phone') }}" placeholder="e.g. 9779212232" class="ts-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ts-section">
                        <div>
                            <h2 class="ts-sec-title">Address</h2>
                            <p class="ts-sec-sub">Please provide address details of the business.</p>
                        </div>
                        <div>
                            <div class="ts-grid-2">
                                <div>
                                    <label class="ts-label">City / Town / District</label>
                                    <input name="city" type="text" value="{{ old('city') }}" placeholder="Type to search..." class="ts-input">
                                </div>
                                <div>
                                    <label class="ts-label">State / Province / Region</label>
                                    <input name="state" type="text" value="{{ old('state') }}" placeholder="Type to search..." class="ts-input">
                                </div>
                            </div>
                            <div class="ts-grid-2">
                                <div>
                                    <label class="ts-label">Country</label>
                                    <input name="country" type="text" value="{{ old('country', 'India') }}" placeholder="Type to search..." class="ts-input">
                                </div>
                                <div>
                                    <label class="ts-label">Pin Code</label>
                                    <input name="pin_code" type="text" value="{{ old('pin_code') }}" placeholder="e.g. Area Code" class="ts-input">
                                </div>
                            </div>
                            <div class="ts-grid-2">
                                <div>
                                    <label class="ts-label">Street Address</label>
                                    <input name="street_address" type="text" value="{{ old('street_address') }}" placeholder="Flat / House No. / Floor / Building" class="ts-input">
                                </div>
                                <div>
                                    <label class="ts-label">Locality / Area</label>
                                    <input name="locality" type="text" value="{{ old('locality') }}" placeholder="Colony / Street / Locality" class="ts-input">
                                </div>
                            </div>
                            <div style="max-width:340px;">
                                <label class="ts-label">Landmark <span class="ts-opt">(optional)</span></label>
                                <input name="landmark" type="text" value="{{ old('landmark') }}" placeholder="E.g. Behind Cinema" class="ts-input">
                            </div>
                        </div>
                    </div>

                    <div class="ts-section">
                        <div>
                            <h2 class="ts-sec-title">Billing Details</h2>
                            <p class="ts-sec-sub">Please provide any additional billing details e.g. Billing Name, CIN, PAN, GST etc.</p>
                        </div>
                        <div>
                            <div style="margin-bottom:14px;">
                                <label class="ts-label">Addressing Name on Bills/Invoices</label>
                                <input name="billing_name" type="text" value="{{ old('billing_name') }}" placeholder="e.g. ACME Travel Holidays Pvt. Ltd." class="ts-input">
                            </div>
                            <div>
                                <label class="ts-label">Additional Details</label>
                                <textarea name="billing_details" rows="3" placeholder="e.g. PAN: SSSSS1111A&#10;GSTIN: GYDBSGH123123HKKG" class="ts-textarea">{{ old('billing_details') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="ts-footer">
                        <button type="submit" class="ts-btn-save">Save Details</button>
                        <a href="{{ route('crm.organization.trip-sources') }}" class="ts-btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var filter = document.getElementById('tsTeamFilter');
            var pills = document.querySelectorAll('#tsTeamPills .ts-team-pill');
            if (filter) {
                filter.addEventListener('input', function () {
                    var q = filter.value.trim().toLowerCase();
                    pills.forEach(function (pill) {
                        var name = pill.getAttribute('data-team-name') || '';
                        pill.style.display = (!q || name.indexOf(q) !== -1) ? 'inline-flex' : 'none';
                    });
                });
            }
        })();
    </script>
@endpush
