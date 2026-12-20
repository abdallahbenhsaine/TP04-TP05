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
    Schema::table('commandes', function (Blueprint $table) {
        // Colonne client_id (BIGINT UNSIGNED, NULL autorisé) liée à clients.id.
        // L'ancienne colonne texte "client" du TP04 n'est PAS supprimée (compatibilité)
        // restrictOnDelete() : interdit de supprimer un client qui a encore des commandes
        $table->foreignId('client_id')->nullable()
              ->constrained('clients')->restrictOnDelete();
    });
}

public function down(): void
{
    // Supprime la contrainte puis la colonne client_id
    Schema::table('commandes', function (Blueprint $table) {
        $table->dropConstrainedForeignId('client_id');
    });
}
};
