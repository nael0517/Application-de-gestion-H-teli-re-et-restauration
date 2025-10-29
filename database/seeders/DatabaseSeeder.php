<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Désactiver la vérification des clés étrangères (crucial pour truncate)
        Schema::disableForeignKeyConstraints();
        
        // 2. Exécuter tous les seeders
        $this->call([
            UserSeeder::class, // <-- AJOUT CRUCIAL : Crée les comptes de connexion
            // RoomTypeSeeder::class, // Décommentez si vous avez ce seeder
            RoomSeeder::class, 
            BookingSeeder::class, // Doit venir APRES les utilisateurs et les chambres
        ]);

        // 3. Réactiver la vérification des clés étrangères
        Schema::enableForeignKeyConstraints();
    }
}
