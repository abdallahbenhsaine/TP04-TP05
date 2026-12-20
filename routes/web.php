<?php

use Illuminate\Support\Facades\Route;
// Import du contrôleur pour pouvoir écrire PageController::class
use App\Http\Controllers\PageController;

// Page d'accueil : redirige directement vers la liste des fournisseurs
Route::get('/', function () {
    return redirect()->route('fournisseurs');
});

// Chaque route :
//  - Route::get('/url', ...)          -> répond aux requêtes GET sur cette URL
//  - [PageController::class, 'xxx']   -> appelle la méthode xxx du contrôleur
//  - ->name('xxx')                    -> donne un NOM à la route, utilisé par route('xxx') dans le menu
Route::get('/fournisseurs', [PageController::class, 'fournisseurs'])->name('fournisseurs');
Route::get('/articles',     [PageController::class, 'articles'])->name('articles');
Route::get('/clients',      [PageController::class, 'clients'])->name('clients');
Route::get('/commandes',    [PageController::class, 'commandes'])->name('commandes');