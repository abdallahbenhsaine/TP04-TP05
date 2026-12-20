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
        // Crée la table "fournisseurs"
        Schema::create('fournisseurs', function (Blueprint $table) {
            // Clé primaire "id" : BIGINT UNSIGNED AUTO_INCREMENT (identifiant unique de chaque fournisseur)
            $table->id();
            // Nom du fournisseur : VARCHAR(255)
            $table->string('nom');
            // Ville du fournisseur : VARCHAR(255)
            $table->string('ville');
            // Ajoute created_at et updated_at, remplies automatiquement par Eloquent
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};
