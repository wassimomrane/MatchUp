<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Un gérant peut posséder un complexe sportif
    public function complex(): HasOne
    {
        return $this->hasOne(Complex::class, 'manager_id');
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