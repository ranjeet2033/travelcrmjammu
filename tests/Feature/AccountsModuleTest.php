<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountsModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_accounts_sidebar_tabs_wizard_transfer_and_merge(): void
    {
        // Visit New Account wizard
        $this->get(route('crm.accounting.accounts.create'))
            ->assertOk()
            ->assertSee('Account Association')
            ->assertSee('Company Account')
            ->assertSee('Employee / User Account')
            ->assertSee('Third Party Account');

        // Create accounts across types
        $this->post(route('crm.accounting.accounts.store'), [
            'name' => 'Self Expense',
            'type' => 'Company Account',
            'association' => 'company',
            'currency' => 'INR',
            'balance' => 16948,
            'tags' => 'Employee',
            'visibility' => 'everyone',
        ])->assertRedirect(route('crm.accounting.accounts'));

        $this->post(route('crm.accounting.accounts.store'), [
            'name' => 'Abc holiday',
            'type' => 'Tour Manager Account',
            'association' => 'employee',
            'currency' => 'INR',
            'balance' => 10000,
            'visibility' => 'accounting',
        ])->assertRedirect(route('crm.accounting.accounts'));

        $this->post(route('crm.accounting.accounts.store'), [
            'name' => 'Duplicate Abc holiday',
            'type' => 'Tour Manager Account',
            'association' => 'employee',
            'currency' => 'INR',
            'balance' => 5000,
        ])->assertRedirect(route('crm.accounting.accounts'));

        // Filter by sidebar tab
        $this->get(route('crm.accounting.accounts', ['tab' => 'Tour Manager Account']))
            ->assertOk()
            ->assertSee('Abc holiday')
            ->assertSee('Showing 1 - 2 of 2 Items');

        $selfExp = Account::where('name', 'Self Expense')->firstOrFail();
        $abc = Account::where('name', 'Abc holiday')->firstOrFail();
        $dup = Account::where('name', 'Duplicate Abc holiday')->firstOrFail();

        // Transfer transaction between Debit & Credit accounts
        $this->post(route('crm.accounting.transactions.transfer'), [
            'debit_account_id' => $selfExp->id,
            'credit_account_id' => $abc->id,
            'amount' => 2000,
            'description' => 'TXN-123212-UPI',
            'reference_no' => 'REF-99',
            'paid_on' => '2026-12-10',
        ])->assertRedirect();

        $this->assertDatabaseHas('accounts', ['id' => $selfExp->id, 'balance' => 14948]);
        $this->assertDatabaseHas('accounts', ['id' => $abc->id, 'balance' => 12000]);
        $this->get(route('crm.accounting.transactions'))->assertOk()->assertSee('10 Dec, 2026');

        // Merge duplicate account into primary
        $this->get(route('crm.accounting.accounts.merge'))
            ->assertOk()
            ->assertSee('Merge Duplicate Accounts');

        $this->post(route('crm.accounting.accounts.merge.store'), [
            'master_id' => $abc->id,
            'duplicate_ids' => [$dup->id],
        ])->assertRedirect(route('crm.accounting.accounts'));

        $this->assertDatabaseMissing('accounts', ['id' => $dup->id]);
        $this->assertDatabaseHas('accounts', ['id' => $abc->id, 'balance' => 17000]);
    }
}
