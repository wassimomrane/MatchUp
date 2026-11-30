<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreFieldRequest extends FormRequest
{
    /**
     * L'autorisation est vérifiée par la policy (attribut #[Authorize] du contrôleur).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Les cases à cocher absentes du formulaire valent false.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_indoor' => $this->boolean('is_indoor'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        return [
            'sport_id' => ['required', 'integer', 'exists:sports,id'],
            'name' => ['required', 'string', 'max:100'],
            'surface_type' => ['required', 'string', 'max:50'],
            'is_indoor' => ['boolean'],
            'is_active' => ['boolean'],
            'default_hourly_rate' => ['required', 'numeric', 'min:0', 'max:9999.99', 'decimal:0,2'],
            'image' => ['nullable', File::image()->max(2048)],
        ];
    }

    public function messages(): array
    {
        return [
            'sport_id.exists' => "Le sport sélectionné n'existe pas.",
            'default_hourly_rate.min' => 'Le tarif ne peut pas être négatif.',
            'image.max' => "L'image ne doit pas dépasser 2 Mo.",
        ];
    }

    public function attributes(): array
    {
        return [
            'sport_id' => 'sport',
            'name' => 'nom du terrain',
            'surface_type' => 'type de surface',
            'is_indoor' => 'terrain couvert',
            'is_active' => 'terrain actif',
            'default_hourly_rate' => 'tarif horaire',
            'image' => 'photo du terrain',
        ];
    }
}
