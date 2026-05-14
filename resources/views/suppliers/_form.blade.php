@php
    $isEdit = isset($supplier);
@endphp

<div class="grid grid-cols-1 gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="name">Name</label>
        <input class="input" id="name" name="name" value="{{ old('name', $supplier->name ?? '') }}" required />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="code">Code</label>
        <input class="input" id="code" name="code" value="{{ old('code', $supplier->code ?? '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="primary_contact">Primary Contact</label>
        <input class="input" id="primary_contact" name="primary_contact" value="{{ old('primary_contact', $supplier->primary_contact ?? '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="location">Location</label>
        <input class="input" id="location" name="location" value="{{ old('location', $supplier->location ?? '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="material_certifications">Material Certifications</label>
        <input class="input" id="material_certifications" name="material_certifications" value="{{ old('material_certifications', $supplier->material_certifications ?? '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="last_audit_date">Last Audit Date</label>
        <input class="input" id="last_audit_date" name="last_audit_date" type="date" value="{{ old('last_audit_date', isset($supplier) && $supplier->last_audit_date ? $supplier->last_audit_date->toDateString() : '') }}" />
    </div>
    <div>
        <label class="mb-1 block text-sm font-semibold text-slate-700" for="status">Status</label>
        <select class="input" id="status" name="status">
            @foreach (['active', 'draft', 'archived'] as $status)
                <option value="{{ $status }}" @selected(old('status', $supplier->status ?? 'active') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button class="btn-primary" type="submit">{{ $isEdit ? 'Update Supplier' : 'Create Supplier' }}</button>
    <a class="btn-secondary" href="{{ $isEdit ? route('suppliers.show', $supplier) : route('suppliers.index') }}">Cancel</a>
</div>
