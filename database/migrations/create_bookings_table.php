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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Clés Étrangères (Foreign Keys)
            
            // 1. Clé vers la table 'rooms'
            $table->foreignId('room_id')
                  ->constrained() // Assure que la colonne existe
                  ->onUpdate('cascade')
                  ->onDelete('restrict'); // Empêche la suppression d'une chambre si elle a des réservations
            
            // 2. Clé vers la table 'clients'
            $table->foreignId('client_id')
                  ->constrained() // Assure que la colonne existe
                  ->onUpdate('cascade')
                  ->onDelete('restrict'); // Empêche la suppression d'un client s'il a des réservations

            // Données de la réservation
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->decimal('total_price', 8, 2); // Prix total (ex: 999999.99)
            $table->enum('status', ['pending', 'confirmed', 'checked_in', 'completed', 'cancelled'])
                  ->default('pending'); // Statut de la réservation

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
