<?php

namespace App\Policies;

use App\Models\Complex;
use App\Models\Field;
use App\Models\User;

class FieldPolicy
{
    public function view(?User $user, Field $field): bool
    {
        if ($field->is_active && $field->complex->is_approved) {
            return true;
        }

        return $user !== null && $this->ownsComplex($user, $field->complex);
    }

    /**
     * Un gérant ne peut ajouter un terrain qu'à l'un de ses propres complexes.
     */
    public function create(User $user, Complex $complex): bool
    {
        return $this->ownsComplex($user, $complex);
    }

    public function update(User $user, Field $field): bool
    {
        return $this->ownsComplex($user, $field->complex);
    }

    public function delete(User $user, Field $field): bool
    {
        return $this->ownsComplex($user, $field->complex);
    }

    private function ownsComplex(User $user, Complex $complex): bool
    {
        return $user->isManager() && $complex->manager_id === $user->id;
    }
}
