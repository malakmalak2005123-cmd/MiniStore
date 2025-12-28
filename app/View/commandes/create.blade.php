@extends('layouts.app')
@section('content')
<h1>Nouvelle Commande</h1>
<form action="{{ route('commandes.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Client</label>
        <select name="client_id" class="form-control" required>
            @foreach($clients as $client)
            <option value="{{ $client->id }}">{{ $client->name }}</option>
            @endforeach
        </select>
    </div>
    <h5>Produits</h5>
    @foreach($products as $product)
    <div class="mb-2">
        <input type="checkbox" name="products[]" value="{{ $product->id }}">
        {{ $product->name }} (Stock: {{ $product->quantity }})
        <input type="number" name="quantities[{{ $product->id }}]" min="1" max="{{ $product->quantity }}" value="1">
    </div>
    @endforeach
    <button class="btn btn-success mt-2">Créer Commande</button>
</form>
@endsection
