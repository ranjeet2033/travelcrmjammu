<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CrmNotification;
use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        if (Auth::validate($credentials)) {
            RateLimiter::clear($throttleKey);

            $user = User::where('email', $credentials['email'])->first();

            if ($user && $user->hasTwoFactorEnabled()) {
                $request->session()->put('auth.2fa_user_id', $user->id);
                $request->session()->put('auth.2fa_remember', $request->boolean('remember'));

                return redirect()->route('two-factor.challenge');
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('travelcrm.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showTwoFactorChallenge(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('auth.2fa_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    public function verifyTwoFactorChallenge(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $userId = $request->session()->get('auth.2fa_user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (! $user || ! $user->hasTwoFactorEnabled()) {
            $request->session()->forget(['auth.2fa_user_id', 'auth.2fa_remember']);

            return redirect()->route('login');
        }

        $validated = $request->validate([
            'code' => ['nullable', 'string'],
            'recovery_code' => ['nullable', 'string'],
        ]);

        $secret = decrypt($user->two_factor_secret);
        $code = trim((string) ($validated['code'] ?? ''));
        $recoveryCode = strtoupper(trim((string) ($validated['recovery_code'] ?? '')));

        $verified = false;

        if ($code !== '' && $twoFactor->verifyCode($secret, $code)) {
            $verified = true;
        } elseif ($recoveryCode !== '' && $user->two_factor_recovery_codes) {
            $codes = json_decode(decrypt($user->two_factor_recovery_codes), true) ?: [];
            $index = array_search($recoveryCode, $codes, true);
            if ($index !== false) {
                unset($codes[$index]);
                $user->update([
                    'two_factor_recovery_codes' => encrypt(json_encode(array_values($codes))),
                ]);
                $verified = true;
            }
        }

        if (! $verified) {
            return back()->withErrors([
                'code' => 'The provided two-factor authentication or recovery code is invalid.',
            ]);
        }

        $remember = (bool) $request->session()->pull('auth.2fa_remember', false);
        $request->session()->forget('auth.2fa_user_id');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('travelcrm.dashboard'));
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        if (! app()->environment(['local', 'testing']) && ! config('app.debug')) {
            abort(403, 'Demo login is disabled in production.');
        }

        $demoUser = User::firstOrCreate(
            ['email' => 'demo@sembark.com'],
            [
                'name' => 'Demo Agent',
                'password' => Hash::make('demo12345'),
                'email_verified_at' => now(),
            ]
        );

        Auth::login($demoUser, true);
        $request->session()->regenerate();

        return redirect()->intended(route('travelcrm.dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('travelcrm.dashboard');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        Password::sendResetLink($request->only('email'));

        return back()->with('status', 'If an account matches that email, a password reset link has been sent.');
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Your password has been reset. You can now sign in.');
        }

        return back()->withErrors(['email' => __($status)])->onlyInput('email');
    }

    public function showChangePassword(): View
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        if ($request->boolean('logout_other_sessions')) {
            try {
                Auth::logoutOtherDevices($validated['password']);
            } catch (\Throwable) {
                // Ignore when session driver does not support device logout
            }
        }

        if (Schema::hasTable('crm_notifications')) {
            CrmNotification::create([
                'user_id' => $user->id,
                'title' => 'Password Updated',
                'message' => 'Your account password was changed successfully.',
                'type' => 'info',
            ]);
        }

        $request->session()->regenerateToken();

        return back()->with('status', 'Password updated successfully.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
