@php
    $active = $activeTab ?? 'profile';
@endphp

<aside class="crm-settings-sidebar" aria-label="Settings menu">
    <ul class="crm-settings-tabs">
        <li>
            <a class="crm-settings-tab {{ $active === 'profile' ? 'is-active' : '' }}" href="{{ route('crm.settings.profile') }}">
                <span>Your Profile</span>
            </a>
        </li>
        <li>
            <a class="crm-settings-tab {{ $active === 'security' ? 'is-active' : '' }}" href="{{ route('crm.settings.security') }}">
                <span>Password and Authentication</span>
            </a>
        </li>
        <li>
            <a class="crm-settings-tab {{ $active === 'logs' ? 'is-active' : '' }}" href="{{ route('crm.settings.logs') }}">
                <span>Security Logs</span>
            </a>
        </li>
        <li>
            <a class="crm-settings-tab {{ $active === 'appearance' ? 'is-active' : '' }}" href="{{ route('crm.settings.appearance') }}">
                <span>Appearance</span>
                <span class="crm-beta-pill">BETA</span>
            </a>
        </li>
    </ul>
</aside>
