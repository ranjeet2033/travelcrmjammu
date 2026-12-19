@extends('layouts.travelcrm')

@section('title', (($destination->name ?? 'Destination') . ' | Trip Destinations'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .dd-page {
            min-height: calc(100vh - 96px);
            background: #ffffff;
        }
        .dd-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 28px;
            border-bottom: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .dd-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .dd-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .dd-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .dd-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .dd-wrap {
            padding: 24px 32px 48px;
        }
        .dd-summary {
            padding-bottom: 22px;
            margin-bottom: 22px;
            border-bottom: 1px solid #e2e8f0;
        }
        .dd-meta-grid {
            display: grid;
            grid-template-columns: 260px 260px;
            gap: 8px 24px;
            margin: 14px 0 12px;
            font-size: 13px;
        }
        @media (max-width: 640px) {
            .dd-meta-grid {
                grid-template-columns: 1fr;
            }
        }
        .dd-section {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 230px;
            gap: 28px;
            padding: 22px 0;
            border-bottom: 1px solid #e2e8f0;
            align-items: start;
        }
        @media (max-width: 780px) {
            .dd-section {
                grid-template-columns: 1fr;
            }
        }
        .dd-img-box {
            width: 210px;
            min-height: 240px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #64748b;
            font-size: 12px;
        }
        .dd-img-box img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }
        .dd-btn-outline {
            height: 32px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #2563eb;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .dd-btn-remove {
            height: 32px;
            padding: 0 12px;
            border: 1px solid #fde68a;
            border-radius: 6px;
            background: #fffbeb;
            color: #b45309;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .dd-ro-box {
            max-width: 440px;
            padding: 9px 12px;
            border-radius: 6px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1e293b;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .dd-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 60;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .dd-modal {
            width: 100%;
            background: #ffffff;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2);
        }
    </style>
@endpush

@section('content')
    @php
        $dest = $destination ?? null;
        $meta = is_array($dest?->meta ?? null) ? $dest->meta : [];
        $brandingImg = is_array($meta['branding_image'] ?? null) ? $meta['branding_image'] : null;
        $nonBrandingImg = is_array($meta['non_branding_image'] ?? null) ? $meta['non_branding_image'] : null;
        $reviewImg = is_array($meta['review_image'] ?? null) ? $meta['review_image'] : null;
        $imageType = $meta['image_type'] ?? 'Portrait Image';
        $overlay = $meta['overlay'] ?? 'None Overlay';
        $banks = is_array($meta['bank_accounts'] ?? null) ? $meta['bank_accounts'] : [];
        $currencyCodes = $currencies ?? ['INR', 'USD', 'EUR', 'AED', 'GBP', 'SGD', 'THB'];
    @endphp

    <div class="dd-page">
        <div class="dd-topbar">
            <div class="dd-left">
                <a href="{{ route('crm.organization.destinations') }}" class="dd-back">
                    <span aria-hidden="true">&larr;</span>
                    <span>Details</span>
                </a>
                <div class="dd-crumb">
                    <a href="{{ route('crm.organization.destinations') }}">Trip Destinations</a>
                    <span>&rsaquo;</span>
                    <span>{{ $dest?->name ?? 'Destination' }}</span>
                </div>
            </div>

            @if ($dest)
                <div style="position:relative;">
                    <button type="button" onclick="document.getElementById('ddTopMenu').style.display = document.getElementById('ddTopMenu').style.display === 'block' ? 'none' : 'block'" style="border:0;background:transparent;font-size:18px;cursor:pointer;color:#475569;">&#8942;</button>
                    <div id="ddTopMenu" style="display:none;position:absolute;right:0;top:28px;min-width:165px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 10px 25px rgba(15,23,42,.12);padding:5px;z-index:40;">
                        <button type="button" onclick="document.getElementById('ddTopMenu').style.display='none';document.getElementById('editDestModal').style.display='flex'" style="display:block;width:100%;text-align:left;padding:7px 10px;border:0;background:transparent;font-size:12.5px;cursor:pointer;">Edit Destination Details</button>
                        <form method="POST" action="{{ route('crm.organization.destinations.destroy', $dest) }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="display:block;width:100%;text-align:left;padding:7px 10px;border:0;background:transparent;font-size:12.5px;color:#dc2626;cursor:pointer;">Delete Destination</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        @if ($dest)
            <div class="dd-wrap">
                {{-- Summary --}}
                <div class="dd-summary">
                    <h1 style="margin:0 0 4px;font-size:20px;font-weight:700;color:#0f172a;">
                        {{ $dest->name }} ({{ $dest->short_name ?: strtoupper(substr($dest->name, 0, 6)) }})
                    </h1>
                    <div style="font-size:13px;font-weight:600;color:#334155;">
                        {{ $dest->currency ?: 'INR' }} &bull; {{ number_format((int) ($tripsCount ?? 0)) }} Trips
                    </div>

                    <div class="dd-meta-grid">
                        <div><span style="color:#64748b;">Address(es):</span> Primary Address</div>
                        <div><span style="color:#64748b;">Default Hotel Checkin:</span> {{ $dest->checkin_time ?: '12:00 PM' }}</div>
                        <div><span style="color:#64748b;">Child Age Range:</span> {{ (int) ($dest->child_age_min ?? 6) }} - {{ (int) ($dest->child_age_max ?? 18) }} yrs</div>
                        <div><span style="color:#64748b;">Default Hotel Checkout:</span> {{ $dest->checkout_time ?: '11:00 AM' }}</div>
                    </div>

                    <div style="font-size:13px;margin-bottom:12px;">
                        <span style="color:#64748b;">Contact Numbers:</span>
                        <span>{{ $dest->contact_numbers ?: 'Not Set' }}</span>
                        <button type="button" onclick="document.getElementById('editDestModal').style.display='flex'" title="Edit Contact Numbers" style="border:0;background:none;color:#475569;cursor:pointer;font-size:13px;">&#9998;</button>
                    </div>

                    <div style="font-size:12px;color:#64748b;">
                        <div>Created By</div>
                        <div style="color:#0f172a;">{{ $dest->created_by ?: 'Company Owner' }}, on {{ optional($dest->created_at)->format('d M, Y') ?? date('d M, Y') }}</div>
                    </div>
                </div>

                {{-- Destination Image -> Branding Image --}}
                <div class="dd-section">
                    <div>
                        <h2 style="margin:0 0 2px;font-size:17px;font-weight:700;color:#0f172a;">Destination Image</h2>
                        <div style="font-size:12.5px;color:#64748b;margin-bottom:16px;">This image appears on first page of your PDF</div>

                        <h3 style="margin:0 0 2px;font-size:15px;font-weight:700;color:#0f172a;">Branding Image</h3>
                        <div style="font-size:12.5px;color:#64748b;margin-bottom:14px;">Shown on the first page of branded quote PDFs.</div>

                        <div style="margin-bottom:12px;">
                            <div style="font-size:12px;font-weight:600;color:#0f172a;margin-bottom:4px;">Selected image type</div>
                            <div class="dd-ro-box">{{ $imageType }}</div>
                            <div style="font-size:11.5px;color:#64748b;">The image will cover the entire A4 size PDF page (first page).</div>
                        </div>

                        <div style="margin-bottom:16px;">
                            <div style="font-size:12px;font-weight:600;color:#0f172a;margin-bottom:4px;">
                                Selected overlay
                                <button type="button" onclick="document.getElementById('overlayModal').style.display='flex'" style="border:0;background:none;color:#475569;cursor:pointer;font-size:12px;">&#9998;</button>
                            </div>
                            <div class="dd-ro-box">{{ $overlay }}</div>
                            <div style="font-size:11.5px;color:#64748b;">This section appears on bottom of the first page of your PDF and displays trip details along with sales contact information.</div>
                        </div>

                        <div style="display:flex;gap:10px;align-items:center;">
                            <button type="button" class="dd-btn-outline" onclick="openDestMediaModal('branding_image', 'Branding Image', true)">
                                {{ !empty($brandingImg['path']) ? 'Update Image' : 'Add Image' }}
                            </button>
                            @if (!empty($brandingImg['path']))
                                <form method="POST" action="{{ route('crm.organization.destinations.media', $dest) }}" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="slot" value="branding_image">
                                    <input type="hidden" name="remove_media" value="1">
                                    <button type="submit" class="dd-btn-remove">Remove</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="dd-img-box">
                            @if (!empty($brandingImg['path']))
                                <img src="{{ asset($brandingImg['path']) }}" alt="{{ $dest->name }} Branding">
                            @else
                                <span style="font-size:28px;margin-bottom:6px;">&#128444;</span>
                                <span>No Image Selected</span>
                            @endif
                        </div>
                        @if (!empty($brandingImg['path']))
                            <div style="font-size:11.5px;color:#475569;margin-top:8px;">
                                {{ $brandingImg['uploaded_by'] ?? 'Company Admin' }} &bull; on {{ $brandingImg['uploaded_at'] ?? '' }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Non Branding Image --}}
                <div class="dd-section">
                    <div>
                        <h3 style="margin:0 0 4px;font-size:15.5px;font-weight:700;color:#0f172a;">Non Branding Image</h3>
                        <div style="font-size:12.5px;color:#64748b;margin-bottom:16px;">Shown on the first page when Hide Branding is enabled on quote PDFs.</div>
                        <div style="display:flex;gap:10px;align-items:center;">
                            <button type="button" class="dd-btn-outline" onclick="openDestMediaModal('non_branding_image', 'Non Branding Image', false)">
                                {{ !empty($nonBrandingImg['path']) ? 'Update Image' : 'Add Image' }}
                            </button>
                            @if (!empty($nonBrandingImg['path']))
                                <form method="POST" action="{{ route('crm.organization.destinations.media', $dest) }}" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="slot" value="non_branding_image">
                                    <input type="hidden" name="remove_media" value="1">
                                    <button type="submit" class="dd-btn-remove">Remove</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="dd-img-box">
                            @if (!empty($nonBrandingImg['path']))
                                <img src="{{ asset($nonBrandingImg['path']) }}" alt="{{ $dest->name }} Non-Branding">
                            @else
                                <span style="font-size:28px;margin-bottom:6px;">&#128444;</span>
                                <span>No Image Selected</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Review/Branding Section --}}
                <div class="dd-section">
                    <div>
                        <h3 style="margin:0 0 4px;font-size:15.5px;font-weight:700;color:#0f172a;">Review/Branding Section</h3>
                        <div style="font-size:12.5px;color:#64748b;margin-bottom:16px;">This image to be displayed in the last page of your review.</div>
                        <div style="display:flex;gap:10px;align-items:center;">
                            <button type="button" class="dd-btn-outline" onclick="openDestMediaModal('review_image', 'Review / Branding Image', false)">
                                {{ !empty($reviewImg['path']) ? 'Update Image' : 'Add Image' }}
                            </button>
                            @if (!empty($reviewImg['path']))
                                <form method="POST" action="{{ route('crm.organization.destinations.media', $dest) }}" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="slot" value="review_image">
                                    <input type="hidden" name="remove_media" value="1">
                                    <button type="submit" class="dd-btn-remove">Remove</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div class="dd-img-box">
                            @if (!empty($reviewImg['path']))
                                <img src="{{ asset($reviewImg['path']) }}" alt="{{ $dest->name }} Review">
                            @else
                                <span style="font-size:28px;margin-bottom:6px;">&#128444;</span>
                                <span>No Image Selected</span>
                            @endif
                        </div>
                        @if (!empty($reviewImg['path']))
                            <div style="font-size:11.5px;color:#475569;margin-top:8px;">
                                {{ $reviewImg['uploaded_by'] ?? 'Company Admin' }} &bull; on {{ $reviewImg['uploaded_at'] ?? '' }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Bank Account --}}
                <div style="padding:22px 0;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <div>
                            <h3 style="margin:0 0 2px;font-size:15.5px;font-weight:700;color:#0f172a;">Bank Account</h3>
                            <div style="font-size:12.5px;color:#64748b;">Bank Accounts that are linked to this destination.</div>
                        </div>
                        <button type="button" class="dd-btn-outline" onclick="document.getElementById('destBankModal').style.display='flex'">+ Link Bank Account</button>
                    </div>
                    @if ($banks === [])
                        <div style="font-size:13px;color:#64748b;margin-top:12px;">No Bank account details added for this destination.</div>
                    @else
                        <div style="margin-top:12px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">
                            <table style="width:100%;border-collapse:collapse;">
                                <tbody>
                                    @foreach ($banks as $bIdx => $bank)
                                        <tr style="border-bottom:1px solid #f1f5f9;">
                                            <td style="padding:10px 14px;font-weight:600;font-size:13px;">{{ $bank['bank_name'] ?? '' }}</td>
                                            <td style="padding:10px 14px;font-size:13px;color:#475569;">{{ $bank['account_details'] ?? '' }}</td>
                                            <td style="padding:10px 14px;text-align:right;">
                                                <form method="POST" action="{{ route('crm.organization.destinations.bank.destroy', [$dest, $bIdx]) }}" style="margin:0;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="border:0;background:none;color:#dc2626;font-size:12px;cursor:pointer;">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Upload Media Modal --}}
            <div id="destMediaModal" class="dd-modal-backdrop" role="dialog" aria-modal="true">
                <div class="dd-modal" style="max-width:460px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                        <h3 id="destMediaTitle" style="margin:0;font-size:16px;font-weight:700;">Upload Image</h3>
                        <button type="button" onclick="document.getElementById('destMediaModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">&times;</button>
                    </div>
                    <form method="POST" action="{{ route('crm.organization.destinations.media', $dest) }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="slot" id="destMediaSlot" value="branding_image">
                        <div id="destImageTypeWrap" style="margin-bottom:12px;">
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Image Type</label>
                            <select name="image_type" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                                @foreach (['Portrait Image', 'Landscape Image', 'Banner Image'] as $it)
                                    <option value="{{ $it }}" @selected($imageType === $it)>{{ $it }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px;">Choose Image File</label>
                            <input type="file" name="media_file" accept="image/png,image/jpeg,image/webp" required style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px;font-size:13px;">
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('destMediaModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                            <button type="submit" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">Upload &amp; Save</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Overlay Modal --}}
            <div id="overlayModal" class="dd-modal-backdrop" role="dialog" aria-modal="true">
                <div class="dd-modal" style="max-width:420px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                        <h3 style="margin:0;font-size:16px;font-weight:700;">Select Overlay</h3>
                        <button type="button" onclick="document.getElementById('overlayModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">&times;</button>
                    </div>
                    <form method="POST" action="{{ route('crm.organization.destinations.media', $dest) }}">
                        @csrf
                        <input type="hidden" name="slot" value="overlay_only">
                        <div style="margin-bottom:16px;">
                            <select name="overlay" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                                @foreach (['None Overlay', 'Bottom Gradient', 'Dark Footer', 'Contact Bar'] as $ov)
                                    <option value="{{ $ov }}" @selected($overlay === $ov)>{{ $ov }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('overlayModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                            <button type="submit" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">Save</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Link Bank Account Modal --}}
            <div id="destBankModal" class="dd-modal-backdrop" role="dialog" aria-modal="true">
                <div class="dd-modal" style="max-width:460px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                        <h3 style="margin:0;font-size:16px;font-weight:700;">Link Bank Account</h3>
                        <button type="button" onclick="document.getElementById('destBankModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">&times;</button>
                    </div>
                    <form method="POST" action="{{ route('crm.organization.destinations.bank.store', $dest) }}">
                        @csrf
                        <div style="margin-bottom:12px;">
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Bank Name</label>
                            <input name="bank_name" type="text" required placeholder="e.g. HDFC Bank" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Account Number / IFSC / Branch</label>
                            <textarea name="account_details" rows="3" required placeholder="A/C: 502000123456 | IFSC: HDFC0000123" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;"></textarea>
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('destBankModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                            <button type="submit" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">Save Bank</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Edit Destination Details Modal --}}
            <div id="editDestModal" class="dd-modal-backdrop" role="dialog" aria-modal="true">
                <div class="dd-modal" style="max-width:740px;max-height:90vh;overflow-y:auto;">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;">
                        <h3 style="margin:0;font-size:17px;font-weight:700;">Edit Destination Details</h3>
                        <button type="button" onclick="document.getElementById('editDestModal').style.display='none'" style="border:0;background:transparent;font-size:18px;cursor:pointer;color:#64748b;">&times;</button>
                    </div>
                    <form method="POST" action="{{ route('crm.organization.destinations.update', $dest) }}">
                        @csrf
                        @method('PUT')
                        <div style="display:grid;grid-template-columns:1fr 180px;gap:16px;margin-bottom:14px;">
                            <div>
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Destination Name</label>
                                <input name="name" type="text" required value="{{ $dest->name }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                            <div>
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Short Name</label>
                                <input name="short_name" type="text" value="{{ $dest->short_name }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                                <div style="font-size:11px;color:#64748b;margin-top:4px;">Used for displaying this destination across app</div>
                            </div>
                        </div>
                        <div style="margin-bottom:14px;">
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Description</label>
                            <textarea name="description" rows="2" placeholder="e.g. It includes Region X, and Region Y regions." style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;">{{ $dest->description }}</textarea>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:14px;">
                            <div>
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Currency</label>
                                <select name="currency" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                                    @foreach ($currencyCodes as $code)
                                        <option value="{{ $code }}" @selected(($dest->currency ?: 'INR') === $code)>{{ $code }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Contact Numbers</label>
                                <input name="contact_numbers" type="text" value="{{ $dest->contact_numbers }}" placeholder="+91-9828028586" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:12px;margin-bottom:18px;">
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Child Min Age</label>
                                <input name="child_age_min" type="number" min="0" max="25" value="{{ (int) ($dest->child_age_min ?? 6) }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Child Max Age</label>
                                <input name="child_age_max" type="number" min="0" max="25" value="{{ (int) ($dest->child_age_max ?? 18) }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Default Check-in</label>
                                <input name="checkin_time" type="text" value="{{ $dest->checkin_time ?: '12:00 PM' }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Default Check-out</label>
                                <input name="checkout_time" type="text" value="{{ $dest->checkout_time ?: '11:00 AM' }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                        </div>
                        <div style="display:flex;gap:12px;align-items:center;">
                            <button type="submit" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">&#10003; Save</button>
                            <button type="button" onclick="document.getElementById('editDestModal').style.display='none'" style="height:36px;padding:0 14px;border:0;background:transparent;color:#475569;font-size:13px;cursor:pointer;">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <script>
        function openDestMediaModal(slot, title, showImageType) {
            document.getElementById('destMediaSlot').value = slot;
            document.getElementById('destMediaTitle').textContent = title;
            document.getElementById('destImageTypeWrap').style.display = showImageType ? 'block' : 'none';
            document.getElementById('destMediaModal').style.display = 'flex';
        }
    </script>
@endsection
