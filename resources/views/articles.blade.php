@extends('layouts.app')
@section('title', 'Articles')

@section('content')
<h1>Liste des articles</h1>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Désignation</th>
            <th>Prix (DH)</th>
            <th>Stock</th>
            {{-- Nouvelle colonne TP05 --}}
            <th>Fournisseur</th>
        </tr>
    </thead>
    <tbody>
        {{-- $articles vient de Article::with('fournisseur')->get() :
             le fournisseur de chaque article est déjà chargé (pas de requête en plus dans la boucle) --}}
        @foreach ($articles as $article)
        <tr>
            <td>{{ $article->id }}</td>
            <td>{{ $article->designation }}</td>
            <td>{{ $article->prix }}</td>
            <td>{{ $article->stock }}</td>
            {{-- $article->fournisseur : objet Fournisseur obtenu via la relation belongsTo
                 ?->  : si l'article n'a pas de fournisseur (null), renvoie null sans erreur
                 ??   : si le résultat est null, affiche 'Non associé' --}}
            <td>{{ $article->fournisseur?->nom ?? 'Non associé' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection