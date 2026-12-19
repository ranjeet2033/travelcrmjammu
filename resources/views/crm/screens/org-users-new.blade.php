@extends('layouts.travelcrm')

@section('title', 'Invite Member | Users')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .inv-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .inv-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .inv-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .inv-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
        }
        .inv-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .inv-container {
            max-width: 820px;
            margin: 28px auto 40px;
            padding: 0 16px;
        }
        .inv-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .inv-section {
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            gap: 24px;
            padding: 24px 28px;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 720px) {
            .inv-section {
                grid-template-columns: 1fr;
            }
        }
        .inv-sec-title {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 4px;
        }
        .inv-sec-sub {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.5;
            margin: 0;
        }
        .inv-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 5px;
        }
        .inv-input,
        .inv-select {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 12px;
            font-size: 13.5px;
            background: #ffffff;
        }
    </style>
@endpush

@section('content')
    <div class="inv-page">
        <div class="inv-topbar">
            <a href="{{ route('crm.organization.users') }}" class="inv-back">
                <span aria-hidden="true">←</span>
                <span>Invite Member</span>
            </a>
            <div class="inv-crumb">
                <a href="{{ route('crm.organization.users') }}">Users</a> &rsaquo; New
            </div>
        </div>

        <div class="inv-container">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="inv-card">
                <form method="POST" action="{{ route('crm.organization.users.store') }}">
                    @csrf

                    <div class="inv-section">
                        <div>
                            <h2 class="inv-sec-title">👤 Basic Details</h2>
                            <p class="inv-sec-sub">Provide contact details like name and email address of the team member.</p>
                        </div>
                        <div>
                            <div style="margin-bottom:14px;">
                                <label for="inv_name" class="inv-label">Name</label>
                                <input id="inv_name" name="name" type="text" required value="{{ old('name') }}" placeholder="First Last" class="inv-input">
                                <div style="font-size:11.5px;color:#64748b;margin-top:4px;">This will be used to address the invited user</div>
                            </div>
                            <div style="margin-bottom:14px;">
                                <label for="inv_email" class="inv-label">Email</label>
                                <input id="inv_email" name="email" type="email" required value="{{ old('email') }}" placeholder="username@domain.com" class="inv-input">
                                <div style="font-size:11.5px;color:#64748b;margin-top:4px;">User will receive an invitation to this email address</div>
                            </div>
                            <div>
                                <label class="inv-label">Contact Number(s) <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                                <div style="display:flex;gap:8px;max-width:320px;">
                                    <select name="phone_code" class="inv-select" style="width:95px;">
                                        <option value="91-IN">91-IN</option>
                                        <option value="971-AE">971-AE</option>
                                        <option value="1-US">1-US</option>
                                    </select>
                                    <input name="phone" type="text" value="{{ old('phone') }}" placeholder="e.g. 9779212232" class="inv-input">
                                </div>
                                <div style="font-size:11.5px;color:#64748b;margin-top:4px;">Used for sharing contact details in Quotes</div>
                            </div>
                        </div>
                    </div>

                    <div class="inv-section">
                        <div>
                            <h2 class="inv-sec-title">🛡 Roles</h2>
                            <p class="inv-sec-sub">Manage access permissions for different modules by assigning appropriate role(s).</p>
                        </div>
                        <div>
                            <label class="inv-label">Select Role(s)</label>
                            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                                @foreach (['Admin', 'Sales Person', 'Operations', 'Accounts'] as $roleOption)
                                    <label style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:6px;background:#f8fafc;border:1px solid #cbd5e1;font-size:13px;cursor:pointer;">
                                        <input type="checkbox" name="roles[]" value="{{ $roleOption }}" {{ in_array($roleOption, old('roles', ['Admin']), true) ? 'checked' : '' }}>
                                        <span>{{ $roleOption }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="inv-section">
                        <div>
                            <h2 class="inv-sec-title">👁 Visibility Settings</h2>
                            <p class="inv-sec-sub">Manage visibility of trip sources for this user.</p>
                        </div>
                        <div>
                            <label style="display:flex;gap:8px;align-items:flex-start;cursor:pointer;">
                                <input type="checkbox" name="only_assigned_sources" value="1" {{ old('only_assigned_sources') ? 'checked' : '' }} style="margin-top:3px;">
                                <div>
                                    <div style="font-size:13.5px;font-weight:600;color:#0f172a;">Show only assigned trip sources</div>
                                    <div style="font-size:12px;color:#64748b;">Only show trip sources that are assigned to this user</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:14px;padding:20px 28px;">
                        <button type="submit" style="height:38px;padding:0 20px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">✉ Send Invitation</button>
                        <a href="{{ route('crm.organization.users') }}" style="font-size:13.5px;color:#475569;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
