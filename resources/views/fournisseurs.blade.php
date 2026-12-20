{{-- Hérite du layout commun (menu + style) --}}
@extends('layouts.app')

{{-- Remplit @yield('title') du layout --}}
@section('title', 'Fournisseurs')

{{-- Tout ce bloc est injecté à la place de @yield('content') --}}
@section('content')
<h1>Liste des fournisseurs</h1>
<table>
    <thead><tr><th>ID</th><th>Nom</th><th>Ville</th></tr></thead>
    <tbody>
        {{-- On parcourt la collection envoyée par le contrôleur ;
             $fournisseur est un OBJET Eloquent (une ligne de la table) --}}
        @foreach ($fournisseurs as $fournisseur)
        <tr>
            {{-- {{ }} affiche la valeur en l'échappant (protection contre le XSS) --}}
            <td>{{ $fournisseur->id }}</td>
            <td>{{ $fournisseur->nom }}</td>
            <td>{{ $fournisseur->ville }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection