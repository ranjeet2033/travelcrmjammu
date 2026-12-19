<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SettingsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_settings_tabs_render_for_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Jammu Admin',
            'email' => 'jammu@sembark.com',
        ]);

        $this->actingAs($user)->get(route('crm.settings.profile'))
            ->assertOk()
            ->assertSee('Jammu Admin')
            ->assertSee('jammu@sembark.com');

        $this->actingAs($user)->get('/screens/settings.html')
            ->assertOk()
            ->assertSee('Jammu Admin');

        $this->actingAs($user)->get(route('crm.settings.security'))
            ->assertOk()
            ->assertSee('Password and Authentication');

        $this->actingAs($user)->get(route('crm.settings.logs'))
            ->assertOk()
            ->assertSee('Security Logs')
            ->assertSee('Active CRM Session');

        $this->actingAs($user)->get(route('crm.settings.appearance'))
            ->assertOk()
            ->assertSee('Theme Preference');
    }

    public function test_user_can_update_profile_and_email_signature(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('crm.settings.profile.update'), [
            'name' => 'Updated Agent',
            'email' => 'updated@sembark.com',
            'email_signature' => 'Best Regards, Updated Agent',
        ])->assertRedirect();

        $fresh = $user->fresh();
        $this->assertSame('Updated Agent', $fresh->name);
        $this->assertSame('updated@sembark.com', $fresh->email);
        $this->assertSame('Best Regards, Updated Agent', $fresh->email_signature);
    }

    public function test_user_can_update_password_from_settings(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpass123'),
        ]);

        $this->actingAs($user)->post(route('crm.settings.password.update'), [
            'current_password' => 'oldpass123',
            'password' => 'newpass1234',
            'password_confirmation' => 'newpass1234',
        ])->assertSessionHas('status');

        $this->assertTrue(Hash::check('newpass1234', $user->fresh()->password));
    }

    public function test_user_can_switch_theme_to_dark_and_back(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('crm.settings.appearance.update'), [
            'theme' => 'dark',
        ])->assertRedirect();

        $this->assertSame('dark', $user->fresh()->theme_preference);
        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertSee('data-theme="dark"', false);

        $this->actingAs($user)->post(route('crm.settings.appearance.update'), [
            'theme' => 'light',
        ])->assertRedirect();

        $this->assertSame('light', $user->fresh()->theme_preference);
    }
}
