<?php

namespace App\Http\Requests;

use App\Models\CltLayer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLayerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $layer = $this->route('layer');

        return $this->user()?->can('update', $layer) ?? true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $layup = $this->route('layup');
        $layer = $this->route('layer');

        return [
            'layer_order' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('clt_layers', 'layer_order')->where(fn ($query) => $query->where('layup_id', $layup?->id))->ignore($layer),
            ],
            'thickness' => ['required', 'numeric', 'min:0'],
            'width' => ['nullable', 'numeric', 'min:0'],
            'angle' => ['required', 'integer', Rule::in([0, 90])],
            'grade' => ['nullable', 'string', 'max:255'],
            'species' => ['nullable', 'string', 'max:255'],
        ];
    }
}
