<x-app-layout>
    <div x-data="{ showImport: false }" class="space-y-6">
        <div class="text-sm text-slate-500">Suppliers / {{ $supplier->name }}</div>

        <div class="card flex flex-col justify-between gap-4 p-6 md:flex-row md:items-center">
            <div>
                @php
                    $statusClass = match($supplier->status) {
                        'draft' => 'status-draft',
                        'archived' => 'status-archived',
                        default => 'status-active'
                    };
                @endphp
                <div class="flex items-center gap-3">
                    <h1 class="text-4xl font-extrabold text-slate-900">{{ $supplier->name }}</h1>
                    <span class="status-badge {{ $statusClass }}">{{ ucfirst($supplier->status) }}</span>
                </div>
                <p class="mt-2 font-mono text-sm text-slate-500">ID: {{ $supplier->code ?? '-' }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn-secondary">
                    <i data-lucide="pencil" class="icon me-1"></i>Edit Supplier
                </a>
                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="confirmable-action" data-confirm-title="Delete Supplier" data-confirm-message="This will permanently delete this supplier and all related layups/layers. Continue?" data-confirm-button="Delete Supplier">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger" type="submit">
                        <i data-lucide="trash-2" class="icon me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div class="card p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Primary Contact</p>
                <p class="mt-2 inline-flex items-center text-lg text-slate-800"><i data-lucide="mail" class="icon me-2 text-emerald-700"></i>{{ $supplier->primary_contact ?? '-' }}</p>
            </div>
            <div class="card p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Location</p>
                <p class="mt-2 inline-flex items-center text-lg text-slate-800"><i data-lucide="map-pin" class="icon me-2 text-emerald-700"></i>{{ $supplier->location ?? '-' }}</p>
            </div>
            <div class="card p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Material Certifications</p>
                <p class="mt-2 inline-flex items-center text-lg text-slate-800"><i data-lucide="badge-check" class="icon me-2 text-emerald-700"></i>{{ $supplier->material_certifications ?? '-' }}</p>
            </div>
            <div class="card p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Last Audit Date</p>
                <p class="mt-2 inline-flex items-center text-lg text-slate-800"><i data-lucide="calendar" class="icon me-2 text-emerald-700"></i>{{ $supplier->last_audit_date?->format('M d, Y') ?? '-' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-3xl font-bold text-slate-900">Associated Layups</h2>
            <div class="flex flex-wrap gap-2">
                <button type="button" class="btn-secondary" @click="showImport = true"><i data-lucide="file-up" class="icon me-1"></i>Import</button>
                <div class="export-tooltip-container">
                    <button type="button" class="btn-secondary export-trigger">
                        <i data-lucide="download" class="icon me-1"></i>Export
                        <i data-lucide="chevrons-up-down" class="icon ms-1"></i>
                    </button>
                    <div class="export-tooltip-content">
                        <div class="export-tooltip-arrow"></div>
                        <a href="{{ route('suppliers.export', [$supplier, 'format' => 'json']) }}" class="export-option">
                            <span class="export-option-icon"><i data-lucide="file-json" class="icon"></i></span>
                            <span>
                                <span class="block text-sm font-semibold text-slate-800">Export JSON</span>
                                <span class="block text-xs text-slate-500">Structured hierarchy format</span>
                            </span>
                        </a>
                        <a href="{{ route('suppliers.export', [$supplier, 'format' => 'csv']) }}" class="export-option">
                            <span class="export-option-icon"><i data-lucide="file-spreadsheet" class="icon"></i></span>
                            <span>
                                <span class="block text-sm font-semibold text-slate-800">Export CSV</span>
                                <span class="block text-xs text-slate-500">Flat rows for spreadsheet tools</span>
                            </span>
                        </a>
                    </div>
                </div>
                <a href="{{ route('suppliers.layups.create', $supplier) }}" class="btn-primary"><i data-lucide="plus" class="icon me-1"></i>Add Layup</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="px-6 py-4 text-left">Layup ID</th>
                        <th class="px-6 py-4 text-left">Name</th>
                        <th class="px-6 py-4 text-left">Thickness</th>
                        <th class="px-6 py-4 text-left">Ply Count</th>
                        <th class="px-6 py-4 text-left">Species/Grade</th>
                        <th class="px-6 py-4 text-left">Revision</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($supplier->layups as $layup)
                        @php
                            $layupStatus = match($layup->status) {
                                'draft' => 'status-draft',
                                'archived' => 'status-archived',
                                default => 'status-active'
                            };
                        @endphp
                        <tr>
                            <td class="px-6 py-4 font-mono text-slate-600">{{ $layup->code ?? '-' }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $layup->name }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ number_format($layup->total_thickness, 0) }}mm</td>
                            <td class="px-6 py-4 text-slate-700">{{ $layup->computed_ply_count }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $layup->species_grade ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $layup->revision ?? '-' }}</td>
                            <td class="px-6 py-4"><span class="status-badge {{ $layupStatus }}">{{ ucfirst($layup->status) }}</span></td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('suppliers.layups.show', [$supplier, $layup]) }}" class="btn-secondary"><i data-lucide="folder-open" class="icon me-1"></i>Open</a>
                                    <form action="{{ route('suppliers.layups.destroy', [$supplier, $layup]) }}" method="POST" class="confirmable-action" data-confirm-title="Delete Layup" data-confirm-message="This will permanently delete the selected layup and all of its layers. Continue?" data-confirm-button="Delete Layup">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-danger" type="submit"><i data-lucide="trash-2" class="icon me-1"></i>Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-6 text-center text-slate-500">No layups found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="showImport" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.outside="showImport = false" class="w-full max-w-2xl rounded-2xl bg-[#fdfcf8]">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <h3 class="text-2xl font-bold text-[#3b2a20]">Import Layup Data</h3>
                    <button type="button" class="text-2xl text-slate-400" @click="showImport = false"><i data-lucide="x" class="icon h-5 w-5"></i></button>
                </div>

                <form action="{{ route('suppliers.import', $supplier) }}" method="POST" enctype="multipart/form-data" class="space-y-4 px-6 py-5">
                    @csrf

                    <div class="rounded-2xl border-2 border-dashed border-slate-400 p-8 text-center">
                        <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 bg-white">
                            <i data-lucide="upload-cloud" class="icon h-5 w-5 text-emerald-700"></i>
                        </div>
                        <input class="input" type="file" name="file" accept=".json,.csv,.txt" required />
                        <p class="mt-3 text-sm text-slate-500">CSV or JSON up to 10MB (both formats supported)</p>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Conflict Resolution Strategy</label>
                        <select class="input" name="strategy">
                            @foreach (['skip_conflicts' => 'Skip conflicts', 'overwrite_existing' => 'Overwrite existing', 'duplicate_layup' => 'Duplicate layup', 'reject_entire_import' => 'Reject entire import', 'manual' => 'Manual resolution'] as $value => $label)
                                <option value="{{ $value }}" @selected($activeImportStrategy === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="dry_run" value="1" class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-300">
                        Run as Dry Run
                        <i data-lucide="flask-conical" class="icon text-slate-400"></i>
                    </label>

                    @if ($importPreview && ($importPreview['conflict_count'] ?? 0) > 0)
                        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                            <p class="font-semibold"><i data-lucide="triangle-alert" class="icon me-1"></i>Potential Conflicts Detected</p>
                            <p class="mt-1">{{ $importPreview['conflict_count'] }} conflicts found for {{ $importFilename ?? 'latest upload' }}.</p>
                        </div>
                    @endif

                    <div class="flex justify-end gap-2 border-t border-slate-200 pt-4">
                        <button type="button" class="btn-secondary" @click="showImport = false">Cancel</button>
                        <button type="submit" class="btn-primary"><i data-lucide="file-check" class="icon me-1"></i>Confirm Import</button>
                    </div>
                </form>

                <form action="{{ route('suppliers.import.preview', $supplier) }}" method="POST" enctype="multipart/form-data" class="border-t border-slate-200 px-6 py-4">
                    @csrf
                    <p class="mb-3 text-sm font-semibold text-slate-700">Preview conflicts first</p>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                        <input class="input md:col-span-2" type="file" name="file" accept=".json,.csv,.txt" required>
                        <input type="hidden" name="strategy" value="manual">
                        <button type="submit" class="btn-secondary md:col-span-1"><i data-lucide="scan-search" class="icon me-1"></i>Run Preview</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($importPreview && ($importPreview['status'] ?? null) === 'rejected' && !empty($importPreview['conflicts']))
            <div class="card border-rose-200 bg-rose-50 p-5">
                <div class="mb-3 flex items-center gap-2 text-rose-700">
                    <i data-lucide="shield-alert" class="icon"></i>
                    <h3 class="text-lg font-bold">Conflict Report (Import Rejected)</h3>
                </div>
                <p class="mb-4 text-sm text-rose-700">
                    {{ $importPreview['conflict_count'] }} conflict(s) detected. No data was changed.
                </p>
                <div class="table-wrap border-rose-200">
                    <table class="min-w-full divide-y divide-rose-200 text-sm">
                        <thead class="bg-rose-100 text-xs font-semibold uppercase tracking-[0.08em] text-rose-700">
                            <tr>
                                <th class="px-4 py-3 text-left">Layup</th>
                                <th class="px-4 py-3 text-left">Layer Order</th>
                                <th class="px-4 py-3 text-left">Differing Fields</th>
                                <th class="px-4 py-3 text-left">Existing</th>
                                <th class="px-4 py-3 text-left">Incoming</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rose-100 bg-white">
                            @foreach ($importPreview['conflicts'] as $conflict)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $conflict['layup_name'] }}</td>
                                    <td class="px-4 py-3 text-slate-700">{{ $conflict['layer_order'] }}</td>
                                    <td class="px-4 py-3 text-rose-700">{{ implode(', ', $conflict['differing_fields'] ?? []) }}</td>
                                    <td class="px-4 py-3 text-slate-700">
                                        t: {{ $conflict['existing']['thickness'] ?? '-' }},
                                        w: {{ $conflict['existing']['width'] ?? '-' }},
                                        a: {{ $conflict['existing']['angle'] ?? '-' }}&deg;
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">
                                        t: {{ $conflict['incoming']['thickness'] ?? '-' }},
                                        w: {{ $conflict['incoming']['width'] ?? '-' }},
                                        a: {{ $conflict['incoming']['angle'] ?? '-' }}&deg;
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
