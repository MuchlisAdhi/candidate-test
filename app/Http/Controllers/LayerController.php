<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderLayersRequest;
use App\Http\Requests\StoreLayerRequest;
use App\Http\Requests\UpdateLayerRequest;
use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Repositories\Contracts\LayerRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class LayerController extends Controller
{
    public function __construct(
        private readonly LayerRepositoryInterface $layerRepository,
    ) {
    }

    public function store(StoreLayerRequest $request, Supplier $supplier, CltLayup $layup): RedirectResponse
    {
        $this->authorize('create', CltLayer::class);

        $this->layerRepository->createForLayup($layup, $request->validated());

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layer created successfully.');
    }

    public function update(UpdateLayerRequest $request, Supplier $supplier, CltLayup $layup, CltLayer $layer): RedirectResponse
    {
        $this->authorize('update', $layer);

        $this->layerRepository->update($layer, $request->validated());

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layer updated successfully.');
    }

    public function destroy(Supplier $supplier, CltLayup $layup, CltLayer $layer): RedirectResponse
    {
        $this->authorize('delete', $layer);

        $this->layerRepository->delete($layer);

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layer deleted successfully.');
    }

    public function reorder(ReorderLayersRequest $request, Supplier $supplier, CltLayup $layup): JsonResponse
    {
        $this->authorize('update', $layup);

        $layerIds = array_map('intval', $request->validated('layers'));

        $this->layerRepository->reorderForLayup($layup, $layerIds);

        return response()->json([
            'message' => 'Layer order updated successfully.',
        ]);
    }
}
