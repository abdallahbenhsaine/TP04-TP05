<?php

namespace App\Http\Controllers;

// Imports des modèles : permettent d'écrire Fournisseur::all() au lieu de \App\Models\Fournisseur::all()
use App\Models\Fournisseur;
use App\Models\Article;
use App\Models\Client;
use App\Models\Commande;

class PageController extends Controller
{
        public function fournisseurs()
    {
        // withCount('articles') : ajoute à chaque fournisseur un attribut articles_count
        // calculé en SQL (sous-requête COUNT), sans charger tous les articles
        $fournisseurs = Fournisseur::withCount('articles')->get();

        // compact('fournisseurs') = ['fournisseurs' => $fournisseurs]
        return view('fournisseurs', compact('fournisseurs'));
    }

    public function articles()
    {
        // with('fournisseur') : "eager loading" -> charge tous les fournisseurs en 1 seule requête
        // au lieu d'1 requête par article dans la boucle (problème N+1)
        $articles = Article::with('fournisseur')->get();
        return view('articles', compact('articles'));
    }

    public function clients()
    {
        // Ajoute commandes_count à chaque client
        $clients = Client::withCount('commandes')->get();
        return view('clients', compact('clients'));
    }

    public function commandes()
    {
        // Charge à l'avance le client associé de chaque commande
        $commandes = Commande::with('clientAssocie')->get();
        return view('commandes', compact('commandes'));
    }
}