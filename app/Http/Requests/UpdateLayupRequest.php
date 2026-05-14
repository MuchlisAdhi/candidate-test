<?php

namespace App\Http\Requests;

use App\Models\CltLayup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLayupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $layup = $this->route('layup');

        return $this->user()?->can('update', $layup) ?? true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var CltLayup $layup */
        $layup = $this->route('layup');

        return [
            'code' => ['nullable', 'string', 'max:255'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('clt_layups', 'name')
                    ->where(fn ($query) => $query->where('supplier_id', $layup->supplier_id))
                    ->ignore($layup),
            ],
            'description' => ['nullable', 'string'],
            'thickness' => ['nullable', 'numeric', 'min:0'],
            'ply_count' => ['nullable', 'integer', 'min:1'],
            'species_grade' => ['nullable', 'string', 'max:255'],
            'revision' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(['active', 'draft', 'archived'])],
        ];
    }
}
