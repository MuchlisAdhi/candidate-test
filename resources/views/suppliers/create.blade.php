<x-app-layout>
    <div class="card p-8">
        <h1 class="text-2xl font-bold text-slate-900">Add Supplier</h1>
        <p class="mt-1 text-sm text-slate-600">Create a new supplier profile.</p>

        <form action="{{ route('suppliers.store') }}" method="POST" class="mt-6">
            @csrf
            @include('suppliers._form')
        </form>
    </div>
</x-app-layout>
