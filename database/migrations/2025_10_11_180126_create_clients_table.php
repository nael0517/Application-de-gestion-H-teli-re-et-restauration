<?php
// database/migrations/..._create_clients_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            
            $table->string('telephone')->unique();
            $table->string('email')->nullable();
            
            // Pièce d'identité (requis pour le check-in)
            $table->string('type_piece_identite');
            $table->string('numero_piece_identite')->unique();
            
            // Adresse (requis pour la facturation)
            $table->string('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('pays')->default('Madagascar');
            
            // Traçabilité (qui a créé ce client)
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
