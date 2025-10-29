<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations (crée la table).
     */
    public function up(): void
    {
        // Table pour les types de chambres (Ex: Standard, Deluxe, Suite)
        Schema::create('room_types', function (Blueprint $table) {
            $table->id(); // Clé primaire auto-incrémentée
            
            // Nom du type de chambre (doit être unique)
            $table->string('name')->unique(); 
            
            // Description du type de chambre (peut être vide)
            $table->text('description')->nullable(); 
            
            // Prix de base par nuit (8 chiffres au total, 2 après la virgule)
            $table->decimal('base_price', 8, 2); 
            
            // Capacité maximale d'invités
            $table->unsignedSmallInteger('max_guests'); 
            
            // colonnes created_at et updated_at
            $table->timestamps(); 
        });
    }

    /**
     * Annule les migrations (supprime la table).
     */
    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
