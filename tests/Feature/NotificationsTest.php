<?php

namespace Tests\Feature;

use App\Models\CrmNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_desktop_notification_banner_is_dismissible_and_persisted(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="desktopNotifyBanner"', false);
        $response->assertSee('travelcrm_notify_dismissed', false);
        $response->assertDontSee('Live alerts require a connected CRM session.');
    }

    public function test_notification_module_crud_filters_and_unread_badge(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $first = CrmNotification::create([
            'user_id' => $user->id,
            'title' => 'Kashmir Trip Converted',
            'message' => 'Payment received from Amit',
            'type' => 'success',
        ]);

        $second = CrmNotification::create([
            'user_id' => $user->id,
            'title' => 'New Goa Enquiry',
            'message' => 'Call requested for tomorrow',
            'type' => 'info',
        ]);

        // Unread badge visible on dashboard & unread-count JSON returns 2
        $this->get('/')->assertOk()->assertSee('data-unread-badge', false);
        $this->getJson(route('crm.notifications.unread-count'))
            ->assertOk()
            ->assertJson(['unread_count' => 2]);

        // /screens/notifications.html and /crm/notifications both render live DB notifications
        $this->get('/screens/notifications.html')
            ->assertOk()
            ->assertSee('Kashmir Trip Converted')
            ->assertSee('New Goa Enquiry');

        $this->get('/crm/notifications?tab=unread&q=Kashmir&type=success')
            ->assertOk()
            ->assertSee('Kashmir Trip Converted')
            ->assertDontSee('New Goa Enquiry');

        // Store new notification
        $this->post(route('crm.notifications.store'), [
            'title' => 'Hotel Voucher Pending',
            'message' => 'Check-in tomorrow',
            'type' => 'warning',
        ])->assertRedirect(route('crm.notifications.index'));

        $this->assertDatabaseHas('crm_notifications', ['title' => 'Hotel Voucher Pending']);

        // Mark single read & unread
        $this->post(route('crm.notifications.read', $first))->assertRedirect();
        $this->assertNotNull($first->fresh()->read_at);

        $this->post(route('crm.notifications.unread', $first))->assertRedirect();
        $this->assertNull($first->fresh()->read_at);

        // Mark all read, then delete one & clear remaining read
        $this->post(route('crm.notifications.read-all'))->assertRedirect();
        $this->assertSame(0, CrmNotification::unread()->count());

        $this->delete(route('crm.notifications.destroy', $second))->assertRedirect();
        $this->assertDatabaseMissing('crm_notifications', ['id' => $second->id]);

        $this->delete(route('crm.notifications.clear-read'))->assertRedirect();
        $this->assertDatabaseMissing('crm_notifications', ['id' => $first->id]);
    }
}
