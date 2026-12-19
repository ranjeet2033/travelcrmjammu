@extends('layouts.travelcrm')

@section('title', 'New Destination | Trip Destinations')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .dest-new-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .dest-new-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .dest-new-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .dest-new-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
        }
        .dest-new-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .dest-new-crumb a:hover {
            color: #0f172a;
        }
        .dest-new-container {
            max-width: 920px;
            margin: 32px auto;
            padding: 0 16px;
        }
        .dest-new-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 28px 32px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .dest-row {
            display: grid;
            grid-template-columns: minmax(220px, 2fr) minmax(130px, 1fr) minmax(140px, 1fr) 38px;
            gap: 16px;
            align-items: start;
            padding: 18px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .dest-row:first-child {
            padding-top: 0;
        }
        @media (max-width: 720px) {
            .dest-row {
                grid-template-columns: 1fr;
            }
        }
        .dest-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .dest-input,
        .dest-select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            outline: none;
        }
        .dest-input:focus,
        .dest-select:focus {
            border-color: #3b66f5;
            box-shadow: 0 0 0 3px rgba(59, 102, 245, 0.12);
        }
        .dest-input.is-invalid {
            border-color: #ef4444;
        }
        .dest-error-pill {
            display: inline-block;
            margin-top: 8px;
            padding: 5px 10px;
            border-radius: 5px;
            background: #dc2626;
            color: #ffffff;
            font-size: 12px;
            font-weight: 500;
        }
        .dest-help {
            margin-top: 6px;
            font-size: 11.5px;
            line-height: 1.4;
            color: #64748b;
        }
        .dest-remove-btn {
            margin-top: 25px;
            width: 34px;
            height: 36px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #475569;
            font-size: 16px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .dest-remove-btn:hover {
            background: #f8fafc;
            color: #dc2626;
            border-color: #fca5a5;
        }
        .dest-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 22px;
            flex-wrap: wrap;
        }
        .dest-btn-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 16px;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            background: #ffffff;
            color: #2563eb;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .dest-btn-add:hover {
            background: #eff6ff;
        }
        .dest-btn-save {
            display: inline-flex;
            align-items: center;
            gap: 6px;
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
        .dest-btn-save:hover {
            background: #2f56dc;
        }
        .dest-btn-cancel {
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            padding: 0 8px;
        }
        .dest-btn-cancel:hover {
            color: #0f172a;
        }
    </style>
@endpush

@section('content')
    @php
        $currencyList = $currencies ?? ['INR', 'USD', 'EUR', 'AED', 'GBP', 'SGD', 'THB'];
        $rows = old('destinations', [
            ['name' => '', 'short_name' => '', 'currency' => 'INR'],
        ]);
    @endphp

    <div class="dest-new-page">
        <div class="dest-new-topbar">
            <a href="{{ route('crm.organization.destinations') }}" class="dest-new-back">
                <span aria-hidden="true">←</span>
                <span>New Destination</span>
            </a>
            <div class="dest-new-crumb">
                <a href="{{ route('crm.organization.destinations') }}">Trip Destinations</a> &rsaquo; New
            </div>
        </div>

        <div class="dest-new-container">
            <div class="dest-new-card">
                <form method="POST" action="{{ route('crm.organization.destinations.store') }}" id="destinationsBatchForm" novalidate>
                    @csrf

                    <div id="destinationRows">
                        @foreach ($rows as $index => $row)
                            @php
                                $nameError = $errors->first("destinations.{$index}.name");
                            @endphp
                            <div class="dest-row" data-row-index="{{ $index }}">
                                <div>
                                    <label class="dest-label">Destination Name</label>
                                    <input
                                        type="text"
                                        name="destinations[{{ $index }}][name]"
                                        value="{{ $row['name'] ?? '' }}"
                                        placeholder="Select destination or add new one..."
                                        class="dest-input {{ $nameError ? 'is-invalid' : '' }}"
                                        required
                                    >
                                    @if ($nameError)
                                        <div class="dest-error-pill">{{ $nameError }}</div>
                                    @endif
                                </div>

                                <div>
                                    <label class="dest-label">Short Name</label>
                                    <input
                                        type="text"
                                        name="destinations[{{ $index }}][short_name]"
                                        value="{{ $row['short_name'] ?? '' }}"
                                        placeholder="e.g. NE"
                                        class="dest-input"
                                        maxlength="30"
                                    >
                                    <div class="dest-help">Used for displaying this destination across app</div>
                                </div>

                                <div>
                                    <label class="dest-label">Currency</label>
                                    <select name="destinations[{{ $index }}][currency]" class="dest-select">
                                        @foreach ($currencyList as $code)
                                            <option value="{{ $code }}" {{ ($row['currency'] ?? 'INR') === $code ? 'selected' : '' }}>
                                                {{ $code }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="dest-help">Operations currency on this destination</div>
                                </div>

                                <div>
                                    <button type="button" class="dest-remove-btn js-remove-dest-row" title="Remove row" aria-label="Remove row">×</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="dest-actions">
                        <button type="button" id="addMoreDestinationBtn" class="dest-btn-add">+ Add More</button>
                        <button type="submit" class="dest-btn-save">✓ Save</button>
                        <a href="{{ route('crm.organization.destinations') }}" class="dest-btn-cancel">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var container = document.getElementById('destinationRows');
            var addBtn = document.getElementById('addMoreDestinationBtn');
            var currencyOptions = @json($currencyList);
            var nextIndex = {{ count($rows) }};

            function bindRemoveButtons() {
                container.querySelectorAll('.js-remove-dest-row').forEach(function (btn) {
                    btn.onclick = function () {
                        var rows = container.querySelectorAll('.dest-row');
                        if (rows.length <= 1) return;
                        btn.closest('.dest-row').remove();
                    };
                });
            }

            if (addBtn && container) {
                addBtn.addEventListener('click', function () {
                    var idx = nextIndex++;
                    var optionsHtml = currencyOptions.map(function (c) {
                        return '<option value="' + c + '"' + (c === 'INR' ? ' selected' : '') + '>' + c + '</option>';
                    }).join('');

                    var row = document.createElement('div');
                    row.className = 'dest-row';
                    row.setAttribute('data-row-index', String(idx));
                    row.innerHTML =
                        '<div>' +
                            '<label class="dest-label">Destination Name</label>' +
                            '<input type="text" name="destinations[' + idx + '][name]" placeholder="Select destination or add new one..." class="dest-input" required>' +
                        '</div>' +
                        '<div>' +
                            '<label class="dest-label">Short Name</label>' +
                            '<input type="text" name="destinations[' + idx + '][short_name]" placeholder="e.g. SK" class="dest-input" maxlength="30">' +
                            '<div class="dest-help">Used for displaying this destination across app</div>' +
                        '</div>' +
                        '<div>' +
                            '<label class="dest-label">Currency</label>' +
                            '<select name="destinations[' + idx + '][currency]" class="dest-select">' + optionsHtml + '</select>' +
                            '<div class="dest-help">Operations currency on this destination</div>' +
                        '</div>' +
                        '<div>' +
                            '<button type="button" class="dest-remove-btn js-remove-dest-row" title="Remove row" aria-label="Remove row">×</button>' +
                        '</div>';

                    container.appendChild(row);
                    bindRemoveButtons();
                });
            }

            bindRemoveButtons();
        })();
    </script>
@endpush
