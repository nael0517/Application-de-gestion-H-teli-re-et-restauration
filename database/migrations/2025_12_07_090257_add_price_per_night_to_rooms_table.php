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
        // On s'assure que la colonne n'existe pas déjà avant de la créer.
        Schema::table('rooms', function (Blueprint $table) {
            if (!Schema::hasColumn('rooms', 'price_per_night')) {
                // CORRECTION : Utilisation de 'room_type_id' comme point d'ancrage, 
                // car 'capacity' n'existe pas.
                // Si 'room_type_id' n'existe pas non plus, utilisez 'id'.
                $table->decimal('price_per_night', 10, 2)->after('room_type_id'); 
            }
        });
    }

    /**
     * Annule les migrations.
     */
    public function down(): void
    {
        // On s'assure que la colonne existe avant d'essayer de la supprimer.
        Schema::table('rooms', function (Blueprint $table) {
            if (Schema::hasColumn('rooms', 'price_per_night')) {
                $table->dropColumn('price_per_night');
            }
        });
    }
};