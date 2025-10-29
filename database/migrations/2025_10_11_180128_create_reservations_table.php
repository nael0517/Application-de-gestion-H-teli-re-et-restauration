<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            
            // Clés étrangères
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            
            // Dates et statut
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->unsignedInteger('num_guests'); 
            
            // Statut: pending, confirmed, honored (devenue séjour), cancelled
            $table->enum('status', ['pending', 'confirmed', 'honored', 'cancelled'])->default('pending');
            
            // Détails financiers et d'annulation
            $table->decimal('total_price', 10, 2);
            $table->text('cancellation_reason')->nullable();
            
            $table->timestamps();
            
            // Index pour optimiser la recherche de disponibilité (critique pour la performance)
            $table->index(['check_in_date', 'check_out_date', 'room_id']);
        });
    }

    /**
     * Annule les migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
