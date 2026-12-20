<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $table = 'commandes';

    // On ajoute client_id ; l'ancienne colonne texte "client" reste dans la liste
    protected $fillable = ['numero', 'client', 'date', 'total', 'client_id'];

    // Relation N → 1 : une commande appartient à un client.
    // On ne peut PAS l'appeler client() : $commande->client renverrait déjà
    // la colonne texte "client" du TP04 -> conflit. D'où le nom clientAssocie.
    public function clientAssocie()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}