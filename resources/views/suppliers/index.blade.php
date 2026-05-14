<x-app-layout>
    <div class="mb-6 flex items-end justify-between">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900">Suppliers</h1>
            <p class="mt-2 text-slate-600">Manage timber suppliers and material sourcing.</p>
        </div>
        <a href="{{ route('suppliers.create') }}" class="btn-primary">
            <i data-lucide="plus" class="icon me-1"></i>Add Supplier
        </a>
    </div>

    <div class="card p-4">
        <form method="GET" action="{{ route('suppliers.index') }}" class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="relative w-full md:w-96">
                <i data-lucide="search" class="icon absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input class="input ps-10" type="text" name="q" placeholder="Search suppliers by name..." value="{{ $search }}" />
            </div>
            <div class="flex gap-2">
                <button type="button" class="btn-secondary">
                    <i data-lucide="sliders-horizontal" class="icon me-1"></i>Filter
                </button>
                <button type="submit" class="btn-secondary">
                    <i data-lucide="search" class="icon me-1"></i>Search
                </button>
            </div>
        </form>

        <div class="table-wrap">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="table-head">
                    <tr>
                        <th class="px-6 py-4 text-left">Name</th>
                        <th class="px-6 py-4 text-left">Total Layups</th>
                        <th class="px-6 py-4 text-left">Created At</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($suppliers as $supplier)
                        @php
                            $initials = collect(explode(' ', $supplier->name))->filter()->map(fn ($part) => strtoupper(substr($part, 0, 1)))->take(2)->implode('');
                        @endphp
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full border border-emerald-200 bg-emerald-50 font-semibold text-emerald-700">{{ $initials }}</div>
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $supplier->name }}</p>
                                        <p class="text-xs text-slate-500">ID: {{ $supplier->code ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-700">{{ $supplier->layups_count }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $supplier->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a class="btn-secondary" href="{{ route('suppliers.show', $supplier) }}">
                                    <i data-lucide="arrow-right" class="icon me-1"></i>View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-slate-500">No suppliers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
            <p>
                Showing {{ $suppliers->firstItem() ?? 0 }} to {{ $suppliers->lastItem() ?? 0 }} of {{ $suppliers->total() }} results
            </p>
            <div>{{ $suppliers->links() }}</div>
        </div>
    </div>
</x-app-layout>
