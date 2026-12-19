@php
    $activeTheme = Auth::user()?->theme_preference ?? session('theme_preference', 'light');
    if (! in_array($activeTheme, ['light', 'dark'], true)) {
        $activeTheme = 'light';
    }
@endphp
<!doctype html>
<html lang="@yield('lang', 'en')" data-theme="{{ $activeTheme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'JustGroup CRM')</title>
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/sembark.css') }}">
    @if ($activeTheme === 'dark')
        <style>
            html[data-theme="dark"] body {
                background: #0f172a !important;
                color: #e2e8f0 !important;
            }
            html[data-theme="dark"] .appbar,
            html[data-theme="dark"] .basefoot,
            html[data-theme="dark"] .replica,
            html[data-theme="dark"] .ui-1042,
            html[data-theme="dark"] .ui-358,
            html[data-theme="dark"] .ui-21,
            html[data-theme="dark"] .ui-22 {
                background-color: #111827 !important;
                color: #e2e8f0 !important;
            }
            html[data-theme="dark"] input,
            html[data-theme="dark"] select,
            html[data-theme="dark"] textarea {
                background-color: #1e293b !important;
                color: #f8fafc !important;
                border-color: #334155 !important;
            }
        </style>
    @endif
    @stack('styles')
    @include('partials.travelcrm.responsive')
</head>
<body>
    @include('partials.travelcrm.header')

    @yield('content')

    @include('partials.travelcrm.footer')

    @stack('scripts')
</body>
</html>
