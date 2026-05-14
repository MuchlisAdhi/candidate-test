<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_supplier_crud_flow(): void
    {
        $user = User::factory()->create();

        $create = $this->actingAs($user)->post(route('suppliers.store'), [
            'name' => 'Nordic Structures Inc.',
            'code' => 'SUP-TEST-001',
            'primary_contact' => 'engineering@nordic.ca',
            'location' => 'Montreal, QC, Canada',
            'material_certifications' => 'SPF No. 1/2',
            'last_audit_date' => '2023-10-12',
            'status' => 'active',
        ]);

        $supplier = Supplier::query()->firstOrFail();

        $create->assertRedirect(route('suppliers.show', $supplier));
        $this->assertDatabaseHas('suppliers', ['name' => 'Nordic Structures Inc.']);

        $show = $this->actingAs($user)->get(route('suppliers.show', $supplier));
        $show->assertOk()->assertSee('Nordic Structures Inc.');

        $update = $this->actingAs($user)->put(route('suppliers.update', $supplier), [
            'name' => 'Nordic Structures Updated',
            'code' => 'SUP-TEST-001',
            'primary_contact' => 'engineering@nordic.ca',
            'location' => 'Montreal, QC, Canada',
            'material_certifications' => 'SPF No. 1/2',
            'last_audit_date' => '2024-01-01',
            'status' => 'active',
        ]);

        $update->assertRedirect(route('suppliers.show', $supplier));
        $this->assertDatabaseHas('suppliers', ['name' => 'Nordic Structures Updated']);

        $delete = $this->actingAs($user)->delete(route('suppliers.destroy', $supplier));
        $delete->assertRedirect(route('suppliers.index'));
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    public function test_suppliers_index_uses_five_items_per_page(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 7; $i++) {
            Supplier::factory()->create([
                'name' => "Supplier {$i}",
            ]);
        }

        $pageOne = $this->actingAs($user)->get(route('suppliers.index'));
        $pageOne->assertOk();
        $pageOne->assertSee('Supplier 7');
        $pageOne->assertSee('Supplier 3');
        $pageOne->assertDontSee('Supplier 2');
        $pageOne->assertDontSee('Supplier 1');

        $pageTwo = $this->actingAs($user)->get(route('suppliers.index', ['page' => 2]));
        $pageTwo->assertOk();
        $pageTwo->assertSee('Supplier 2');
        $pageTwo->assertSee('Supplier 1');
        $pageTwo->assertDontSee('Supplier 7');
    }
}
