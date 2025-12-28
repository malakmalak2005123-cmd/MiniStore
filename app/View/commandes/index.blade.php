@extends('layouts.app')
@section('content')
<h1>Commandes</h1>
<a href="{{ route('commandes.create') }}" class="btn btn-primary mb-3">Nouvelle Commande</a>
@if($commandes->count())
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th><th>Client</th><th>Total</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($commandes as $commande)
        <tr>
            <td>{{ $commande->id }}</td>
            <td>{{ $commande->client->name }}</td>
            <td>{{ $commande->total }} DH</td>
            <td>
                <a href="{{ route('commandes.show', $commande->id) }}" class="btn btn-info btn-sm">Voir</a>
                <form action="{{ route('commandes.destroy', $commande->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>Aucune commande trouvée.</p>
@endif
@endsection
