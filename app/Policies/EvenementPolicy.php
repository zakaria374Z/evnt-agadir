<?php

namespace App\Policies;

use App\Models\Evenement;
use App\Models\User;

class EvenementPolicy
{
    /** Dossiers à examiner : réservé aux agents */
    public function viewAny(User $user): bool
    {
        return $user->isAgent();
    }

    /** Vue globale : réservée à l'admin */
    public function viewAll(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Evenement $evenement): bool
    {
        return $user->isAdmin()
            || $user->id === $evenement->user_id
            || ($user->isAgent() && $evenement->isSubmitted());
    }

    public function update(User $user, Evenement $evenement): bool
    {
        return $user->id === $evenement->user_id;
    }

    public function archive(User $user, Evenement $evenement): bool
    {
        return $user->id === $evenement->user_id && $evenement->isArchivable();
    }

    public function restore(User $user, Evenement $evenement): bool
    {
        return $user->id === $evenement->user_id;
    }

    /** Donner un avis : agent, dossier déposé, jamais sur sa propre demande */
    public function review(User $user, Evenement $evenement): bool
    {
        return $user->isAgent()
            && $evenement->isSubmitted()
            && $user->id !== $evenement->user_id;
    }

    /** Décision finale : admin, dossier en attente de décision, au moins un avis rendu */
    public function decide(User $user, Evenement $evenement): bool
    {
        return $user->isAdmin()
            && $evenement->isAwaitingDecision()
            && $evenement->hasAvis();
    }
}