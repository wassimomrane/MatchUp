<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class StoreComplexRequest extends FormRequest
{
    /**
     * L'autorisation est vérifiée par la policy (attribut #[Authorize] du contrôleur).
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('complexes', 'name')],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', File::image()->max(2048)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Un complexe portant ce nom existe déjà.',
            'phone.regex' => 'Le numéro de téléphone doit contenir au moins 8 chiffres.',
            'image.max' => "L'image ne doit pas dépasser 2 Mo.",
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom du complexe',
            'address' => 'adresse',
            'city' => 'ville',
            'phone' => 'téléphone',
            'description' => 'description',
            'image' => 'image de couverture',
        ];
    }
}
