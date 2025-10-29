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
        // Supprime la valeur par défaut 'receptionist'
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 255)->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Si vous annulez la migration, vous pouvez remettre la colonne comme elle était avant.
        // NOTE: Si vous ne voulez pas de retour en arrière, laissez le down vide ou retirez cette méthode.
        // Mais en général, il faut rétablir l'état initial.
        Schema::table('users', function (Blueprint $table) {
            // Rétablit la colonne pour être non-nullable avec la valeur par défaut initiale
            // Attention: si des lignes ont des rôles NULL, cela peut échouer.
            $table->string('role', 255)->default('receptionist')->change();
        });
    }
};
