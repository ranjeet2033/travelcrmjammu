<?php

namespace App\Http\Controllers\Crm;

use App\Models\Organization;
use App\Models\UserPasskey;
use App\Services\TwoFactorService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class SettingsController extends BaseCrmController
{
    public function profile(Request $request): View
    {
        $organization = $this->safeCollection('organizations', fn () => Organization::query()->take(1)->get())->first();

        return $this->renderScreen('settings', [
            'user' => $request->user(),
            'organization' => $organization,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'email_signature' => ['nullable', 'string', 'max:5000'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (Schema::hasColumn('users', 'email_signature')) {
            $payload['email_signature'] = $validated['email_signature'] ?? null;
        }

        $user->update($payload);

        return back()->with('status', 'Profile and email signature updated successfully.');
    }

    public function security(Request $request, TwoFactorService $twoFactor): View
    {
        $user = $request->user();
        $passkeySearch = trim((string) $request->query('passkey_q', ''));

        $passkeys = $this->safeCollection('user_passkeys', function () use ($user, $passkeySearch) {
            $query = UserPasskey::where('user_id', $user->id)->latest();

            if ($passkeySearch !== '') {
                $query->where('name', 'like', "%{$passkeySearch}%");
            }

            return $query->get();
        });

        $secret = null;
        $otpAuthUri = null;
        $recoveryCodes = [];

        if ($user && $user->two_factor_secret) {
            try {
                $secret = decrypt($user->two_factor_secret);
                $otpAuthUri = $twoFactor->getOtpAuthUri(config('app.name', 'Sembark'), $user->email, $secret);
            } catch (\Throwable) {
                $secret = null;
            }
        }

        if ($user && $user->two_factor_recovery_codes) {
            try {
                $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true) ?: [];
            } catch (\Throwable) {
                $recoveryCodes = [];
            }
        }

        $userAgent = (string) $request->userAgent();
        $platform = $this->detectPlatform($userAgent);
        $browser = $this->detectBrowser($userAgent);

        return $this->renderScreen('settings-security', [
            'user' => $user,
            'twoFactorSecret' => $secret,
            'otpAuthUri' => $otpAuthUri,
            'recoveryCodes' => $recoveryCodes,
            'passkeys' => $passkeys,
            'passkeySearch' => $passkeySearch,
            'sessionPlatform' => $platform,
            'sessionBrowser' => $browser,
            'sessionIp' => $request->ip(),
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'Password updated successfully.');
    }

    public function enableTwoFactor(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $user = $request->user();
        $secret = $twoFactor->generateSecret();
        $recoveryCodes = $twoFactor->generateRecoveryCodes();

        if (Schema::hasColumn('users', 'two_factor_secret')) {
            $user->update([
                'two_factor_secret' => encrypt($secret),
                'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
                'two_factor_confirmed_at' => null,
            ]);
        }

        return back()->with('status', 'Two-factor setup initialized. Enter the 6-digit code from your authenticator app to confirm.');
    }

    public function confirmTwoFactor(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $user = $request->user();
        if (! $user->two_factor_secret) {
            return back()->withErrors(['code' => 'Please start two-factor setup first.']);
        }

        $secret = decrypt($user->two_factor_secret);
        if (! $twoFactor->verifyCode($secret, $validated['code'])) {
            return back()->withErrors(['code' => 'The provided 6-digit authentication code is invalid.']);
        }

        $user->update([
            'two_factor_confirmed_at' => now(),
        ]);

        return back()->with('status', 'Two-factor authentication is now enabled on your account.');
    }

    public function regenerateRecoveryCodes(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $user = $request->user();
        if ($user->hasTwoFactorEnabled()) {
            $user->update([
                'two_factor_recovery_codes' => encrypt(json_encode($twoFactor->generateRecoveryCodes())),
            ]);
        }

        return back()->with('status', 'New two-factor recovery codes generated.');
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (Schema::hasColumn('users', 'two_factor_secret')) {
            $user->update([
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
            ]);
        }

        return back()->with('status', 'Two-factor authentication has been disabled.');
    }

    public function storePasskey(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'device_type' => ['nullable', 'string', 'max:120'],
        ]);

        if (Schema::hasTable('user_passkeys')) {
            UserPasskey::create([
                'user_id' => $request->user()->id,
                'name' => $validated['name'],
                'device_type' => $validated['device_type'] ?? 'Trusted Device',
                'last_used_at' => now(),
            ]);
        }

        return back()->with('status', 'Passkey added to your account.');
    }

    public function destroyPasskey(Request $request, UserPasskey $passkey): RedirectResponse
    {
        if ($passkey->user_id !== $request->user()->id) {
            abort(403);
        }

        $passkey->delete();

        return back()->with('status', 'Passkey removed.');
    }

    public function logs(Request $request): View
    {
        return $this->renderScreen('settings-logs', [
            'user' => $request->user(),
            'currentIp' => $request->ip(),
            'userAgent' => (string) $request->userAgent(),
        ]);
    }

    public function appearance(Request $request): View
    {
        $theme = $request->user()?->theme_preference
            ?? $request->session()->get('theme_preference', 'light');

        return $this->renderScreen('settings-apperance', [
            'user' => $request->user(),
            'theme' => in_array($theme, ['light', 'dark'], true) ? $theme : 'light',
        ]);
    }

    public function updateAppearance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'theme' => ['required', 'in:light,dark'],
        ]);

        $request->session()->put('theme_preference', $validated['theme']);

        $user = $request->user();
        if ($user && Schema::hasColumn('users', 'theme_preference')) {
            $user->update(['theme_preference' => $validated['theme']]);
        }

        return back()->with('status', 'Appearance theme updated to '.ucfirst($validated['theme']).'.');
    }

    private function detectPlatform(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Windows') => 'Windows • Desktop',
            str_contains($ua, 'Macintosh') => 'macOS • Desktop',
            str_contains($ua, 'Android') => 'Android • Mobile',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS • Mobile',
            str_contains($ua, 'Linux') => 'Linux • Desktop',
            default => 'Web • Browser',
        };
    }

    private function detectBrowser(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Safari/') => 'Safari',
            default => 'Web Client',
        };
    }
}
