<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Trip;
use App\Models\TripPlanRequest;
use App\Models\TripQuote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TripsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_trips_crud_quotes_plan_requests_mail_and_reports_work(): void
    {
        $user = User::factory()->create(['name' => 'Aditya Anand']);
        $dest = Destination::create([
            'name' => 'Kashmir',
            'short_name' => 'KSMR',
            'currency' => 'INR',
            'country' => 'India',
        ]);

        // Create Trip
        $this->actingAs($user)->post(route('crm.trips.store'), [
            'guest_name' => 'Rohan Verma',
            'email' => 'rohan@example.com',
            'phone' => '+91-9828028586',
            'destination_id' => $dest->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'nights' => 4,
            'adults' => 2,
            'total_amount' => 50000,
            'received_amount' => 10000,
        ])->assertRedirect();

        $trip = Trip::where('guest_name', 'Rohan Verma')->firstOrFail();
        $this->assertSame('Kashmir', $trip->destination);
        $this->assertSame(40000.0, (float) $trip->due_amount);

        // Trips list & show detail
        $this->actingAs($user)->get(route('crm.trips.index', ['q' => 'Rohan']))
            ->assertOk()
            ->assertSee('Rohan Verma')
            ->assertSee($trip->trip_code);

        $this->actingAs($user)->get(route('crm.trips.show', $trip->id))
            ->assertOk()
            ->assertSee('Rohan Verma')
            ->assertSee('40,000');

        // Create & accept quotation (converts trip)
        $this->actingAs($user)->post(route('crm.trips.quotes.store'), [
            'trip_id' => $trip->id,
            'title' => '4N/5D Kashmir Luxury',
            'total_amount' => 65000,
        ])->assertRedirect();

        $quote = TripQuote::where('trip_id', $trip->id)->firstOrFail();

        $this->actingAs($user)->post(route('crm.trips.quotes.status', $quote), [
            'status' => 'accepted',
        ])->assertRedirect();

        $this->assertSame('converted', $trip->fresh()->status);
        $this->assertSame(65000.0, (float) $trip->fresh()->total_amount);

        // Plan Request -> Convert to Trip
        $this->actingAs($user)->post(route('crm.trips.plan-requests.store'), [
            'guest_name' => 'Meera Nair',
            'email' => 'meera@example.com',
            'destination_id' => $dest->id,
            'nights' => 5,
            'adults' => 2,
        ])->assertRedirect();

        $planReq = TripPlanRequest::where('guest_name', 'Meera Nair')->firstOrFail();
        $this->actingAs($user)->post(route('crm.trips.plan-requests.convert', $planReq))->assertRedirect();
        $this->assertSame('converted', $planReq->fresh()->status);
        $this->assertDatabaseHas('trips', ['guest_name' => 'Meera Nair']);

        // Mail Message & Reports
        $this->actingAs($user)->post(route('crm.trips.mail-messages.store'), [
            'trip_id' => $trip->id,
            'to_email' => 'rohan@example.com',
            'subject' => 'Kashmir Itinerary',
            'body' => 'Please find your quotation attached.',
        ])->assertRedirect();

        $this->actingAs($user)->get(route('crm.trips.mail-messages'))
            ->assertOk()
            ->assertSee('Kashmir Itinerary');

        $this->actingAs($user)->get(route('crm.trips.sales-reports'))
            ->assertOk()
            ->assertSee('Converted Revenue')
            ->assertSee('65,000');

        $this->actingAs($user)->get(route('crm.trips.check-in-out-reports'))->assertOk();
        $this->actingAs($user)->get(route('crm.trips.quote-bookings-diff'))->assertOk()->assertSee('Rohan Verma');

        // Delete Trip
        $this->actingAs($user)->delete(route('crm.trips.destroy', $trip))->assertRedirect(route('crm.trips.index'));
        $this->assertDatabaseMissing('trips', ['id' => $trip->id]);
    }

    public function test_new_query_page_fields_and_csv_import_work(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('crm.organization.tourists.store'), [
            'name' => 'Existing Tourist',
        ])->assertSessionHasNoErrors();
        $this->get('/screens/trips-new.html')->assertOk()->assertSee('Existing Tourist');

        $this->actingAs($user)->get(route('crm.trips.create'))
            ->assertOk()
            ->assertSee('New Query')
            ->assertSee('Upload Via CSV')
            ->assertSee('Query Source')
            ->assertSee('Destination and Duration')
            ->assertSee('Guest Details')
            ->assertSee('Comments or Notes')
            ->assertSee('Save Details');

        $this->actingAs($user)->post(route('crm.trips.store'), [
            'salutation' => 'Mr.',
            'guest_name' => 'Anoop Rai',
            'phone_code' => '91-IN',
            'phone' => '9779212232',
            'extra_phones' => ['0123456789', ''],
            'reference_id' => '1231231',
            'tags' => ['Hot', 'VIP'],
            'destinations' => ['Kashmir', 'Ladakh'],
            'nights' => 3,
            'adults' => 2,
            'child_ages' => [5, 9],
            'foc_count' => 1,
            'notes' => 'Only 5 star hotels',
        ])->assertRedirect();

        $queryTrip = Trip::where('guest_name', 'Mr. Anoop Rai')->firstOrFail();
        $this->assertSame('Kashmir, Ladakh', $queryTrip->destination);
        $this->assertSame(2, $queryTrip->children);
        $this->assertStringContainsString('Additional phones: 0123456789', $queryTrip->notes);
        $this->assertStringContainsString('Ref: 1231231', (string) $queryTrip->notes);

        $csv = UploadedFile::fake()->createWithContent(
            'queries.csv',
            "guest_name,email,phone,destination,nights,adults\nKabir Sen,kabir@example.com,9811122233,Goa,4,2\n"
        );
        $this->actingAs($user)->post(route('crm.trips.import-csv'), [
            'csv_file' => $csv,
        ])->assertRedirect(route('crm.trips.index'));

        $this->assertDatabaseHas('trips', ['guest_name' => 'Kabir Sen', 'destination' => 'Goa']);

        // Follow-up (Add Task/Comment), Update Tags, and Cancel Query
        $this->actingAs($user)->post(route('crm.trips.followup.store', $queryTrip), [
            'comment' => 'Call back at 5pm',
            'actionable' => 1,
            'due_at' => now()->addHours(2)->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $this->assertDatabaseHas('tasks', [
            'trip_id' => $queryTrip->id,
            'title' => 'Call back at 5pm',
            'priority' => 'high',
        ]);

        $this->actingAs($user)->post(route('crm.trips.tags.update', $queryTrip), [
            'tags' => ['Hot', 'Flights Booked'],
        ])->assertRedirect();

        $this->assertSame(['Hot', 'Flights Booked'], $queryTrip->fresh()->tags);

        $this->actingAs($user)->get(route('crm.trips.index'))
            ->assertOk()
            ->assertSee('Call back at 5pm')
            ->assertSee('Flights Booked')
            ->assertSee('Add Task/Comment')
            ->assertSee('Edit Tags')
            ->assertSee('Cancel Query');

        $this->actingAs($user)->post(route('crm.trips.cancel', $queryTrip))->assertRedirect();
        $this->assertSame('cancelled', $queryTrip->fresh()->status);
    }
}
