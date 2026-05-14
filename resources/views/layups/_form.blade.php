@php
    $isEdit = isset($layup);
@endphp

<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="code">Layup ID</label>
        <input class="input" id="code" name="code" value="{{ old('code', $layup->code ?? '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="name">Name</label>
        <input class="input" id="name" name="name" value="{{ old('name', $layup->name ?? '') }}" required />
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="description">Description</label>
        <textarea class="input" id="description" name="description" rows="3">{{ old('description', $layup->description ?? '') }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="thickness">Nominal Thickness (mm)</label>
        <input class="input" id="thickness" name="thickness" type="number" step="0.01" min="0" value="{{ old('thickness', $layup->thickness ?? '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="ply_count">Nominal Ply Count</label>
        <input class="input" id="ply_count" name="ply_count" type="number" min="1" value="{{ old('ply_count', $layup->ply_count ?? '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="species_grade">Species/Grade</label>
        <input class="input" id="species_grade" name="species_grade" value="{{ old('species_grade', $layup->species_grade ?? '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="revision">Revision</label>
        <input class="input" id="revision" name="revision" value="{{ old('revision', $layup->revision ?? '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="status">Status</label>
        <select class="input" id="status" name="status">
            @foreach (['active', 'draft', 'archived'] as $status)
                <option value="{{ $status }}" @selected(old('status', $layup->status ?? 'active') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button class="btn-primary" type="submit">{{ $isEdit ? 'Update Layup' : 'Create Layup' }}</button>
    <a class="btn-secondary" href="{{ $isEdit ? route('suppliers.layups.show', [$supplier, $layup]) : route('suppliers.show', $supplier) }}">Cancel</a>
</div>
