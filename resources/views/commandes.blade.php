@extends('layouts.app')
@section('title', 'Commandes')

@section('content')
<h1>Liste des commandes</h1>
<table>
    <thead>
        {{-- En-tête inchangé : la colonne Client est conservée --}}
        <tr>
            <th>N° commande</th>
            <th>Client</th>
            <th>Date</th>
            <th>Total (DH)</th>
        </tr>
    </thead>
    <tbody>
        {{-- $commandes vient de Commande::with('clientAssocie')->get() --}}
        @foreach ($commandes as $commande)
        <tr>
            <td>{{ $commande->numero }}</td>
            {{-- AVANT (TP04) : {{ $commande->client }} -> simple texte stocké dans la commande
                 MAINTENANT : nom lu dans la table clients grâce à la relation clientAssocie (client_id).
                 ?-> et ?? évitent une erreur si la commande n'a pas de client associé --}}
            <td>{{ $commande->clientAssocie?->nom ?? 'Non associé' }}</td>
            <td>{{ $commande->date }}</td>
            <td>{{ $commande->total }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection