<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'phone',
    'role',
    'is_active',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Premier complexe du gérant (compatibilité avec le tableau de bord historique)
    public function complex(): HasOne
    {
        return $this->hasOne(Complex::class, 'manager_id');
    }

    // Un gérant peut posséder plusieurs complexes sportifs
    public function complexes(): HasMany
    {
        return $this->hasMany(Complex::class, 'manager_id');
    }

    // Un client a plusieurs réservations
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Matchs ouverts rejoints
    public function openMatches(): BelongsToMany
    {
        return $this->belongsToMany(OpenMatch::class, 'match_participants')
                    ->withPivot('joined_at');
    }

    // Avis laissés par le client
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Helpers de rôles
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }
}
