<?php

namespace App\Repositories\Contracts;

use App\Models\CltLayer;
use App\Models\CltLayup;

interface LayerRepositoryInterface
{
    public function createForLayup(CltLayup $layup, array $data): CltLayer;

    public function update(CltLayer $layer, array $data): CltLayer;

    public function delete(CltLayer $layer): void;

    public function findByLayupAndOrder(CltLayup $layup, int $order): ?CltLayer;

    public function reorderForLayup(CltLayup $layup, array $orderedLayerIds): void;
}
