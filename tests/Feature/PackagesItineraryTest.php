<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\TransportService;
use App\Models\TravelActivity;
use App\Models\Trip;
use App\Models\TripQuote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackagesItineraryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_package_and_itinerary_builder_create_edit_and_preview(): void
    {
        $trip = Trip::create([
            'trip_code' => 'JG-5001',
            'guest_name' => 'Mr. Vikramaditya Rao',
            'destination' => 'Kashmir',
            'nights' => 3,
            'adults' => 2,
            'children' => 0,
            'status' => 'new_query',
        ]);

        Hotel::create(['name' => 'The Khyber Himalayan Resort', 'city' => 'Gulmarg', 'meal_plan' => 'MAP', 'is_active' => true]);
        TransportService::create(['title' => 'Innova Crysta Kashmir', 'capacity' => 6, 'is_active' => true]);
        TravelActivity::create(['title' => 'Gulmarg Gondola Phase 1', 'duration' => '2 Hours', 'is_active' => true]);

        // Builder renders with hotels, transports, activities
        $this->get(route('crm.trips.quotes.builder', ['trip_id' => $trip->id]))
            ->assertOk()
            ->assertSee('Create Package & Itinerary')
            ->assertSee('The Khyber Himalayan Resort')
            ->assertSee('Innova Crysta Kashmir')
            ->assertSee('Gulmarg Gondola Phase 1');

        // Store Package & Day-by-Day Itinerary
        $this->post(route('crm.trips.quotes.store'), [
            'trip_id' => $trip->id,
            'title' => '3N/4D Kashmir Deluxe Package',
            'total_amount' => 54000,
            'status' => 'sent',
            'inclusions' => "Breakfast & Dinner\nPrivate Innova Cab",
            'exclusions' => 'Airfare',
            'days' => [
                [
                    'title' => 'Arrival in Srinagar & Shikara Ride',
                    'hotel' => 'Vivanta Dal View',
                    'meal_plan' => 'MAP',
                    'transport' => 'Innova Crysta Kashmir',
                    'activity' => 'Dal Lake Shikara',
                    'description' => 'Airport pickup and evening Shikara ride.',
                ],
                [
                    'title' => 'Gulmarg Day Tour',
                    'hotel' => 'The Khyber Himalayan Resort',
                    'meal_plan' => 'MAP',
                    'transport' => 'Innova Crysta Kashmir',
                    'activity' => 'Gulmarg Gondola Phase 1',
                    'description' => 'Full day excursion to Gulmarg.',
                ],
            ],
        ])->assertRedirect(route('crm.trips.quotes'));

        $quote = TripQuote::where('trip_id', $trip->id)->firstOrFail();
        $this->assertCount(2, $quote->itinerary['days']);

        // Edit Itinerary & update
        $this->get(route('crm.trips.quotes.edit-itinerary', $quote))
            ->assertOk()
            ->assertSee('Arrival in Srinagar & Shikara Ride')
            ->assertSee('The Khyber Himalayan Resort');

        $this->put(route('crm.trips.quotes.update-itinerary', $quote), [
            'trip_id' => $trip->id,
            'title' => '3N/4D Kashmir Luxury Package',
            'total_amount' => 62000,
            'status' => 'sent',
            'inclusions' => "Breakfast & Dinner\nPrivate Innova Cab",
            'exclusions' => 'Airfare',
            'days' => [
                [
                    'title' => 'Arrival in Srinagar & Houseboat Stay',
                    'hotel' => 'Vivanta Dal View',
                    'meal_plan' => 'MAP',
                    'transport' => 'Innova Crysta Kashmir',
                    'activity' => 'Dal Lake Shikara',
                    'description' => 'VIP welcome and sunset Shikara.',
                ],
            ],
            'redirect_to_preview' => '1',
        ])->assertRedirect(route('crm.trips.quotes.preview', $quote));

        // Client Proposal Preview
        $this->get(route('crm.trips.quotes.preview', $quote))
            ->assertOk()
            ->assertSee('3N/4D Kashmir Luxury Package')
            ->assertSee('Mr. Vikramaditya Rao')
            ->assertSee('Arrival in Srinagar & Houseboat Stay')
            ->assertSee('62,000')
            ->assertSee('Breakfast & Dinner')
            ->assertSee('Accept Quote');

        // Accept Quote directly from Proposal converts Trip
        $this->post(route('crm.trips.quotes.status', $quote), ['status' => 'accepted'])
            ->assertRedirect();

        $this->assertDatabaseHas('trips', [
            'id' => $trip->id,
            'status' => 'converted',
            'total_amount' => 62000,
        ]);

        // Delete quote
        $this->delete(route('crm.trips.quotes.destroy', $quote))
            ->assertRedirect(route('crm.trips.quotes'));

        $this->assertDatabaseMissing('trip_quotes', ['id' => $quote->id]);
    }
}
