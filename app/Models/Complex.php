<?php

namespace App\Models;

use App\Policies\ComplexPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'manager_id',
    'name',
    'address',
    'city',
    'phone',
    'description',
    'image',
    'is_approved',
])]
#[UsePolicy(ComplexPolicy::class)]
class Complex extends Model
{
    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(Field::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
