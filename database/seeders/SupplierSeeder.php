<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nordic = Supplier::query()->create([
            'name' => 'Nordic Structures Inc.',
            'code' => 'SUP-2024-001',
            'primary_contact' => 'engineering@nordic.ca',
            'location' => 'Montreal, QC, Canada',
            'material_certifications' => 'SPF No. 1/2, D. Fir-L',
            'last_audit_date' => '2023-10-12',
            'status' => 'active',
        ]);

        $layupA = $nordic->layups()->create([
            'code' => 'L-204-A',
            'name' => 'Standard 3-Ply Wall',
            'description' => 'Standard wall panel',
            'species_grade' => 'Spruce / No. 2',
            'revision' => 'Rev 2',
            'status' => 'active',
        ]);

        $layupA->layers()->createMany([
            ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24', 'species' => 'Spruce'],
            ['layer_order' => 2, 'thickness' => 20, 'width' => 1200, 'angle' => 90, 'grade' => 'C16', 'species' => 'Spruce'],
            ['layer_order' => 3, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24', 'species' => 'Spruce'],
        ]);

        $layupB = $nordic->layups()->create([
            'code' => 'L-204-B',
            'name' => 'Heavy Floor Panel',
            'description' => 'Heavy-duty floor panel for high load zones',
            'species_grade' => 'Spruce / Select',
            'revision' => 'Rev 1',
            'status' => 'active',
        ]);

        $layupB->layers()->createMany([
            ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24', 'species' => 'Spruce'],
            ['layer_order' => 2, 'thickness' => 25, 'width' => 1200, 'angle' => 90, 'grade' => 'C16', 'species' => 'Spruce'],
            ['layer_order' => 3, 'thickness' => 45, 'width' => 1200, 'angle' => 0, 'grade' => 'C24', 'species' => 'Spruce'],
            ['layer_order' => 4, 'thickness' => 25, 'width' => 1200, 'angle' => 90, 'grade' => 'C16', 'species' => 'Spruce'],
            ['layer_order' => 5, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24', 'species' => 'Spruce'],
        ]);

        $layupX = $nordic->layups()->create([
            'code' => 'L-500-X',
            'name' => 'Custom Span Beam',
            'description' => 'Custom span structural beam layup',
            'species_grade' => 'Pine / No. 1',
            'revision' => 'Draft v2',
            'status' => 'draft',
        ]);

        $layupX->layers()->createMany([
            ['layer_order' => 1, 'thickness' => 35, 'width' => 1400, 'angle' => 0, 'grade' => 'C24', 'species' => 'Pine'],
            ['layer_order' => 2, 'thickness' => 20, 'width' => 1400, 'angle' => 90, 'grade' => 'C16', 'species' => 'Pine'],
            ['layer_order' => 3, 'thickness' => 35, 'width' => 1400, 'angle' => 0, 'grade' => 'C24', 'species' => 'Pine'],
            ['layer_order' => 4, 'thickness' => 20, 'width' => 1400, 'angle' => 90, 'grade' => 'C16', 'species' => 'Pine'],
            ['layer_order' => 5, 'thickness' => 35, 'width' => 1400, 'angle' => 0, 'grade' => 'C24', 'species' => 'Pine'],
            ['layer_order' => 6, 'thickness' => 20, 'width' => 1400, 'angle' => 90, 'grade' => 'C16', 'species' => 'Pine'],
            ['layer_order' => 7, 'thickness' => 35, 'width' => 1400, 'angle' => 0, 'grade' => 'C24', 'species' => 'Pine'],
        ]);

        $layupC = $nordic->layups()->create([
            'code' => 'L-205-C',
            'name' => 'Standard 3-Ply Floor',
            'description' => 'Standard floor panel',
            'species_grade' => 'Spruce / No. 2',
            'revision' => 'Rev 1',
            'status' => 'archived',
        ]);

        $layupC->layers()->createMany([
            ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24', 'species' => 'Spruce'],
            ['layer_order' => 2, 'thickness' => 25, 'width' => 1200, 'angle' => 90, 'grade' => 'C16', 'species' => 'Spruce'],
            ['layer_order' => 3, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24', 'species' => 'Spruce'],
        ]);

        Supplier::query()->create([
            'name' => 'Alpine CLT Solutions',
            'code' => 'SUP-2024-002',
            'primary_contact' => 'design@alpine-clt.com',
            'location' => 'Innsbruck, Austria',
            'material_certifications' => 'SPF No. 2',
            'last_audit_date' => '2024-02-11',
            'status' => 'active',
        ]);

        Supplier::query()->create([
            'name' => 'MassivWood Ltd.',
            'code' => 'SUP-2024-003',
            'primary_contact' => 'ops@massivwood.com',
            'location' => 'Hamburg, Germany',
            'material_certifications' => 'D. Fir-L',
            'last_audit_date' => '2024-03-03',
            'status' => 'active',
        ]);

        Supplier::query()->create([
            'name' => 'TimberStruct Inc.',
            'code' => 'SUP-2024-004',
            'primary_contact' => 'qa@timberstruct.com',
            'location' => 'Portland, OR, USA',
            'material_certifications' => 'SPF No. 1/2',
            'last_audit_date' => '2024-01-21',
            'status' => 'active',
        ]);

        Supplier::query()->create([
            'name' => 'EuroLam Systems',
            'code' => 'SUP-2024-005',
            'primary_contact' => 'certs@eurolam.eu',
            'location' => 'Lyon, France',
            'material_certifications' => 'C24',
            'last_audit_date' => '2024-04-18',
            'status' => 'active',
        ]);
    }
}
