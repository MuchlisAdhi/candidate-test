<?php

namespace Tests\Unit;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\SupplierExportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierExportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_serializes_supplier_hierarchy_correctly(): void
    {
        $supplier = Supplier::factory()->create(['name' => 'Nordic Structures Inc.']);
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Standard 3-Ply Wall',
        ]);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24']);

        $service = app(SupplierExportService::class);
        $result = $service->export($supplier);

        $this->assertSame('Nordic Structures Inc.', $result['supplier']['name']);
        $this->assertCount(1, $result['layups']);
        $this->assertSame('Standard 3-Ply Wall', $result['layups'][0]['name']);
        $this->assertCount(1, $result['layups'][0]['layers']);
    }
}
