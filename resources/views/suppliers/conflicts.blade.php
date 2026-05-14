<x-app-layout>
    @php
        $resolvedCount = count($resolutions);
    @endphp
    <div class="card overflow-hidden p-0">
        <div class="border-b border-slate-200 px-6 py-4">
            <h1 class="text-3xl font-bold text-[#3f2b24]">Conflict Resolution: Import [{{ $pending['filename'] ?? 'upload.json' }}]</h1>
            <p class="mt-1 text-sm text-slate-600">Review discrepancies between incoming data and existing records.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12">
            <aside class="border-b border-slate-200 bg-[#f7f7f1] p-4 lg:col-span-3 lg:border-b-0 lg:border-r">
                <p class="mb-3 text-sm font-semibold text-slate-700"><i data-lucide="triangle-alert" class="icon me-1"></i>Conflicting Layups ({{ $totalConflicts }})</p>
                <div class="space-y-2">
                    @foreach ($conflicts as $idx => $conflict)
                        @php
                            $resolved = isset($resolutions[$conflict['key']]);
                        @endphp
                        <a href="{{ route('suppliers.import.conflicts', [$supplier, 'index' => $idx]) }}"
                           class="block rounded-xl border p-3 {{ $currentIndex === $idx ? 'border-emerald-600 bg-emerald-50' : 'border-slate-200 bg-white' }}">
                            <p class="font-semibold text-slate-800">{{ $conflict['layup_name'] }}</p>
                            <p class="text-sm text-slate-500">Layer {{ $conflict['layer_order'] }}</p>
                            <p class="mt-1 text-xs {{ $resolved ? 'text-emerald-600' : 'text-rose-500' }}">{{ $resolved ? 'Resolved' : 'Needs review' }}</p>
                        </a>
                    @endforeach
                </div>
                <form action="{{ route('suppliers.import.resolve', $supplier) }}" method="POST" class="mt-4">
                    @csrf
                    <input type="hidden" name="finalize" value="1">
                    <button class="btn-primary w-full" type="submit"><i data-lucide="file-check" class="icon me-1"></i>Finalize Import</button>
                </form>
                <a href="{{ route('suppliers.show', $supplier) }}" class="btn-secondary mt-2 w-full"><i data-lucide="x" class="icon me-1"></i>Cancel</a>
            </aside>

            <section class="p-4 lg:col-span-9">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-3xl font-bold text-[#3f2b24]">{{ $currentConflict['layup_name'] }} Comparison</h2>
                    <p class="text-sm text-slate-500">Differences highlighted in red</p>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white">
                        <div class="border-b border-slate-200 px-4 py-3">
                            <h3 class="text-2xl font-bold text-[#3f2b24]"><i data-lucide="database" class="icon me-1"></i>Existing Version</h3>
                        </div>
                        <table class="min-w-full text-sm">
                            <thead class="table-head">
                                <tr>
                                    <th class="px-4 py-3 text-left">Field</th>
                                    <th class="px-4 py-3 text-left">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($currentConflict['existing'] as $field => $value)
                                    <tr class="border-t border-slate-100 {{ in_array($field, $currentConflict['differing_fields']) ? 'bg-rose-50' : '' }}">
                                        <td class="px-4 py-3 font-semibold uppercase text-slate-500">{{ $field }}</td>
                                        <td class="px-4 py-3 text-slate-700">{{ $value ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="rounded-2xl border border-emerald-300 bg-white">
                        <div class="border-b border-slate-200 px-4 py-3">
                            <h3 class="text-2xl font-bold text-emerald-700"><i data-lucide="arrow-down-to-line" class="icon me-1"></i>Importing Version</h3>
                        </div>
                        <table class="min-w-full text-sm">
                            <thead class="table-head">
                                <tr>
                                    <th class="px-4 py-3 text-left">Field</th>
                                    <th class="px-4 py-3 text-left">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($currentConflict['incoming'] as $field => $value)
                                    <tr class="border-t border-slate-100 {{ in_array($field, $currentConflict['differing_fields']) ? 'bg-rose-50' : '' }}">
                                        <td class="px-4 py-3 font-semibold uppercase text-slate-500">{{ $field }}</td>
                                        <td class="px-4 py-3 text-slate-700">{{ $value ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    <form action="{{ route('suppliers.import.resolve', $supplier) }}" method="POST">
                        @csrf
                        <input type="hidden" name="conflict_key" value="{{ $currentConflict['key'] }}">
                        <input type="hidden" name="decision" value="keep_existing">
                        <input type="hidden" name="next_index" value="{{ min($currentIndex + 1, $totalConflicts - 1) }}">
                        <button class="btn-secondary w-full border-emerald-600 text-emerald-700" type="submit"><i data-lucide="undo-2" class="icon me-1"></i>Keep Existing</button>
                    </form>
                    <form action="{{ route('suppliers.import.resolve', $supplier) }}" method="POST">
                        @csrf
                        <input type="hidden" name="conflict_key" value="{{ $currentConflict['key'] }}">
                        <input type="hidden" name="decision" value="accept_incoming">
                        <input type="hidden" name="next_index" value="{{ min($currentIndex + 1, $totalConflicts - 1) }}">
                        <button class="btn-primary w-full" type="submit"><i data-lucide="check" class="icon me-1"></i>Accept New</button>
                    </form>
                </div>

                <div class="mt-6 flex items-center justify-between border-t border-slate-200 pt-4">
                    <a class="btn-secondary {{ $currentIndex === 0 ? 'pointer-events-none opacity-50' : '' }}"
                       href="{{ route('suppliers.import.conflicts', [$supplier, 'index' => max($currentIndex - 1, 0)]) }}">
                        <i data-lucide="arrow-left" class="icon me-1"></i>Previous Conflict
                    </a>
                    <p class="text-sm font-semibold text-slate-700">{{ $currentIndex + 1 }} of {{ $totalConflicts }} discrepancies | Resolved {{ $resolvedCount }}/{{ $totalConflicts }}</p>
                    <a class="btn-secondary {{ $currentIndex === $totalConflicts - 1 ? 'pointer-events-none opacity-50' : '' }}"
                       href="{{ route('suppliers.import.conflicts', [$supplier, 'index' => min($currentIndex + 1, $totalConflicts - 1)]) }}">
                        Next Conflict<i data-lucide="arrow-right" class="icon ms-1"></i>
                    </a>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
