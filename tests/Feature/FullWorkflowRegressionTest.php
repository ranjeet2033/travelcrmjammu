<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\OrganizationItem;
use App\Models\Payment;
use App\Models\Supplier;
use App\Models\Task;
use App\Models\Trip;
use App\Models\TripQuote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FullWorkflowRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_staff_full_tourist_to_payment_workflow_and_balance_integrity(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create([
            'name' => 'Admin Tester',
            'email' => 'admin.e2e@example.com',
            'role' => 'Admin',
        ]);

        $staff = User::factory()->create([
            'name' => 'Staff Tester',
            'email' => 'staff.e2e@example.com',
            'role' => 'Staff',
        ]);

        // 1. Seed Destination, Supplier, Hotel, and Accounts as Admin
        $this->actingAs($admin);

        $this->post(route('crm.organization.destinations.store'), [
            'name' => 'Gulmarg',
            'short_name' => 'GUL',
            'currency' => 'INR',
        ])->assertRedirect();

        $destination = Destination::where('name', 'Gulmarg')->firstOrFail();

        $this->post(route('crm.suppliers.store'), [
            'name' => 'Snow Peak Resorts',
            'category' => 'hotel',
            'contact_person' => 'Bilal',
            'phone' => '9900112233',
            'city' => 'Gulmarg',
        ])->assertRedirect();

        $supplier = Supplier::where('name', 'Snow Peak Resorts')->firstOrFail();

        $this->post(route('crm.services.hotels.store'), [
            'name' => 'Khyber Himalayan Resort',
            'destination_id' => $destination->id,
            'supplier_id' => $supplier->id,
            'star_rating' => 5,
            'city' => 'Gulmarg',
            'meal_plan' => 'MAP',
        ])->assertRedirect();

        $hotel = Hotel::where('name', 'Khyber Himalayan Resort')->firstOrFail();

        $bankAcc = Account::create([
            'name' => 'Main HDFC Bank',
            'type' => 'Company Account',
            'currency' => 'INR',
            'balance' => 100000,
            'is_active' => true,
        ]);

        $opsAcc = Account::create([
            'name' => 'Ops Cash Account',
            'type' => 'Cash Payment',
            'currency' => 'INR',
            'balance' => 25000,
            'is_active' => true,
        ]);

        // 2. Staff creates Tourist Profile, tests validation error retention, then creates Trip
        $this->actingAs($staff);

        $this->post(route('crm.organization.tourists.store'), [
            'name' => 'Rohan Malhotra',
            'phone' => '9811223344',
            'email' => 'rohan.tourist@example.com',
            'city' => 'Delhi',
        ])->assertRedirect();

        // Validation error (missing guest_name) must preserve old input
        $this->from(route('crm.trips.create'))
            ->post(route('crm.trips.store'), [
                'guest_name' => '',
                'destination' => 'Gulmarg',
                'extra_phones' => ['9811223355'],
                'child_ages' => [7],
                'nights' => 4,
            ])
            ->assertRedirect(route('crm.trips.create'))
            ->assertSessionHasErrors('guest_name')
            ->assertSessionHasInput('extra_phones', ['9811223355'])
            ->assertSessionHasInput('child_ages', [7]);

        // Submit valid Trip Enquiry
        $this->post(route('crm.trips.store'), [
            'salutation' => 'Mr.',
            'guest_name' => 'Rohan Malhotra',
            'phone' => '9811223344',
            'extra_phones' => ['9811223355'],
            'email' => 'rohan.tourist@example.com',
            'destination' => 'Gulmarg',
            'start_date' => now()->addDays(15)->format('Y-m-d'),
            'nights' => 4,
            'adults' => 2,
            'children' => 1,
            'child_ages' => [7],
            'tags' => ['VIP', 'Honeymoon'],
            'notes' => 'Mountain view room requested',
        ])->assertRedirect();

        $trip = Trip::where('guest_name', 'Mr. Rohan Malhotra')->firstOrFail();
        $this->assertStringContainsString('9811223355', (string) $trip->notes);

        // 3. Create Quote and Accept & Convert
        $this->post(route('crm.trips.quotes.store'), [
            'trip_id' => $trip->id,
            'title' => '4N/5D Gulmarg Luxury Package',
            'total_amount' => 80000,
        ])->assertRedirect();

        $quote = TripQuote::where('trip_id', $trip->id)->firstOrFail();

        $this->post(route('crm.trips.quotes.status', $quote), [
            'status' => 'accepted',
        ])->assertRedirect();

        $trip->refresh();
        $this->assertSame('converted', $trip->status);
        $this->assertEquals(80000.0, (float) $trip->total_amount);

        // 4. Create Hotel Booking & update Confirmation No + Voucher Status
        $this->post(route('crm.bookings.store'), [
            'trip_id' => $trip->id,
            'hotel_id' => $hotel->id,
            'supplier_id' => $supplier->id,
            'type' => 'hotel',
            'service_name' => $hotel->name,
            'check_in_date' => now()->addDays(15)->format('Y-m-d'),
            'nights' => 4,
            'status' => 'booked',
            'voucher_status' => 'pending',
            'amount' => 52000,
        ])->assertRedirect();

        $booking = Booking::where('trip_id', $trip->id)->firstOrFail();

        $this->put(route('crm.bookings.update', $booking), [
            'confirmation_no' => 'CNF-GUL-901',
            'status' => 'booked',
            'voucher_status' => 'sent',
            'amount' => 52000,
        ])->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'confirmation_no' => 'CNF-GUL-901',
            'voucher_status' => 'sent',
        ]);

        // 5. Schedule Incoming Payment, Log with Proof, and test Duplicate Submit Idempotency
        $this->post(route('crm.accounting.payments.store'), [
            'trip_id' => $trip->id,
            'account_id' => $bankAcc->id,
            'direction' => 'incoming',
            'amount' => 30000,
            'due_date' => now()->format('Y-m-d'),
            'status' => 'due',
        ])->assertRedirect();

        $incoming = Payment::where('trip_id', $trip->id)->where('direction', 'incoming')->firstOrFail();

        $this->post(route('crm.accounting.payments.log', $incoming), [
            'account_id' => $bankAcc->id,
            'paid_amount' => 30000,
            'reference_no' => 'UTR-E2E-001',
            'proof' => UploadedFile::fake()->create('receipt.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $bankAcc->refresh();
        $trip->refresh();
        $this->assertEquals(130000.0, (float) $bankAcc->balance);
        $this->assertEquals(30000.0, (float) $trip->received_amount);
        $this->assertEquals(50000.0, (float) $trip->due_amount);

        // Duplicate submit on already-paid payment MUST NOT change balances again
        $this->post(route('crm.accounting.payments.log', $incoming), [
            'account_id' => $bankAcc->id,
            'paid_amount' => 30000,
            'reference_no' => 'UTR-E2E-001',
        ])->assertRedirect();

        $bankAcc->refresh();
        $trip->refresh();
        $this->assertEquals(130000.0, (float) $bankAcc->balance);
        $this->assertEquals(30000.0, (float) $trip->received_amount);
        $this->assertEquals(50000.0, (float) $trip->due_amount);

        // 6. Outgoing payment & Account transfer
        $this->post(route('crm.accounting.payments.store'), [
            'trip_id' => $trip->id,
            'supplier_id' => $supplier->id,
            'account_id' => $opsAcc->id,
            'direction' => 'outgoing',
            'amount' => 15000,
            'due_date' => now()->format('Y-m-d'),
            'status' => 'due',
        ])->assertRedirect();

        $outgoing = Payment::where('trip_id', $trip->id)->where('direction', 'outgoing')->firstOrFail();

        $this->post(route('crm.accounting.payments.log', $outgoing), [
            'account_id' => $opsAcc->id,
            'paid_amount' => 15000,
            'reference_no' => 'SUP-PAY-01',
        ])->assertRedirect();

        $opsAcc->refresh();
        $this->assertEquals(10000.0, (float) $opsAcc->balance);

        $this->post(route('crm.accounting.transactions.transfer'), [
            'debit_account_id' => $bankAcc->id,
            'credit_account_id' => $opsAcc->id,
            'amount' => 5000,
            'description' => 'Ops float topup',
        ])->assertRedirect();

        $bankAcc->refresh();
        $opsAcc->refresh();
        $this->assertEquals(125000.0, (float) $bankAcc->balance);
        $this->assertEquals(15000.0, (float) $opsAcc->balance);

        // 7. Follow-up Task & Unchecked Integration Checkbox
        $this->post(route('crm.tasks.store'), [
            'title' => 'Confirm airport pickup',
            'trip_id' => $trip->id,
            'priority' => 'high',
            'status' => 'pending',
        ])->assertRedirect();

        $task = Task::where('title', 'Confirm airport pickup')->firstOrFail();
        $this->assertSame($trip->id, $task->trip_id);

        $integration = OrganizationItem::create([
            'module' => 'integrations',
            'title' => 'Test Webhook',
            'code' => 'webhook',
            'is_active' => true,
        ]);

        // Unchecked checkbox (explicit 0 from hidden input) must persist as false
        $this->put(route('crm.organization.integrations.update', $integration), [
            'title' => 'Test Webhook',
            'is_active' => '0',
        ])->assertRedirect();

        $this->assertDatabaseHas('organization_items', [
            'id' => $integration->id,
            'is_active' => false,
        ]);
    }
}
