<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Reservation;
use Illuminate\Auth\Access\Response;

class ReservationPolicy
{
    /**
     * Permet aux Managers de passer outre les vérifications de la Policy pour l'administration.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->role === 'manager') {
            return true; // Le manager a tous les droits
        }

        return null; // Continuer la vérification normale
    }
    
    /**
     * Détermine si l'utilisateur peut visualiser des modèles.
     * Accessible aux Managers et Réceptionnistes.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['manager', 'receptionist']);
    }

    /**
     * Détermine si l'utilisateur peut visualiser un modèle spécifique.
     * Accessible aux Managers et Réceptionnistes.
     */
    public function view(User $user, Reservation $reservation): bool
    {
        return in_array($user->role, ['manager', 'receptionist']);
    }

    /**
     * Détermine si l'utilisateur peut créer des modèles.
     * Accessible aux Managers et Réceptionnistes.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['manager', 'receptionist']);
    }

    /**
     * Détermine si l'utilisateur peut mettre à jour le modèle.
     * Accessible aux Managers et Réceptionnistes.
     */
    public function update(User $user, Reservation $reservation): bool
    {
        return in_array($user->role, ['manager', 'receptionist']);
    }

    /**
     * Détermine si l'utilisateur peut supprimer le modèle.
     * Dans un contexte réel, la suppression devrait être réservée aux Managers.
     */
    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->role === 'manager';
    }

    /**
     * Détermine si l'utilisateur peut restaurer le modèle.
     */
    public function restore(User $user, Reservation $reservation): bool
    {
        // La restauration est généralement une fonctionnalité de manager
        return $user->role === 'manager';
    }

    /**
     * Détermine si l'utilisateur peut supprimer définitivement le modèle.
     */
    public function forceDelete(User $user, Reservation $reservation): bool
    {
        // La suppression définitive est une fonctionnalité de manager
        return $user->role === 'manager';
    }
}
