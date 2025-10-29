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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();

            // AJOUTÉ/CORRIGÉ : Clé étrangère vers la table users. 
            // Ceci est nécessaire si un client est aussi un utilisateur de l'application (loggé).
            // Le fait de le rendre nullable (->nullable()) permet de créer des clients 
            // qui ne sont pas forcément des utilisateurs de l'application (ex: enregistrement rapide).
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique(); // L'email doit être unique pour un client
            $table->string('phone')->nullable();
            
            // Autres champs que vous pourriez avoir :
            // $table->string('address')->nullable(); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
