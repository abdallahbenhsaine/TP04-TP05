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
        Schema::create('commandes', function (Blueprint $table) {
        $table->id();
        // Numéro de commande (ex : CMD001).
        // ->unique() ajoute un index UNIQUE : deux commandes ne peuvent pas avoir le même numéro
        $table->string('numero')->unique();
        // Nom du client stocké en TEXTE (pas de clé étrangère pour l'instant,
        // la relation avec la table clients sera vue dans un TP suivant)
        $table->string('client');
        // Date de la commande : type DATE (format AAAA-MM-JJ)
        $table->date('date');
        // Montant total de la commande : DECIMAL(10,2)
        $table->decimal('total', 10, 2);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
