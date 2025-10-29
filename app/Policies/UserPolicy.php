<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    // ... autres méthodes (viewAny, create, update) ...

    /**
     * Determine whether the user can delete a specific model instance.
     * Cette méthode est appelée si $this->authorize('delete', $modelInstance) est utilisé.
     * Ici, on l'autorise si c'est un manager, mais on garde la signature standard.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->role === 'manager';
    }

    /**
     * Détermine si l'utilisateur peut supprimer des modèles en général (autorisation de masse).
     * Cette méthode est appelée si $this->authorize('delete', User::class) est utilisé.
     * L'ancienne version était buggée car la signature ne correspondait pas.
     */
    public function deleteAny(User $user): bool
    {
        return $user->role === 'manager';
    }

    // ... (autres méthodes)
}
