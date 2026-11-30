<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isClient();
    }

    /**
     * Le client propriétaire ou le gérant du complexe concerné peut consulter la réservation.
     */
    public function view(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id
            || $booking->field->complex->manager_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isClient();
    }

    /**
     * Seul le client ayant effectué la réservation peut l'annuler.
     */
    public function delete(User $user, Booking $booking): bool
    {
        return $booking->user_id === $user->id;
    }
}
