<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Booking;
use App\Models\CabType;
use App\Models\CrmNotification;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\HotelPrice;
use App\Models\MailMessage;
use App\Models\Organization;
use App\Models\Payment;
use App\Models\Supplier;
use App\Models\Task;
use App\Models\Team;
use App\Models\Transaction;
use App\Models\TransportService;
use App\Models\TransportServicePrice;
use App\Models\TravelActivity;
use App\Models\TravelActivityPrice;
use App\Models\Trip;
use App\Models\TripQuote;
use App\Models\TripSource;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TravelCrmDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_crm_tables_exist_after_migration(): void
    {
        $tables = [
            'organizations',
            'teams',
            'destinations',
            'trip_sources',
            'currencies',
            'tax_types',
            'cab_types',
            'tags',
            'document_types',
            'templates',
            'release_notes',
            'suppliers',
            'trips',
            'trip_quotes',
            'trip_plan_requests',
            'hotels',
            'hotel_prices',
            'transport_services',
            'transport_service_prices',
            'travel_activities',
            'travel_activity_prices',
            'visas',
            'bookings',
            'accounts',
            'payments',
            'transactions',
            'tasks',
            'crm_notifications',
            'mail_messages',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table: {$table}");
        }
    }

    public function test_core_crm_models_and_relationships_work(): void
    {
        $user = User::factory()->create();
        $org = Organization::create(['name' => 'Jammu Travel CRM']);
        $team = Team::create(['organization_id' => $org->id, 'name' => 'Sales']);
        $destination = Destination::create(['name' => 'Kashmir', 'region' => 'North']);
        $source = TripSource::create(['name' => 'Direct Call', 'channel' => 'phone']);
        $cabType = CabType::create(['name' => 'Innova Crysta', 'seating_capacity' => 6]);
        $supplier = Supplier::create(['name' => 'Alpine Travels', 'category' => 'hotel', 'destination_id' => $destination->id]);

        $hotel = Hotel::create(['name' => 'Grand Palace', 'supplier_id' => $supplier->id, 'destination_id' => $destination->id]);
        HotelPrice::create(['hotel_id' => $hotel->id, 'room_type' => 'Deluxe', 'rate' => 4500]);

        $transport = TransportService::create(['title' => 'Srinagar Airport Transfer', 'supplier_id' => $supplier->id, 'destination_id' => $destination->id, 'cab_type_id' => $cabType->id]);
        TransportServicePrice::create(['transport_service_id' => $transport->id, 'rate' => 1800]);

        $activity = TravelActivity::create(['title' => 'Gondola Ride', 'supplier_id' => $supplier->id, 'destination_id' => $destination->id]);
        TravelActivityPrice::create(['travel_activity_id' => $activity->id, 'adult_rate' => 1500]);

        $visa = Visa::create(['supplier_id' => $supplier->id, 'country' => 'UAE', 'visa_type' => 'Tourist', 'rate' => 6500]);

        $trip = Trip::create([
            'trip_code' => '99001',
            'guest_name' => 'Amit Sharma',
            'destination' => 'Kashmir',
            'destination_id' => $destination->id,
            'trip_source_id' => $source->id,
            'assigned_user_id' => $user->id,
            'total_amount' => 50000,
            'received_amount' => 25000,
            'due_amount' => 25000,
        ]);

        TripQuote::create(['trip_id' => $trip->id, 'quote_code' => 'Q-1001', 'total_amount' => 50000]);
        $account = Account::create(['name' => 'Main Bank', 'type' => 'bank', 'balance' => 100000]);
        Booking::create(['trip_id' => $trip->id, 'supplier_id' => $supplier->id, 'hotel_id' => $hotel->id, 'type' => 'hotel', 'amount' => 18000]);
        Payment::create(['trip_id' => $trip->id, 'account_id' => $account->id, 'direction' => 'incoming', 'amount' => 25000]);
        Transaction::create(['account_id' => $account->id, 'trip_id' => $trip->id, 'type' => 'credit', 'amount' => 25000]);
        Task::create(['trip_id' => $trip->id, 'assigned_user_id' => $user->id, 'title' => 'Follow up guest']);
        CrmNotification::create(['user_id' => $user->id, 'trip_id' => $trip->id, 'title' => 'New Trip']);
        MailMessage::create(['trip_id' => $trip->id, 'user_id' => $user->id, 'subject' => 'Quote Sent']);

        $this->assertSame($org->id, $team->organization->id);
        $this->assertCount(1, $trip->quotes);
        $this->assertCount(1, $trip->bookings);
        $this->assertCount(1, $trip->payments);
        $this->assertCount(1, $trip->tasks);
        $this->assertCount(1, $trip->mailMessages);
        $this->assertCount(1, $hotel->prices);
        $this->assertCount(1, $transport->prices);
        $this->assertCount(1, $activity->prices);
        $this->assertSame('UAE', $visa->country);
        $this->assertCount(1, $account->transactions);
    }
}
