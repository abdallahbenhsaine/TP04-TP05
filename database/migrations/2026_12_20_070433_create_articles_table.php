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
        Schema::create('articles', function (Blueprint $table) {
        $table->id();
        // Libellé de l'article (ex : Clavier) : VARCHAR(255)
        $table->string('designation');
        // Prix : DECIMAL(10,2) -> 10 chiffres au total dont 2 après la virgule.
        // On utilise decimal (et pas float) pour éviter les erreurs d'arrondi sur l'argent
        $table->decimal('prix', 10, 2);
        // Quantité en stock : INT UNSIGNED -> entier qui ne peut pas être négatif
        $table->unsignedInteger('stock');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
