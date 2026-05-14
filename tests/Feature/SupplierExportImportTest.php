<?php

namespace Tests\Feature;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SupplierExportImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_supplier_export_returns_supplier_with_layups_and_layers(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create(['name' => 'Export Supplier']);
        $layup = CltLayup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'Layup Export']);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24']);

        $response = $this->actingAs($user)->get(route('suppliers.export', $supplier));

        $response->assertOk();
        $payload = json_decode($response->streamedContent(), true);

        $this->assertSame('Export Supplier', $payload['supplier']['name']);
        $this->assertCount(1, $payload['layups']);
        $this->assertCount(1, $payload['layups'][0]['layers']);
    }

    public function test_supplier_export_supports_csv_format(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create(['name' => 'CSV Export Supplier']);
        $layup = CltLayup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'Layup CSV']);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24']);

        $response = $this->actingAs($user)->get(route('suppliers.export', ['supplier' => $supplier, 'format' => 'csv']));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();
        $this->assertStringContainsString('supplier_name', $csv);
        $this->assertStringContainsString('CSV Export Supplier', $csv);
        $this->assertStringContainsString('Layup CSV', $csv);
    }

    public function test_import_creates_new_layup_and_layers(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();

        $payload = [
            'supplier' => ['name' => $supplier->name],
            'layups' => [
                [
                    'code' => 'L-NEW-1',
                    'name' => 'New Layup',
                    'description' => 'From import',
                    'status' => 'active',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24'],
                        ['layer_order' => 2, 'thickness' => 20, 'width' => 1200, 'angle' => 90, 'grade' => 'C16'],
                    ],
                ],
            ],
        ];

        $file = UploadedFile::fake()->createWithContent('import.json', json_encode($payload));

        $response = $this->actingAs($user)->post(route('suppliers.import', $supplier), [
            'file' => $file,
            'strategy' => 'skip_conflicts',
        ]);

        $response->assertRedirect(route('suppliers.show', $supplier));

        $this->assertDatabaseHas('clt_layups', ['supplier_id' => $supplier->id, 'name' => 'New Layup']);
        $layup = CltLayup::query()->where('supplier_id', $supplier->id)->where('name', 'New Layup')->firstOrFail();
        $this->assertDatabaseCount('clt_layers', 2);
        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'layer_order' => 2, 'angle' => 90]);
    }

    public function test_import_preview_detects_layer_conflict(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Standard 3-Ply Wall',
        ]);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0]);

        $payload = [
            'supplier' => ['name' => $supplier->name],
            'layups' => [
                [
                    'name' => 'Standard 3-Ply Wall',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 35, 'width' => 1200, 'angle' => 0],
                    ],
                ],
            ],
        ];

        $file = UploadedFile::fake()->createWithContent('conflict.json', json_encode($payload));

        $response = $this->actingAs($user)->post(route('suppliers.import.preview', $supplier), [
            'file' => $file,
            'strategy' => 'manual',
        ]);

        $response->assertRedirect(route('suppliers.show', $supplier));
        $response->assertSessionHas('import_preview', fn ($preview) => ($preview['conflict_count'] ?? 0) === 1);
    }

    public function test_import_supports_csv_file(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create([
            'name' => 'CSV Import Supplier',
            'code' => 'SUP-CSV-001',
        ]);

        $csv = <<<CSV
supplier_name,supplier_code,supplier_primary_contact,supplier_location,supplier_material_certifications,supplier_last_audit_date,supplier_status,layup_code,layup_name,layup_description,layup_thickness,layup_ply_count,layup_species_grade,layup_revision,layup_status,layer_order,layer_thickness,layer_width,layer_angle,layer_grade,layer_species
{$supplier->name},{$supplier->code},,,,2024-01-01,active,C-100,CSV Layup,Imported from CSV,105,3,Spruce / C24,Rev 1,active,1,40,1200,0,C24,Spruce
{$supplier->name},{$supplier->code},,,,2024-01-01,active,C-100,CSV Layup,Imported from CSV,105,3,Spruce / C24,Rev 1,active,2,25,1200,90,C16,Spruce
CSV;

        $file = UploadedFile::fake()->createWithContent('import.csv', $csv);

        $response = $this->actingAs($user)->post(route('suppliers.import', $supplier), [
            'file' => $file,
            'strategy' => 'skip_conflicts',
        ]);

        $response->assertRedirect(route('suppliers.show', $supplier));
        $layup = CltLayup::query()->where('supplier_id', $supplier->id)->where('name', 'CSV Layup')->firstOrFail();
        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'layer_order' => 2, 'angle' => 90]);
    }

    public function test_overwrite_existing_mode_updates_existing_layer(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Overwrite Layup',
        ]);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0]);

        $payload = [
            'layups' => [[
                'name' => 'Overwrite Layup',
                'layers' => [['layer_order' => 1, 'thickness' => 35, 'width' => 1200, 'angle' => 90]],
            ]],
        ];

        $file = UploadedFile::fake()->createWithContent('overwrite.json', json_encode($payload));

        $this->actingAs($user)->post(route('suppliers.import', $supplier), [
            'file' => $file,
            'strategy' => 'overwrite_existing',
        ])->assertRedirect(route('suppliers.show', $supplier));

        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 35, 'angle' => 90]);
    }

    public function test_skip_conflicts_mode_keeps_existing_layer(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Skip Layup',
        ]);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0]);

        $payload = [
            'layups' => [[
                'name' => 'Skip Layup',
                'layers' => [['layer_order' => 1, 'thickness' => 35, 'width' => 1200, 'angle' => 90]],
            ]],
        ];

        $file = UploadedFile::fake()->createWithContent('skip.json', json_encode($payload));

        $this->actingAs($user)->post(route('suppliers.import', $supplier), [
            'file' => $file,
            'strategy' => 'skip_conflicts',
        ])->assertRedirect(route('suppliers.show', $supplier));

        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 40, 'angle' => 0]);
    }

    public function test_reject_entire_import_returns_conflict_report_and_does_not_mutate_db(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create([
            'supplier_id' => $supplier->id,
            'name' => 'Reject Layup',
        ]);
        $layup->layers()->create(['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0]);

        $payload = [
            'layups' => [[
                'name' => 'Reject Layup',
                'layers' => [['layer_order' => 1, 'thickness' => 30, 'width' => 1200, 'angle' => 90]],
            ]],
        ];

        $file = UploadedFile::fake()->createWithContent('reject.json', json_encode($payload));

        $response = $this->actingAs($user)->post(route('suppliers.import', $supplier), [
            'file' => $file,
            'strategy' => 'reject_entire_import',
        ]);

        $response->assertSessionHas('import_preview', fn ($preview) => ($preview['status'] ?? null) === 'rejected'
            && ($preview['conflict_count'] ?? 0) > 0);
        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 40, 'angle' => 0]);
    }
}
