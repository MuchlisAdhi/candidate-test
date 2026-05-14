<?php

namespace App\Services;

use App\Models\Supplier;
use App\Repositories\Contracts\SupplierRepositoryInterface;

class SupplierExportService
{
    public function __construct(
        private readonly SupplierRepositoryInterface $supplierRepository,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function export(Supplier $supplier): array
    {
        $supplier = $this->supplierRepository->loadForExport($supplier);

        return [
            'supplier' => [
                'name' => $supplier->name,
                'code' => $supplier->code,
                'primary_contact' => $supplier->primary_contact,
                'location' => $supplier->location,
                'material_certifications' => $supplier->material_certifications,
                'last_audit_date' => $supplier->last_audit_date?->toDateString(),
                'status' => $supplier->status,
            ],
            'layups' => $supplier->layups->map(function ($layup) {
                return [
                    'code' => $layup->code,
                    'name' => $layup->name,
                    'description' => $layup->description,
                    'thickness' => $layup->thickness !== null ? (float) $layup->thickness : null,
                    'ply_count' => $layup->ply_count,
                    'species_grade' => $layup->species_grade,
                    'revision' => $layup->revision,
                    'status' => $layup->status,
                    'layers' => $layup->layers->map(function ($layer) {
                        return [
                            'layer_order' => $layer->layer_order,
                            'thickness' => (float) $layer->thickness,
                            'width' => $layer->width !== null ? (float) $layer->width : null,
                            'angle' => $layer->angle,
                            'grade' => $layer->grade,
                            'species' => $layer->species,
                        ];
                    })->values()->all(),
                ];
            })->values()->all(),
        ];
    }
}
