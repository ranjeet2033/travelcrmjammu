<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\HotelPrice;
use App\Models\Payment;
use App\Models\Supplier;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailsPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_trip_supplier_hotel_and_booking_detail_pages_render_and_link_properly(): void
    {
        $supplier = Supplier::create([
            'name' => 'Himalayan Stays',
            'category' => 'hotel',
            'contact_person' => 'Rohan',
            'city' => 'Srinagar',
            'is_active' => true,
        ]);

        $hotel = Hotel::create([
            'supplier_id' => $supplier->id,
            'name' => 'Dal Lake Houseboat',
            'star_rating' => 4,
            'city' => 'Srinagar',
            'is_active' => true,
        ]);

        HotelPrice::create([
            'hotel_id' => $hotel->id,
            'room_type' => 'Luxury Suite',
            'rate' => 7500,
            'currency' => 'INR',
        ]);

        $trip = Trip::create([
            'trip_code' => 'TRP-777',
            'title' => 'Kashmir Retreat',
            'guest_name' => 'Ankit Verma',
            'total_amount' => 45000,
            'received_amount' => 15000,
            'due_amount' => 30000,
            'status' => 'converted',
        ]);

        $booking = Booking::create([
            'trip_id' => $trip->id,
            'supplier_id' => $supplier->id,
            'booking_code' => 'BK-777',
            'type' => 'hotel',
            'title' => 'Dal Lake Houseboat',
            'cost_amount' => 12000,
            'sell_amount' => 15000,
            'status' => 'booked',
        ]);

        Payment::create([
            'trip_id' => $trip->id,
            'direction' => 'incoming',
            'amount' => 15000,
            'currency' => 'INR',
            'status' => 'paid',
            'paid_at' => now(),
            'reference_no' => 'REF-777',
        ]);

        $this->get(route('crm.trips.show', $trip))
            ->assertOk()
            ->assertSee('Ankit Verma')
            ->assertSee('BK-777')
            ->assertSee('REF-777');

        $this->get(route('crm.suppliers.show', $supplier))
            ->assertOk()
            ->assertSee('Himalayan Stays')
            ->assertSee('Dal Lake Houseboat')
            ->assertSee('BK-777');

        $this->get(route('crm.services.hotels.show', $hotel))
            ->assertOk()
            ->assertSee('Dal Lake Houseboat')
            ->assertSee('Luxury Suite')
            ->assertSee('Himalayan Stays');

        $this->get(route('crm.bookings.show', $booking))
            ->assertOk()
            ->assertSee('BK-777')
            ->assertSee('TRP-777')
            ->assertSee('Himalayan Stays');
    }
}
