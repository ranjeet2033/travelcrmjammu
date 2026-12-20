@extends('layouts.travelcrm')

@section('title', 'Profile & Brands | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .brand-tabs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid #e2e8f0;
            margin: 0 0 20px;
            padding: 0;
            list-style: none;
        }
        .brand-tab {
            display: inline-block;
            padding: 10px 2px;
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        .brand-tab.is-active {
            color: #1d4ed8;
            font-weight: 600;
            border-bottom-color: #2563eb;
        }
        .brand-top-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(240px, 1fr);
            gap: 22px;
            margin-bottom: 24px;
        }
        @media (max-width: 820px) {
            .brand-top-grid {
                grid-template-columns: 1fr;
            }
        }
        .brand-info-card {
            position: relative;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px 22px;
            background: #ffffff;
        }
        .brand-kv-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 20px;
        }
        .brand-k {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 2px;
        }
        .brand-v {
            font-size: 13.5px;
            font-weight: 500;
            color: #0f172a;
        }
        .brand-menu-wrap {
            position: relative;
        }
        .brand-menu-btn {
            background: transparent;
            border: 0;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            cursor: pointer;
            color: #475569;
            font-size: 18px;
            line-height: 1;
        }
        .brand-menu-btn:hover {
            background: #f1f5f9;
        }
        .brand-menu-pop {
            display: none;
            position: absolute;
            right: 0;
            top: 32px;
            min-width: 155px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            z-index: 30;
            padding: 6px;
        }
        .brand-menu-pop.open {
            display: block;
        }
        .brand-menu-item {
            display: block;
            width: 100%;
            text-align: left;
            padding: 7px 10px;
            border: 0;
            background: transparent;
            border-radius: 6px;
            font-size: 12.5px;
            color: #0f172a;
            cursor: pointer;
        }
        .brand-menu-item:hover {
            background: #f8fafc;
        }
        .brand-logo-box {
            width: 128px;
            height: 128px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fffbeb;
            overflow: hidden;
            margin-bottom: 10px;
        }
        .brand-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .brand-banner-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px 24px;
            padding-bottom: 22px;
            margin-bottom: 22px;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 768px) {
            .brand-banner-grid {
                grid-template-columns: 1fr;
            }
        }
        .brand-banner-preview {
            margin: 8px 0 8px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            background: #f8fafc;
        }
        .brand-banner-preview img {
            display: block;
            width: 100%;
            max-height: 72px;
            object-fit: cover;
        }
        .brand-banner-meta {
            font-size: 11.5px;
            color: #64748b;
            margin-bottom: 8px;
        }
        .brand-sub-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
        }
        .brand-empty-box {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px 18px;
            background: #f8fafc;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 24px;
        }
        .brand-modal-section {
            display: grid;
            grid-template-columns: 200px minmax(0, 1fr);
            gap: 20px;
            padding: 18px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 680px) {
            .brand-modal-section {
                grid-template-columns: 1fr;
            }
        }
        .brand-icon-btn {
            background: transparent;
            border: 0;
            padding: 4px 6px;
            cursor: pointer;
            font-size: 14px;
            color: #64748b;
        }
        .brand-icon-btn:hover {
            color: #0f172a;
        }
        .brand-icon-btn.danger:hover {
            color: #dc2626;
        }
    </style>
@endpush

@section('content')
    @php
        $org = $organization ?? null;
        $brandList = $brands ?? collect();
        $active = $activeBrand ?? null;
        $bKey = $brandKey ?? 'default';

        $defaultProfile = is_array($org?->settings['brand_profile'] ?? null) ? $org->settings['brand_profile'] : [];
        $meta = $active ? (is_array($active->meta) ? $active->meta : []) : $defaultProfile;

        $displayShort = $meta['short_name'] ?? ($active ? $active->title : ($org?->name ?: 'Sembark'));
        $displayOfficial = $meta['official_name'] ?? ($active ? $active->description : ($org?->legal_name ?: 'Sembark Domestic Demo Travel Company'));
        $displayPhone = $meta['support_phone'] ?? ($active ? null : ($org?->phone ?: null));
        $displayColor = $meta['color_theme'] ?? 'teal';
        $rawAutoLock = $meta['auto_lock_days'] ?? ($active ? null : 15);
        $displayAutoLock = $rawAutoLock !== null && $rawAutoLock !== '' ? $rawAutoLock . ' days' : 'Not Active';
        $displayPrefix = $meta['prefix_code'] ?? ($active ? null : 'SEM-');
        $rawMarkup = $meta['min_markup'] ?? null;
        $displayMarkup = $rawMarkup !== null && $rawMarkup !== '' ? $rawMarkup . '%' : 'N/A';
        $displayBranding = ($meta['sembark_branding'] ?? 'enabled') === 'disabled' ? 'Disabled' : 'Enabled';
        $displayDestinations = $meta['destinations'] ?? ($active ? null : 'Sikkim-Darjeeling, North East, Rajasthan, Kashmir, Goa, Kerala');
        $logoMeta = is_array($meta['logo'] ?? null) ? $meta['logo'] : null;

        $bannerSlots = [
            [
                'key' => 'header_banner',
                'title' => 'Header Banner/Letterhead Image',
                'desc' => 'Image to be used as header banner in generated Branded PDFs e.g. Quote, Vouchers etc.',
            ],
            [
                'key' => 'footer_banner',
                'title' => 'Footer Banner Image',
                'desc' => 'Image to be used for footer in generated Branded PDFs e.g. Quote, Vouchers etc.',
            ],
            [
                'key' => 'header_banner_non_branded',
                'title' => 'Header Banner/Letterhead Image (Non-Branded)',
                'desc' => 'Used as the header when Hide Branding is enabled - ensure no logos or brand elements.',
            ],
            [
                'key' => 'footer_banner_non_branded',
                'title' => 'Footer Banner Image (Non-Branded)',
                'desc' => 'Used as the footer when Hide Branding is enabled - ensure no logos or brand elements.',
            ],
        ];
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $org, 'activeSection' => 'settings', 'activeItem' => 'profile'])
        <ul class="brand-tabs" role="tablist">
            <li>
                <a class="brand-tab {{ $bKey === 'default' ? 'is-active' : '' }}" href="{{ route('crm.organization.profile') }}">
                    {{ $org?->name ?: 'Sembark' }}
                </a>
            </li>
            @foreach ($brandList as $b)
                <li>
                    <a class="brand-tab {{ (string) $b->id === (string) $bKey ? 'is-active' : '' }}" href="{{ route('crm.organization.profile', ['brand' => $b->id]) }}">
                        {{ $b->title }}
                    </a>
                </li>
            @endforeach
            <li>
                <button type="button" onclick="document.getElementById('addBrandModal').style.display='flex'" style="background:transparent;border:0;padding:10px 4px;font-size:13.5px;font-weight:600;color:#475569;cursor:pointer;">
                    + Add Brand
                </button>
            </li>
        </ul>

        <div class="brand-top-grid">
            <div class="brand-info-card">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px;">
                    <div class="brand-kv-grid" style="flex:1;">
                        <div>
                            <div class="brand-k">Official/Registered Name</div>
                            <div class="brand-v">{{ $displayOfficial }}</div>
                        </div>
                        <div>
                            <div class="brand-k">Display/Brand/Short Name</div>
                            <div class="brand-v">{{ $displayShort }}</div>
                        </div>
                        <div>
                            <div class="brand-k">Support Phone Numbers</div>
                            <div class="brand-v">{{ $displayPhone ?: 'N/A' }}</div>
                        </div>
                        <div>
                            <div class="brand-k">Color Theme</div>
                            <div class="brand-v" style="display:flex;align-items:center;gap:6px;">
                                <span>{{ $displayColor }}</span>
                                <span style="display:inline-block;width:11px;height:11px;border-radius:50%;background:{{ $displayColor }};border:1px solid #cbd5e1;"></span>
                            </div>
                        </div>
                        <div>
                            <div class="brand-k">Auto Lock Trip After Past Days</div>
                            <div class="brand-v">{{ $displayAutoLock }}</div>
                        </div>
                        <div>
                            <div class="brand-k">Brand Prefix Code</div>
                            <div class="brand-v">{{ $displayPrefix ?: 'No Prefix Code Set' }}</div>
                        </div>
                        <div>
                            <div class="brand-k">Minimum Markup Percentage</div>
                            <div class="brand-v">{{ $displayMarkup }}</div>
                        </div>
                        <div>
                            <div class="brand-k">Sembark Branding</div>
                            <div class="brand-v">{{ $displayBranding }}</div>
                        </div>
                    </div>

                    <div class="brand-menu-wrap">
                        <button type="button" class="brand-menu-btn" onclick="document.getElementById('brandMenuPop').classList.toggle('open')" aria-label="Brand Actions">&#8942;</button>
                        <div id="brandMenuPop" class="brand-menu-pop">
                            <button type="button" class="brand-menu-item" onclick="document.getElementById('brandMenuPop').classList.remove('open');document.getElementById('editBrandModal').style.display='flex'">
                                Edit Brand Details
                            </button>
                            @if ($active)
                                <form method="POST" action="{{ route('crm.organization.items.destroy', $active) }}" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="brand-menu-item" style="color:#dc2626;">Delete Brand</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
                <div>
                    <div class="brand-k">Destinations</div>
                    <div style="font-size:12.5px;color:#0284c7;line-height:1.6;">
                        @if ($displayDestinations)
                            @foreach (array_filter(array_map('trim', explode(',', $displayDestinations))) as $idx => $destLabel)
                                @if ($idx > 0), @endif
                                <a href="{{ route('crm.organization.destinations', ['q' => $destLabel]) }}" style="color:#0284c7;text-decoration:none;">{{ $destLabel }}</a>
                            @endforeach
                        @else
                            <span style="color:#64748b;">N/A</span>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                <div style="font-size:13px;font-weight:600;color:#334155;margin-bottom:8px;">Brand Logo</div>
                <div class="brand-logo-box">
                    @if (!empty($logoMeta['path']))
                        <img src="{{ asset($logoMeta['path']) }}" alt="{{ $displayShort }} Logo">
                    @else
                        <span style="font-size:40px;">🌴</span>
                    @endif
                </div>
                <button type="button" onclick="openMediaModal('logo', 'Update Brand Logo', {{ !empty($logoMeta['path']) ? 'true' : 'false' }})" style="height:32px;padding:0 12px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:12.5px;font-weight:600;cursor:pointer;">
                    Update Logo
                </button>
            </div>
        </div>

        <div class="brand-banner-grid">
            @foreach ($bannerSlots as $slot)
                @php
                    $slotData = is_array($meta[$slot['key']] ?? null) ? $meta[$slot['key']] : null;
                @endphp
                <div>
                    <div style="font-size:13.5px;font-weight:700;color:#0f172a;">{{ $slot['title'] }}</div>
                    <div style="font-size:12px;color:#64748b;margin:2px 0 10px;">{{ $slot['desc'] }}</div>
                    @if (!empty($slotData['path']))
                        <div class="brand-banner-preview">
                            <img src="{{ asset($slotData['path']) }}" alt="{{ $slot['title'] }}">
                        </div>
                        <div class="brand-banner-meta">
                            {{ $slotData['uploaded_by'] ?? 'Company Admin' }} &bull; on {{ $slotData['uploaded_at'] ?? '' }}
                        </div>
                        <button type="button" onclick="openMediaModal('{{ $slot['key'] }}', '{{ $slot['title'] }}', true)" style="height:32px;padding:0 12px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:12.5px;font-weight:600;cursor:pointer;">
                            Update Image
                        </button>
                    @else
                        <button type="button" onclick="openMediaModal('{{ $slot['key'] }}', '{{ $slot['title'] }}', false)" style="height:32px;padding:0 12px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:12.5px;font-weight:600;cursor:pointer;">
                            Add Image
                        </button>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Contact Addresses --}}
        <div class="brand-sub-head">
            <div>
                <h3 style="margin:0;font-size:16px;font-weight:700;color:#0f172a;">🌐 Contact Addresses</h3>
                <div style="font-size:12.5px;color:#64748b;">Here you can manage different addresses used for contact and support purposes.</div>
            </div>
            <button type="button" onclick="openSubItemModal('brand-contact-addresses')" style="height:34px;padding:0 12px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:12.5px;font-weight:600;cursor:pointer;">+ Add New</button>
        </div>

        @if (($contactAddresses ?? collect())->isEmpty())
            <div class="brand-empty-box">No contact or support address added.</div>
        @else
            <div class="org-table-card" style="margin-bottom:24px;">
                <table class="org-table">
                    <thead>
                        <tr>
                            <th>Label</th>
                            <th>Address</th>
                            <th>Contact</th>
                            <th>Trip Destinations</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contactAddresses as $addr)
                            <tr>
                                <td>
                                    <strong>{{ $addr->title }}</strong>
                                    @if (!empty($addr->meta['is_primary']))
                                        <div><span style="padding:1px 6px;border-radius:4px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-size:11px;">Primary</span></div>
                                    @endif
                                </td>
                                <td>{{ $addr->description ?: '—' }}</td>
                                <td style="font-size:12px;">
                                    <div>{{ $addr->meta['phone'] ?? '' }}</div>
                                    <div>{{ $addr->meta['email'] ?? '' }}</div>
                                </td>
                                <td>{{ $addr->meta['destinations'] ?? '-' }}</td>
                                <td style="text-align:right;white-space:nowrap;">
                                    <button
                                        type="button"
                                        class="brand-icon-btn"
                                        title="Edit"
                                        onclick="openEditSubItemModal({{ $addr->id }}, 'brand-contact-addresses', @js($addr->title), @js($addr->description), @js($addr->meta['phone'] ?? ''), @js($addr->meta['email'] ?? ''), '', @js($addr->meta['destinations'] ?? ''), {{ !empty($addr->meta['is_primary']) ? 'true' : 'false' }})"
                                    >&#9998;</button>
                                    <form method="POST" action="{{ route('crm.organization.items.destroy', $addr) }}" style="display:inline;margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="brand-icon-btn danger" title="Delete">&#128465;</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Billing Addresses --}}
        <div class="brand-sub-head">
            <div>
                <h3 style="margin:0;font-size:16px;font-weight:700;color:#0f172a;">🧾 Billing Addresses</h3>
                <div style="font-size:12.5px;color:#64748b;">Here you can manage different addresses used for billing purposes.</div>
            </div>
            <button type="button" onclick="openSubItemModal('brand-billing-addresses')" style="height:34px;padding:0 12px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:12.5px;font-weight:600;cursor:pointer;">+ Add New</button>
        </div>

        @if (($billingAddresses ?? collect())->isEmpty())
            <div class="brand-empty-box">No billing address added.</div>
        @else
            <div class="org-table-card" style="margin-bottom:24px;">
                <table class="org-table">
                    <thead>
                        <tr>
                            <th>Label</th>
                            <th>Address</th>
                            <th>Contact</th>
                            <th>Billing Details</th>
                            <th>Trip Destinations</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($billingAddresses as $bAddr)
                            <tr>
                                <td>
                                    <strong>{{ $bAddr->title }}</strong>
                                    @if (!empty($bAddr->meta['is_primary']))
                                        <div><span style="padding:1px 6px;border-radius:4px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-size:11px;">Primary</span></div>
                                    @endif
                                </td>
                                <td>{{ $bAddr->description ?: '—' }}</td>
                                <td style="font-size:12px;">
                                    <div>{{ $bAddr->meta['phone'] ?? '' }}</div>
                                    <div>{{ $bAddr->meta['email'] ?? '' }}</div>
                                </td>
                                <td style="font-size:12px;">{{ $bAddr->meta['billing_details'] ?? '—' }}</td>
                                <td>{{ $bAddr->meta['destinations'] ?? '-' }}</td>
                                <td style="text-align:right;white-space:nowrap;">
                                    <button
                                        type="button"
                                        class="brand-icon-btn"
                                        title="Edit"
                                        onclick="openEditSubItemModal({{ $bAddr->id }}, 'brand-billing-addresses', @js($bAddr->title), @js($bAddr->description), @js($bAddr->meta['phone'] ?? ''), @js($bAddr->meta['email'] ?? ''), @js($bAddr->meta['billing_details'] ?? ''), @js($bAddr->meta['destinations'] ?? ''), {{ !empty($bAddr->meta['is_primary']) ? 'true' : 'false' }})"
                                    >&#9998;</button>
                                    <form method="POST" action="{{ route('crm.organization.items.destroy', $bAddr) }}" style="display:inline;margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="brand-icon-btn danger" title="Delete">&#128465;</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Bank Account Details --}}
        <div class="brand-sub-head">
            <div>
                <h3 style="margin:0;font-size:16px;font-weight:700;color:#0f172a;">Bank Account Details</h3>
                <div style="font-size:12.5px;color:#64748b;">Bank account details to be shared with your client in payments related communications</div>
            </div>
        </div>

        @if (($bankAccounts ?? collect())->isEmpty())
            <div class="brand-empty-box">
                <div style="margin-bottom:10px;">No bank account details added.</div>
                <button type="button" onclick="openSubItemModal('brand-bank-accounts')" style="height:34px;padding:0 12px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:12.5px;font-weight:600;cursor:pointer;">Add Bank Account</button>
            </div>
        @else
            <div class="org-table-card" style="margin-bottom:14px;">
                <table class="org-table">
                    <thead>
                        <tr>
                            <th>Bank Name</th>
                            <th>Account Details</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bankAccounts as $bank)
                            <tr>
                                <td><strong>{{ $bank->title }}</strong></td>
                                <td>{{ $bank->description }}</td>
                                <td style="text-align:right;white-space:nowrap;">
                                    <button
                                        type="button"
                                        class="brand-icon-btn"
                                        title="Edit"
                                        onclick="openEditSubItemModal({{ $bank->id }}, 'brand-bank-accounts', @js($bank->title), @js($bank->description), '', '', '', '', false)"
                                    >&#9998;</button>
                                    <form method="POST" action="{{ route('crm.organization.items.destroy', $bank) }}" style="display:inline;margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="brand-icon-btn danger" title="Delete">&#128465;</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="button" onclick="openSubItemModal('brand-bank-accounts')" style="height:34px;padding:0 12px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:12.5px;font-weight:600;cursor:pointer;">Add Bank Account</button>
        @endif

        {{-- Add New Brand Modal --}}
        <div id="addBrandModal" class="org-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="addBrandTitle">
            <div class="org-modal" style="max-width:740px;max-height:90vh;overflow-y:auto;padding:0;">
                <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 22px;border-bottom:1px solid #e2e8f0;">
                    <h3 id="addBrandTitle" style="margin:0;font-size:16px;font-weight:700;">Add New Brand</h3>
                    <button type="button" onclick="document.getElementById('addBrandModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;font-size:16px;">×</button>
                </div>
                <form method="POST" action="{{ route('crm.organization.brands.store') }}" enctype="multipart/form-data" style="padding:10px 24px 22px;">
                    @csrf

                    <div class="brand-modal-section">
                        <div>
                            <div style="font-size:14px;font-weight:700;">Branding Details</div>
                            <div style="font-size:12px;color:#64748b;margin-top:3px;">Please provide brand name and its registered name with a Logo.</div>
                        </div>
                        <div>
                            <div style="margin-bottom:12px;">
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Short/Display/Brand Name</label>
                                <input name="short_name" type="text" required placeholder="e.g. ABC Travel" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                            <div style="margin-bottom:12px;">
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Official/Billing/Registered Name</label>
                                <input name="official_name" type="text" required placeholder="e.g. ABC Pvt Ltd" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                            <div style="margin-bottom:12px;">
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Select a Logo image</label>
                                <input name="logo" type="file" accept="image/png,image/jpeg,image/webp" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:6px 10px;font-size:12.5px;background:#fff;">
                                <div style="font-size:11.5px;color:#64748b;margin-top:4px;">Image should be 400x400 JPEG/PNG file with less than 500 KB in size.</div>
                            </div>
                            <div style="position:relative;">
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Branding Color Theme</label>
                                <input id="addBrandColorInput" name="color_theme" type="text" placeholder="Type to search..." autocomplete="off" onfocus="document.getElementById('addBrandColorMenu').style.display='block'" oninput="filterBrandColorMenu(this.value)" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                                <div id="addBrandColorMenu" style="display:none;position:absolute;top:100%;left:0;right:0;background:#fff;border:1px solid #cbd5e1;border-radius:6px;box-shadow:0 8px 20px rgba(15,23,42,.12);max-height:160px;overflow-y:auto;z-index:40;margin-top:4px;">
                                    @foreach (['teal', 'pink', 'fuchsia', 'blue', 'indigo', 'emerald', 'amber', 'rose', 'slate'] as $c)
                                        <button type="button" class="brand-color-opt" data-color="{{ $c }}" onclick="document.getElementById('addBrandColorInput').value='{{ $c }}';document.getElementById('addBrandColorMenu').style.display='none'" style="display:flex;align-items:center;gap:8px;width:100%;text-align:left;padding:7px 10px;border:0;background:#fff;cursor:pointer;font-size:13px;">
                                            <span style="width:10px;height:10px;border-radius:50%;background:{{ $c }};display:inline-block;"></span>
                                            <span>{{ $c }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="brand-modal-section">
                        <div>
                            <div style="font-size:14px;font-weight:700;">Destinations and Support</div>
                            <div style="font-size:12px;color:#64748b;margin-top:3px;">Associated Trip Destinations and general support contact details.</div>
                        </div>
                        <div>
                            <div style="margin-bottom:12px;position:relative;">
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Trip Destinations <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                                <div id="brandDestPills" style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:6px;"></div>
                                <input id="brandDestSearch" name="destinations" type="text" placeholder="Type to search..." autocomplete="off" onfocus="document.getElementById('brandDestMenu').style.display='block'" oninput="filterBrandDestMenu(this.value)" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                                <div id="brandDestMenu" style="display:none;position:absolute;left:0;right:0;background:#fff;border:1px solid #cbd5e1;border-radius:6px;box-shadow:0 8px 20px rgba(15,23,42,.12);max-height:170px;overflow-y:auto;z-index:40;margin-top:4px;padding:4px 0;">
                                    @forelse (($destinations ?? collect()) as $destItem)
                                        <label class="brand-dest-opt" data-label="{{ strtolower($destItem->name) }}" style="display:flex;align-items:center;gap:8px;padding:7px 10px;font-size:13px;cursor:pointer;">
                                            <input type="checkbox" name="destinations_list[]" value="{{ $destItem->name }}" onchange="renderBrandDestPills()">
                                            <span>{{ $destItem->name }}</span>
                                        </label>
                                    @empty
                                        <div style="padding:8px 10px;font-size:12px;color:#94a3b8;">Type comma-separated destinations above.</div>
                                    @endforelse
                                </div>
                            </div>
                            <div style="margin-bottom:12px;">
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Support Contact Number(s)</label>
                                <div id="brandPhonesWrap" style="display:flex;flex-direction:column;gap:8px;">
                                    <div style="display:flex;gap:8px;max-width:340px;">
                                        <select name="phone_code" style="width:90px;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 8px;background:#fff;">
                                            <option value="91-IN">91-IN</option>
                                            <option value="971-AE">971-AE</option>
                                        </select>
                                        <input name="support_phone" type="text" placeholder="e.g. 9779212232" style="flex:1;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                                        <button type="button" onclick="addBrandExtraPhone()" title="Add another number" style="width:38px;height:38px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#475569;font-size:16px;cursor:pointer;">+</button>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Helpline Remarks <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                                <input name="helpline_remarks" type="text" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                        </div>
                    </div>

                    <div class="brand-modal-section">
                        <div>
                            <div style="font-size:14px;font-weight:700;">Trip</div>
                            <div style="font-size:12px;color:#64748b;margin-top:3px;">Please provide Trip details</div>
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Auto Lock trip after past days <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                            <input name="auto_lock_days" type="number" min="0" placeholder="Enter the no. of days" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                    </div>

                    <div class="brand-modal-section">
                        <div>
                            <div style="font-size:14px;font-weight:700;">Brand Prefix Code</div>
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Brand Prefix Code <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                            <input name="prefix_code" type="text" placeholder="Enter brand prefix code like SEM" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                    </div>

                    <div class="brand-modal-section">
                        <div>
                            <div style="font-size:14px;font-weight:700;">Markup Settings</div>
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Minimum Markup Percentage <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                            <div style="display:flex;align-items:center;gap:8px;max-width:220px;">
                                <input name="min_markup" type="number" step="0.01" min="0" max="100" placeholder="00.00" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                                <span>%</span>
                            </div>
                        </div>
                    </div>

                    <div class="brand-modal-section" style="border-bottom:0;">
                        <div>
                            <div style="font-size:14px;font-weight:700;">Sembark Branding</div>
                            <div style="font-size:12px;color:#64748b;margin-top:3px;">Show or hide Sembark branding badge.</div>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <label style="border:1px solid #cbd5e1;border-radius:6px;padding:10px 12px;cursor:pointer;">
                                <input type="radio" name="sembark_branding" value="enabled" checked> <strong>Enabled</strong>
                                <div style="font-size:11.5px;color:#64748b;margin-top:3px;">Show Sembark branding badge on customer-facing documents.</div>
                            </label>
                            <label style="border:1px solid #cbd5e1;border-radius:6px;padding:10px 12px;cursor:pointer;">
                                <input type="radio" name="sembark_branding" value="disabled"> <strong>Disabled</strong>
                                <div style="font-size:11.5px;color:#64748b;margin-top:3px;">Hide Sembark branding badge on customer-facing documents.</div>
                            </label>
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;align-items:center;padding-top:10px;">
                        <button type="submit" class="org-btn-primary">Create Brand</button>
                        <button type="button" onclick="document.getElementById('addBrandModal').style.display='none'" style="background:transparent;border:0;color:#475569;font-size:13px;cursor:pointer;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Edit Active Brand Modal --}}
        <div id="editBrandModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal" style="max-width:640px;max-height:90vh;overflow-y:auto;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 style="margin:0;font-size:16px;font-weight:700;">Edit Brand Details</h3>
                    <button type="button" onclick="document.getElementById('editBrandModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">×</button>
                </div>
                <form method="POST" action="{{ route('crm.organization.brands.update') }}">
                    @csrf
                    <input type="hidden" name="brand_key" value="{{ $bKey }}">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Short/Display/Brand Name</label>
                            <input name="short_name" type="text" required value="{{ $displayShort }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Official/Registered Name</label>
                            <input name="official_name" type="text" required value="{{ $displayOfficial }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Support Phone Numbers</label>
                            <input name="support_phone" type="text" value="{{ $displayPhone ?? '' }}" placeholder="+91-9828028586" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Color Theme</label>
                            <select name="color_theme" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                                @foreach (['teal', 'pink', 'fuchsia', 'blue', 'indigo', 'emerald', 'amber', 'rose', 'slate'] as $c)
                                    <option value="{{ $c }}" @selected($displayColor === $c)>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:12px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Auto Lock Days</label>
                            <input name="auto_lock_days" type="number" min="0" value="{{ $rawAutoLock ?? '' }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Brand Prefix Code</label>
                            <input name="prefix_code" type="text" value="{{ $displayPrefix ?? '' }}" placeholder="SEM-" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Min Markup %</label>
                            <input name="min_markup" type="number" step="0.01" min="0" max="100" value="{{ $rawMarkup ?? '' }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                    </div>
                    <div style="margin-bottom:12px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Destinations</label>
                        <textarea name="destinations" rows="2" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;">{{ $displayDestinations ?? '' }}</textarea>
                    </div>
                    <div style="margin-bottom:16px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Sembark Branding</label>
                        <select name="sembark_branding" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                            <option value="enabled" @selected(($meta['sembark_branding'] ?? 'enabled') === 'enabled')>Enabled</option>
                            <option value="disabled" @selected(($meta['sembark_branding'] ?? 'enabled') === 'disabled')>Disabled</option>
                        </select>
                    </div>
                    <div style="display:flex;gap:10px;justify-content:flex-end;">
                        <button type="button" onclick="document.getElementById('editBrandModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                        <button type="submit" class="org-btn-primary">Save Brand Details</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Upload Brand Logo / Banner Image Modal --}}
        <div id="uploadMediaModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal" style="max-width:460px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 id="uploadMediaTitle" style="margin:0;font-size:16px;font-weight:700;">Upload Image</h3>
                    <button type="button" onclick="document.getElementById('uploadMediaModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">×</button>
                </div>
                <form method="POST" action="{{ route('crm.organization.brand-media.update') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="brand_key" value="{{ $bKey }}">
                    <input type="hidden" name="media_slot" id="uploadMediaSlot" value="logo">
                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px;">Choose Image File (PNG, JPG, WEBP)</label>
                        <input type="file" name="media_file" accept="image/png,image/jpeg,image/webp" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px;font-size:13px;">
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
                        <button type="submit" name="remove_media" value="1" id="removeMediaBtn" style="display:none;height:36px;padding:0 12px;border:1px solid #fecaca;border-radius:6px;background:#fef2f2;color:#dc2626;font-size:12.5px;cursor:pointer;">Remove Image</button>
                        <div style="display:flex;gap:10px;margin-left:auto;">
                            <button type="button" onclick="document.getElementById('uploadMediaModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                            <button type="submit" class="org-btn-primary">Upload &amp; Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Unified Add / Edit Sub-Item Modal (Contact Address, Billing Address, Bank Account) --}}
        <div id="brandSubItemModal" class="org-modal-backdrop" role="dialog" aria-modal="true">
            <div class="org-modal" style="max-width:520px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <h3 id="subItemModalTitle" style="margin:0;font-size:16px;font-weight:700;">Add Details</h3>
                    <button type="button" onclick="document.getElementById('brandSubItemModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">×</button>
                </div>
                <form id="brandSubItemForm" method="POST" action="{{ route('crm.organization.brand-items.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="subItemMethod" value="POST">
                    <input type="hidden" name="sub_module" id="subItemModule" value="brand-contact-addresses">
                    <input type="hidden" name="brand_key" value="{{ $bKey }}">

                    <div style="margin-bottom:10px;">
                        <label id="subItemTitleLabel" style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Label</label>
                        <input id="subItemTitle" name="title" type="text" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div style="margin-bottom:10px;">
                        <label id="subItemDescLabel" style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Address</label>
                        <textarea id="subItemDesc" name="description" rows="2" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;"></textarea>
                    </div>
                    <div id="subItemContactRow" style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                        <input id="subItemPhone" name="phone" type="text" placeholder="Phone (+91-1234567890)" style="height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        <input id="subItemEmail" name="email" type="email" placeholder="Email" style="height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div id="subItemBillingRow" style="margin-bottom:10px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Billing Details (PAN / GST)</label>
                        <input id="subItemBilling" name="billing_details" type="text" placeholder="PAN: ABCDE1234A | GST: 00AAAAA1111A1Z1" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <div id="subItemDestRow" style="margin-bottom:10px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Trip Destinations (optional)</label>
                        <input id="subItemDest" name="destinations" type="text" placeholder="e.g. Kashmir, Goa" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>
                    <label id="subItemPrimaryRow" style="display:flex;align-items:center;gap:6px;font-size:12.5px;margin-bottom:14px;">
                        <input id="subItemPrimary" type="checkbox" name="is_primary" value="1"> Primary
                    </label>
                    <div style="display:flex;gap:10px;justify-content:flex-end;">
                        <button type="button" onclick="document.getElementById('brandSubItemModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                        <button type="submit" class="org-btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent

    <script>
        function openMediaModal(slot, title, hasExisting) {
            document.getElementById('uploadMediaSlot').value = slot;
            document.getElementById('uploadMediaTitle').textContent = title;
            document.getElementById('removeMediaBtn').style.display = hasExisting ? 'inline-block' : 'none';
            document.getElementById('uploadMediaModal').style.display = 'flex';
        }

        function configureSubItemFields(subModule) {
            const isBank = subModule === 'brand-bank-accounts';
            const isBilling = subModule === 'brand-billing-addresses';
            document.getElementById('subItemTitleLabel').textContent = isBank ? 'Bank Name' : 'Label';
            document.getElementById('subItemDescLabel').textContent = isBank ? 'Account Number / IFSC / Branch' : 'Address';
            document.getElementById('subItemContactRow').style.display = isBank ? 'none' : 'grid';
            document.getElementById('subItemDestRow').style.display = isBank ? 'none' : 'block';
            document.getElementById('subItemPrimaryRow').style.display = isBank ? 'none' : 'flex';
            document.getElementById('subItemBillingRow').style.display = isBilling ? 'block' : 'none';
        }

        function openSubItemModal(subModule) {
            const form = document.getElementById('brandSubItemForm');
            form.action = @js(route('crm.organization.brand-items.store'));
            document.getElementById('subItemMethod').value = 'POST';
            document.getElementById('subItemModule').value = subModule;
            document.getElementById('subItemModalTitle').textContent =
                subModule === 'brand-contact-addresses' ? 'Add Contact Address' :
                (subModule === 'brand-billing-addresses' ? 'Add Billing Address' : 'Add Bank Account');
            document.getElementById('subItemTitle').value = '';
            document.getElementById('subItemDesc').value = '';
            document.getElementById('subItemPhone').value = '';
            document.getElementById('subItemEmail').value = '';
            document.getElementById('subItemBilling').value = '';
            document.getElementById('subItemDest').value = '';
            document.getElementById('subItemPrimary').checked = false;
            configureSubItemFields(subModule);
            document.getElementById('brandSubItemModal').style.display = 'flex';
        }

        function openEditSubItemModal(id, subModule, title, desc, phone, email, billing, dest, isPrimary) {
            const form = document.getElementById('brandSubItemForm');
            form.action = @js(route('crm.organization.brand-items.update', '__id__')).replace('__id__', id);
            document.getElementById('subItemMethod').value = 'PUT';
            document.getElementById('subItemModule').value = subModule;
            document.getElementById('subItemModalTitle').textContent =
                subModule === 'brand-contact-addresses' ? 'Edit Contact Address' :
                (subModule === 'brand-billing-addresses' ? 'Edit Billing Address' : 'Edit Bank Account');
            document.getElementById('subItemTitle').value = title || '';
            document.getElementById('subItemDesc').value = desc || '';
            document.getElementById('subItemPhone').value = phone || '';
            document.getElementById('subItemEmail').value = email || '';
            document.getElementById('subItemBilling').value = billing || '';
            document.getElementById('subItemDest').value = dest || '';
            document.getElementById('subItemPrimary').checked = Boolean(isPrimary);
            configureSubItemFields(subModule);
            document.getElementById('brandSubItemModal').style.display = 'flex';
        }

        function filterBrandColorMenu(term) {
            const q = term.trim().toLowerCase();
            document.getElementById('addBrandColorMenu').style.display = 'block';
            document.querySelectorAll('.brand-color-opt').forEach(function (btn) {
                btn.style.display = (btn.dataset.color || '').includes(q) ? 'flex' : 'none';
            });
        }

        function filterBrandDestMenu(term) {
            const q = term.trim().toLowerCase();
            document.getElementById('brandDestMenu').style.display = 'block';
            document.querySelectorAll('.brand-dest-opt').forEach(function (opt) {
                opt.style.display = (opt.dataset.label || '').includes(q) ? 'flex' : 'none';
            });
        }

        function renderBrandDestPills() {
            const pills = document.getElementById('brandDestPills');
            if (!pills) return;
            pills.innerHTML = '';
            document.querySelectorAll('#brandDestMenu input[type="checkbox"]:checked').forEach(function (cb) {
                const pill = document.createElement('span');
                pill.style.cssText = 'display:inline-flex;align-items:center;gap:6px;padding:2px 8px;border-radius:999px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-size:12px;';
                pill.textContent = cb.value;
                const x = document.createElement('button');
                x.type = 'button';
                x.innerHTML = '&times;';
                x.style.cssText = 'border:0;background:none;color:#1d4ed8;cursor:pointer;padding:0;font-size:13px;';
                x.onclick = function () { cb.checked = false; renderBrandDestPills(); };
                pill.appendChild(x);
                pills.appendChild(pill);
            });
        }

        function addBrandExtraPhone() {
            const wrap = document.getElementById('brandPhonesWrap');
            const row = document.createElement('div');
            row.style.cssText = 'display:flex;gap:8px;max-width:340px;';
            row.innerHTML = '<input name="extra_phones[]" type="text" placeholder="e.g. +91-9828028586" style="flex:1;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;"><button type="button" onclick="this.parentElement.remove()" style="width:38px;height:38px;border:1px solid #fecaca;border-radius:6px;background:#fef2f2;color:#dc2626;cursor:pointer;">&times;</button>';
            wrap.appendChild(row);
        }

        document.addEventListener('click', function (e) {
            const pop = document.getElementById('brandMenuPop');
            if (pop && !pop.parentElement.contains(e.target)) {
                pop.classList.remove('open');
            }
            const colorMenu = document.getElementById('addBrandColorMenu');
            if (colorMenu && !colorMenu.parentElement.contains(e.target)) {
                colorMenu.style.display = 'none';
            }
            const destMenu = document.getElementById('brandDestMenu');
            if (destMenu && !destMenu.parentElement.contains(e.target)) {
                destMenu.style.display = 'none';
            }
        });
    </script>
@endsection
