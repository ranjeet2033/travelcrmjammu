@extends('layouts.travelcrm')

@section('title', 'New Tourist Profile | Tourist Profiles')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .tp-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .tp-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .tp-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .tp-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
        }
        .tp-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .tp-container {
            max-width: 960px;
            margin: 28px auto 40px;
            padding: 0 16px;
        }
        .tp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .tp-section {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            gap: 24px;
            padding: 24px 28px;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 720px) {
            .tp-section {
                grid-template-columns: 1fr;
            }
        }
        .tp-sec-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 4px;
        }
        .tp-sec-sub {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.5;
            margin: 0;
        }
        .tp-grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 14px;
            margin-bottom: 14px;
        }
        .tp-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 14px;
            margin-bottom: 14px;
        }
        .tp-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 5px;
        }
        .tp-opt {
            font-weight: 400;
            color: #64748b;
        }
        .tp-input,
        .tp-select,
        .tp-textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
        }
        .tp-input,
        .tp-select {
            height: 38px;
            padding: 0 12px;
        }
        .tp-textarea {
            padding: 8px 12px;
        }
    </style>
@endpush

@section('content')
    <div class="tp-page">
        <div class="tp-topbar">
            <a href="{{ route('crm.organization.tourists', ['tab' => 'profiles']) }}" class="tp-back">
                <span aria-hidden="true">←</span>
                <span>New Tourist Profile</span>
            </a>
            <div class="tp-crumb">
                <a href="{{ route('crm.organization.tourists', ['tab' => 'profiles']) }}">Tourist Profiles</a> &rsaquo; New
            </div>
        </div>

        <div class="tp-container">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="tp-card">
                <form method="POST" action="{{ route('crm.organization.tourists.store') }}">
                    @csrf

                    <div class="tp-section">
                        <div>
                            <h2 class="tp-sec-title">Personal Info</h2>
                            <p class="tp-sec-sub">Basic traveler details and identity information.</p>
                        </div>
                        <div>
                            <div style="max-width:210px;margin-bottom:14px;">
                                <label class="tp-label">Type</label>
                                <input type="text" value="Adult" readonly class="tp-input" style="background:#f8fafc;">
                                <div style="font-size:11.5px;color:#64748b;margin-top:4px;">ⓘ Tourist profiles can only be created for adults.</div>
                            </div>
                            <div class="tp-grid-2">
                                <div>
                                    <label class="tp-label">Salutation <span class="tp-opt">(optional)</span></label>
                                    <input name="salutation" type="text" value="{{ old('salutation') }}" placeholder="e.g. Mr." class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Name</label>
                                    <input name="name" type="text" required value="{{ old('name') }}" placeholder="e.g. Guest Name" class="tp-input">
                                </div>
                            </div>
                            <div class="tp-grid-2" style="margin-bottom:0;">
                                <div>
                                    <label class="tp-label">Date of Birth <span class="tp-opt">(optional)</span></label>
                                    <input name="dob" type="text" value="{{ old('dob') }}" placeholder="DD MMM, YYYY" class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Nationality <span class="tp-opt">(optional)</span></label>
                                    <input name="nationality" type="text" value="{{ old('nationality') }}" placeholder="e.g. Indian" class="tp-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tp-section">
                        <div>
                            <h2 class="tp-sec-title">Contact Info</h2>
                            <p class="tp-sec-sub">Communication and location details.</p>
                        </div>
                        <div>
                            <div class="tp-grid-2">
                                <div>
                                    <label class="tp-label">Phone Number(s)</label>
                                    <div style="display:flex;gap:8px;">
                                        <select name="phone_code" class="tp-select" style="width:95px;">
                                            <option value="91-IN">91-IN</option>
                                            <option value="971-AE">971-AE</option>
                                            <option value="1-US">1-US</option>
                                        </select>
                                        <input name="phone" type="text" value="{{ old('phone') }}" placeholder="e.g. 9779212232" class="tp-input">
                                    </div>
                                </div>
                                <div>
                                    <label class="tp-label">Email <span class="tp-opt">(optional)</span></label>
                                    <input name="email" type="email" value="{{ old('email') }}" placeholder="guest@example.com" class="tp-input">
                                </div>
                            </div>
                            <div style="max-width:340px;">
                                <label class="tp-label">Origin City/State</label>
                                <input name="origin_city" type="text" value="{{ old('origin_city') }}" placeholder="e.g. City, State, Country" class="tp-input">
                            </div>
                        </div>
                    </div>

                    <div class="tp-section">
                        <div>
                            <h2 class="tp-sec-title">Travel Preferences</h2>
                            <p class="tp-sec-sub">Help us personalize the travel experience based on traveler's preferences.</p>
                        </div>
                        <div>
                            <div class="tp-grid-3">
                                <div>
                                    <label class="tp-label">Meal Pref.</label>
                                    <input name="meal_pref" type="text" value="{{ old('meal_pref') }}" placeholder="e.g. Veg / Non-Veg" class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Preferred Stay</label>
                                    <input name="preferred_stay" type="text" value="{{ old('preferred_stay') }}" placeholder="e.g. 4 Star Hotels" class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Language Pref. <span class="tp-opt">(optional)</span></label>
                                    <input name="language_pref" type="text" value="{{ old('language_pref') }}" placeholder="e.g. Hindi / English" class="tp-input">
                                </div>
                            </div>
                            <div class="tp-grid-2" style="margin-bottom:0;">
                                <div>
                                    <label class="tp-label">Preferred Airport <span class="tp-opt">(optional)</span></label>
                                    <input name="preferred_airport" type="text" value="{{ old('preferred_airport') }}" placeholder="eg. BOM" class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Flight Class Preference <span class="tp-opt">(optional)</span></label>
                                    <input name="flight_class" type="text" value="{{ old('flight_class') }}" placeholder="e.g. Economy / Business" class="tp-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tp-section">
                        <div>
                            <h2 class="tp-sec-title">Other Preferences</h2>
                            <p class="tp-sec-sub">Store preferred other details for faster quote creation.</p>
                        </div>
                        <div>
                            <div class="tp-grid-3">
                                <div>
                                    <label class="tp-label">Anniversary Date <span class="tp-opt">(optional)</span></label>
                                    <input name="anniversary_date" type="text" value="{{ old('anniversary_date') }}" placeholder="MMMM D, YYYY" class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Smoking <span class="tp-opt">(optional)</span></label>
                                    <input name="smoking" type="text" value="{{ old('smoking') }}" placeholder="Non-Smoking" class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Tags <span class="tp-opt">(optional)</span></label>
                                    <input name="tags" type="text" value="{{ old('tags') }}" placeholder="e.g. VIP" class="tp-input">
                                </div>
                            </div>
                            <div class="tp-grid-2" style="margin-bottom:0;">
                                <div>
                                    <label class="tp-label">Passport Number <span class="tp-opt">(optional)</span></label>
                                    <input name="passport_number" type="text" value="{{ old('passport_number') }}" placeholder="e.g. A1234567" class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Passport Expiry Date <span class="tp-opt">(optional)</span></label>
                                    <input name="passport_expiry" type="text" value="{{ old('passport_expiry') }}" placeholder="MMMM D, YYYY" class="tp-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tp-section">
                        <div>
                            <h2 class="tp-sec-title">Billing &amp; Business Details</h2>
                            <p class="tp-sec-sub">Save billing information for future quotations and invoices.</p>
                        </div>
                        <div>
                            <div class="tp-grid-3" style="margin-bottom:0;">
                                <div>
                                    <label class="tp-label">Company Name <span class="tp-opt">(optional)</span></label>
                                    <input name="company_name" type="text" value="{{ old('company_name') }}" placeholder="e.g. ABC Technologies pvt. ltd" class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Tax Details <span class="tp-opt">(optional)</span></label>
                                    <input name="tax_details" type="text" value="{{ old('tax_details') }}" placeholder="e.g. 27ABCDE1234F1Z5" class="tp-input">
                                </div>
                                <div>
                                    <label class="tp-label">Remarks <span class="tp-opt">(optional)</span></label>
                                    <textarea name="remarks" rows="2" placeholder="Additional notes about the tourist profile" class="tp-textarea">{{ old('remarks') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:14px;padding:20px 28px;">
                        <button type="submit" style="height:38px;padding:0 20px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">Save Details</button>
                        <a href="{{ route('crm.organization.tourists', ['tab' => 'profiles']) }}" style="font-size:13.5px;color:#475569;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
