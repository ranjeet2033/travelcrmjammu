<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuppliersModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_all_supplier_categories_render_and_crud_works(): void
    {
        $categories = [
            'tour_package' => 'crm.suppliers.tour-package',
            'transport' => 'crm.suppliers.transport',
            'activity' => 'crm.suppliers.activity',
            'hotel' => 'crm.suppliers.hotel',
            'visa' => 'crm.suppliers.visa',
        ];

        foreach ($categories as $category => $routeName) {
            $name = ucfirst($category).' Partner Co';

            $this->post(route('crm.suppliers.store'), [
                'name' => $name,
                'category' => $category,
                'contact_person' => 'Anil Sharma',
                'phone' => '9876543210',
                'email' => "{$category}@example.com",
                'city' => 'Jammu',
                'gst_number' => '01ABCDE1234F1Z5',
            ])->assertRedirect();

            $this->get(route($routeName, ['q' => 'Partner', 'status' => 'active']))
                ->assertOk()
                ->assertSee($name)
                ->assertSee('Anil Sharma');
        }

        $supplier = Supplier::where('category', 'hotel')->firstOrFail();

        $this->put(route('crm.suppliers.update', $supplier), [
            'name' => 'Updated Hotel Partner',
            'category' => 'hotel',
            'contact_person' => 'Vikram',
            'city' => 'Srinagar',
            'is_active' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Updated Hotel Partner',
            'city' => 'Srinagar',
        ]);

        $export = $this->get(route('crm.suppliers.export', ['category' => 'hotel']));
        $export->assertOk();
        $this->assertStringContainsString('text/csv', (string) $export->headers->get('Content-Type'));

        $this->delete(route('crm.suppliers.destroy', $supplier))->assertRedirect();
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }
}
