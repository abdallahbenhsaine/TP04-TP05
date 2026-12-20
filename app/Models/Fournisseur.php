<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $table = 'fournisseurs';
    protected $fillable = ['nom', 'ville'];

    // Relation 1 → N : UN fournisseur possède PLUSIEURS articles.
    // hasMany(Article::class, 'fournisseur_id') : Laravel cherche dans la table articles
    // toutes les lignes où articles.fournisseur_id = id de ce fournisseur.
    // Utilisation : $fournisseur->articles  (renvoie une Collection d'articles)
    public function articles()
    {
        return $this->hasMany(Article::class, 'fournisseur_id');
    }
}