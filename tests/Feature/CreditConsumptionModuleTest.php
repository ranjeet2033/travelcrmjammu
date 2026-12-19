<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreditConsumptionModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_all_six_credit_consumption_tabs_render_and_log_usage(): void
    {
        // Log Mail Parsing usage
        $this->post(route('crm.accounting.credit-consumption.store'), [
            'type' => 'mail_parsing',
            'title' => 'Room Enquiry',
            'from' => 'Pratyush Bhatnagar',
            'mailbox' => 'leadstacmecorp@gmail.com',
            'status' => 'Quotation Request',
            'classification' => 'Quotation Request',
            'credits' => 0.19,
        ])->assertRedirect();

        // Log Email Send usage
        $this->post(route('crm.accounting.credit-consumption.store'), [
            'type' => 'email_send',
            'title' => 'SEM-91296 | 25 Dec, 2026 | 4N/5D',
            'mailbox' => 'leadstacmecorp@gmail.com',
            'status' => 'Sent',
            'credits' => 0.20,
        ])->assertRedirect();

        // Top up wallet
        $this->post(route('crm.accounting.credit-consumption.topup'), [
            'amount' => 50,
        ])->assertRedirect();

        $this->get(route('crm.accounting.credit-consumption', ['tab' => 'all']))
            ->assertOk()
            ->assertSee('Credit Consumption')
            ->assertSee('Room Enquiry')
            ->assertSee('SEM-91296');

        $this->get(route('crm.accounting.credit-consumption', ['tab' => 'mail_parsing', 'q' => 'Room']))
            ->assertOk()
            ->assertSee('Mail Parsing Usage')
            ->assertSee('Pratyush Bhatnagar')
            ->assertSee('Smart Skip');

        $this->get(route('crm.accounting.credit-consumption', ['tab' => 'email_send']))
            ->assertOk()
            ->assertSee('Email Send')
            ->assertSee('Emails Sent');

        $this->get(route('crm.accounting.credit-consumption', ['tab' => 'ai_agent']))
            ->assertOk()
            ->assertSee('No results matched your search.');

        $this->get(route('crm.accounting.credit-consumption', ['tab' => 'trip_quote_parsing']))
            ->assertOk()
            ->assertSee('Trip Quote Parsing Usage')
            ->assertSee('Total Parsed');

        $this->get(route('crm.accounting.credit-consumption', ['tab' => 'ai_itinerary_builder']))
            ->assertOk()
            ->assertSee('AI Itinerary Builder Usage')
            ->assertSee('Only Itinerary Build');
    }
}
