<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateComplexRequest extends StoreComplexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'name' => ['required', 'string', 'max:150', Rule::unique('complexes', 'name')->ignore($this->complex)],
            'remove_image' => ['sometimes', 'boolean'],
        ]);
    }

    public function attributes(): array
    {
        return parent::attributes() + [
            'remove_image' => "suppression de l'image",
        ];
    }
}
