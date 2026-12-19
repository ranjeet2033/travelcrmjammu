@extends('layouts.travelcrm')

@section('title', 'Template Configurations | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .tpl-subtabs {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            border-bottom: 1px solid #e2e8f0;
            margin: 12px 0 20px;
            padding: 0;
            list-style: none;
        }
        .tpl-subtab {
            display: inline-block;
            padding: 10px 2px;
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        .tpl-subtab:hover {
            color: #0f172a;
        }
        .tpl-subtab.is-active {
            color: #1d4ed8;
            font-weight: 600;
            border-bottom-color: #2563eb;
        }
        .tpl-head-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 22px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            margin-bottom: 18px;
        }
        .tpl-icon-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            flex-shrink: 0;
        }
        .tpl-box {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px 18px;
            background: #ffffff;
            margin-bottom: 14px;
        }
        .tpl-box-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 10px;
        }
        .tpl-kv {
            font-size: 13px;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .tpl-kv strong {
            color: #0f172a;
        }
        .tpl-code-box {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 14px;
            background: #ffffff;
            font-size: 13px;
            color: #1e293b;
            white-space: pre-line;
            line-height: 1.55;
        }
        .tpl-section-pill {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 9px 14px;
            background: #ffffff;
            margin-bottom: 8px;
            max-width: 420px;
            font-size: 13px;
            font-weight: 500;
        }
        .tpl-num-badge {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #16a34a;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .tpl-edit-panel {
            display: none;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 20px 22px;
            background: #f8fafc;
            margin-bottom: 18px;
        }
    </style>
@endpush

@section('content')
    @php
        $tab = $activeTab ?? 'quote-email';
        $cfg = $config ?? [];
        $subTabs = [
            'quote-email' => 'Quote Email',
            'quote-pdf' => 'Quote PDF',
            'proforma-invoice' => 'Proforma Invoice',
            'trip-voucher' => 'Trip Voucher',
            'hotel-enquiry-email' => 'Hotel Booking Enquiry Email',
            'activity-voucher-email' => 'Activity Voucher Email',
        ];
        $badgeText = match ($tab) {
            'quote-pdf', 'proforma-invoice' => 'PDF',
            'trip-voucher', 'activity-voucher-email' => '🎫',
            default => '✉',
        };
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'templates'])
        <h2 class="org-page-title">Template Configurations</h2>

        <ul class="tpl-subtabs" role="tablist">
            @foreach ($subTabs as $key => $label)
                <li>
                    <a class="tpl-subtab {{ $tab === $key ? 'is-active' : '' }}" href="{{ route('crm.organization.templates', ['tab' => $key]) }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="tpl-head-card">
            <div style="display:flex;align-items:center;gap:14px;">
                <span class="tpl-icon-circle">{{ $badgeText }}</span>
                <div>
                    <div style="font-size:16px;font-weight:700;color:#0f172a;">{{ $cfg['title'] ?? 'Template Configurations' }}</div>
                    <div style="font-size:12.5px;color:#64748b;margin-top:2px;">{{ $cfg['subtitle'] ?? '' }}</div>
                </div>
            </div>
            <button type="button" id="toggleTemplateEditBtn" style="height:34px;padding:0 14px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;cursor:pointer;">
                ✎ Edit
            </button>
        </div>

        {{-- Edit Form Panel --}}
        <div id="templateEditPanel" class="tpl-edit-panel">
            <form method="POST" action="{{ route('crm.organization.templates.config.update', $tab) }}">
                @csrf
                <h3 style="margin:0 0 14px;font-size:15px;font-weight:700;">Edit {{ $subTabs[$tab] ?? '' }} Configuration</h3>

                @if ($tab === 'quote-email')
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:12px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Font Family</label>
                            <input name="font_family" type="text" value="{{ $cfg['font_family'] ?? 'Georgia' }}" class="org-search-input" style="width:100%;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Hotels Section Title</label>
                            <input name="hotels_section_title" type="text" value="{{ $cfg['hotels_section_title'] ?? 'Hotel Details' }}" class="org-search-input" style="width:100%;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Section Banner Color</label>
                            <input name="section_bg" type="color" value="{{ $cfg['section_bg'] ?? '#0f766e' }}" style="height:36px;width:72px;border:1px solid #cbd5e1;border-radius:6px;">
                        </div>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Subject</label>
                        <input name="subject" type="text" value="{{ $cfg['subject'] ?? '' }}" class="org-search-input" style="width:100%;">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Greetings</label>
                        <textarea name="greetings" rows="4" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;">{{ $cfg['greetings'] ?? '' }}</textarea>
                    </div>
                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Sections Order (one per line)</label>
                        <textarea name="sections" rows="4" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;">{{ implode("\n", $cfg['sections'] ?? []) }}</textarea>
                    </div>
                @elseif ($tab === 'quote-pdf')
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:12px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Font Family</label>
                            <input name="font_family" type="text" value="{{ $cfg['font_family'] ?? 'DejaVu Sans' }}" class="org-search-input" style="width:100%;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Heading Font Family</label>
                            <input name="heading_font_family" type="text" value="{{ $cfg['heading_font_family'] ?? 'DejaVu Serif' }}" class="org-search-input" style="width:100%;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Watermark Text</label>
                            <input name="watermark_text" type="text" value="{{ $cfg['watermark_text'] ?? '' }}" class="org-search-input" style="width:100%;">
                        </div>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Greetings</label>
                        <textarea name="greetings" rows="3" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;">{{ $cfg['greetings'] ?? '' }}</textarea>
                    </div>
                @elseif ($tab === 'proforma-invoice')
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:12px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Title Customization</label>
                            <input name="title_customization" type="text" value="{{ $cfg['title_customization'] ?? 'TAX Invoice' }}" class="org-search-input" style="width:100%;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Default HSN/SAC Number</label>
                            <input name="default_hsn_sac" type="text" value="{{ $cfg['default_hsn_sac'] ?? '' }}" class="org-search-input" style="width:100%;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Show Place of Supply</label>
                            <select name="show_place_of_supply" class="org-search-input" style="width:100%;">
                                <option value="Yes" {{ ($cfg['show_place_of_supply'] ?? 'Yes') === 'Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ ($cfg['show_place_of_supply'] ?? 'Yes') === 'No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Show Payment Schedules</label>
                            <select name="show_payment_schedules" class="org-search-input" style="width:100%;">
                                <option value="Yes" {{ ($cfg['show_payment_schedules'] ?? 'No') === 'Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ ($cfg['show_payment_schedules'] ?? 'No') === 'No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>
                @elseif ($tab === 'trip-voucher')
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:12px;">
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Title Customization</label>
                            <input name="title_customization" type="text" value="{{ $cfg['title_customization'] ?? 'Booking Confirmation Voucher' }}" class="org-search-input" style="width:100%;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Show Check-in/Check-out Time</label>
                            <select name="show_checkin_checkout_time" class="org-search-input" style="width:100%;">
                                <option value="Yes" {{ ($cfg['show_checkin_checkout_time'] ?? 'Yes') === 'Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ ($cfg['show_checkin_checkout_time'] ?? 'Yes') === 'No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Voucher Sections (one per line)</label>
                        <textarea name="sections" rows="4" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;">{{ implode("\n", $cfg['sections'] ?? []) }}</textarea>
                    </div>
                @elseif ($tab === 'hotel-enquiry-email')
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Booking Subject</label>
                        <input name="booking_subject" type="text" value="{{ $cfg['booking_subject'] ?? '' }}" class="org-search-input" style="width:100%;">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Booking Greetings</label>
                        <textarea name="booking_greetings" rows="3" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;">{{ $cfg['booking_greetings'] ?? '' }}</textarea>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Holding Subject</label>
                        <input name="holding_subject" type="text" value="{{ $cfg['holding_subject'] ?? '' }}" class="org-search-input" style="width:100%;">
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Holding Greetings</label>
                        <textarea name="holding_greetings" rows="3" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;">{{ $cfg['holding_greetings'] ?? '' }}</textarea>
                    </div>
                @else
                    <div style="margin-bottom:12px;max-width:420px;">
                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Title Customization</label>
                        <input name="title_customization" type="text" value="{{ $cfg['title_customization'] ?? 'Activity Confirmation Voucher' }}" class="org-search-input" style="width:100%;">
                    </div>
                @endif

                <div style="display:flex;gap:10px;">
                    <button type="submit" class="org-btn-primary">Save Configuration</button>
                    <button type="button" onclick="document.getElementById('templateEditPanel').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                </div>
            </form>
        </div>

        {{-- Read-Only Configuration Views --}}
        @if ($tab === 'quote-email')
            <div class="tpl-kv"><strong>Font Family:</strong> {{ $cfg['font_family'] ?? 'Georgia' }}</div>
            <div class="tpl-kv"><strong>Justified Text:</strong> {{ $cfg['justified_text'] ?? 'Justified' }}</div>

            <div class="tpl-kv" style="margin-top:12px;"><strong>Subject:</strong></div>
            <div class="tpl-code-box" style="margin-bottom:14px;">{{ $cfg['subject'] ?? '' }}</div>

            <div class="tpl-kv"><strong>Greetings:</strong></div>
            <div class="tpl-code-box" style="margin-bottom:18px;">{{ $cfg['greetings'] ?? '' }}</div>

            <div class="tpl-box">
                <h3 class="tpl-box-title">🏨 Settings for Hotels Section</h3>
                <div class="tpl-kv"><strong>Section Title:</strong> {{ $cfg['hotels_section_title'] ?? 'Hotel Details' }}</div>
                <div class="tpl-kv"><strong>Package Price Location:</strong> {{ $cfg['package_price_location'] ?? '' }}</div>
                <div class="tpl-kv" style="margin-bottom:0;"><strong>Similar Word In Hotel Names:</strong> {{ $cfg['similar_word'] ?? '' }}</div>
            </div>

            <div class="tpl-box">
                <h3 class="tpl-box-title">🚗 Settings for Transportation and Activity Section</h3>
                <div class="tpl-kv"><strong>Section Variant:</strong> {{ $cfg['transport_variant'] ?? 'Short Itinerary' }}</div>
                <div class="tpl-kv" style="margin-bottom:0;"><strong>Specific Terms and Notes:</strong> {{ $cfg['transport_notes'] ?? '' }}</div>
            </div>

            <div class="tpl-box">
                <h3 class="tpl-box-title">Section Title Settings</h3>
                <div style="font-size:12.5px;color:#475569;margin-bottom:8px;">Background: dark_fill • Border: none • Text Align: {{ $cfg['section_align'] ?? 'center' }}</div>
                <div style="padding:10px 14px;border-radius:4px;background:{{ $cfg['section_bg'] ?? '#0f766e' }};color:#ffffff;font-weight:700;font-size:13px;text-align:{{ $cfg['section_align'] ?? 'center' }};">
                    Sample Title Text
                </div>
            </div>

            <div class="tpl-box">
                <h3 class="tpl-box-title">⇅ Show, Hide &amp; Reorder Email Sections</h3>
                @foreach (($cfg['sections'] ?? []) as $idx => $sec)
                    <div class="tpl-section-pill">
                        <span class="tpl-num-badge">{{ $idx + 1 }}</span>
                        <span>{{ $sec }}</span>
                    </div>
                @endforeach
            </div>
        @elseif ($tab === 'quote-pdf')
            <div class="tpl-kv"><strong>Font Family:</strong> {{ $cfg['font_family'] ?? 'DejaVu Sans' }}</div>
            <div class="tpl-kv"><strong>Heading Font Family:</strong> {{ $cfg['heading_font_family'] ?? 'DejaVu Serif' }}</div>
            <div class="tpl-kv"><strong>Justified Text:</strong> {{ $cfg['justified_text'] ?? 'Justified' }}</div>
            <div class="tpl-kv"><strong>Watermark Text:</strong> {{ $cfg['watermark_text'] ?? '' }}</div>
            <div class="tpl-kv"><strong>Hide Branding For B2B:</strong> {{ $cfg['hide_branding_b2b'] ?? 'Yes' }} • <strong>B2C:</strong> {{ $cfg['hide_branding_b2c'] ?? 'Yes' }}</div>
            <div class="tpl-kv"><strong>Header Banner Image:</strong> {{ $cfg['header_banner'] ?? 'Show' }} • <strong>Footer Banner Image:</strong> {{ $cfg['footer_banner'] ?? 'Show' }}</div>
            <div class="tpl-kv" style="margin-bottom:16px;"><strong>Border Style &amp; Opacity:</strong> {{ $cfg['border_style'] ?? '' }}</div>

            <div class="tpl-box">
                <h3 class="tpl-box-title">Greetings</h3>
                <div class="tpl-code-box">{{ $cfg['greetings'] ?? '' }}</div>
            </div>

            <div class="tpl-box">
                <h3 class="tpl-box-title">⇅ Show, Hide &amp; Reorder PDF Sections</h3>
                @foreach (($cfg['sections'] ?? []) as $idx => $sec)
                    <div class="tpl-section-pill">
                        <span class="tpl-num-badge">{{ $idx + 1 }}</span>
                        <span>{{ $sec }}</span>
                    </div>
                @endforeach
            </div>
        @elseif ($tab === 'proforma-invoice')
            <div class="tpl-kv"><strong>Title Customization:</strong> {{ $cfg['title_customization'] ?? 'TAX Invoice' }}</div>
            <div class="tpl-kv"><strong>Show Place of Supply:</strong> {{ $cfg['show_place_of_supply'] ?? 'Yes' }}</div>
            <div class="tpl-kv"><strong>Show Line Items:</strong> {{ $cfg['show_line_items'] ?? 'Yes' }}</div>
            <div class="tpl-kv"><strong>Show Price Breakup:</strong> {{ $cfg['show_price_breakup'] ?? 'Yes' }}</div>
            <div class="tpl-kv"><strong>Show HSN/SAC Number:</strong> {{ $cfg['show_hsn_sac'] ?? 'Yes' }}</div>
            <div class="tpl-kv"><strong>Default HSN/SAC Number:</strong> {{ $cfg['default_hsn_sac'] ?? '667788787' }}</div>
            <div class="tpl-kv"><strong>Show Payment Schedules:</strong> {{ $cfg['show_payment_schedules'] ?? 'No' }}</div>
            <div class="tpl-kv"><strong>Title for T&amp;C Section:</strong> {{ $cfg['tnc_title'] ?? 'Terms and Conditions' }}</div>
            <div class="tpl-kv"><strong>Terms and Conditions Section:</strong> {{ $cfg['tnc_section'] ?? 'No Terms and Conditions selected' }}</div>
        @elseif ($tab === 'trip-voucher')
            <div class="tpl-kv"><strong>Title Customization:</strong> {{ $cfg['title_customization'] ?? 'Booking Confirmation Voucher' }}</div>
            <div class="tpl-kv" style="margin-bottom:16px;"><strong>Show Check-in/Check-out Time:</strong> {{ $cfg['show_checkin_checkout_time'] ?? 'Yes' }}</div>

            <div class="tpl-box">
                <h3 class="tpl-box-title">⇅ Show, Hide &amp; Reorder Sections</h3>
                @foreach (($cfg['sections'] ?? []) as $idx => $sec)
                    <div class="tpl-section-pill">
                        <span class="tpl-num-badge">{{ $idx + 1 }}</span>
                        <span>{{ $sec }}</span>
                    </div>
                @endforeach
            </div>
        @elseif ($tab === 'hotel-enquiry-email')
            <div class="tpl-kv"><strong>Booking Subject:</strong></div>
            <div class="tpl-code-box" style="margin-bottom:14px;">{{ $cfg['booking_subject'] ?? '' }}</div>

            <div class="tpl-kv"><strong>Booking Greetings:</strong></div>
            <div class="tpl-code-box" style="margin-bottom:14px;">{{ $cfg['booking_greetings'] ?? '' }}</div>

            <div class="tpl-kv"><strong>Holding Subject:</strong></div>
            <div class="tpl-code-box" style="margin-bottom:14px;">{{ $cfg['holding_subject'] ?? '' }}</div>

            <div class="tpl-kv"><strong>Holding Greetings:</strong></div>
            <div class="tpl-code-box">{{ $cfg['holding_greetings'] ?? '' }}</div>
        @else
            <div class="tpl-kv"><strong>Title Customization:</strong> {{ $cfg['title_customization'] ?? 'Activity Confirmation Voucher' }}</div>
        @endif
    @endcomponent
@endsection

@push('scripts')
    <script>
        (function () {
            var btn = document.getElementById('toggleTemplateEditBtn');
            var panel = document.getElementById('templateEditPanel');
            if (btn && panel) {
                btn.addEventListener('click', function () {
                    panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
                });
            }
        })();
    </script>
@endpush
