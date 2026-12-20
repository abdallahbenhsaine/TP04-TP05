<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Table associée au modèle Article
    protected $table = 'articles';

    // Colonnes remplissables avec Article::create([...])
    protected $fillable = ['designation', 'prix', 'stock'];
}