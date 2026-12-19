@extends('layouts.travelcrm')

@section('title', 'Your Profile | Settings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    @include('partials.travelcrm.settings-styles')
@endpush

@section('content')
    @php
        $currentUser = $user ?? Auth::user();
        $businessName = $organization->name ?? 'Sembark Domestic Demo Travel Company';
        $initials = collect(explode(' ', trim((string) ($currentUser?->name ?? 'A'))))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('') ?: 'A';
    @endphp

    <div class="replica">
        <main class="crm-settings-shell">
            <div class="crm-settings-header">
                <h1>Account Settings</h1>
                <p>Manage your profile, password, active security session, and workspace appearance.</p>
            </div>

            <div class="crm-settings-layout">
                @include('partials.travelcrm.settings-tabs', ['activeTab' => 'profile'])

                <div class="crm-settings-content">

            @if (session('status'))
                <div class="crm-alert-ok">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="crm-alert-err">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('crm.settings.profile.update') }}">
                @csrf

                <section class="crm-settings-card">
                    <div class="crm-profile-banner">
                        <div class="crm-profile-identity">
                            <div class="crm-avatar-circle" aria-hidden="true">{{ $initials }}</div>
                            <div>
                                <div style="font-size:17px;font-weight:700;">
                                    {{ $currentUser?->name ?? 'Agent' }}
                                    <span class="crm-role-badge">Admin</span>
                                </div>
                                <div style="font-size:13px;color:#64748b;margin-top:2px;">
                                    {{ $currentUser?->email ?? 'travel@justgroup.org' }}
                                </div>
                            </div>
                        </div>

                        <div class="crm-business-box">
                            <div>
                                <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.04em;color:#64748b;">Business</div>
                                <div style="font-size:13.5px;font-weight:600;">{{ $businessName }}</div>
                                <div style="font-size:12px;color:#64748b;">ID: <strong>SDDPLN</strong></div>
                            </div>
                        </div>
                    </div>

                    <h2 class="crm-settings-card-title">Personal Information</h2>
                    <p class="crm-settings-card-sub">Update your display name and primary login email address.</p>

                    <div class="crm-form-grid">
                        <div>
                            <label for="profile_name" class="crm-field-label">Full Name</label>
                            <input id="profile_name" name="name" type="text" class="crm-input" value="{{ old('name', $currentUser?->name) }}" required>
                        </div>
                        <div>
                            <label for="profile_email" class="crm-field-label">Email Address</label>
                            <input id="profile_email" name="email" type="email" class="crm-input" value="{{ old('email', $currentUser?->email) }}" required>
                        </div>
                    </div>
                </section>

                <section class="crm-settings-card">
                    <h2 class="crm-settings-card-title">Email Signature</h2>
                    <p class="crm-settings-card-sub">Automatically appended to outbound quotes and trip emails sent from the CRM.</p>

                    <textarea name="email_signature" rows="4" class="crm-textarea" placeholder="Warm regards,&#10;{{ $currentUser?->name ?? 'Travel Team' }}&#10;{{ $businessName }}">{{ old('email_signature', $currentUser?->email_signature) }}</textarea>

                    <div style="display:flex;gap:10px;margin-top:16px;">
                        <button type="submit" class="crm-btn-primary">Save Profile &amp; Signature</button>
                        <a class="crm-btn-secondary" href="{{ route('crm.settings.profile') }}">Reset</a>
                    </div>
                </section>
            </form>
                </div>
            </div>
        </main>
    </div>
@endsection
