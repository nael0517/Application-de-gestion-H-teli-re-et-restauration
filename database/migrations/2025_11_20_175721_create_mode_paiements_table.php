<?php
// database/migrations/..._create_mode_paiements_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mode_paiements', function (Blueprint $table) {
            $table->id();
            
            // Libellé (Nom) du mode de paiement (ex: Espèces, Carte Bancaire, Mvola)
            $table->string('libelle')->unique(); 
            
            // Description ou détails sur le mode (ex: Référence Mvola, Frais, etc.)
            $table->text('description')->nullable(); 
            
            // Statut pour désactiver un mode de paiement sans le supprimer
            $table->boolean('actif')->default(true); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mode_paiements');
    }
};