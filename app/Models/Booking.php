<?php

namespace App\Models;

use App\Policies\BookingPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'field_id',
    'timeslot_id',
    'booking_date',
    'total_amount',
    'status',
    'payment_type',
    'payment_status',
])]
#[UsePolicy(BookingPolicy::class)]
class Booking extends Model
{
    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'total_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class, 'timeslot_id');
    }

    public function openMatch(): HasOne
    {
        return $this->hasOne(OpenMatch::class);
    }
}
