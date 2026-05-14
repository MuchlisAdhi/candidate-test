<?php

namespace App\Repositories\Contracts;

use App\Models\CltLayup;
use App\Models\Supplier;

interface LayupRepositoryInterface
{
    public function createForSupplier(Supplier $supplier, array $data): CltLayup;

    public function update(CltLayup $layup, array $data): CltLayup;

    public function duplicateForSupplier(Supplier $supplier, CltLayup $layup): CltLayup;

    public function syncMetrics(CltLayup $layup): CltLayup;

    public function delete(CltLayup $layup): void;

    public function findBySupplierAndName(Supplier $supplier, string $name): ?CltLayup;

    public function nextDuplicateName(Supplier $supplier, string $baseName): string;
}
