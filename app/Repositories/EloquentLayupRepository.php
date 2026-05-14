<?php

namespace App\Repositories;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Repositories\Contracts\LayupRepositoryInterface;

class EloquentLayupRepository implements LayupRepositoryInterface
{
    public function createForSupplier(Supplier $supplier, array $data): CltLayup
    {
        return $supplier->layups()->create($data);
    }

    public function update(CltLayup $layup, array $data): CltLayup
    {
        $layup->update($data);

        return $layup->refresh();
    }

    public function duplicateForSupplier(Supplier $supplier, CltLayup $layup): CltLayup
    {
        $layup->loadMissing('layers');

        $duplicated = $supplier->layups()->create([
            'code' => $layup->code ? $layup->code . '-COPY' : null,
            'name' => $this->nextDuplicateName($supplier, $layup->name),
            'description' => $layup->description,
            'thickness' => $layup->thickness,
            'ply_count' => $layup->ply_count,
            'species_grade' => $layup->species_grade,
            'revision' => $layup->revision,
            'status' => 'draft',
        ]);

        foreach ($layup->layers as $layer) {
            $duplicated->layers()->create([
                'layer_order' => $layer->layer_order,
                'thickness' => $layer->thickness,
                'width' => $layer->width,
                'angle' => $layer->angle,
                'grade' => $layer->grade,
                'species' => $layer->species,
            ]);
        }

        return $duplicated->load('layers');
    }

    public function syncMetrics(CltLayup $layup): CltLayup
    {
        $layup->loadMissing('layers');
        $layup->update([
            'thickness' => $layup->layers->sum('thickness'),
            'ply_count' => $layup->layers->count(),
        ]);

        return $layup->refresh();
    }

    public function delete(CltLayup $layup): void
    {
        $layup->delete();
    }

    public function findBySupplierAndName(Supplier $supplier, string $name): ?CltLayup
    {
        return $supplier->layups()->where('name', $name)->first();
    }

    public function nextDuplicateName(Supplier $supplier, string $baseName): string
    {
        $name = sprintf('%s (imported)', $baseName);
        $suffix = 2;

        while ($this->findBySupplierAndName($supplier, $name)) {
            $name = sprintf('%s (imported %d)', $baseName, $suffix);
            $suffix++;
        }

        return $name;
    }
}
