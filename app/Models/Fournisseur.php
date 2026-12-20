<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Le modèle Fournisseur représente UNE ligne de la table fournisseurs sous forme d'objet PHP
class Fournisseur extends Model
{
    // Nom de la table associée, écrit explicitement.
    // (Laravel le devinerait seul en mettant le nom du modèle au pluriel, mais on le précise pour être clair)
    protected $table = 'fournisseurs';

    // Liste des colonnes autorisées lors d'un "mass assignment" (Fournisseur::create([...])).
    // Protection : un champ non listé ici (ex : id) ne peut pas être rempli via create()
    protected $fillable = ['nom', 'ville'];
}