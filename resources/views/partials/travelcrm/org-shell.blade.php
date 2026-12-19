@php
    $org = $organization ?? null;
    $orgName = $org?->name ?: 'Sembark';
    $orgLegal = $org?->legal_name ?: 'Sembark Domestic Demo Travel Company';
    $orgCurrency = $org?->default_currency ?: 'INR';
    $orgTz = $org?->timezone ?: 'Asia/Kolkata (GMT+05:30)';

    $section = $activeSection ?? 'repository';
    $item = $activeItem ?? 'destinations';

    $repositoryLinks = [
        ['key' => 'destinations', 'label' => 'Destinations', 'route' => route('crm.organization.destinations'), 'new' => false],
        ['key' => 'trip-sources', 'label' => 'Trip Sources', 'route' => route('crm.organization.trip-sources'), 'new' => false],
        ['key' => 'templates', 'label' => 'Templates', 'route' => route('crm.organization.templates'), 'new' => false],
        ['key' => 'supplier-payment-preferences', 'label' => 'Supplier Payment Prefs', 'route' => route('crm.organization.supplier-payment-preferences'), 'new' => false],
        ['key' => 'customer-payment-preferences', 'label' => 'Customer Payment Prefs', 'route' => route('crm.organization.customer-payment-preferences'), 'new' => true],
        ['key' => 'terms', 'label' => 'T&C', 'route' => route('crm.organization.terms'), 'new' => false],
        ['key' => 'inclusions-exclusions', 'label' => 'Inc/Exclusions', 'route' => route('crm.organization.inclusions-exclusions'), 'new' => true],
        ['key' => 'cab-types', 'label' => 'Cab Types', 'route' => route('crm.organization.cab-types'), 'new' => false],
        ['key' => 'tourists', 'label' => 'Tourists', 'route' => route('crm.organization.tourists'), 'new' => false],
        ['key' => 'report-activities', 'label' => 'Report Activities', 'route' => route('crm.organization.report-activities'), 'new' => false],
        ['key' => 'document-types', 'label' => 'Document Types', 'route' => route('crm.organization.document-types'), 'new' => true],
        ['key' => 'tags', 'label' => 'Tags', 'route' => route('crm.organization.tags'), 'new' => false],
    ];

    $usersLinks = [
        ['key' => 'users', 'label' => 'Users', 'route' => route('crm.organization.users'), 'new' => false],
        ['key' => 'teams', 'label' => 'Teams', 'route' => route('crm.organization.teams'), 'new' => false],
    ];

    $settingsLinks = [
        ['key' => 'profile', 'label' => 'Organization Profile', 'route' => route('crm.organization.profile'), 'new' => false],
        ['key' => 'integrations', 'label' => 'Integrations', 'route' => route('crm.organization.integrations'), 'new' => false],
        ['key' => 'automations', 'label' => 'Automations', 'route' => route('crm.organization.automations'), 'new' => false],
        ['key' => 'currencies', 'label' => 'Currencies', 'route' => route('crm.organization.currencies'), 'new' => false],
        ['key' => 'tax-types', 'label' => 'Tax Types', 'route' => route('crm.organization.tax-types'), 'new' => false],
        ['key' => 'markup', 'label' => 'Markup', 'route' => route('crm.organization.markup'), 'new' => false],
    ];

    $sidebarLinks = match ($section) {
        'users' => $usersLinks,
        'settings' => $settingsLinks,
        default => $repositoryLinks,
    };
@endphp

<div class="org-wrap">
    <header class="org-banner">
        <div class="org-banner-logo" aria-hidden="true">🌴</div>
        <div>
            <h1 class="org-banner-title">
                {{ $orgName }} <span>({{ $orgLegal }})</span>
            </h1>
            <div class="org-banner-meta">
                ⚡ SDDPLN • {{ $orgCurrency }} • {{ $orgTz }}
            </div>
        </div>
    </header>

    <ul class="org-top-tabs" role="tablist">
        <li>
            <a class="org-top-tab {{ $section === 'repository' ? 'is-active' : '' }}" href="{{ route('crm.organization.destinations') }}">
                ☰ Repository
            </a>
        </li>
        <li>
            <a class="org-top-tab {{ $section === 'users' ? 'is-active' : '' }}" href="{{ route('crm.organization.users') }}">
                👥 Users
            </a>
        </li>
        <li>
            <a class="org-top-tab {{ $section === 'settings' ? 'is-active' : '' }}" href="{{ route('crm.organization.profile') }}">
                ⚙ Settings
            </a>
        </li>
    </ul>

    <div class="org-body-grid">
        <aside class="org-sidebar" aria-label="Organization sidebar">
            <ul class="org-side-list">
                @foreach ($sidebarLinks as $link)
                    <li>
                        <a class="org-side-link {{ $item === $link['key'] ? 'is-active' : '' }}" href="{{ $link['route'] }}">
                            <span>{{ $link['label'] }}</span>
                            @if ($link['new'])
                                <span class="org-new-badge">NEW</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>

        <main class="org-main">
            @if (session('status'))
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:13px;">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot ?? '' }}
        </main>
    </div>
</div>
