<?php

namespace App\Http\Requests;

use App\Models\CltLayer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLayerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', CltLayer::class) ?? true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $layup = $this->route('layup');

        return [
            'layer_order' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('clt_layers', 'layer_order')->where(fn ($query) => $query->where('layup_id', $layup?->id)),
            ],
            'thickness' => ['required', 'numeric', 'min:0'],
            'width' => ['nullable', 'numeric', 'min:0'],
            'angle' => ['required', 'integer', Rule::in([0, 90])],
            'grade' => ['nullable', 'string', 'max:255'],
            'species' => ['nullable', 'string', 'max:255'],
        ];
    }
}
