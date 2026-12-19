@extends('layouts.travelcrm')

@section('title', 'New Customer Payment Preference | Organization')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .cpp-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .cpp-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .cpp-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .cpp-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
        }
        .cpp-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .cpp-container {
            max-width: 960px;
            margin: 28px auto 40px;
            padding: 0 16px;
        }
        .cpp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 28px 32px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .cpp-section {
            display: grid;
            grid-template-columns: 240px minmax(0, 1fr);
            gap: 28px;
            padding-bottom: 24px;
            margin-bottom: 24px;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 720px) {
            .cpp-section {
                grid-template-columns: 1fr;
            }
        }
        .cpp-sec-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 6px;
        }
        .cpp-sec-sub {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.5;
            margin: 0;
        }
        .cpp-check-item {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-bottom: 16px;
        }
        .cpp-check-title {
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
        }
        .cpp-check-desc {
            font-size: 12px;
            color: #64748b;
            line-height: 1.45;
            margin-top: 2px;
        }
        .cpp-rule-row {
            display: grid;
            grid-template-columns: minmax(180px, 1.3fr) minmax(160px, 1.2fr) minmax(130px, 1fr) 34px;
            gap: 14px;
            align-items: end;
            padding-bottom: 14px;
            margin-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        @media (max-width: 720px) {
            .cpp-rule-row {
                grid-template-columns: 1fr;
            }
        }
        .cpp-input,
        .cpp-select {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 10px;
            font-size: 13.5px;
            background: #ffffff;
            color: #0f172a;
        }
    </style>
@endpush

@section('content')
    @php
        $referenceOptions = [
            'Trip Conversion',
            'Trip Start',
            'Trip End',
            'Trip Hold',
            'Checkin Date',
        ];
        $rows = old('rules', [
            ['reference' => '', 'offset' => 0, 'share' => 50],
        ]);
    @endphp

    <div class="cpp-page">
        <div class="cpp-topbar">
            <a href="{{ route('crm.organization.customer-payment-preferences') }}" class="cpp-back">
                <span aria-hidden="true">←</span>
                <span>New Customer Payment Preference</span>
            </a>
            <div class="cpp-crumb">
                <a href="{{ route('crm.organization.customer-payment-preferences') }}">Customer Payment Preferences</a> &rsaquo; New
            </div>
        </div>

        <div class="cpp-container">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="cpp-card">
                <form method="POST" action="{{ route('crm.organization.customer-payment-preferences.store') }}">
                    @csrf

                    <div class="cpp-section">
                        <div>
                            <h2 class="cpp-sec-title">Define Conditions</h2>
                            <p class="cpp-sec-sub">Set conditions to determine when this payment preference applies. All selected conditions must be met for this preference to be used.</p>
                        </div>
                        <div>
                            <div class="cpp-check-item">
                                <input type="checkbox" name="condition_days_before" value="1" id="condDaysBefore" {{ old('condition_days_before') ? 'checked' : '' }} style="margin-top:3px;">
                                <div style="flex:1;">
                                    <label for="condDaysBefore" class="cpp-check-title" style="cursor:pointer;">Days before trip start</label>
                                    <div class="cpp-check-desc">Apply this preference only when booking within a certain number of days before the trip start date.</div>
                                    <div id="boxDaysBefore" style="display:{{ old('condition_days_before') ? 'block' : 'none' }};margin-top:8px;max-width:200px;">
                                        <input type="number" name="days_before_value" value="{{ old('days_before_value', 15) }}" min="0" class="cpp-input" placeholder="Days">
                                    </div>
                                </div>
                            </div>

                            <div class="cpp-check-item">
                                <input type="checkbox" name="condition_duration" value="1" id="condDuration" {{ old('condition_duration') ? 'checked' : '' }} style="margin-top:3px;">
                                <div style="flex:1;">
                                    <label for="condDuration" class="cpp-check-title" style="cursor:pointer;">Trip Duration (Number of Nights)</label>
                                    <div class="cpp-check-desc">Apply this preference based on how long the trip lasts. For example: Use different payment terms for trips longer than 7 nights.</div>
                                    <div id="boxDuration" style="display:{{ old('condition_duration') ? 'block' : 'none' }};margin-top:8px;max-width:200px;">
                                        <input type="number" name="min_nights" value="{{ old('min_nights', 7) }}" min="1" class="cpp-input" placeholder="Min Nights">
                                    </div>
                                </div>
                            </div>

                            <div class="cpp-check-item">
                                <input type="checkbox" name="condition_package_amount" value="1" id="condPkgAmount" {{ old('condition_package_amount') ? 'checked' : '' }} style="margin-top:3px;">
                                <div style="flex:1;">
                                    <label for="condPkgAmount" class="cpp-check-title" style="cursor:pointer;">Package Amount Range</label>
                                    <div class="cpp-check-desc">Apply this preference only when the total package value falls above/below a specific amount. Useful for setting different payment terms for high-value vs low-value bookings.</div>
                                    <div id="boxPkgAmount" style="display:{{ old('condition_package_amount') ? 'block' : 'none' }};margin-top:8px;max-width:220px;">
                                        <input type="number" name="min_package_amount" value="{{ old('min_package_amount', 2000) }}" min="0" step="0.01" class="cpp-input" placeholder="Min Amount (INR)">
                                    </div>
                                </div>
                            </div>

                            <div class="cpp-check-item" style="margin-bottom:0;">
                                <input type="checkbox" name="condition_date_ranges" value="1" id="condDateRanges" {{ old('condition_date_ranges') ? 'checked' : '' }} style="margin-top:3px;">
                                <div style="flex:1;">
                                    <label for="condDateRanges" class="cpp-check-title" style="cursor:pointer;">Trip Start Date Ranges</label>
                                    <div class="cpp-check-desc">Apply this preference only for specific date ranges. When enabled, other conditions are turned off and the full amount (100%) including flight cost is collected in a single instalment.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cpp-section" style="border-bottom:1px solid #e2e8f0;">
                        <div>
                            <h2 class="cpp-sec-title">Instalments Breakdown</h2>
                            <p class="cpp-sec-sub">Define the payment instalments for your customers. Specify when each payment is due and what percentage of the total amount should be paid.</p>
                        </div>
                        <div>
                            <p style="font-size:13.5px;font-weight:700;color:#0f172a;margin:0 0 4px;">Please provide the details for the new payment preference that you need for a customer.</p>
                            <p style="font-size:12px;color:#64748b;margin:0 0 16px;">Instalments are calculated from the Trip Conversion date (or Trip Hold date if applicable). Use positive days for payments after an event and negative days for before. Example: '-7' with Trip Start = payment due 7 days before departure.</p>

                            <div class="cpp-check-item">
                                <input type="checkbox" name="include_flight_cost" value="1" id="incFlight" {{ old('include_flight_cost') ? 'checked' : '' }} style="margin-top:3px;">
                                <div>
                                    <label for="incFlight" class="cpp-check-title" style="cursor:pointer;">Include flight cost in first instalment</label>
                                    <div class="cpp-check-desc">When enabled, 100% of flight cost will be added to the first instalment breakdown you set here, and the remaining amount will be distributed according to the percentages you set.</div>
                                </div>
                            </div>

                            <div class="cpp-check-item" style="margin-bottom:18px;">
                                <input type="checkbox" name="include_min_first_instalment" value="1" id="incMinFirst" {{ old('include_min_first_instalment') ? 'checked' : '' }} style="margin-top:3px;">
                                <div>
                                    <label for="incMinFirst" class="cpp-check-title" style="cursor:pointer;">Include minimum first instalment amount</label>
                                    <div class="cpp-check-desc">When enabled, a minimum first instalment amount will be added to the first instalment, and the remaining amount will be distributed according to the percentages you set.</div>
                                </div>
                            </div>

                            <div id="cppRuleRows">
                                @foreach ($rows as $index => $row)
                                    <div class="cpp-rule-row">
                                        <div>
                                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Reference Event</label>
                                            <select name="rules[{{ $index }}][reference]" class="cpp-select" required>
                                                <option value="">Select a reference...</option>
                                                @foreach ($referenceOptions as $ref)
                                                    <option value="{{ $ref }}" {{ ($row['reference'] ?? '') === $ref ? 'selected' : '' }}>{{ $ref }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Day offset from reference</label>
                                            <input type="number" name="rules[{{ $index }}][offset]" value="{{ $row['offset'] ?? 0 }}" class="cpp-input" required>
                                        </div>
                                        <div>
                                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Amount share from total amount</label>
                                            <div style="display:flex;align-items:center;gap:8px;">
                                                <input type="number" name="rules[{{ $index }}][share]" value="{{ $row['share'] ?? 50 }}" min="1" max="100" step="0.01" class="cpp-input" required>
                                                <span style="font-size:14px;font-weight:600;color:#475569;">%</span>
                                            </div>
                                        </div>
                                        <div>
                                            <button type="button" class="js-remove-cpp-row" title="Remove row" style="width:32px;height:36px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">×</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" id="addMoreCppRuleBtn" style="height:36px;padding:0 14px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;cursor:pointer;">
                                + Add More
                            </button>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:14px;">
                        <button type="submit" style="height:38px;padding:0 20px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">Save Preference</button>
                        <a href="{{ route('crm.organization.customer-payment-preferences') }}" style="font-size:13.5px;color:#475569;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            function bindToggle(checkId, boxId) {
                var cb = document.getElementById(checkId);
                var box = document.getElementById(boxId);
                if (cb && box) {
                    cb.addEventListener('change', function () {
                        box.style.display = cb.checked ? 'block' : 'none';
                    });
                }
            }
            bindToggle('condDaysBefore', 'boxDaysBefore');
            bindToggle('condDuration', 'boxDuration');
            bindToggle('condPkgAmount', 'boxPkgAmount');

            var container = document.getElementById('cppRuleRows');
            var addBtn = document.getElementById('addMoreCppRuleBtn');
            var refs = @json($referenceOptions);
            var nextIdx = {{ count($rows) }};

            function bindRemove() {
                container.querySelectorAll('.js-remove-cpp-row').forEach(function (btn) {
                    btn.onclick = function () {
                        if (container.querySelectorAll('.cpp-rule-row').length <= 1) return;
                        btn.closest('.cpp-rule-row').remove();
                    };
                });
            }

            if (addBtn && container) {
                addBtn.addEventListener('click', function () {
                    var idx = nextIdx++;
                    var opts = '<option value="">Select a reference...</option>' + refs.map(function (r) {
                        return '<option value="' + r + '">' + r + '</option>';
                    }).join('');
                    var row = document.createElement('div');
                    row.className = 'cpp-rule-row';
                    row.innerHTML =
                        '<div><label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Reference Event</label><select name="rules[' + idx + '][reference]" class="cpp-select" required>' + opts + '</select></div>' +
                        '<div><label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Day offset from reference</label><input type="number" name="rules[' + idx + '][offset]" value="0" class="cpp-input" required></div>' +
                        '<div><label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Amount share from total amount</label><div style="display:flex;align-items:center;gap:8px;"><input type="number" name="rules[' + idx + '][share]" value="50" min="1" max="100" step="0.01" class="cpp-input" required><span style="font-size:14px;font-weight:600;color:#475569;">%</span></div></div>' +
                        '<div><button type="button" class="js-remove-cpp-row" title="Remove row" style="width:32px;height:36px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">×</button></div>';
                    container.appendChild(row);
                    bindRemove();
                });
            }

            bindRemove();
        })();
    </script>
@endpush
