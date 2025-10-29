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
        Schema::create('stays', function (Blueprint $table) {
            $table->id();
            
            // Clé étrangère vers la réservation (doit être unique car une Réservation donne 1 Séjour)
            $table->foreignId('reservation_id')->unique()->constrained()->onDelete('cascade');
            
            // Dates réelles
            $table->dateTime('actual_check_in');
            $table->dateTime('actual_check_out')->nullable(); // Nullable si séjour en cours
            
            $table->decimal('total_bill', 10, 2)->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Annule les migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stays');
    }
};
