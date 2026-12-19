<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserPasskey;
use App\Services\TwoFactorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TwoFactorAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_settings_renders_all_four_sections(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('crm.settings.security'))
            ->assertOk()
            ->assertSee('Security Settings')
            ->assertSee('Two Factor Authentication')
            ->assertSee('Password-Less Authenticators')
            ->assertSee('Active Sessions and Devices');
    }

    public function test_user_can_enable_confirm_and_login_with_two_factor_code(): void
    {
        $user = User::factory()->create([
            'email' => '2fa@sembark.com',
            'password' => Hash::make('password123'),
        ]);

        // Step 1: Initialize 2FA setup
        $this->actingAs($user)->post(route('crm.settings.two-factor.enable'))
            ->assertRedirect();

        $user->refresh();
        $this->assertNotNull($user->two_factor_secret);
        $this->assertNull($user->two_factor_confirmed_at);

        // Modal renders with QR box and Verify Code button
        $this->actingAs($user)->get(route('crm.settings.security'))
            ->assertOk()
            ->assertSee('Setup Two-factor Authentication')
            ->assertSee('Setup Authenticator App')
            ->assertSee('id="twoFactorQrBox"', false)
            ->assertSee('Verify Code')
            ->assertSee('travelcrm/assets/qrcode.js', false);

        // Step 2: Confirm with valid TOTP code
        $service = app(TwoFactorService::class);
        $secret = decrypt($user->two_factor_secret);
        $validCode = $service->getCode($secret);

        $this->actingAs($user)->post(route('crm.settings.two-factor.confirm'), [
            'code' => $validCode,
        ])->assertRedirect();

        $this->assertTrue($user->fresh()->hasTwoFactorEnabled());

        // Logout and verify 2FA challenge is enforced on login
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/login', [
            'email' => '2fa@sembark.com',
            'password' => 'password123',
        ])->assertRedirect(route('two-factor.challenge'));

        $this->assertGuest();

        // Invalid code fails
        $this->post(route('two-factor.verify'), [
            'code' => '000000',
        ])->assertSessionHasErrors('code');

        // Valid code logs user in
        $this->post(route('two-factor.verify'), [
            'code' => $service->getCode($secret),
        ])->assertRedirect(route('travelcrm.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_login_with_recovery_code_and_disable_two_factor(): void
    {
        $service = app(TwoFactorService::class);
        $secret = $service->generateSecret();
        $recoveryCodes = ['AAAAA-11111', 'BBBBB-22222'];

        $user = User::factory()->create([
            'email' => 'recover@sembark.com',
            'password' => Hash::make('password123'),
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => now(),
        ]);

        $this->post('/login', [
            'email' => 'recover@sembark.com',
            'password' => 'password123',
        ])->assertRedirect(route('two-factor.challenge'));

        $this->post(route('two-factor.verify'), [
            'recovery_code' => 'AAAAA-11111',
        ])->assertRedirect(route('travelcrm.dashboard'));

        $this->assertAuthenticatedAs($user);
        $remaining = json_decode(decrypt($user->fresh()->two_factor_recovery_codes), true);
        $this->assertSame(['BBBBB-22222'], $remaining);

        // Disable 2FA
        $this->actingAs($user)->delete(route('crm.settings.two-factor.disable'))
            ->assertRedirect();

        $this->assertFalse($user->fresh()->hasTwoFactorEnabled());
    }

    public function test_user_can_add_and_remove_passkey(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('crm.settings.passkeys.store'), [
            'name' => 'Office ThinkPad',
            'device_type' => 'Windows Hello',
        ])->assertRedirect();

        $passkey = UserPasskey::where('user_id', $user->id)->first();
        $this->assertNotNull($passkey);
        $this->assertSame('Office ThinkPad', $passkey->name);

        $this->actingAs($user)->delete(route('crm.settings.passkeys.destroy', $passkey))
            ->assertRedirect();

        $this->assertDatabaseMissing('user_passkeys', ['id' => $passkey->id]);
    }
}
