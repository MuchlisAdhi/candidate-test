<?php

namespace App\Repositories;

use App\Models\Supplier;
use App\Repositories\Contracts\SupplierRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentSupplierRepository implements SupplierRepositoryInterface
{
    public function paginateWithLayupCount(?string $search = null, int $perPage = 5): LengthAwarePaginator
    {
        return Supplier::query()
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->withCount('layups')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data): Supplier
    {
        return Supplier::query()->create($data);
    }

    public function update(Supplier $supplier, array $data): Supplier
    {
        $supplier->update($data);

        return $supplier->refresh();
    }

    public function delete(Supplier $supplier): void
    {
        $supplier->delete();
    }

    public function loadForShow(Supplier $supplier): Supplier
    {
        return $supplier->load([
            'layups' => fn ($query) => $query->with('layers')->orderBy('name'),
        ]);
    }

    public function loadForExport(Supplier $supplier): Supplier
    {
        return $supplier->load([
            'layups' => fn ($query) => $query->with('layers')->orderBy('name'),
        ]);
    }
}
