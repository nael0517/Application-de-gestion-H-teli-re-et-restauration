<?php

use Illuminate\Support\Facades\Auth;

$user = Auth::user();
$role = $user ? ucfirst($user->role) : 'Utilisateur';

?>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __("Tableau de Bord") }} ({{ $role }})
        </h2>
    </x-slot>

    <!-- Conteneur principal pour le contenu du tableau de bord -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- TEST D'AFFICHAGE : Si vous voyez ce message, les layouts fonctionnent. -->
                    {{ __("Le layout est fonctionnel. L'erreur est liée au composant Livewire ou à une dépendance.") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
