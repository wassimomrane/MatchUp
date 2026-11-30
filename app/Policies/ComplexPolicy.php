<?php

namespace App\Policies;

use App\Models\Complex;
use App\Models\User;

class ComplexPolicy
{
    /**
     * Les administrateurs sont autorisés globalement via Gate::before (AppServiceProvider).
     */
    public function viewAny(User $user): bool
    {
        return $user->isManager();
    }

    public function view(?User $user, Complex $complex): bool
    {
        if ($complex->is_approved) {
            return true;
        }

        return $user !== null && $this->owns($user, $complex);
    }

    public function create(User $user): bool
    {
        return $user->isManager();
    }

    public function update(User $user, Complex $complex): bool
    {
        return $this->owns($user, $complex);
    }

    public function delete(User $user, Complex $complex): bool
    {
        return $this->owns($user, $complex);
    }

    /**
     * Approbation réservée aux administrateurs (accordée par Gate::before).
     */
    public function approve(User $user, Complex $complex): bool
    {
        return false;
    }

    private function owns(User $user, Complex $complex): bool
    {
        return $user->isManager() && $complex->manager_id === $user->id;
    }
}
