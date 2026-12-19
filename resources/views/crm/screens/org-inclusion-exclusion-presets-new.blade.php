@extends('layouts.travelcrm')

@section('title', 'New Inclusion/Exclusion Group | Organization')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .inc-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .inc-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .inc-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .inc-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
        }
        .inc-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .inc-container {
            max-width: 1120px;
            margin: 28px auto 40px;
            padding: 0 20px;
        }
        .inc-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 26px 30px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .inc-cols {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            padding: 22px 0;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            margin: 20px 0 16px;
        }
        @media (max-width: 820px) {
            .inc-cols {
                grid-template-columns: 1fr;
            }
        }
        .inc-item-box {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 12px;
        }
        .inc-input {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 12px;
            font-size: 13px;
            background: #fff;
        }
    </style>
@endpush

@section('content')
    <div class="inc-page">
        <div class="inc-topbar">
            <a href="{{ route('crm.organization.inclusions-exclusions') }}" class="inc-back">
                <span aria-hidden="true">←</span>
                <span>New Inclusion/Exclusion Group</span>
            </a>
            <div class="inc-crumb">
                <a href="{{ route('crm.organization.inclusions-exclusions') }}">Inc/Exclusions</a> &rsaquo; New
            </div>
        </div>

        <div class="inc-container">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="inc-card">
                <form method="POST" action="{{ route('crm.organization.inclusions-exclusions.store') }}">
                    @csrf

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;max-width:680px;">
                        <div>
                            <label for="preset_title" style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Preset Name</label>
                            <input id="preset_title" name="title" type="text" required value="{{ old('title') }}" placeholder="e.g. Hotels Only, Package Type etc." class="inc-input">
                        </div>
                        <div>
                            <label for="preset_dest" style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Destinations <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                            <input id="preset_dest" name="destinations" type="text" value="{{ old('destinations') }}" placeholder="Type to search or leave blank for All..." class="inc-input">
                        </div>
                    </div>

                    <div class="inc-cols">
                        <div>
                            <div style="font-size:15px;font-weight:700;color:#15803d;margin-bottom:2px;">Inclusions</div>
                            <div style="font-size:12px;color:#64748b;margin-bottom:14px;">List of inclusions in this preset</div>

                            <div id="inclusionsRows">
                                <div class="inc-item-box">
                                    <div style="flex:1;display:flex;flex-direction:column;gap:8px;">
                                        <input type="text" name="inclusions[0][category]" placeholder="Select or create category (Optional)" class="inc-input">
                                        <input type="text" name="inclusions[0][description]" placeholder="Description" class="inc-input">
                                    </div>
                                    <button type="button" class="js-remove-inc" style="border:0;background:transparent;color:#64748b;font-size:18px;cursor:pointer;">×</button>
                                </div>
                            </div>

                            <button type="button" id="addInclusionBtn" style="height:34px;padding:0 14px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;cursor:pointer;">Add More</button>
                        </div>

                        <div>
                            <div style="font-size:15px;font-weight:700;color:#dc2626;margin-bottom:2px;">Exclusions</div>
                            <div style="font-size:12px;color:#64748b;margin-bottom:14px;">List of exclusions in this preset</div>

                            <div id="exclusionsRows">
                                <div class="inc-item-box">
                                    <div style="flex:1;display:flex;flex-direction:column;gap:8px;">
                                        <input type="text" name="exclusions[0][category]" placeholder="Select or create category (Optional)" class="inc-input">
                                        <input type="text" name="exclusions[0][description]" placeholder="Description" class="inc-input">
                                    </div>
                                    <button type="button" class="js-remove-exc" style="border:0;background:transparent;color:#64748b;font-size:18px;cursor:pointer;">×</button>
                                </div>
                            </div>

                            <button type="button" id="addExclusionBtn" style="height:34px;padding:0 14px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;cursor:pointer;">Add More</button>

                            <div style="margin-top:14px;font-size:12.5px;color:#dc2626;">Anything not mentioned in the inclusions is excluded.</div>
                        </div>
                    </div>

                    <div style="font-size:12px;color:#64748b;margin-bottom:16px;">Note: Add inclusions and exclusions rows to build reusable presets for quotes.</div>

                    <div style="display:flex;align-items:center;gap:14px;">
                        <button type="submit" style="height:38px;padding:0 20px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">Save Details</button>
                        <a href="{{ route('crm.organization.inclusions-exclusions') }}" style="font-size:13.5px;color:#475569;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            function setupRepeater(containerId, addBtnId, prefix, removeClass) {
                var box = document.getElementById(containerId);
                var btn = document.getElementById(addBtnId);
                var idx = 1;

                function bindRemove() {
                    box.querySelectorAll('.' + removeClass).forEach(function (rm) {
                        rm.onclick = function () {
                            if (box.querySelectorAll('.inc-item-box').length <= 1) return;
                            rm.closest('.inc-item-box').remove();
                        };
                    });
                }

                if (btn && box) {
                    btn.addEventListener('click', function () {
                        var i = idx++;
                        var row = document.createElement('div');
                        row.className = 'inc-item-box';
                        row.innerHTML =
                            '<div style="flex:1;display:flex;flex-direction:column;gap:8px;">' +
                                '<input type="text" name="' + prefix + '[' + i + '][category]" placeholder="Select or create category (Optional)" class="inc-input">' +
                                '<input type="text" name="' + prefix + '[' + i + '][description]" placeholder="Description" class="inc-input">' +
                            '</div>' +
                            '<button type="button" class="' + removeClass + '" style="border:0;background:transparent;color:#64748b;font-size:18px;cursor:pointer;">×</button>';
                        box.appendChild(row);
                        bindRemove();
                    });
                }
                bindRemove();
            }

            setupRepeater('inclusionsRows', 'addInclusionBtn', 'inclusions', 'js-remove-inc');
            setupRepeater('exclusionsRows', 'addExclusionBtn', 'exclusions', 'js-remove-exc');
        })();
    </script>
@endpush
