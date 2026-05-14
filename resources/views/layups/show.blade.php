<x-app-layout>
    @php
        $statusClass = match($layup->status) {
            'draft' => 'status-draft',
            'archived' => 'status-archived',
            default => 'status-active'
        };
        $totalThickness = max($layup->total_thickness, 1);
    @endphp

    <div
        x-data="{
            showAddLayerModal: false,
            showEditLayerModal: false,
            editLayer: { id: null, layer_order: '', thickness: '', width: '', angle: 0, grade: '', species: '' },
            openEditLayer(layer) {
                this.editLayer = layer;
                this.showEditLayerModal = true;
            }
        }"
        class="space-y-6"
    >
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-slate-500">
                <a href="{{ url('/') }}" class="hover:text-emerald-700">Home</a>
                <span class="mx-1">></span>
                <a href="{{ route('suppliers.index') }}" class="hover:text-emerald-700">Suppliers</a>
                <span class="mx-1">></span>
                <a href="{{ route('suppliers.show', $supplier) }}" class="hover:text-emerald-700">{{ $supplier->name }}</a>
                <span class="mx-1">></span>
                <span class="font-semibold text-slate-700">{{ $layup->code ?? $layup->name }}</span>
            </p>
            <div class="flex gap-2">
                <form action="{{ route('suppliers.layups.duplicate', [$supplier, $layup]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-secondary">
                        <i data-lucide="copy" class="icon me-1"></i>Duplicate
                    </button>
                </form>
                <form action="{{ route('suppliers.layups.save-changes', [$supplier, $layup]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary">
                        <i data-lucide="save" class="icon me-1"></i>Save Changes
                    </button>
                </form>
            </div>
        </div>

        <div class="card p-6">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-5">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3">
                        <h1 class="text-4xl font-extrabold text-slate-900">Layup Specification: {{ $layup->code ?? $layup->name }}</h1>
                        <span class="status-badge {{ $statusClass }}">{{ ucfirst($layup->status) }}</span>
                    </div>
                    <p class="mt-2 text-slate-600">{{ $layup->description ?? 'No description provided.' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Last Modified</p>
                    <p class="mt-2 text-2xl font-bold text-slate-800">{{ $layup->updated_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Total Thickness</p>
                    <p class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($layup->total_thickness, 0) }}mm</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Total Layers</p>
                    <p class="mt-2 text-2xl font-bold text-emerald-700">{{ $layup->computed_ply_count }} Layers</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-3xl font-bold text-slate-900">Layer Composition</h2>
                    <button type="button" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800" @click="showAddLayerModal = true">
                        <i data-lucide="plus" class="icon me-1"></i>Add Layer
                    </button>
                </div>

                <div class="table-wrap">
                    <table class="min-w-[760px] divide-y divide-slate-200 text-sm">
                        <thead class="table-head">
                            <tr>
                                <th class="px-4 py-3 text-left">Order</th>
                                <th class="px-4 py-3 text-left">Thickness</th>
                                <th class="px-4 py-3 text-left">Width</th>
                                <th class="px-4 py-3 text-left">Angle</th>
                                <th class="px-4 py-3 text-left">Grade</th>
                                <th class="w-44 px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody
                            data-layer-sortable
                            data-reorder-url="{{ route('suppliers.layups.layers.reorder', [$supplier, $layup]) }}"
                            class="divide-y divide-slate-100 bg-white"
                        >
                            @forelse ($layup->layers as $layer)
                                @php
                                    $gradeDotClass = match (strtoupper((string) $layer->grade)) {
                                        'C24' => 'bg-emerald-700',
                                        'C16' => 'bg-amber-700',
                                        default => 'bg-slate-400',
                                    };
                                    $editLayerPayload = [
                                        'id' => $layer->id,
                                        'layer_order' => $layer->layer_order,
                                        'thickness' => (float) $layer->thickness,
                                        'width' => $layer->width !== null ? (float) $layer->width : null,
                                        'angle' => (int) $layer->angle,
                                        'grade' => $layer->grade ?? '',
                                        'species' => $layer->species ?? '',
                                    ];
                                @endphp
                                <tr data-layer-id="{{ $layer->id }}" draggable="false" class="layer-sort-row">
                                    <td class="px-4 py-3">
                                        <div class="inline-flex items-center gap-2">
                                            <span
                                                class="layer-drag-handle inline-flex h-6 w-6 cursor-grab items-center justify-center rounded-md bg-slate-100 text-slate-500"
                                                title="Drag to reorder"
                                            >
                                                <i data-lucide="grip-vertical" class="icon"></i>
                                            </span>
                                            <span>{{ $layer->layer_order }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">{{ (float) $layer->thickness }}mm</td>
                                    <td class="px-4 py-3">{{ $layer->width !== null ? (float) $layer->width . 'mm' : '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold {{ $layer->angle === 90 ? 'text-amber-700' : 'text-slate-600' }}">
                                            <i data-lucide="{{ $layer->angle === 90 ? 'rotate-ccw' : 'arrow-up' }}" class="icon"></i>
                                            {{ $layer->angle }}&deg;
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-2">
                                            <span class="inline-block h-2.5 w-2.5 rounded-full {{ $gradeDotClass }}"></span>
                                            {{ $layer->grade ?? '-' }}{{ $layer->species ? ' / ' . $layer->species : '' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                type="button"
                                                class="btn-secondary"
                                                @click="openEditLayer({{ \Illuminate\Support\Js::from($editLayerPayload) }})"
                                            >
                                                <i data-lucide="pencil" class="icon me-1"></i>Edit
                                            </button>
                                            <form action="{{ route('suppliers.layups.layers.destroy', [$supplier, $layup, $layer]) }}" method="POST" class="confirmable-action" data-confirm-title="Delete Layer" data-confirm-message="This will permanently delete this layer from the layup. Continue?" data-confirm-button="Delete Layer">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn-danger" type="submit">
                                                    <i data-lucide="trash-2" class="icon me-1"></i>Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-center text-slate-500">No layers yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="border-t border-slate-200 bg-[#f7f8f4] text-sm text-slate-600">
                            <tr>
                                <td colspan="3" class="px-4 py-3">Showing {{ $layup->layers->count() }} layers</td>
                                <td colspan="3" class="px-4 py-3 text-right">Calculated Sum: {{ number_format($layup->total_thickness, 2) }} mm</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <p class="mt-2 text-xs text-slate-500">Tip: drag rows from the grip icon to reorder layer composition.</p>

                <div class="card mt-4 p-4">
                    <h3 class="text-xl font-bold text-[#6d4f2b]">
                        <i data-lucide="circle-alert" class="icon me-1"></i>Engineering Note
                    </h3>
                    <p class="mt-2 text-sm text-slate-600">Layer orientation is visual guidance. Verify final specification against structural engineering calculations.</p>
                </div>
            </div>

            <div>
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-3xl font-bold text-slate-900">Structure Visualizer</h2>
                    <div class="flex items-center gap-3 text-xs text-slate-500">
                        <span class="inline-flex items-center gap-1"><span class="inline-block h-2.5 w-2.5 rounded-sm bg-[#e0c79f]"></span>Longitudinal (0&deg;)</span>
                        <span class="inline-flex items-center gap-1"><span class="inline-block h-2.5 w-2.5 rounded-sm bg-[#c79c68]"></span>Transverse (90&deg;)</span>
                    </div>
                </div>

                <div class="card relative overflow-hidden p-5">
                    <div class="absolute bottom-14 left-8 top-12 border-l border-dashed border-slate-300"></div>
                    <div class="absolute left-2 top-9 text-[11px] font-semibold text-slate-500">TOP<br>(OUTSIDE)</div>
                    <div class="absolute bottom-9 left-2 text-[11px] font-semibold text-slate-500">BOTTOM<br>(INSIDE)</div>

                    <div class="ms-16 rounded-2xl border border-slate-200 bg-[#f9f7f1] p-5">
                        @forelse ($layup->layers as $layer)
                            @php
                                $height = max(32, (int) round(((float) $layer->thickness / $totalThickness) * 260));
                                $color = $layer->angle === 90 ? '#c79c68' : '#e0c79f';
                            @endphp
                            <div class="layer-bar mb-1" style="height: {{ $height }}px; background-color: {{ $color }};">
                                <span>L{{ $layer->layer_order }} ({{ (float) $layer->thickness }}mm)</span>
                                <span class="inline-flex items-center gap-1">
                                    <i data-lucide="{{ $layer->angle === 90 ? 'rotate-ccw' : 'arrow-up' }}" class="icon"></i>
                                    {{ $layer->angle }}&deg;
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No layers to visualize.</p>
                        @endforelse
                    </div>

                    <p class="mt-4 text-center text-sm text-slate-500">Cross-Laminated Structural Assembly</p>
                    <p class="mt-1 text-center text-xs italic text-slate-400">Note: 3D orientation is for schematic purposes. All layers bonded with industrial-grade adhesives.</p>
                </div>
            </div>
        </div>

        <div x-cloak x-show="showAddLayerModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.outside="showAddLayerModal = false" class="w-full max-w-xl rounded-2xl bg-[#fdfcf8]">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <h3 class="text-xl font-bold text-slate-900">Add Layer</h3>
                    <button type="button" @click="showAddLayerModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="icon"></i></button>
                </div>
                <form action="{{ route('suppliers.layups.layers.store', [$supplier, $layup]) }}" method="POST" class="grid grid-cols-1 gap-3 px-6 py-5 md:grid-cols-2">
                    @csrf
                    <input class="input" type="number" min="1" name="layer_order" placeholder="Order" required>
                    <input class="input" type="number" step="0.01" min="0" name="thickness" placeholder="Thickness" required>
                    <input class="input" type="number" step="0.01" min="0" name="width" placeholder="Width">
                    <select class="input" name="angle">
                        <option value="0">0&deg;</option>
                        <option value="90">90&deg;</option>
                    </select>
                    <input class="input" name="grade" placeholder="Grade">
                    <input class="input" name="species" placeholder="Species">
                    <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" class="btn-secondary" @click="showAddLayerModal = false">Cancel</button>
                        <button class="btn-primary" type="submit"><i data-lucide="plus" class="icon me-1"></i>Add Layer</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-cloak x-show="showEditLayerModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.outside="showEditLayerModal = false" class="w-full max-w-xl rounded-2xl bg-[#fdfcf8]">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <h3 class="text-xl font-bold text-slate-900">Edit Layer</h3>
                    <button type="button" @click="showEditLayerModal = false" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="icon"></i></button>
                </div>
                <form :action="`/suppliers/{{ $supplier->id }}/layups/{{ $layup->id }}/layers/${editLayer.id}`" method="POST" class="grid grid-cols-1 gap-3 px-6 py-5 md:grid-cols-2">
                    @csrf
                    @method('PUT')
                    <input class="input" type="number" min="1" name="layer_order" x-model="editLayer.layer_order" required>
                    <input class="input" type="number" step="0.01" min="0" name="thickness" x-model="editLayer.thickness" required>
                    <input class="input" type="number" step="0.01" min="0" name="width" x-model="editLayer.width">
                    <select class="input" name="angle" x-model="editLayer.angle">
                        <option value="0">0&deg;</option>
                        <option value="90">90&deg;</option>
                    </select>
                    <input class="input" name="grade" x-model="editLayer.grade" placeholder="Grade">
                    <input class="input" name="species" x-model="editLayer.species" placeholder="Species">
                    <div class="md:col-span-2 flex justify-end gap-2 pt-2">
                        <button type="button" class="btn-secondary" @click="showEditLayerModal = false">Cancel</button>
                        <button class="btn-primary" type="submit"><i data-lucide="save" class="icon me-1"></i>Save Layer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
