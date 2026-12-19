<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Login to Sembark') — Sembark</title>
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
    </style>
    @stack('styles')
</head>
<body class="sembark-auth">
    <main class="sembark-auth-main">
        <a class="sembark-brand" href="{{ route('login') }}">
            <span class="sembark-brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.2 2.18-1.1 7.48-1.56 9.93-.19 1.04-.57 1.38-.94 1.42-.8.07-1.41-.53-2.18-1.04-1.21-.8-1.9-1.3-3.08-2.08-1.36-.9-.48-1.39.3-2.2.2-.21 3.74-3.43 3.81-3.72.01-.04.02-.17-.06-.24-.08-.07-.2-.05-.29-.03-.12.03-2.06 1.31-5.82 3.84-.55.38-1.05.56-1.5.55-.49-.01-1.44-.28-2.15-.51-.87-.28-1.56-.43-1.5-.91.03-.25.38-.5 1.04-.76 4.08-1.78 6.8-2.95 8.16-3.52 3.88-1.61 4.69-1.89 5.21-1.9.12 0 .37.03.54.17.14.12.18.28.2.4z"/>
                </svg>
            </span>
            <span>Sembark</span>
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
        © 2019-2026 Sembark. All rights reserved • v1.189.2 <small>demo-026b70ac5</small> • Tz: Asia/Calcutta [GMT+05:30] • ♧
    </footer>
</body>
</html>
