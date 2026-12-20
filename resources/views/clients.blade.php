@extends('layouts.app')
@section('title', 'Clients')

@section('content')
<h1>Liste des clients</h1>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Ville</th>
            <th>Email</th>
            {{-- Nouvelle colonne TP05 --}}
            <th>Nombre de commandes</th>
        </tr>
    </thead>
    <tbody>
        {{-- $clients vient de Client::withCount('commandes')->get() --}}
        @foreach ($clients as $client)
        <tr>
            <td>{{ $client->id }}</td>
            <td>{{ $client->nom }}</td>
            <td>{{ $client->ville }}</td>
            <td>{{ $client->email }}</td>
            {{-- commandes_count : nombre de commandes liées à ce client (ajouté par withCount) --}}
            <td>{{ $client->commandes_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection