<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Assurez-vous que la table 'room_types' est créée avant cette migration !
        // (Elle est implicitement requise par la foreign key ci-dessous)
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            // Correction 1: Assure la colonne 'room_number' existe (unique)
            $table->string('room_number')->unique()->comment('Numéro de chambre unique'); 

            // Correction 2: Ajout de la clé étrangère 'room_type_id'
            $table->foreignId('room_type_id')
                  ->constrained() // Utilise la convention pour lier à 'room_types'
                  ->onDelete('cascade')
                  ->comment('Lien vers le type de chambre (Ex: Simple, Double, Suite)');
            
            // Colonne pour le statut (disponible, indisponible, maintenance)
            $table->enum('status', ['available', 'unavailable', 'maintenance'])->default('available');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
