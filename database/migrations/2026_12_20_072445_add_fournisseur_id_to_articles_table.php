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
    // Schema::table : modifie la table "articles" déjà existante (ne la recrée pas)
    Schema::table('articles', function (Blueprint $table) {
        // foreignId('fournisseur_id') : ajoute une colonne BIGINT UNSIGNED,
        //   même type que la clé primaire id() de fournisseurs (obligatoire pour une clé étrangère)
        // nullable() : la colonne peut être vide (NULL), sinon MySQL refuserait
        //   d'ajouter la colonne aux 3 articles déjà présents qui n'ont pas encore de fournisseur
        // constrained('fournisseurs') : crée la contrainte FOREIGN KEY vers fournisseurs.id
        //   -> impossible de mettre un fournisseur_id qui n'existe pas
        // restrictOnDelete() : ON DELETE RESTRICT -> MySQL interdit de supprimer
        //   un fournisseur tant qu'un article le référence encore
        $table->foreignId('fournisseur_id')->nullable()
              ->constrained('fournisseurs')->restrictOnDelete();
    });
}

public function down(): void
{
    // Annulation : supprime d'abord la contrainte de clé étrangère, puis la colonne
    Schema::table('articles', function (Blueprint $table) {
        $table->dropConstrainedForeignId('fournisseur_id');
    });
}
};
