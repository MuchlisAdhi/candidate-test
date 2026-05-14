<?php

namespace App\Http\Requests;

use App\Models\CltLayup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReorderLayersRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var CltLayup|null $layup */
        $layup = $this->route('layup');

        return $layup ? ($this->user()?->can('update', $layup) ?? true) : false;
    }

    public function rules(): array
    {
        /** @var CltLayup|null $layup */
        $layup = $this->route('layup');

        return [
            'layers' => ['required', 'array', 'min:1'],
            'layers.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('clt_layers', 'id')->where(
                    fn ($query) => $query->where('layup_id', $layup?->id)
                ),
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            /** @var CltLayup|null $layup */
            $layup = $this->route('layup');

            if (! $layup) {
                return;
            }

            $incomingCount = count($this->input('layers', []));
            $actualCount = $layup->layers()->count();

            if ($incomingCount !== $actualCount) {
                $validator->errors()->add('layers', 'Reorder payload must include all layers.');
            }
        });
    }
}
