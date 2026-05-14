<x-app-layout>
    <div class="card p-8">
        <h1 class="text-2xl font-bold text-slate-900">Edit Supplier</h1>
        <p class="mt-1 text-sm text-slate-600">Update supplier details.</p>

        <form action="{{ route('suppliers.update', $supplier) }}" method="POST" class="mt-6">
            @csrf
            @method('PUT')
            @include('suppliers._form', ['supplier' => $supplier])
        </form>
    </div>
</x-app-layout>
