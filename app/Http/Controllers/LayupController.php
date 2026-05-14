<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLayupRequest;
use App\Http\Requests\UpdateLayupRequest;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Repositories\Contracts\LayupRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LayupController extends Controller
{
    public function __construct(
        private readonly LayupRepositoryInterface $layupRepository,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Supplier $supplier): RedirectResponse
    {
        return redirect()->route('suppliers.show', $supplier);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Supplier $supplier): View
    {
        $this->authorize('create', CltLayup::class);

        return view('layups.create', ['supplier' => $supplier]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLayupRequest $request, Supplier $supplier): RedirectResponse
    {
        $layup = $this->layupRepository->createForSupplier($supplier, $request->validated());

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layup created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier, CltLayup $layup): View
    {
        $this->authorize('view', $layup);

        $layup->load('layers', 'supplier');

        return view('layups.show', [
            'supplier' => $supplier,
            'layup' => $layup,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier, CltLayup $layup): View
    {
        $this->authorize('update', $layup);

        return view('layups.edit', [
            'supplier' => $supplier,
            'layup' => $layup,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLayupRequest $request, Supplier $supplier, CltLayup $layup): RedirectResponse
    {
        $this->layupRepository->update($layup, $request->validated());

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layup updated successfully.');
    }

    public function duplicate(Supplier $supplier, CltLayup $layup): RedirectResponse
    {
        $this->authorize('create', CltLayup::class);

        $duplicated = $this->layupRepository->duplicateForSupplier($supplier, $layup);

        return redirect()->route('suppliers.layups.show', [$supplier, $duplicated])
            ->with('status', 'Layup duplicated successfully.')
            ->with('toast', [
                'type' => 'success',
                'title' => 'Duplicate Created',
                'message' => sprintf('Layup "%s" has been duplicated.', $duplicated->name),
            ]);
    }

    public function saveChanges(Supplier $supplier, CltLayup $layup): RedirectResponse
    {
        $this->authorize('update', $layup);

        $this->layupRepository->syncMetrics($layup);

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('status', 'Layup changes saved.')
            ->with('toast', [
                'type' => 'success',
                'title' => 'Changes Saved',
                'message' => sprintf('Layup "%s" metrics were synchronized.', $layup->name),
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier, CltLayup $layup): RedirectResponse
    {
        $this->authorize('delete', $layup);

        $this->layupRepository->delete($layup);

        return redirect()->route('suppliers.show', $supplier)
            ->with('status', 'Layup deleted successfully.');
    }
}
