<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountingModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['name' => 'Rajesh Saini']);
        $this->actingAs($this->user);
    }

    public function test_incoming_payments_tabs_log_verify_comment_and_export(): void
    {
        $account = Account::create([
            'name' => 'ICIC - 1234',
            'type' => 'bank',
            'currency' => 'INR',
            'balance' => 10000,
            'is_active' => true,
        ]);

        $trip = Trip::create([
            'trip_code' => '90577',
            'title' => 'SKD Tour',
            'guest_name' => 'Mr. dilip sir',
            'reference_id' => '90577',
            'customer_name' => 'Mr. dilip sir',
            'destination' => 'SKD',
            'source' => 'Direct Call',
            'total_amount' => 62300,
            'received_amount' => 0,
            'due_amount' => 62300,
            'status' => 'converted',
        ]);

        $payment = Payment::create([
            'trip_id' => $trip->id,
            'account_id' => $account->id,
            'direction' => 'incoming',
            'amount' => 49840,
            'currency' => 'INR',
            'status' => 'due',
            'due_date' => now()->addDay(),
        ]);

        // Upcoming tab shows the due payment (also verify /crm/payments/incoming alias)
        $this->get('/crm/payments/incoming')
            ->assertOk()
            ->assertSee('Incoming Payments');

        $this->get(route('crm.accounting.incoming-payments', ['tab' => 'upcoming']))
            ->assertOk()
            ->assertSee('Incoming Payments')
            ->assertSee('90577 - Mr. dilip sir')
            ->assertSee('name="proof_file"', false)
            ->assertSee('49,840')
            ->assertSee('Log Payment');

        // Add comment
        $this->post(route('crm.accounting.payments.comment', $payment), [
            'notes' => 'Follow up on NEFT',
        ])->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'notes' => 'Follow up on NEFT',
        ]);

        // Log payment
        $this->post(route('crm.accounting.payments.log', $payment), [
            'account_id' => $account->id,
            'paid_amount' => 49840,
            'reference_no' => 'ERT12345',
        ])->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'paid',
            'reference_no' => 'ERT12345',
            'is_verified' => false,
        ]);

        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'balance' => 59840,
        ]);

        $this->assertDatabaseHas('trips', [
            'id' => $trip->id,
            'received_amount' => 49840,
        ]);

        $this->assertDatabaseHas('transactions', [
            'account_id' => $account->id,
            'type' => 'credit',
            'amount' => 49840,
            'reference_no' => 'ERT12345',
        ]);

        $this->post(route('crm.accounting.payments.log', $payment), [
            'paid_amount' => 49840,
        ])->assertRedirect();
        $this->assertSame(1, Transaction::where('account_id', $account->id)->count());
        $this->assertSame('59840.00', $account->fresh()->balance);

        // Paid tab shows Verify button before verification
        $this->get(route('crm.accounting.incoming-payments', ['tab' => 'paid']))
            ->assertOk()
            ->assertSee('Ref: ERT12345')
            ->assertSee('Verify');

        // Verify payment
        $this->post(route('crm.accounting.payments.verify', $payment))
            ->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'is_verified' => true,
            'verified_by' => 'Rajesh Saini',
        ]);

        // Paid tab shows Verified by Rajesh Saini
        $this->get(route('crm.accounting.incoming-payments', ['tab' => 'paid']))
            ->assertOk()
            ->assertSee('Verified')
            ->assertSee('by Rajesh Saini');

        // CSV Export
        $export = $this->get(route('crm.accounting.payments.export', ['direction' => 'incoming']));
        $export->assertOk();
        $this->assertStringContainsString('text/csv', (string) $export->headers->get('Content-Type'));
    }

    public function test_outgoing_payments_store_and_render(): void
    {
        $account = Account::create([
            'name' => 'HDFC Ops',
            'type' => 'bank',
            'currency' => 'INR',
            'balance' => 50000,
            'is_active' => true,
        ]);

        $this->post(route('crm.accounting.payments.store'), [
            'direction' => 'outgoing',
            'account_id' => $account->id,
            'amount' => 12000,
            'due_date' => now()->format('Y-m-d'),
            'status' => 'due',
            'notes' => 'Hotel advance',
        ])->assertRedirect();

        $this->get(route('crm.accounting.outgoing-payments'))
            ->assertOk()
            ->assertSee('Outgoing Payments')
            ->assertSee('12,000');

        $this->post(route('crm.accounting.payments.store'), [
            'direction' => 'outgoing',
            'account_id' => $account->id,
            'amount' => 300,
            'status' => 'paid',
            'reference_no' => 'HOTEL-ADVANCE',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', ['reference_no' => 'HOTEL-ADVANCE', 'status' => 'paid']);
        $this->assertDatabaseHas('transactions', ['reference_no' => 'HOTEL-ADVANCE', 'type' => 'debit']);
        $this->assertSame('49700.00', $account->fresh()->balance);
    }

    public function test_accounts_crud_transactions_and_credit_consumption(): void
    {
        // Create account
        $this->post(route('crm.accounting.accounts.store'), [
            'name' => 'Axis Bank',
            'type' => 'bank',
            'currency' => 'INR',
            'balance' => 25000,
            'account_number' => 'AX9988',
        ])->assertRedirect();

        $account = Account::where('name', 'Axis Bank')->firstOrFail();

        // Update account
        $this->put(route('crm.accounting.accounts.update', $account), [
            'name' => 'Axis Corporate',
            'type' => 'bank',
            'currency' => 'INR',
            'balance' => 30000,
            'account_number' => 'AX9988',
            'is_active' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'name' => 'Axis Corporate',
            'balance' => 30000,
        ]);

        // Store transaction (debit)
        $this->post(route('crm.accounting.transactions.store'), [
            'account_id' => $account->id,
            'type' => 'debit',
            'amount' => 5000,
            'description' => 'Vendor settlement',
            'reference_no' => 'TXN-500',
        ])->assertRedirect();

        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'balance' => 25000,
        ]);

        $this->get(route('crm.accounting.transactions'))
            ->assertOk()
            ->assertSee('Vendor settlement')
            ->assertSee('TXN-500');

        $this->get(route('crm.accounting.credit-consumption'))
            ->assertOk()
            ->assertSee('Credit Consumption')
            ->assertSee('Wallet Credits');

        // Delete account
        $this->delete(route('crm.accounting.accounts.destroy', $account))
            ->assertRedirect();

        $this->assertDatabaseMissing('accounts', ['id' => $account->id]);
    }
}
