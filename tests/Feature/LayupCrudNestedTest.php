<?php

namespace Tests\Feature;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayupCrudNestedTest extends TestCase
{
    use RefreshDatabase;

    public function test_layup_crud_nested_under_supplier(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();

        $create = $this->actingAs($user)->post(route('suppliers.layups.store', $supplier), [
            'code' => 'L-204-A',
            'name' => 'Standard 3-Ply Wall',
            'description' => 'Standard wall panel',
            'species_grade' => 'Spruce / No. 2',
            'revision' => 'Rev 2',
            'status' => 'active',
        ]);

        $layup = CltLayup::query()->firstOrFail();
        $create->assertRedirect(route('suppliers.layups.show', [$supplier, $layup]));

        $update = $this->actingAs($user)->put(route('suppliers.layups.update', [$supplier, $layup]), [
            'code' => 'L-204-A',
            'name' => 'Standard 3-Ply Wall Updated',
            'description' => 'Updated',
            'species_grade' => 'Spruce / No. 2',
            'revision' => 'Rev 3',
            'status' => 'draft',
        ]);

        $update->assertRedirect(route('suppliers.layups.show', [$supplier, $layup]));
        $this->assertDatabaseHas('clt_layups', ['name' => 'Standard 3-Ply Wall Updated', 'status' => 'draft']);

        $delete = $this->actingAs($user)->delete(route('suppliers.layups.destroy', [$supplier, $layup]));
        $delete->assertRedirect(route('suppliers.show', $supplier));
        $this->assertDatabaseMissing('clt_layups', ['id' => $layup->id]);
    }
}
