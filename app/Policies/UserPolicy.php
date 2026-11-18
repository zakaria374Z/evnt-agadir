<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /** Créer un compte : réservé à l'admin */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /** Modifier, changer le mot de passe, bloquer : admin, mais pas son propre compte */
    public function update(User $user, User $target): bool
    {
        return $user->isAdmin() && $user->id !== $target->id;
    }
}