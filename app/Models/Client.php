<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';
    protected $fillable = ['nom', 'ville', 'email'];

    // Relation 1 → N : UN client passe PLUSIEURS commandes
    // (lignes de commandes où commandes.client_id = id de ce client)
    public function commandes()
    {
        return $this->hasMany(Commande::class, 'client_id');
    }
}