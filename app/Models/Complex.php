<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complex extends Model
{
    protected $fillable = [
        'manager_id',
        'name',
        'address',
        'city',
        'phone',
        'description',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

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