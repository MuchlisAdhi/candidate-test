<x-app-layout>
    <div class="card p-8">
        <h1 class="text-2xl font-bold text-slate-900">Add Layup for {{ $supplier->name }}</h1>
        <p class="mt-1 text-sm text-slate-600">Create a CLT layup under this supplier.</p>

        <form action="{{ route('suppliers.layups.store', $supplier) }}" method="POST" class="mt-6">
            @csrf
            @include('layups._form')
        </form>
    </div>
</x-app-layout>
