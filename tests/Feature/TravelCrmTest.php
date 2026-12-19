<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Task;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelCrmTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_dashboard_and_guide_render_with_shared_layout(): void
    {
        foreach (['/', '/index.html', '/guide', '/guide.html'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertSee('class="appbar"', false);
            $response->assertSee('class="basefoot"', false);
            $response->assertSee('travelcrm/assets/sembark.css', false);
        }
    }

    public function test_all_module_routes_return_ok(): void
    {
        $routes = [
            // Trips
            '/crm/trips',
            '/crm/trips/new',
            '/crm/trips/quotes',
            '/crm/trips/90252',
            '/crm/trips/sales-reports',
            '/crm/trips/plan-requests',
            '/crm/trips/mail-messages',
            '/crm/trips/check-in-out-reports',
            '/crm/trips/quote-bookings-diff',
            // Bookings
            '/crm/bookings/hotels',
            '/crm/bookings/check-in-outs',
            '/crm/bookings/operational-calendar',
            '/crm/bookings/operational',
            '/crm/bookings/visa',
            // Accounting
            '/crm/accounting/incoming-payments',
            '/crm/accounting/outgoing-payments',
            '/crm/accounting/accounts',
            '/crm/accounting/transactions',
            '/crm/accounting/credit-consumption',
            // Services
            '/crm/services/hotels',
            '/crm/services/hotel-prices',
            '/crm/services/transport',
            '/crm/services/transport-prices',
            '/crm/services/activities',
            '/crm/services/activity-prices',
            '/crm/services/data-drive',
            '/crm/services/visa',
            // Suppliers
            '/crm/suppliers/tour-package',
            '/crm/suppliers/transport',
            '/crm/suppliers/activity',
            '/crm/suppliers/hotel',
            '/crm/suppliers/visa',
            // Tasks & Updates
            '/crm/tasks',
            '/crm/tasks/notifications',
            '/crm/tasks/release-notes',
            // Organization
            '/crm/organization',
            '/crm/organization/settings',
            '/crm/organization/appearance',
            '/crm/organization/profile',
            '/crm/organization/users',
            '/crm/organization/teams',
            '/crm/organization/destinations',
            '/crm/organization/trip-sources',
            '/crm/organization/currencies',
            '/crm/organization/tax-types',
            '/crm/organization/cab-types',
            '/crm/organization/tags',
            '/crm/organization/document-types',
            '/crm/organization/templates',
            '/crm/organization/automations',
            '/crm/organization/integrations',
            '/crm/organization/markup',
            '/crm/organization/terms',
            '/crm/organization/inclusions-exclusions',
            '/crm/organization/customer-payment-preferences',
            '/crm/organization/supplier-payment-preferences',
            '/crm/organization/tourists',
            '/crm/organization/report-activities',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertSee('class="appbar"', false);
            $response->assertSee('class="basefoot"', false);
            $response->assertSee('travelcrm/assets/screens.css', false);
        }
    }

    public function test_all_blade_screens_render_successfully(): void
    {
        $screens = glob(resource_path('views/crm/screens/*.blade.php')) ?: [];
        $this->assertCount(166, $screens);

        foreach ($screens as $file) {
            $name = basename($file, '.blade.php');
            $response = $this->get('/screens/'.$name.'.html');

            $response->assertOk();
            $response->assertSee('class="appbar"', false);
            $response->assertSee('class="basefoot"', false);
            $response->assertSee('travelcrm/assets/screens.css', false);
        }
    }

    public function test_legacy_shortcut_redirects_work(): void
    {
        $files = glob(resource_path('views/travelcrm/*.html')) ?: [];
        $checked = 0;

        foreach ($files as $file) {
            $name = basename($file);
            if (in_array($name, ['index.html', 'guide.html'], true)) {
                continue;
            }

            $response = $this->get('/'.$name);
            $response->assertRedirect();
            $checked++;
        }

        $this->assertSame(30, $checked);
    }

    public function test_welcome_and_404_routes(): void
    {
        $this->get('/welcome')->assertOk();
        $this->get('/nonexistent-crm-page-check')->assertNotFound();
    }

    public function test_dashboard_displays_live_metrics_and_completes_tasks(): void
    {
        $trip = Trip::create([
            'trip_code' => 'SEM-90252',
            'guest_name' => 'Aditya Anand',
            'destination' => 'Andaman',
            'status' => 'converted',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(4)->toDateString(),
            'nights' => 4,
            'adults' => 2,
            'total_amount' => 147460,
            'due_amount' => 73730,
        ]);

        Payment::create([
            'trip_id' => $trip->id,
            'direction' => 'incoming',
            'amount' => 73730,
            'due_date' => now()->toDateString(),
            'status' => 'upcoming',
        ]);

        Booking::create([
            'trip_id' => $trip->id,
            'booking_code' => 'BK-101',
            'type' => 'hotel',
            'service_name' => 'SeaShell Havelock',
            'check_in_date' => now()->toDateString(),
            'status' => 'confirmed',
            'amount' => 45000,
        ]);

        $task = Task::create([
            'trip_id' => $trip->id,
            'title' => 'Send Andaman voucher',
            'due_at' => now(),
            'priority' => 'high',
            'status' => 'pending',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('1,47,460')
            ->assertSee('73,730')
            ->assertSee('Aditya Anand')
            ->assertSee('SEM-90252')
            ->assertSee('SeaShell Havelock')
            ->assertSee('Send Andaman voucher');

        $this->post(route('crm.dashboard.tasks.complete', $task))->assertRedirect();
        $this->assertSame('completed', $task->fresh()->status);
    }
}
