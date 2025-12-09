<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // Ajoute la colonne 'type' uniquement si elle n'existe pas déjà.
            if (!Schema::hasColumn('rooms', 'type')) {
                // Sans ->after() pour éviter les erreurs si la colonne de référence n'existe pas.
                $table->string('type')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            if (Schema::hasColumn('rooms', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};
