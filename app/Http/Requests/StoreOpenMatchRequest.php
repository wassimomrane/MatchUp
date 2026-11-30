<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOpenMatchRequest extends FormRequest
{
    /**
     * L'appartenance de la réservation est vérifiée par OpenMatchPolicy dans le contrôleur.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'booking_id' => [
                'required',
                'integer',
                Rule::exists('bookings', 'id')->where('status', 'confirmed'),
                Rule::unique('open_matches', 'booking_id'),
            ],
            'title' => ['required', 'string', 'max:150'],
            'required_players' => ['required', 'integer', 'min:2', 'max:20'],
            'level' => ['required', Rule::in(['beginner', 'intermediate', 'advanced', 'all'])],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'booking_id.exists' => "Cette réservation n'existe pas ou n'est plus confirmée.",
            'booking_id.unique' => 'Un match ouvert a déjà été publié pour cette réservation.',
            'required_players.min' => 'Un match doit compter au moins 2 joueurs.',
            'required_players.max' => 'Un match ne peut pas dépasser 20 joueurs.',
            'level.in' => 'Le niveau sélectionné est invalide.',
        ];
    }

    public function attributes(): array
    {
        return [
            'booking_id' => 'réservation',
            'title' => 'titre',
            'required_players' => 'nombre de joueurs',
            'level' => 'niveau',
            'description' => 'description',
        ];
    }
}
