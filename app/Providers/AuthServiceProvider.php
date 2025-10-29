<?php

namespace App\Providers;

use App\Models\User; 
use Illuminate\Support\Facades\Gate; 
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Ici, vous enregistreriez vos classes Policy pour les modèles
    ];

    /**
     * Enregistre tous les services d'authentification / autorisation.
     * Cette méthode est appelée après l'enregistrement de tous les autres services.
     */
    public function boot(): void
    {
        // 1. Gate pour l'accès à la zone du personnel
        // Autorise désormais 'admin', 'manager' et 'receptionist'.
        Gate::define('access-staff-area', function (User $user) {
            // Convertit le rôle de l'utilisateur en minuscules pour comparaison
            $userRole = strtolower($user->role); 
            
            // Liste des rôles autorisés (insensible à la casse)
            return in_array($userRole, ['admin', 'manager', 'receptionist']);
        });

        // 2. Gate pour la gestion des utilisateurs
        // Si seul 'manager' doit gérer les utilisateurs, nous le laissons tel quel.
        // Si 'admin' doit aussi gérer les utilisateurs, modifiez la ligne ci-dessous.
        Gate::define('manage-users', function (User $user) {
            // Exemple si seul 'manager' est autorisé :
            // return strtolower($user->role) === 'manager';
            
            // Exemple si 'admin' et 'manager' sont autorisés :
            $userRole = strtolower($user->role);
            return in_array($userRole, ['admin', 'manager']);
        });
    }
}
