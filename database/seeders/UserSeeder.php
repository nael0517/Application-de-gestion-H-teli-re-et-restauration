<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // <-- AJOUTER CETTE LIGNE !

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crée un compte Manager par défaut pour l'administration de l'hôtel
        User::create([
            'name' => 'Admin Manager',
            'email' => 'manager@hotel.com',
            'role' => 'manager', // Rôle critique pour les permissions
            'password' => Hash::make('password'), // Mot de passe par défaut : 'password'
        ]);

        // Crée un compte Réceptionniste par défaut
        User::create([
            'name' => 'John Doe',
            'email' => 'receptionist@hotel.com',
            'role' => 'receptionist',
            'password' => Hash::make('password'),
        ]);
    }
}
