<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\livewire\ClientForm;
use App\Livewire\UserManager;
use App\Livewire\ReservationManager;
use App\Livewire\ClientManager;
use App\Livewire\RoomManager;

// Route par défaut
Route::view('/', 'welcome');

// --- Routes d'Authentification (Login, Register, Reset Password, etc.) ---
// Ce fichier 'auth.php' contient déjà la route de déconnexion (POST /logout)
require __DIR__.'/auth.php'; 

// NOTE : La route de déconnexion manuelle a été supprimée, car elle est incluse dans auth.php.

// Routes protégées par l'authentification et la vérification d'email
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Le tableau de bord
    Route::view('dashboard', 'dashboard')
        ->name('dashboard');

    // --- Routes de PROFIL (Standard Laravel) ---
    Route::get('/profile', function () {
        return view('profile.edit'); 
    })->name('profile.edit');

    Route::patch('/profile', function () {
        // Placeholder pour la logique de mise à jour
        // Normalement, ceci pointe vers ProfileController::update
        return redirect()->route('profile.edit')->with('status', 'profile-updated');
    })->name('profile.update');

    Route::delete('/profile', function () {
        // Placeholder pour la logique de suppression
        // Normalement, ceci pointe vers ProfileController::destroy
        return redirect('/')->with('status', 'profile-deleted');
    })->name('profile.destroy');
    // --- Fin des Routes de PROFIL ---

    // --- Routes de Gestion (Personnel) ---
    Route::middleware('can:access-staff-area')->group(function () {
        
        // Gestion des Réservations
        Route::get('/reservations', ReservationManager::class)
            ->name('reservations.index');

        // Gestion des Clients
        Route::get('/clients', ClientManager::class)
            ->name('clients.index');

        // Gestion des Chambres
        Route::get('/rooms', RoomManager::class)
            ->name('rooms.index');

        // Gestion des Utilisateurs (Managers seulement)
        Route::middleware('can:manage-users')->group(function () {
            Route::get('/users', UserManager::class)
                ->name('users.index');
        });
    });
});
