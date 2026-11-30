<?php

namespace App\Models;

use App\Policies\OpenMatchPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'booking_id',
    'creator_id',
    'title',
    'required_players',
    'current_players',
    'level',
    'description',
])]
#[UsePolicy(OpenMatchPolicy::class)]
class OpenMatch extends Model
{
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'match_participants')
                    ->withPivot('joined_at');
    }
}
