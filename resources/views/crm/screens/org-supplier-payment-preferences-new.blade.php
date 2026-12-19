@extends('layouts.travelcrm')

@section('title', 'New Preference | Supplier Payment Preferences')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .spp-new-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .spp-new-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .spp-new-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .spp-new-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
        }
        .spp-new-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .spp-new-container {
            max-width: 920px;
            margin: 28px auto;
            padding: 0 16px;
        }
        .spp-new-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 28px 32px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .spp-rule-row {
            display: grid;
            grid-template-columns: minmax(200px, 1.3fr) minmax(170px, 1.2fr) minmax(140px, 1fr) 36px;
            gap: 16px;
            align-items: end;
            padding-bottom: 16px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        @media (max-width: 720px) {
            .spp-rule-row {
                grid-template-columns: 1fr;
            }
        }
        .spp-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .spp-input,
        .spp-select {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 12px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
        }
    </style>
@endpush

@section('content')
    @php
        $cat = $category ?? 'package';
        $catLabel = ucfirst($cat);
        $catPhrase = $cat === 'package' ? 'a Package' : 'a ' . $cat;
        $referenceOptions = [
            'Checkin Date',
            'Checkout Date',
            'Checkout Month End',
            'Booking Date',
            'Service Date',
            'Trip Start Date',
        ];
        $rows = old('rules', [
            ['reference' => '', 'offset' => 0, 'share' => 50],
        ]);
    @endphp

    <div class="spp-new-page">
        <div class="spp-new-topbar">
            <a href="{{ route('crm.organization.supplier-payment-preferences', ['category' => $cat]) }}" class="spp-new-back">
                <span aria-hidden="true">←</span>
                <span>New Preference</span>
            </a>
            <div class="spp-new-crumb">
                <a href="{{ route('crm.organization.supplier-payment-preferences', ['category' => $cat]) }}">Supplier Payment Preferences</a>
                &rsaquo;
                <a href="{{ route('crm.organization.supplier-payment-preferences', ['category' => $cat]) }}">{{ $catLabel }}</a>
                &rsaquo; New
            </div>
        </div>

        <div class="spp-new-container">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="spp-new-card">
                <p style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 6px;">
                    Please provide the details for the new payment preference that you need for {{ $catPhrase }}.
                </p>
                <p style="font-size:13px;color:#475569;margin:0 0 22px;">
                    For example: <strong>100% 2 days before Checkin</strong>. Here Checkin is <em>Reference</em>, 2 Days is the <em>offset (negative)</em> and 100% is the <em>Amount Share</em>.
                </p>

                <form method="POST" action="{{ route('crm.organization.supplier-payment-preferences.store') }}">
                    @csrf
                    <input type="hidden" name="category" value="{{ $cat }}">

                    <div id="sppRuleRows">
                        @foreach ($rows as $index => $row)
                            <div class="spp-rule-row">
                                <div>
                                    <label class="spp-label">Reference Event</label>
                                    <select name="rules[{{ $index }}][reference]" class="spp-select" required>
                                        <option value="">Select a reference...</option>
                                        @foreach ($referenceOptions as $ref)
                                            <option value="{{ $ref }}" {{ ($row['reference'] ?? '') === $ref ? 'selected' : '' }}>{{ $ref }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="spp-label">Day offset from reference</label>
                                    <input type="number" name="rules[{{ $index }}][offset]" value="{{ $row['offset'] ?? 0 }}" class="spp-input" required>
                                </div>
                                <div>
                                    <label class="spp-label">Amount share from total amount</label>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <input type="number" name="rules[{{ $index }}][share]" value="{{ $row['share'] ?? 50 }}" min="1" max="100" step="0.01" class="spp-input" required>
                                        <span style="font-size:14px;font-weight:600;color:#475569;">%</span>
                                    </div>
                                </div>
                                <div>
                                    <button type="button" class="js-remove-spp-row" title="Remove installment" style="width:34px;height:36px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;font-size:16px;">×</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="addMoreSppRuleBtn" style="height:36px;padding:0 14px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;cursor:pointer;">
                        + Add More
                    </button>

                    <hr style="border:0;border-top:1px solid #e2e8f0;margin:20px 0;">

                    <div style="display:flex;align-items:center;gap:14px;">
                        <button type="submit" style="height:38px;padding:0 20px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">Save Preference</button>
                        <a href="{{ route('crm.organization.supplier-payment-preferences', ['category' => $cat]) }}" style="font-size:13.5px;color:#475569;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var container = document.getElementById('sppRuleRows');
            var addBtn = document.getElementById('addMoreSppRuleBtn');
            var refs = @json($referenceOptions);
            var nextIdx = {{ count($rows) }};

            function bindRemove() {
                container.querySelectorAll('.js-remove-spp-row').forEach(function (btn) {
                    btn.onclick = function () {
                        if (container.querySelectorAll('.spp-rule-row').length <= 1) return;
                        btn.closest('.spp-rule-row').remove();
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
                    row.className = 'spp-rule-row';
                    row.innerHTML =
                        '<div><label class="spp-label">Reference Event</label><select name="rules[' + idx + '][reference]" class="spp-select" required>' + opts + '</select></div>' +
                        '<div><label class="spp-label">Day offset from reference</label><input type="number" name="rules[' + idx + '][offset]" value="0" class="spp-input" required></div>' +
                        '<div><label class="spp-label">Amount share from total amount</label><div style="display:flex;align-items:center;gap:8px;"><input type="number" name="rules[' + idx + '][share]" value="50" min="1" max="100" step="0.01" class="spp-input" required><span style="font-size:14px;font-weight:600;color:#475569;">%</span></div></div>' +
                        '<div><button type="button" class="js-remove-spp-row" title="Remove installment" style="width:34px;height:36px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;font-size:16px;">×</button></div>';
                    container.appendChild(row);
                    bindRemove();
                });
            }

            bindRemove();
        })();
    </script>
@endpush
