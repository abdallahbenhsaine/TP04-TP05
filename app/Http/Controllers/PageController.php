<?php

namespace App\Http\Controllers;

// Imports des modèles : permettent d'écrire Fournisseur::all() au lieu de \App\Models\Fournisseur::all()
use App\Models\Fournisseur;
use App\Models\Article;
use App\Models\Client;
use App\Models\Commande;

class PageController extends Controller
{
    // Page /fournisseurs
    public function fournisseurs()
    {
        // Fournisseur::all() exécute "SELECT * FROM fournisseurs"
        // et renvoie une Collection d'objets Fournisseur.
        // view('fournisseurs', [...]) affiche resources/views/fournisseurs.blade.php
        // en lui passant la variable $fournisseurs
        return view('fournisseurs', ['fournisseurs' => Fournisseur::all()]);
    }

    // Page /articles : récupère tous les articles depuis MySQL
    public function articles()
    {
        return view('articles', ['articles' => Article::all()]);
    }

    // Page /clients : récupère tous les clients depuis MySQL
    public function clients()
    {
        return view('clients', ['clients' => Client::all()]);
    }

    // Page /commandes : récupère toutes les commandes depuis MySQL
    public function commandes()
    {
        return view('commandes', ['commandes' => Commande::all()]);
    }
}