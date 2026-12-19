@extends('layouts.travelcrm')

@section('title', 'Change Password | TravelCRM')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .cp-shell {
            display: grid;
            grid-template-columns: 235px minmax(0, 1fr);
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        @media (max-width: 820px) {
            .cp-shell {
                grid-template-columns: 1fr;
            }
        }
        .cp-sidebar {
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            padding: 18px 12px;
        }
        .cp-side-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            padding: 6px 12px;
        }
        .cp-side-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            margin-bottom: 2px;
        }
        .cp-side-link:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .cp-side-link.is-active {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
        }
        .cp-main {
            padding: 26px 32px 48px;
            max-width: 920px;
        }
        .cp-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }
        .cp-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .cp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .cp-section {
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            gap: 24px;
            padding: 22px 26px;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 720px) {
            .cp-section {
                grid-template-columns: 1fr;
            }
        }
        .cp-sec-title {
            margin: 0 0 4px;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }
        .cp-sec-desc {
            margin: 0;
            font-size: 12.5px;
            line-height: 1.45;
            color: #64748b;
        }
        .cp-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 5px;
        }
        .cp-input-wrap {
            position: relative;
            max-width: 380px;
        }
        .cp-input {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 52px 0 12px;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            box-sizing: border-box;
        }
        .cp-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .cp-toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: none;
            color: #64748b;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }
        .cp-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px 26px;
            background: #ffffff;
        }
        .cp-btn-save {
            height: 38px;
            padding: 0 18px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .cp-btn-save:hover {
            background: #1d4ed8;
        }
        .cp-btn-cancel {
            font-size: 13px;
            color: #475569;
            text-decoration: none;
        }
    </style>
@endpush

@section('content')
    <div class="cp-shell">
        <aside class="cp-sidebar" aria-label="Account Settings">
            <div class="cp-side-label">My Account</div>
            <a href="{{ route('crm.settings.profile') }}" class="cp-side-link">Profile</a>
            <a href="{{ route('password.change') }}" class="cp-side-link is-active">Change Password</a>
            <a href="{{ route('crm.settings.security') }}" class="cp-side-link">Security &amp; 2FA</a>
            <a href="{{ route('crm.settings.logs') }}" class="cp-side-link">Activity Logs</a>
            <a href="{{ route('crm.settings.appearance') }}" class="cp-side-link">Appearance</a>

            <div class="cp-side-label" style="margin-top:16px;">Navigation</div>
            <a href="{{ route('travelcrm.dashboard') }}" class="cp-side-link">&larr; Back to Dashboard</a>
        </aside>

        <main class="cp-main">
            <div class="cp-head">
                <div>
                    <h1 class="cp-title">Change Password</h1>
                    <p style="margin:3px 0 0;font-size:13px;color:#64748b;">Update your password to keep your TravelCRM account secure.</p>
                </div>
                @auth
                    <span style="font-size:12px;padding:4px 10px;border-radius:999px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-weight:600;">
                        {{ auth()->user()->email }}
                    </span>
                @endauth
            </div>

            @if (session('status'))
                <div style="margin-bottom:16px;padding:10px 14px;border-radius:6px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:13px;">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="margin-bottom:16px;padding:10px 14px;border-radius:6px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;font-size:13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.change.update') }}" id="changePasswordForm" class="cp-card">
                @csrf

                <div class="cp-section">
                    <div>
                        <h2 class="cp-sec-title">Current Password</h2>
                        <p class="cp-sec-desc">Verify your existing password before setting a new one.</p>
                    </div>
                    <div>
                        <label for="current_password" class="cp-label">Current Password</label>
                        <div class="cp-input-wrap">
                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                class="cp-input"
                                required
                                autofocus
                            >
                            <button type="button" onclick="togglePwVisibility('current_password', this)" class="cp-toggle-btn">Show</button>
                        </div>
                    </div>
                </div>

                <div class="cp-section">
                    <div>
                        <h2 class="cp-sec-title">New Password</h2>
                        <p class="cp-sec-desc">Use at least 8 characters with uppercase, lowercase, and numbers.</p>
                    </div>
                    <div>
                        <div style="margin-bottom:14px;">
                            <label for="password" class="cp-label">New Password</label>
                            <div class="cp-input-wrap">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="cp-input"
                                    placeholder="Minimum 8 characters"
                                    required
                                    oninput="evaluatePasswordStrength()"
                                >
                                <button type="button" onclick="togglePwVisibility('password', this)" class="cp-toggle-btn">Show</button>
                            </div>
                            <div style="max-width:380px;margin-top:8px;">
                                <div style="display:flex;align-items:center;justify-content:space-between;font-size:11.5px;margin-bottom:4px;">
                                    <span style="color:#64748b;">Password strength</span>
                                    <strong id="pwStrengthLabel" style="color:#64748b;">—</strong>
                                </div>
                                <div style="height:5px;border-radius:999px;background:#e2e8f0;overflow:hidden;">
                                    <div id="pwStrengthBar" style="height:100%;width:0%;background:#ef4444;transition:width .2s, background-color .2s;"></div>
                                </div>
                            </div>
                        </div>

                        <div style="margin-bottom:14px;">
                            <label for="password_confirmation" class="cp-label">Confirm New Password</label>
                            <div class="cp-input-wrap">
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="cp-input"
                                    placeholder="Re-enter your new password"
                                    required
                                    oninput="evaluatePasswordStrength()"
                                >
                                <button type="button" onclick="togglePwVisibility('password_confirmation', this)" class="cp-toggle-btn">Show</button>
                            </div>
                        </div>

                        <ul id="pwChecklist" style="max-width:380px;list-style:none;padding:10px 12px;margin:0;border-radius:6px;background:#f8fafc;border:1px solid #e2e8f0;font-size:12px;color:#64748b;display:grid;gap:4px;">
                            <li id="chkLen">&#9675; At least 8 characters</li>
                            <li id="chkCase">&#9675; Uppercase &amp; lowercase letters</li>
                            <li id="chkNum">&#9675; At least one number</li>
                            <li id="chkMatch">&#9675; Passwords match</li>
                        </ul>
                    </div>
                </div>

                <div class="cp-section">
                    <div>
                        <h2 class="cp-sec-title">Session Security</h2>
                        <p class="cp-sec-desc">Optionally sign out from all other devices and browsers.</p>
                    </div>
                    <div>
                        <label style="display:flex;align-items:center;gap:8px;font-size:13px;color:#334155;cursor:pointer;">
                            <input type="checkbox" name="logout_other_sessions" value="1">
                            <span>Sign out of other browser sessions</span>
                        </label>
                    </div>
                </div>

                <div class="cp-actions">
                    <button type="submit" class="cp-btn-save">Update Password</button>
                    <a href="{{ route('travelcrm.dashboard') }}" class="cp-btn-cancel">Cancel</a>
                </div>
            </form>
        </main>
    </div>

    <script>
        function togglePwVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
        }

        function setCheckItem(id, passed, text) {
            const el = document.getElementById(id);
            if (!el) return;
            el.innerHTML = (passed ? '&#10003; ' : '&#9675; ') + text;
            el.style.color = passed ? '#059669' : '#64748b';
        }

        function evaluatePasswordStrength() {
            const pw = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;

            const hasLen = pw.length >= 8;
            const hasCase = /[a-z]/.test(pw) && /[A-Z]/.test(pw);
            const hasNum = /\d/.test(pw);
            const hasSpecial = /[^A-Za-z0-9]/.test(pw);
            const matches = pw.length > 0 && pw === confirm;

            setCheckItem('chkLen', hasLen, 'At least 8 characters');
            setCheckItem('chkCase', hasCase, 'Uppercase &amp; lowercase letters');
            setCheckItem('chkNum', hasNum, 'At least one number');
            setCheckItem('chkMatch', matches, 'Passwords match');

            let score = 0;
            if (hasLen) score++;
            if (hasCase) score++;
            if (hasNum) score++;
            if (hasSpecial) score++;

            const bar = document.getElementById('pwStrengthBar');
            const label = document.getElementById('pwStrengthLabel');
            if (!pw) {
                bar.style.width = '0%';
                label.textContent = '—';
                label.style.color = '#64748b';
                return;
            }

            const levels = [
                { width: '25%', color: '#ef4444', text: 'Weak' },
                { width: '50%', color: '#f59e0b', text: 'Fair' },
                { width: '75%', color: '#3b82f6', text: 'Good' },
                { width: '100%', color: '#10b981', text: 'Strong' }
            ];
            const lvl = levels[Math.max(0, score - 1)];
            bar.style.width = lvl.width;
            bar.style.backgroundColor = lvl.color;
            label.textContent = lvl.text;
            label.style.color = lvl.color;
        }
    </script>
@endsection
