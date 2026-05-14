<?php

namespace Tests\Unit;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\ConflictResolutionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConflictResolutionServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_detects_layer_conflicts_correctly(): void
    {
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Standard 3-Ply Wall',
        ]);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0]);

        $payload = [
            'layups' => [[
                'name' => 'Standard 3-Ply Wall',
                'layers' => [['layer_order' => 1, 'thickness' => 35, 'width' => 1200, 'angle' => 0]],
            ]],
        ];

        $service = app(ConflictResolutionService::class);
        $conflicts = $service->detectConflicts($supplier, $payload);

        $this->assertCount(1, $conflicts);
        $this->assertSame('Standard 3-Ply Wall', $conflicts[0]['layup_name']);
        $this->assertSame(1, $conflicts[0]['layer_order']);
        $this->assertContains('thickness', $conflicts[0]['differing_fields']);
    }
}
