<x-app-layout>
    <div class="card p-8">
        <h1 class="text-2xl font-bold text-slate-900">Edit Layup {{ $layup->name }}</h1>
        <p class="mt-1 text-sm text-slate-600">Update layup details and engineering metadata.</p>

        <form action="{{ route('suppliers.layups.update', [$supplier, $layup]) }}" method="POST" class="mt-6">
            @csrf
            @method('PUT')
            @include('layups._form', ['layup' => $layup])
        </form>
    </div>
</x-app-layout>
