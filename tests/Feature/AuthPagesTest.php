<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_for_crm_routes(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/crm/trips')->assertRedirect(route('login'));
        $this->get('/screens/trips.html')->assertRedirect(route('login'));
        $this->get('/change-password')->assertRedirect(route('login'));
    }

    public function test_all_auth_pages_render(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Login to JustGroup')
            ->assertSee('DEMO');

        $this->get('/register')->assertOk()->assertSee('Create JustGroup Account');
        $this->get('/forgot-password')->assertOk()->assertSee('Reset Password');
        $this->get('/reset-password/sample-token?email=test@example.com')
            ->assertOk()
            ->assertSee('Set New Password');
    }

    public function test_user_can_register_and_logout(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Agent',
            'email' => 'agent@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('travelcrm.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'agent@example.com']);

        $logout = $this->post('/logout');
        $logout->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('secret1234'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'secret1234',
        ]);

        $response->assertRedirect(route('travelcrm.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_demo_login_creates_and_signs_in_demo_user(): void
    {
        $response = $this->post(route('login.demo'));

        $response->assertRedirect(route('travelcrm.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'demo@sembark.com']);
    }

    public function test_login_fails_with_invalid_credentials_and_throttles_after_five_attempts(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('secret1234'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $throttled = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $throttled->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many login attempts', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_authenticated_user_can_change_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword1'),
        ]);

        $this->actingAs($user)->get(route('password.change'))
            ->assertOk()
            ->assertSee('class="appbar"', false)
            ->assertSee('aria-label="Account Settings"', false)
            ->assertSee('Change Password')
            ->assertSee('Password strength')
            ->assertSee('Sign out of other browser sessions');

        // Rejects wrong current password
        $this->actingAs($user)->post(route('password.change.update'), [
            'current_password' => 'wrongpass1',
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ])->assertSessionHasErrors('current_password');

        // Rejects reusing the same password
        $this->actingAs($user)->post(route('password.change.update'), [
            'current_password' => 'oldpassword1',
            'password' => 'oldpassword1',
            'password_confirmation' => 'oldpassword1',
        ])->assertSessionHasErrors('password');

        $this->actingAs($user)->post(route('password.change.update'), [
            'current_password' => 'oldpassword1',
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
            'logout_other_sessions' => '1',
        ])->assertSessionHas('status');

        $this->assertTrue(Hash::check('newpassword1', $user->fresh()->password));
        $this->assertDatabaseHas('crm_notifications', [
            'user_id' => $user->id,
            'title' => 'Password Updated',
        ]);
    }

    public function test_forgot_password_returns_status_message(): void
    {
        $response = $this->post('/forgot-password', [
            'email' => 'nobody@example.com',
        ]);

        $response->assertSessionHas('status');
    }
}
