<?php

namespace App\Http\Requests;

use App\Models\Field;
use App\Models\TimeSlot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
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
            'field_id' => ['required', 'integer', Rule::exists('fields', 'id')->where('is_active', true)],
            'timeslot_id' => [
                'required',
                'integer',
                Rule::exists('time_slots', 'id')->where('field_id', $this->integer('field_id')),
            ],
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'payment_type' => ['required', Rule::in(['on_site', 'online'])],
        ];
    }

    /**
     * Vérifie que le créneau est proposé le jour choisi et que le complexe est approuvé.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $slot = TimeSlot::find($this->integer('timeslot_id'));

                if ($slot->day_of_week !== Carbon::parse($this->input('booking_date'))->dayOfWeekIso) {
                    $validator->errors()->add('timeslot_id', "Ce créneau n'est pas proposé à la date choisie.");
                }

                if (! Field::with('complex')->find($this->integer('field_id'))->complex->is_approved) {
                    $validator->errors()->add('field_id', "Ce complexe n'est pas encore ouvert aux réservations.");
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'booking_date.after_or_equal' => 'Vous ne pouvez pas réserver à une date passée.',
            'timeslot_id.exists' => 'Le créneau horaire sélectionné est invalide.',
            'field_id.exists' => "Le terrain sélectionné est invalide ou n'est plus disponible.",
            'payment_type.in' => 'Le mode de paiement sélectionné est invalide.',
        ];
    }

    public function attributes(): array
    {
        return [
            'field_id' => 'terrain',
            'timeslot_id' => 'créneau horaire',
            'booking_date' => 'date de réservation',
            'payment_type' => 'mode de paiement',
        ];
    }
}
