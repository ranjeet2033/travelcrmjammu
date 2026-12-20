<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_hotel_bookings_list_calendar_crud_and_diffs_work(): void
    {
        $user = User::factory()->create(['name' => 'Niharika']);
        $trip = Trip::create([
            'trip_code' => 'SEM-91356',
            'guest_name' => 'Mr. Mukunda',
            'destination' => 'GJ',
            'status' => 'in_progress',
            'start_date' => now()->addDays(2)->toDateString(),
            'nights' => 4,
            'adults' => 4,
            'total_amount' => 83160,
            'assigned_user_id' => $user->id,
        ]);

        // Store Hotel Booking
        $this->actingAs($user)->post(route('crm.bookings.store'), [
            'type' => 'hotel',
            'trip_id' => $trip->id,
            'service_name' => 'Four Points by Sheraton',
            'check_in_date' => now()->addDays(2)->toDateString(),
            'nights' => 2,
            'status' => 'initialized',
            'voucher_status' => 'pending',
            'amount' => 25000,
        ])->assertRedirect();

        $booking = Booking::where('service_name', 'Four Points by Sheraton')->firstOrFail();

        // List view renders grouped trip & hotel
        $this->actingAs($user)->get(route('crm.bookings.hotels', ['tab' => 'new']))
            ->assertOk()
            ->assertSee('Mr. Mukunda')
            ->assertSee('Four Points by Sheraton')
            ->assertSee('0 / 1 Booked');

        // Calendar view renders 12-day grid
        $this->actingAs($user)->get(route('crm.bookings.hotels', ['view' => 'calendar']))
            ->assertOk()
            ->assertSee('Four Points by Sheraton')
            ->assertSee('List');

        // Update booking status -> booked & voucher sent
        $this->actingAs($user)->put(route('crm.bookings.update', $booking), [
            'status' => 'booked',
            'voucher_status' => 'sent',
            'confirmation_no' => 'HOTEL-123',
            'amount' => 26000,
        ])->assertRedirect();

        $this->assertSame('booked', $booking->fresh()->status);
        $this->assertSame('sent', $booking->fresh()->voucher_status);
        $this->get(route('crm.bookings.show', $booking))->assertOk()
            ->assertSee('HOTEL-123')->assertSee('Four Points by Sheraton')->assertSee('26,000.00');

        $this->actingAs($user)->get(route('crm.bookings.hotels', ['tab' => 'booked']))
            ->assertOk()
            ->assertSee('1 / 1 Booked')
            ->assertSee('1 / 1 Voucher Sent');

        // Operational, Check-In/Out, Visa, and Diffs
        $this->actingAs($user)->get(route('crm.bookings.check-in-outs'))->assertOk()->assertSee('Four Points by Sheraton');
        $this->actingAs($user)->get(route('crm.bookings.operational'))->assertOk();
        $this->actingAs($user)->get(route('crm.bookings.visa'))->assertOk();
        $this->actingAs($user)->get(route('crm.trips.quote-bookings-diff', ['tab' => 'all']))
            ->assertOk()
            ->assertSee('SEM-91356')
            ->assertSee('Diff');

        // Delete booking
        $this->actingAs($user)->delete(route('crm.bookings.destroy', $booking))->assertRedirect();
        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }
}
