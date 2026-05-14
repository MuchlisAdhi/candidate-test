<?php

namespace App\Repositories\Contracts;

use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SupplierRepositoryInterface
{
    public function paginateWithLayupCount(?string $search = null, int $perPage = 5): LengthAwarePaginator;

    public function create(array $data): Supplier;

    public function update(Supplier $supplier, array $data): Supplier;

    public function delete(Supplier $supplier): void;

    public function loadForShow(Supplier $supplier): Supplier;

    public function loadForExport(Supplier $supplier): Supplier;
}
