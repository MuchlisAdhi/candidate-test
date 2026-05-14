<?php

namespace Tests\Feature;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayerCrudNestedTest extends TestCase
{
    use RefreshDatabase;

    public function test_layer_crud_nested_under_layup(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Layup A',
        ]);

        $create = $this->actingAs($user)->post(route('suppliers.layups.layers.store', [$supplier, $layup]), [
            'layer_order' => 1,
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
            'grade' => 'C24',
            'species' => 'Spruce',
        ]);

        $layer = CltLayer::query()->firstOrFail();
        $create->assertRedirect(route('suppliers.layups.show', [$supplier, $layup]));

        $update = $this->actingAs($user)->put(route('suppliers.layups.layers.update', [$supplier, $layup, $layer]), [
            'layer_order' => 1,
            'thickness' => 35,
            'width' => 1200,
            'angle' => 90,
            'grade' => 'C16',
            'species' => 'Spruce',
        ]);

        $update->assertRedirect(route('suppliers.layups.show', [$supplier, $layup]));
        $this->assertDatabaseHas('clt_layers', ['id' => $layer->id, 'thickness' => 35, 'angle' => 90]);

        $delete = $this->actingAs($user)->delete(route('suppliers.layups.layers.destroy', [$supplier, $layup, $layer]));
        $delete->assertRedirect(route('suppliers.layups.show', [$supplier, $layup]));
        $this->assertDatabaseMissing('clt_layers', ['id' => $layer->id]);
    }

    public function test_layers_can_be_reordered_with_dragdrop_endpoint(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Layup Reorder',
        ]);

        $first = CltLayer::factory()->create([
            'layup_id' => $layup->id,
            'layer_order' => 1,
        ]);
        $second = CltLayer::factory()->create([
            'layup_id' => $layup->id,
            'layer_order' => 2,
        ]);
        $third = CltLayer::factory()->create([
            'layup_id' => $layup->id,
            'layer_order' => 3,
        ]);

        $response = $this->actingAs($user)->patchJson(
            route('suppliers.layups.layers.reorder', [$supplier, $layup]),
            ['layers' => [$third->id, $first->id, $second->id]]
        );

        $response->assertOk()->assertJson([
            'message' => 'Layer order updated successfully.',
        ]);

        $this->assertDatabaseHas('clt_layers', ['id' => $third->id, 'layer_order' => 1]);
        $this->assertDatabaseHas('clt_layers', ['id' => $first->id, 'layer_order' => 2]);
        $this->assertDatabaseHas('clt_layers', ['id' => $second->id, 'layer_order' => 3]);
    }
}
