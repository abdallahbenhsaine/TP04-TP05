<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    // Table associée au modèle Commande
    protected $table = 'commandes';

    // Colonnes remplissables avec Commande::create([...])
    protected $fillable = ['numero', 'client', 'date', 'total'];
}