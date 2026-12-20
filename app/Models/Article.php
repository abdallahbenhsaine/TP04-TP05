<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'articles';

    // On ajoute fournisseur_id à la liste pour pouvoir le remplir avec create()
    protected $fillable = ['designation', 'prix', 'stock', 'fournisseur_id'];

    // Relation inverse N → 1 : un article APPARTIENT à un fournisseur.
    // belongsTo lit la colonne fournisseur_id de l'article et retrouve le fournisseur correspondant.
    // Utilisation : $article->fournisseur  (un seul objet Fournisseur, ou null)
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }
}