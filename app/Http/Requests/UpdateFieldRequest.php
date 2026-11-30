<?php

namespace App\Http\Requests;

class UpdateFieldRequest extends StoreFieldRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'remove_image' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return parent::attributes() + [
            'remove_image' => "suppression de l'image",
        ];
    }
}
