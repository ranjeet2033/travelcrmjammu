@extends('layouts.travelcrm')

@section('title', 'Password and Authentication | Settings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    @include('partials.travelcrm.settings-styles')
    <style>
        .sec-card-split {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 768px) {
            .sec-card-split {
                grid-template-columns: 1fr;
            }
        }
        .sec-card-left {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .sec-icon {
            width: 20px;
            height: 20px;
            color: #334155;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .sec-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 14px;
            border: 1px solid #bfdbfe;
            border-radius: 7px;
            background: #ffffff;
            color: #2563eb;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .sec-btn-outline:hover {
            background: #eff6ff;
        }
        .sec-btn-danger-outline {
            display: inline-flex;
            align-items: center;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #fecaca;
            border-radius: 6px;
            background: #ffffff;
            color: #dc2626;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .sec-code-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 8px;
            margin-top: 10px;
        }
        .sec-recovery-chip {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            padding: 6px 8px;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            text-align: center;
            color: #0f172a;
        }
        .tfa-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.58);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .tfa-modal {
            width: 100%;
            max-width: 580px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
            overflow: hidden;
        }
        .tfa-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
        }
        .tfa-modal-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .tfa-modal-close {
            width: 30px;
            height: 30px;
            border: 0;
            border-radius: 6px;
            background: #f1f5f9;
            color: #475569;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
        }
        .tfa-modal-body {
            padding: 22px 24px 24px;
        }
        .tfa-step {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }
        .tfa-step-num {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .tfa-qr-box {
            display: inline-block;
            padding: 12px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-top: 12px;
        }
    </style>
@endpush

@section('content')
    @php
        $currentUser = $user ?? Auth::user();
        $is2faConfirmed = $currentUser && $currentUser->hasTwoFactorEnabled();
        $is2faPending = $currentUser && $currentUser->two_factor_secret && ! $is2faConfirmed;
        $passkeyItems = $passkeys ?? collect();
    @endphp

    <div class="replica">
        <main class="crm-settings-shell">
            <div class="crm-settings-header">
                <h1>Security Settings</h1>
                <p>Manage your account security and authentication methods</p>
            </div>

            <div class="crm-settings-layout">
                @include('partials.travelcrm.settings-tabs', ['activeTab' => 'security'])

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

                    {{-- 1. Password Card --}}
                    <section class="crm-settings-card">
                        <div class="sec-card-split">
                            <div class="sec-card-left">
                                <svg class="sec-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                                <div>
                                    <h2 class="crm-settings-card-title">Password</h2>
                                    <p class="crm-settings-card-sub" style="margin-bottom:0;">Use a strong, unique password to keep your account secure.</p>
                                </div>
                            </div>

                            <div>
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;flex-wrap:wrap;gap:8px;">
                                    <span style="font-size:12.5px;color:#64748b;">Current Password (Updated {{ optional($currentUser?->updated_at)->diffForHumans() ?? 'recently' }})</span>
                                    <span style="font-size:12.5px;font-weight:600;color:#1e293b;">
                                        <span style="display:inline-block;padding:2px 8px;border-radius:4px;background:#dbeafe;color:#1d4ed8;margin-right:4px;">✓</span>
                                        Password Login: Enabled
                                    </span>
                                </div>
                                <input type="password" value="••••••••••••" readonly class="crm-input" style="margin-bottom:12px;background:#f8fafc;">

                                <button type="button" id="toggleChangePasswordBtn" class="sec-btn-outline">
                                    ✎ Change Password
                                </button>

                                <form method="POST" action="{{ route('crm.settings.password.update') }}" id="changePasswordPanel" style="display:{{ $errors->hasAny(['current_password', 'password']) ? 'block' : 'none' }};margin-top:16px;padding-top:16px;border-top:1px solid #e2e8f0;">
                                    @csrf
                                    <div class="crm-form-grid">
                                        <div>
                                            <label for="current_password" class="crm-field-label">Current Password</label>
                                            <input id="current_password" name="current_password" type="password" class="crm-input" required>
                                        </div>
                                        <div>
                                            <label for="password" class="crm-field-label">New Password</label>
                                            <input id="password" name="password" type="password" class="crm-input" placeholder="Minimum 8 characters" required>
                                        </div>
                                        <div>
                                            <label for="password_confirmation" class="crm-field-label">Confirm New Password</label>
                                            <input id="password_confirmation" name="password_confirmation" type="password" class="crm-input" required>
                                        </div>
                                    </div>
                                    <div style="margin-top:14px;">
                                        <button type="submit" class="crm-btn-primary">Update Password</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </section>

                    {{-- 2. Two Factor Authentication Card --}}
                    <section class="crm-settings-card">
                        <div class="sec-card-split">
                            <div class="sec-card-left">
                                <svg class="sec-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                </svg>
                                <div>
                                    <h2 class="crm-settings-card-title">Two Factor Authentication</h2>
                                    <p class="crm-settings-card-sub" style="margin-bottom:0;">Two-factor authentication adds an additional layer of security to your account by requiring more than just a password to log in.</p>
                                </div>
                            </div>

                            <div>
                                @if (! $is2faConfirmed && ! $is2faPending)
                                    <form method="POST" action="{{ route('crm.settings.two-factor.enable') }}">
                                        @csrf
                                        <button type="submit" class="sec-btn-outline">
                                            Setup Two-Factor Authentication
                                        </button>
                                    </form>
                                @elseif ($is2faPending)
                                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                                        <span style="font-size:13px;color:#b45309;font-weight:600;">Setup in progress…</span>
                                        <button type="button" id="openTwoFactorModalBtn" class="sec-btn-outline">Open QR Setup</button>
                                    </div>
                                @else
                                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                                        <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#ecfdf5;color:#065f46;font-size:12.5px;font-weight:600;">
                                            ✓ 2-Step Verification Enabled
                                        </span>
                                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                            <form method="POST" action="{{ route('crm.settings.two-factor.recovery-codes') }}" style="margin:0;">
                                                @csrf
                                                <button type="submit" class="crm-btn-secondary" style="height:34px;font-size:12.5px;">Regenerate Recovery Codes</button>
                                            </form>
                                            <form method="POST" action="{{ route('crm.settings.two-factor.disable') }}" style="margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="sec-btn-danger-outline">Disable 2FA</button>
                                            </form>
                                        </div>
                                    </div>

                                    @if (! empty($recoveryCodes))
                                        <div style="font-size:12.5px;font-weight:600;color:#334155;">Recovery Codes (store safely):</div>
                                        <div class="sec-code-grid">
                                            @foreach ($recoveryCodes as $recoveryCode)
                                                <div class="sec-recovery-chip">{{ $recoveryCode }}</div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </section>

                    {{-- 3. Password-Less Authenticators Card --}}
                    <section class="crm-settings-card">
                        <div class="sec-card-split">
                            <div class="sec-card-left">
                                <svg class="sec-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path>
                                </svg>
                                <div>
                                    <h2 class="crm-settings-card-title">Password-Less Authenticators</h2>
                                    <p class="crm-settings-card-sub" style="margin-bottom:0;">Sign in securely without passwords using your trusted device or app.</p>
                                </div>
                            </div>

                            <div>
                                <div style="display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap;margin-bottom:14px;">
                                    <form method="GET" action="{{ route('crm.settings.security') }}" style="flex:1;min-width:200px;margin:0;">
                                        <input type="search" name="passkey_q" value="{{ $passkeySearch ?? '' }}" placeholder="Search..." class="crm-input" style="height:36px;">
                                    </form>
                                    <button type="button" id="toggleAddPasskeyBtn" class="sec-btn-outline">Add Passkey</button>
                                </div>

                                <form method="POST" action="{{ route('crm.settings.passkeys.store') }}" id="addPasskeyPanel" style="display:none;margin-bottom:14px;padding:12px;border-radius:8px;background:#f8fafc;border:1px solid #e2e8f0;">
                                    @csrf
                                    <div class="crm-form-grid">
                                        <div>
                                            <label for="passkey_name" class="crm-field-label">Passkey / Device Name</label>
                                            <input id="passkey_name" name="name" type="text" placeholder="e.g. Office Laptop" class="crm-input" required>
                                        </div>
                                        <div>
                                            <label for="passkey_device" class="crm-field-label">Device Type</label>
                                            <input id="passkey_device" name="device_type" type="text" placeholder="Windows Hello / Touch ID" class="crm-input">
                                        </div>
                                    </div>
                                    <div style="margin-top:10px;">
                                        <button type="submit" class="crm-btn-primary" style="height:34px;font-size:12.5px;">Save Passkey</button>
                                    </div>
                                </form>

                                @if ($passkeyItems->isEmpty())
                                    <div style="text-align:center;padding:28px 16px;border-top:1px solid #e2e8f0;">
                                        <div style="font-size:20px;color:#64748b;margin-bottom:6px;">ⓘ</div>
                                        <div style="font-size:14px;font-weight:500;color:#334155;margin-bottom:12px;">There are no items in this list.</div>
                                        <a href="{{ route('crm.settings.security') }}" class="crm-btn-secondary" style="height:34px;font-size:12.5px;">↻ Refresh Results</a>
                                    </div>
                                @else
                                    <table class="ui-36" style="width:100%;">
                                        <thead class="ui-37">
                                            <tr class="ui-38">
                                                <th class="ui-39">Name</th>
                                                <th class="ui-40">Device</th>
                                                <th class="ui-40">Added</th>
                                                <th class="ui-41"></th>
                                            </tr>
                                        </thead>
                                        <tbody class="ui-42">
                                            @foreach ($passkeyItems as $passkey)
                                                <tr class="ui-38">
                                                    <td class="ui-43"><strong>{{ $passkey->name }}</strong></td>
                                                    <td class="ui-49">{{ $passkey->device_type }}</td>
                                                    <td class="ui-49">{{ optional($passkey->created_at)->diffForHumans() }}</td>
                                                    <td class="ui-63">
                                                        <form method="POST" action="{{ route('crm.settings.passkeys.destroy', $passkey) }}" style="margin:0;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="sec-btn-danger-outline" style="height:28px;font-size:12px;">Remove</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        </div>
                    </section>

                    {{-- 4. Active Sessions and Devices Card --}}
                    <section class="crm-settings-card">
                        <div class="sec-card-split">
                            <div class="sec-card-left">
                                <svg class="sec-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                                    <line x1="8" y1="21" x2="16" y2="21"></line>
                                    <line x1="12" y1="17" x2="12" y2="21"></line>
                                </svg>
                                <div>
                                    <h2 class="crm-settings-card-title">Active Sessions and Devices</h2>
                                    <p class="crm-settings-card-sub" style="margin-bottom:0;">Manage your active sessions on other browsers and devices.</p>
                                </div>
                            </div>

                            <div style="overflow-x:auto;">
                                <table class="ui-36" style="width:100%;">
                                    <thead class="ui-37">
                                        <tr class="ui-38">
                                            <th class="ui-39"></th>
                                            <th class="ui-40">Platform</th>
                                            <th class="ui-40">Browser</th>
                                            <th class="ui-40">IP</th>
                                            <th class="ui-40">Last Activity</th>
                                        </tr>
                                    </thead>
                                    <tbody class="ui-42">
                                        <tr class="ui-38">
                                            <td class="ui-43"><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#0284c7;"></span></td>
                                            <td class="ui-49">{{ $sessionPlatform ?? 'Windows • Desktop' }}</td>
                                            <td class="ui-49">{{ $sessionBrowser ?? 'Chrome' }}</td>
                                            <td class="ui-49">{{ $sessionIp ?? request()->ip() }}</td>
                                            <td class="ui-49">a few seconds ago</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>

    @if ($is2faPending)
        <div class="tfa-modal-backdrop" id="twoFactorSetupModal" role="dialog" aria-modal="true" aria-labelledby="tfaModalTitle">
            <div class="tfa-modal">
                <div class="tfa-modal-header">
                    <h2 class="tfa-modal-title" id="tfaModalTitle">Setup Two-factor Authentication</h2>
                    <form method="POST" action="{{ route('crm.settings.two-factor.disable') }}" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="tfa-modal-close" title="Close" aria-label="Close">×</button>
                    </form>
                </div>
                <div class="tfa-modal-body">
                    <div class="tfa-step">
                        <span class="tfa-step-num">1</span>
                        <div style="flex:1;">
                            <div style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:4px;">Setup Authenticator App</div>
                            <p style="font-size:13px;color:#475569;margin:0;">
                                Use any authenticator app such as
                                <span style="color:#0284c7;text-decoration:underline;">Google Authenticator</span>,
                                <span style="color:#0284c7;text-decoration:underline;">Microsoft Authenticator</span>,
                                <span style="color:#0284c7;text-decoration:underline;">1Password</span>
                                to scan the QR code below.
                            </p>
                            <div class="tfa-qr-box" id="twoFactorQrBox" data-otp-uri="{{ $otpAuthUri }}"></div>
                            <div style="font-size:11.5px;color:#64748b;margin-top:8px;">
                                Manual key: <code style="font-weight:600;color:#0f172a;">{{ $twoFactorSecret }}</code>
                            </div>
                        </div>
                    </div>

                    <hr style="border:0;border-top:1px solid #e2e8f0;margin:20px 0;">

                    <div class="tfa-step">
                        <span class="tfa-step-num">2</span>
                        <div style="flex:1;">
                            <div style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:4px;">Enter security code</div>
                            <p style="font-size:13px;color:#475569;margin:0 0 12px;">Enter the code generated by your authenticator app.</p>

                            <form method="POST" action="{{ route('crm.settings.two-factor.confirm') }}" id="tfaConfirmForm">
                                @csrf
                                <div style="max-width:300px;margin-bottom:14px;">
                                    <label for="two_factor_code" class="crm-field-label">Verification Code</label>
                                    <input id="two_factor_code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" placeholder="e.g. XXXXXX" class="crm-input" required autofocus>
                                </div>
                            </form>

                            <div style="display:flex;gap:10px;align-items:center;">
                                <button type="submit" form="tfaConfirmForm" class="crm-btn-primary">Verify Code</button>
                                <form method="POST" action="{{ route('crm.settings.two-factor.disable') }}" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="crm-btn-secondary">Cancel</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('travelcrm/assets/qrcode.js') }}"></script>
    <script>
        (function () {
            var qrBox = document.getElementById('twoFactorQrBox');
            if (qrBox && typeof window.renderQrSvg === 'function') {
                var uri = qrBox.getAttribute('data-otp-uri');
                if (uri) {
                    window.renderQrSvg(qrBox, uri, 185);
                }
            }

            var openModalBtn = document.getElementById('openTwoFactorModalBtn');
            var modal = document.getElementById('twoFactorSetupModal');
            if (openModalBtn && modal) {
                openModalBtn.addEventListener('click', function () {
                    modal.style.display = 'flex';
                });
            }

            var pwBtn = document.getElementById('toggleChangePasswordBtn');
            var pwPanel = document.getElementById('changePasswordPanel');
            if (pwBtn && pwPanel) {
                pwBtn.addEventListener('click', function () {
                    pwPanel.style.display = pwPanel.style.display === 'none' ? 'block' : 'none';
                });
            }

            var pkBtn = document.getElementById('toggleAddPasskeyBtn');
            var pkPanel = document.getElementById('addPasskeyPanel');
            if (pkBtn && pkPanel) {
                pkBtn.addEventListener('click', function () {
                    pkPanel.style.display = pkPanel.style.display === 'none' ? 'block' : 'none';
                });
            }
        })();
    </script>
@endpush
