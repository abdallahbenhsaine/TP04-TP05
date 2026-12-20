{{-- Hérite du layout commun (menu + style) --}}
@extends('layouts.app')

{{-- Titre de l'onglet du navigateur --}}
@section('title', 'Fournisseurs')

@section('content')
<h1>Liste des fournisseurs</h1>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Ville</th>
            {{-- Nouvelle colonne TP05 --}}
            <th>Nombre d’articles</th>
        </tr>
    </thead>
    <tbody>
        {{-- $fournisseurs vient de Fournisseur::withCount('articles')->get() --}}
        @foreach ($fournisseurs as $fournisseur)
        <tr>
            <td>{{ $fournisseur->id }}</td>
            <td>{{ $fournisseur->nom }}</td>
            <td>{{ $fournisseur->ville }}</td>
            {{-- articles_count : attribut ajouté automatiquement par withCount('articles').
                 Il contient le nombre d'articles liés à ce fournisseur (COUNT SQL) --}}
            <td>{{ $fournisseur->articles_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection