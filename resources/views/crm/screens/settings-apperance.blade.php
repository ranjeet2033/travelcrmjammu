@extends('layouts.travelcrm')

@section('title', 'Appearance | Settings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    @include('partials.travelcrm.settings-styles')
@endpush

@section('content')
    @php
        $currentTheme = $theme ?? (Auth::user()?->theme_preference ?? session('theme_preference', 'light'));
    @endphp

    <div class="replica">
        <main class="crm-settings-shell">
            <div class="crm-settings-header">
                <h1>Account Settings</h1>
                <p>Manage your profile, password, active security session, and workspace appearance.</p>
            </div>

            <div class="crm-settings-layout">
                @include('partials.travelcrm.settings-tabs', ['activeTab' => 'appearance'])

                <div class="crm-settings-content">

            @if (session('status'))
                <div class="crm-alert-ok">{{ session('status') }}</div>
            @endif

            <section class="crm-settings-card">
                <h2 class="crm-settings-card-title">Theme Preference <span class="crm-beta-pill" style="margin-left:6px;">BETA</span></h2>
                <p class="crm-settings-card-sub">Select your preferred workspace theme. Changes apply across all CRM screens immediately.</p>

                <form method="POST" action="{{ route('crm.settings.appearance.update') }}">
                    @csrf

                    <div class="crm-theme-grid">
                        <label class="crm-theme-card">
                            <div class="crm-theme-preview is-light">
                                <div style="height:10px;width:45%;background:#cbd5e1;border-radius:4px;"></div>
                                <div style="display:flex;gap:8px;">
                                    <div style="height:26px;flex:1;background:#ffffff;border:1px solid #e2e8f0;border-radius:4px;"></div>
                                    <div style="height:26px;width:32%;background:#2563eb;border-radius:4px;"></div>
                                </div>
                            </div>
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <input type="radio" name="theme" value="light" {{ $currentTheme === 'light' ? 'checked' : '' }} style="margin-top:3px;">
                                <div>
                                    <div style="font-size:14px;font-weight:600;">Light Theme</div>
                                    <div style="font-size:12.5px;color:#64748b;margin-top:2px;">Crisp light surfaces with dark readable text for daytime work.</div>
                                </div>
                            </div>
                        </label>

                        <label class="crm-theme-card">
                            <div class="crm-theme-preview is-dark">
                                <div style="height:10px;width:45%;background:#334155;border-radius:4px;"></div>
                                <div style="display:flex;gap:8px;">
                                    <div style="height:26px;flex:1;background:#1e293b;border:1px solid #334155;border-radius:4px;"></div>
                                    <div style="height:26px;width:32%;background:#3b82f6;border-radius:4px;"></div>
                                </div>
                            </div>
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <input type="radio" name="theme" value="dark" {{ $currentTheme === 'dark' ? 'checked' : '' }} style="margin-top:3px;">
                                <div>
                                    <div style="font-size:14px;font-weight:600;">Dark Theme</div>
                                    <div style="font-size:12.5px;color:#64748b;margin-top:2px;">Low-glare dark surfaces with high-contrast light text.</div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div style="margin-top:20px;">
                        <button type="submit" class="crm-btn-primary">Save Theme</button>
                    </div>
                </form>
            </section>
                </div>
            </div>
        </main>
    </div>
@endsection
