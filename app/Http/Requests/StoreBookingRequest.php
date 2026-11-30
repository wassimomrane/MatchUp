<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'field_id' => ['required', 'exists:fields,id'],
            'timeslot_id' => ['required', 'exists:time_slots,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'payment_type' => ['required', 'in:on_site,online'],
        ];
    }

    public function messages(): array
    {
        return [
            'booking_date.after_or_equal' => 'Vous ne pouvez pas réserver à une date passée.',
            'timeslot_id.exists' => 'Le créneau horaire sélectionné est invalide.',
            'field_id.exists' => 'Le terrain sélectionné est invalide.',
        ];
    }
}