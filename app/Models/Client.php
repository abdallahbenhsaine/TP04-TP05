<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    // Table associée au modèle Client
    protected $table = 'clients';

    // Colonnes remplissables avec Client::create([...])
    protected $fillable = ['nom', 'ville', 'email'];
}