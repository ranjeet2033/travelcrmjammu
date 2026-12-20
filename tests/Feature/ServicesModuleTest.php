<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Hotel;
use App\Models\HotelPrice;
use App\Models\OrganizationItem;
use App\Models\Supplier;
use App\Models\TransportService;
use App\Models\TransportServicePrice;
use App\Models\TravelActivity;
use App\Models\TravelActivityPrice;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServicesModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_hotels_and_hotel_prices_crud(): void
    {
        $destination = Destination::create([
            'name' => 'Kashmir',
            'short_name' => 'KSH',
            'currency' => 'INR',
            'country' => 'India',
        ]);

        $supplier = Supplier::create([
            'name' => 'Valley Hotels Group',
            'category' => 'hotel',
            'is_active' => true,
        ]);

        // Both named route and /screens/hotels.html must populate Destination and Supplier dropdowns
        foreach ([route('crm.services.hotels'), '/screens/hotels.html'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Kashmir')
                ->assertSee('Valley Hotels Group');
        }

        $this->post(route('crm.services.hotels.store'), [
            'name' => 'Grand Gulmarg Resort',
            'destination_id' => $destination->id,
            'supplier_id' => $supplier->id,
            'star_rating' => 5,
            'city' => 'Gulmarg',
            'meal_plan' => 'MAP',
        ])->assertRedirect();

        $hotel = Hotel::where('name', 'Grand Gulmarg Resort')->firstOrFail();

        $this->get(route('crm.services.hotels', ['q' => 'Gulmarg']))
            ->assertOk()
            ->assertSee('Grand Gulmarg Resort');

        $this->put(route('crm.services.hotels.update', $hotel), [
            'name' => 'Grand Gulmarg Palace',
            'star_rating' => 5,
            'city' => 'Gulmarg',
            'is_active' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('hotels', ['id' => $hotel->id, 'name' => 'Grand Gulmarg Palace']);

        $this->post(route('crm.services.hotel-prices.store'), [
            'hotel_id' => $hotel->id,
            'room_type' => 'Deluxe Valley View',
            'meal_plan' => 'MAP',
            'rate' => 8500,
            'extra_bed_rate' => 2000,
            'currency' => 'INR',
        ])->assertRedirect();

        $price = HotelPrice::where('hotel_id', $hotel->id)->firstOrFail();

        $this->get(route('crm.services.hotel-prices'))
            ->assertOk()
            ->assertSee('Deluxe Valley View')
            ->assertSee('8,500.00');

        $this->put(route('crm.services.hotel-prices.update', $price), [
            'hotel_id' => $hotel->id,
            'room_type' => 'Royal Suite',
            'rate' => 12000,
            'currency' => 'INR',
        ])->assertRedirect();

        $this->delete(route('crm.services.hotel-prices.destroy', $price))->assertRedirect();
        $this->delete(route('crm.services.hotels.destroy', $hotel))->assertRedirect();
        $this->assertDatabaseMissing('hotels', ['id' => $hotel->id]);
    }

    public function test_transport_and_activities_crud(): void
    {
        $this->post(route('crm.services.transport.store'), [
            'title' => 'Innova Crysta Kashmir',
            'capacity' => 6,
        ])->assertRedirect();

        $transport = TransportService::where('title', 'Innova Crysta Kashmir')->firstOrFail();

        $this->get(route('crm.services.transport'))
            ->assertOk()
            ->assertSee('Innova Crysta Kashmir');

        $this->post(route('crm.services.transport-prices.store'), [
            'transport_service_id' => $transport->id,
            'rate' => 4500,
            'currency' => 'INR',
            'notes' => 'Per day rate',
        ])->assertRedirect();

        $tp = TransportServicePrice::where('transport_service_id', $transport->id)->firstOrFail();
        $this->get(route('crm.services.transport-prices'))->assertOk()->assertSee('4,500.00');
        $this->delete(route('crm.services.transport-prices.destroy', $tp))->assertRedirect();
        $this->delete(route('crm.services.transport.destroy', $transport))->assertRedirect();

        $this->post(route('crm.services.activities.store'), [
            'title' => 'Gondola Phase 1',
            'duration' => '2 Hours',
        ])->assertRedirect();

        $activity = TravelActivity::where('title', 'Gondola Phase 1')->firstOrFail();
        $this->get(route('crm.services.activities'))->assertOk()->assertSee('Gondola Phase 1');

        $this->post(route('crm.services.activity-prices.store'), [
            'travel_activity_id' => $activity->id,
            'adult_rate' => 950,
            'child_rate' => 700,
            'currency' => 'INR',
        ])->assertRedirect();

        $ap = TravelActivityPrice::where('travel_activity_id', $activity->id)->firstOrFail();
        $this->get(route('crm.services.activity-prices'))->assertOk()->assertSee('950.00');
        $this->delete(route('crm.services.activity-prices.destroy', $ap))->assertRedirect();
        $this->delete(route('crm.services.activities.destroy', $activity))->assertRedirect();
    }

    public function test_data_drive_and_visa_crud(): void
    {
        Storage::fake('public');

        $this->post(route('crm.services.data-drive.store'), [
            'title' => 'Kashmir Winter Brochure',
            'folder' => 'Brochures',
            'file' => UploadedFile::fake()->create('brochure.pdf', 100),
        ])->assertRedirect();

        $item = OrganizationItem::where('module', 'data_drive')->where('title', 'Kashmir Winter Brochure')->firstOrFail();

        $this->get(route('crm.services.data-drive'))
            ->assertOk()
            ->assertSee('Kashmir Winter Brochure');

        $this->get(route('crm.services.data-drive.download', $item))->assertOk();
        $this->delete(route('crm.services.data-drive.destroy', $item))->assertRedirect();
        $this->assertDatabaseMissing('organization_items', ['id' => $item->id]);

        $this->post(route('crm.services.visa.store'), [
            'country' => 'UAE',
            'visa_type' => '30 Days Tourist',
            'processing_days' => 5,
            'validity' => '60 Days',
            'rate' => 6500,
            'currency' => 'INR',
        ])->assertRedirect();

        $visa = Visa::where('country', 'UAE')->firstOrFail();
        $this->get(route('crm.services.visa'))->assertOk()->assertSee('UAE')->assertSee('30 Days Tourist');

        $this->put(route('crm.services.visa.update', $visa), [
            'country' => 'UAE',
            'visa_type' => '60 Days Tourist',
            'processing_days' => 5,
            'rate' => 9500,
            'currency' => 'INR',
            'is_active' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('visas', ['id' => $visa->id, 'visa_type' => '60 Days Tourist']);
        $this->delete(route('crm.services.visa.destroy', $visa))->assertRedirect();
    }
}
