<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\OpenMatch;
use App\Models\User;

class OpenMatchPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Un client ne peut publier un match ouvert qu'à partir de sa propre réservation confirmée.
     */
    public function create(User $user, Booking $booking): bool
    {
        return $user->isClient()
            && $booking->user_id === $user->id
            && $booking->status === 'confirmed';
    }

    public function join(User $user, OpenMatch $openMatch): bool
    {
        return $user->isClient() && $openMatch->creator_id !== $user->id;
    }

    public function leave(User $user, OpenMatch $openMatch): bool
    {
        return $openMatch->creator_id !== $user->id;
    }

    public function delete(User $user, OpenMatch $openMatch): bool
    {
        return $openMatch->creator_id === $user->id;
    }
}
