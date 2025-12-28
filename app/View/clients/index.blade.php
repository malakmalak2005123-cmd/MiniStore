@extends('layouts.app')
@section('content')
<h1>Clients</h1>
<a href="{{ route('clients.create') }}" class="btn btn-primary mb-3">Ajouter Client</a>
@if($clients->count())
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th><th>Nom</th><th>Email</th><th>Téléphone</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($clients as $client)
        <tr>
            <td>{{ $client->id }}</td>
            <td>{{ $client->name }}</td>
            <td>{{ $client->email }}</td>
            <td>{{ $client->phone }}</td>
            <td>
                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>Aucun client trouvé.</p>
@endif
@endsection
