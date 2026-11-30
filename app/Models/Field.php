<?php

namespace App\Models;

use App\Policies\FieldPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'complex_id',
    'sport_id',
    'name',
    'surface_type',
    'is_indoor',
    'is_active',
    'default_hourly_rate',
    'image',
])]
#[UsePolicy(FieldPolicy::class)]
class Field extends Model
{
    protected function casts(): array
    {
        return [
            'is_indoor' => 'boolean',
            'is_active' => 'boolean',
            'default_hourly_rate' => 'decimal:2',
        ];
    }

    public function complex(): BelongsTo
    {
        return $this->belongsTo(Complex::class);
    }

    public function sport(): BelongsTo
    {
        return $this->belongsTo(Sport::class);
    }

    public function timeSlots(): HasMany
    {
        return $this->hasMany(TimeSlot::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
