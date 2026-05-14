<?php

namespace Tests\Unit;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\SupplierImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierImportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_applies_overwrite_strategy_correctly(): void
    {
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Layup A',
        ]);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0]);

        $payload = [
            'layups' => [[
                'name' => 'Layup A',
                'layers' => [['layer_order' => 1, 'thickness' => 35, 'width' => 1200, 'angle' => 90]],
            ]],
        ];

        $service = app(SupplierImportService::class);
        $result = $service->import($supplier, $payload, 'overwrite_existing');

        $this->assertSame('imported', $result['status']);
        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 35, 'angle' => 90]);
    }

    public function test_it_applies_skip_strategy_correctly(): void
    {
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Layup B',
        ]);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0]);

        $payload = [
            'layups' => [[
                'name' => 'Layup B',
                'layers' => [['layer_order' => 1, 'thickness' => 35, 'width' => 1200, 'angle' => 90]],
            ]],
        ];

        $service = app(SupplierImportService::class);
        $result = $service->import($supplier, $payload, 'skip_conflicts');

        $this->assertSame('imported', $result['status']);
        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 40, 'angle' => 0]);
    }
}
