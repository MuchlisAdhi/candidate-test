<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportSupplierRequest;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use App\Repositories\Contracts\SupplierRepositoryInterface;
use App\Services\SupplierExportService;
use App\Services\SupplierImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct(
        private readonly SupplierRepositoryInterface $supplierRepository,
        private readonly SupplierExportService $supplierExportService,
        private readonly SupplierImportService $supplierImportService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Supplier::class);

        $suppliers = $this->supplierRepository->paginateWithLayupCount($request->string('q')->toString(), 5);

        return view('suppliers.index', [
            'suppliers' => $suppliers,
            'search' => $request->string('q')->toString(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('create', Supplier::class);

        return view('suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSupplierRequest $request): RedirectResponse
    {
        $supplier = $this->supplierRepository->create($request->validated());

        return redirect()->route('suppliers.show', $supplier)
            ->with('status', 'Supplier created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier): View
    {
        $this->authorize('view', $supplier);

        $supplier = $this->supplierRepository->loadForShow($supplier);
        $preview = session('import_preview');

        return view('suppliers.show', [
            'supplier' => $supplier,
            'importPreview' => is_array($preview) ? $preview : null,
            'importFilename' => session('import_filename'),
            'activeImportStrategy' => session('import_strategy', 'skip_conflicts'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier): View
    {
        $this->authorize('update', $supplier);

        return view('suppliers.edit', ['supplier' => $supplier]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $this->supplierRepository->update($supplier, $request->validated());

        return redirect()->route('suppliers.show', $supplier)
            ->with('status', 'Supplier updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $this->authorize('delete', $supplier);

        $this->supplierRepository->delete($supplier);

        return redirect()->route('suppliers.index')
            ->with('status', 'Supplier deleted successfully.');
    }

    public function export(Request $request, Supplier $supplier)
    {
        $this->authorize('view', $supplier);

        $format = strtolower($request->string('format')->toString() ?: 'json');
        $data = $this->supplierExportService->export($supplier);
        $baseFilename = Str::slug($supplier->name) . '-export-' . now()->format('YmdHis');

        if ($format === 'csv') {
            $filename = $baseFilename . '.csv';

            return response()->streamDownload(function () use ($data) {
                $output = fopen('php://output', 'w');
                if ($output === false) {
                    return;
                }

                fputcsv($output, [
                    'supplier_name',
                    'supplier_code',
                    'supplier_primary_contact',
                    'supplier_location',
                    'supplier_material_certifications',
                    'supplier_last_audit_date',
                    'supplier_status',
                    'layup_code',
                    'layup_name',
                    'layup_description',
                    'layup_thickness',
                    'layup_ply_count',
                    'layup_species_grade',
                    'layup_revision',
                    'layup_status',
                    'layer_order',
                    'layer_thickness',
                    'layer_width',
                    'layer_angle',
                    'layer_grade',
                    'layer_species',
                ]);

                foreach ($data['layups'] as $layup) {
                    $layers = $layup['layers'] ?? [];
                    if ($layers === []) {
                        $layers = [[]];
                    }

                    foreach ($layers as $layer) {
                        fputcsv($output, [
                            $data['supplier']['name'] ?? '',
                            $data['supplier']['code'] ?? '',
                            $data['supplier']['primary_contact'] ?? '',
                            $data['supplier']['location'] ?? '',
                            $data['supplier']['material_certifications'] ?? '',
                            $data['supplier']['last_audit_date'] ?? '',
                            $data['supplier']['status'] ?? '',
                            $layup['code'] ?? '',
                            $layup['name'] ?? '',
                            $layup['description'] ?? '',
                            $layup['thickness'] ?? '',
                            $layup['ply_count'] ?? '',
                            $layup['species_grade'] ?? '',
                            $layup['revision'] ?? '',
                            $layup['status'] ?? '',
                            $layer['layer_order'] ?? '',
                            $layer['thickness'] ?? '',
                            $layer['width'] ?? '',
                            $layer['angle'] ?? '',
                            $layer['grade'] ?? '',
                            $layer['species'] ?? '',
                        ]);
                    }
                }

                fclose($output);
            }, $filename, [
                'Content-Type' => 'text/csv',
            ]);
        }

        $filename = $baseFilename . '.json';

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    public function previewImport(ImportSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $payload = $this->parsePayload($request);
        $preview = $this->supplierImportService->preview($supplier, $payload);

        return redirect()->route('suppliers.show', $supplier)
            ->with('status', 'Import preview generated.')
            ->with('import_preview', $preview)
            ->with('import_filename', $request->file('file')->getClientOriginalName())
            ->with('import_strategy', $request->string('strategy')->toString());
    }

    public function import(ImportSupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $payload = $this->parsePayload($request);
        $strategy = $request->string('strategy')->toString();
        $dryRun = $request->boolean('dry_run');
        $preview = $this->supplierImportService->preview($supplier, $payload);

        if ($strategy === 'manual' && $preview['conflict_count'] > 0 && ! $dryRun) {
            session()->put($this->sessionKey($supplier), [
                'payload' => $payload,
                'filename' => $request->file('file')->getClientOriginalName(),
                'conflicts' => $preview['conflicts'],
                'resolutions' => [],
            ]);

            return redirect()->route('suppliers.import.conflicts', [$supplier, 'index' => 0]);
        }

        $result = $this->supplierImportService->import(
            $supplier,
            $payload,
            $strategy,
            [],
            $dryRun,
        );

        if ($result['status'] === 'rejected') {
            return redirect()->route('suppliers.show', $supplier)
                ->with('import_preview', $result)
                ->with('import_filename', $request->file('file')->getClientOriginalName())
                ->with('import_strategy', $strategy)
                ->with('status', 'Import rejected. See detailed conflict report below.');
        }

        if ($result['status'] === 'dry_run') {
            return redirect()->route('suppliers.show', $supplier)
                ->with('status', 'Dry run complete. No data was changed.')
                ->with('import_preview', $result)
                ->with('import_filename', $request->file('file')->getClientOriginalName())
                ->with('import_strategy', $strategy);
        }

        return redirect()->route('suppliers.show', $supplier)
            ->with('status', 'Import completed successfully.');
    }

    public function conflictResolution(Supplier $supplier, Request $request): View|RedirectResponse
    {
        $this->authorize('update', $supplier);

        $pending = session($this->sessionKey($supplier));
        if (! is_array($pending) || ! isset($pending['conflicts'])) {
            return redirect()->route('suppliers.show', $supplier)
                ->withErrors(['file' => 'No pending manual conflict resolution found.']);
        }

        $conflicts = $pending['conflicts'];
        if ($conflicts === []) {
            return redirect()->route('suppliers.show', $supplier);
        }

        $index = max(0, min((int) $request->query('index', 0), count($conflicts) - 1));

        return view('suppliers.conflicts', [
            'supplier' => $supplier,
            'pending' => $pending,
            'conflicts' => $conflicts,
            'currentConflict' => $conflicts[$index],
            'currentIndex' => $index,
            'totalConflicts' => count($conflicts),
            'resolutions' => $pending['resolutions'] ?? [],
        ]);
    }

    public function resolveImport(Supplier $supplier, Request $request): RedirectResponse
    {
        $this->authorize('update', $supplier);

        $pending = session($this->sessionKey($supplier));
        if (! is_array($pending) || ! isset($pending['conflicts'])) {
            return redirect()->route('suppliers.show', $supplier)
                ->withErrors(['file' => 'No pending manual conflict resolution found.']);
        }

        $validated = $request->validate([
            'conflict_key' => ['nullable', 'string'],
            'decision' => ['nullable', 'in:keep_existing,accept_incoming'],
            'next_index' => ['nullable', 'integer', 'min:0'],
            'finalize' => ['nullable', 'boolean'],
        ]);

        $resolutions = $pending['resolutions'] ?? [];
        if (! empty($validated['conflict_key']) && ! empty($validated['decision'])) {
            $resolutions[$validated['conflict_key']] = $validated['decision'];
            $pending['resolutions'] = $resolutions;
            session()->put($this->sessionKey($supplier), $pending);
        }

        if (! empty($validated['finalize'])) {
            if (count($resolutions) < count($pending['conflicts'])) {
                return redirect()->route('suppliers.import.conflicts', [$supplier, 'index' => 0])
                    ->withErrors(['file' => 'Please resolve all conflicts before finalizing import.']);
            }

            $this->supplierImportService->import(
                $supplier,
                $pending['payload'],
                'manual',
                $resolutions,
                false,
            );

            session()->forget($this->sessionKey($supplier));

            return redirect()->route('suppliers.show', $supplier)
                ->with('status', 'Manual conflict resolution applied successfully.');
        }

        $nextIndex = (int) ($validated['next_index'] ?? 0);

        return redirect()->route('suppliers.import.conflicts', [$supplier, 'index' => $nextIndex])
            ->with('status', 'Conflict decision saved.');
    }

    /**
     * @return array<string, mixed>
     */
    private function parsePayload(ImportSupplierRequest $request): array
    {
        $file = $request->file('file');
        $content = file_get_contents($file->getRealPath());

        if ($content === false) {
            throw ValidationException::withMessages([
                'file' => 'Unable to read uploaded file.',
            ]);
        }

        $content = $this->normalizeContent($content);
        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension === 'csv') {
            return $this->parseCsvPayload($content);
        }

        $payload = json_decode(trim($content), true);
        if (! is_array($payload)) {
            throw ValidationException::withMessages([
                'file' => 'Invalid import file. Supported formats: JSON and CSV.',
            ]);
        }

        return $payload;
    }

    /**
     * @return array<string, mixed>
     */
    private function parseCsvPayload(string $content): array
    {
        $normalized = $this->normalizeContent($content);
        $lines = preg_split('/\r\n|\r|\n/', trim($normalized)) ?: [];

        if (count($lines) < 2) {
            throw ValidationException::withMessages([
                'file' => 'CSV file is empty or invalid.',
            ]);
        }

        $headers = str_getcsv((string) array_shift($lines));
        if (! is_array($headers) || $headers === []) {
            throw ValidationException::withMessages([
                'file' => 'Unable to read CSV headers.',
            ]);
        }

        $rows = [];
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }

            $values = str_getcsv($line);
            $row = [];
            foreach ($headers as $index => $header) {
                $row[trim((string) $header)] = $values[$index] ?? null;
            }
            $rows[] = $row;
        }

        if ($rows === []) {
            throw ValidationException::withMessages([
                'file' => 'CSV does not contain data rows.',
            ]);
        }

        $firstRow = $rows[0];
        $payload = [
            'supplier' => [
                'name' => $firstRow['supplier_name'] ?? null,
                'code' => $firstRow['supplier_code'] ?? null,
                'primary_contact' => $firstRow['supplier_primary_contact'] ?? null,
                'location' => $firstRow['supplier_location'] ?? null,
                'material_certifications' => $firstRow['supplier_material_certifications'] ?? null,
                'last_audit_date' => $firstRow['supplier_last_audit_date'] ?? null,
                'status' => $firstRow['supplier_status'] ?? 'active',
            ],
            'layups' => [],
        ];

        $layups = [];

        foreach ($rows as $row) {
            $layupName = trim((string) ($row['layup_name'] ?? ''));
            if ($layupName === '') {
                continue;
            }

            if (! isset($layups[$layupName])) {
                $layups[$layupName] = [
                    'code' => ($row['layup_code'] ?? '') !== '' ? $row['layup_code'] : null,
                    'name' => $layupName,
                    'description' => ($row['layup_description'] ?? '') !== '' ? $row['layup_description'] : null,
                    'thickness' => ($row['layup_thickness'] ?? '') !== '' ? (float) $row['layup_thickness'] : null,
                    'ply_count' => ($row['layup_ply_count'] ?? '') !== '' ? (int) $row['layup_ply_count'] : null,
                    'species_grade' => ($row['layup_species_grade'] ?? '') !== '' ? $row['layup_species_grade'] : null,
                    'revision' => ($row['layup_revision'] ?? '') !== '' ? $row['layup_revision'] : null,
                    'status' => ($row['layup_status'] ?? '') !== '' ? $row['layup_status'] : 'active',
                    'layers' => [],
                ];
            }

            if (($row['layer_order'] ?? '') === '') {
                continue;
            }

            $layups[$layupName]['layers'][] = [
                'layer_order' => (int) $row['layer_order'],
                'thickness' => ($row['layer_thickness'] ?? '') !== '' ? (float) $row['layer_thickness'] : 0,
                'width' => ($row['layer_width'] ?? '') !== '' ? (float) $row['layer_width'] : null,
                'angle' => ($row['layer_angle'] ?? '') !== '' ? (int) $row['layer_angle'] : 0,
                'grade' => ($row['layer_grade'] ?? '') !== '' ? $row['layer_grade'] : null,
                'species' => ($row['layer_species'] ?? '') !== '' ? $row['layer_species'] : null,
            ];
        }

        $payload['layups'] = array_values($layups);

        return $payload;
    }

    private function normalizeContent(string $content): string
    {
        return preg_replace('/^\xEF\xBB\xBF/', '', $content) ?? $content;
    }

    private function sessionKey(Supplier $supplier): string
    {
        return 'manual_import_' . $supplier->id;
    }
}
