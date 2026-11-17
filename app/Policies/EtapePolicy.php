<?php

namespace App\Policies;

use App\Models\Etape;
use App\Models\User;

class EtapePolicy
{
    /** Modifier ou supprimer une étape : le propriétaire de la demande */
    public function update(User $user, Etape $etape): bool
    {
        return $user->id === $etape->evenement->user_id;
    }

    /** Donner un avis : mêmes règles que sur la demande */
    public function review(User $user, Etape $etape): bool
    {
        return $user->can('review', $etape->evenement);
    }
}