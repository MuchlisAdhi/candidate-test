<?php

namespace App\Repositories;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Repositories\Contracts\LayerRepositoryInterface;
use Illuminate\Support\Facades\DB;

class EloquentLayerRepository implements LayerRepositoryInterface
{
    public function createForLayup(CltLayup $layup, array $data): CltLayer
    {
        return $layup->layers()->create($data);
    }

    public function update(CltLayer $layer, array $data): CltLayer
    {
        $layer->update($data);

        return $layer->refresh();
    }

    public function delete(CltLayer $layer): void
    {
        $layer->delete();
    }

    public function findByLayupAndOrder(CltLayup $layup, int $order): ?CltLayer
    {
        return $layup->layers()->where('layer_order', $order)->first();
    }

    public function reorderForLayup(CltLayup $layup, array $orderedLayerIds): void
    {
        DB::transaction(function () use ($layup, $orderedLayerIds): void {
            foreach ($orderedLayerIds as $index => $layerId) {
                CltLayer::query()
                    ->where('layup_id', $layup->id)
                    ->whereKey($layerId)
                    ->update(['layer_order' => 1000 + $index]);
            }

            foreach ($orderedLayerIds as $index => $layerId) {
                CltLayer::query()
                    ->where('layup_id', $layup->id)
                    ->whereKey($layerId)
                    ->update(['layer_order' => $index + 1]);
            }
        });
    }
}
