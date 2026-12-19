<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Login to JustGroup') — JustGroup</title>
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/sembark.css') }}">
    <style>
        body.sembark-auth {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 24 24' fill='none' stroke='%23e2e8f0' stroke-width='1.1' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='5' r='2'/%3E%3Cline x1='12' y1='7' x2='12' y2='21'/%3E%3Cpath d='M5 13H2a10 10 0 0 0 20 0h-3'/%3E%3Cline x1='9' y1='10' x2='15' y2='10'/%3E%3C/svg%3E");
            background-size: 64px 64px;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
        }
        .sembark-auth-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 36px 16px 24px;
        }
        .sembark-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            text-decoration: none;
            color: #0f172a;
            font-size: 24px;
            font-weight: 500;
            letter-spacing: -0.02em;
        }
        .sembark-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #111827;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
        }
        .sembark-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 34px 40px 32px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .sembark-card-title {
            font-size: 22px;
            font-weight: 600;
            color: #111827;
            text-align: center;
            margin: 0 0 26px;
        }
        .sembark-field {
            margin-bottom: 18px;
        }
        .sembark-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 6px;
        }
        .sembark-input {
            width: 100%;
            height: 42px;
            padding: 8px 12px;
            font-size: 14px;
            color: #111827;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .sembark-input:focus {
            border-color: #3b66f5;
            box-shadow: 0 0 0 3px rgba(59, 102, 245, 0.12);
        }
        .sembark-input::placeholder {
            color: #9ca3af;
        }
        .sembark-btn {
            width: 100%;
            height: 42px;
            border: 0;
            border-radius: 4px;
            background: #3b66f5;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .sembark-btn:hover {
            background: #2f56dc;
        }
        .sembark-demo-wrap {
            text-align: center;
            margin: 12px 0 22px;
        }
        .sembark-demo-pill {
            display: inline-block;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.04em;
            color: #92400e;
            background: #fef3c7;
            border: 1px solid #fde68a;
            border-radius: 4px;
            cursor: pointer;
        }
        .sembark-demo-pill:hover {
            background: #fde68a;
        }
        .sembark-link {
            color: #0284c7;
            font-size: 13px;
            text-decoration: none;
        }
        .sembark-link:hover {
            text-decoration: underline;
        }
        .sembark-below-card {
            margin-top: 24px;
            font-size: 13px;
            color: #6b7280;
            text-align: center;
        }
        .sembark-alert {
            margin-bottom: 16px;
            padding: 10px 12px;
            border-radius: 4px;
            font-size: 13px;
        }
        .sembark-alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .sembark-alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .sembark-auth-footer {
            background: #f3f4f6;
            border-top: 1px solid #e5e7eb;
            padding: 12px 24px;
            font-size: 12px;
            color: #4b5563;
        }
        .sembark-auth-footer small {
            background: #fef3c7;
            color: #92400e;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 11px;
        }
        @media (max-width: 540px) {
            .sembark-auth-main { padding: 20px 14px; }
            .sembark-card { padding: 20px 18px; }
            .sembark-input { font-size: 16px; }
        }
    </style>
    @stack('styles')
</head>
<body class="sembark-auth">
    <main class="sembark-auth-main">
        <a class="sembark-brand" href="{{ route('login') }}">
            <span class="sembark-brand-mark" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 32 32" fill="none">
                    <rect width="32" height="32" rx="8" fill="#2563EB"/>
                    <path d="M18 8v10.5a4.5 4.5 0 0 1-9 0h3a1.5 1.5 0 0 0 3 0V8h3Zm6 8.5c0 4.14-3.36 7.5-7.5 7.5H15v-3h1.5a4.5 4.5 0 0 0 4.5-4.5V14h3v2.5Z" fill="#fff"/>
                </svg>
            </span>
            <span>JustGroup</span>
        </a>

        <section class="sembark-card">
            @if (session('status'))
                <div class="sembark-alert sembark-alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="sembark-alert sembark-alert-error" role="alert">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </section>

        @yield('below-card')
    </main>

    <footer class="sembark-auth-footer">
        © 2019-2026 JustGroup. All rights reserved • v1.189.2 <small>justgroup-crm</small> • Tz: Asia/Calcutta [GMT+05:30] • ♧
    </footer>
</body>
</html>
