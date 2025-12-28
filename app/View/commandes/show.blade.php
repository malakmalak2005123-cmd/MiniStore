@extends('layouts.app')
@section('content')
<h1>Détails Commande #{{ $commande->id }}</h1>
<p><strong>Client:</strong> {{ $commande->client->name }}</p>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produit</th><th>Quantité</th><th>Prix</th>
        </tr>
    </thead>
    <tbody>
        @foreach($commande->products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->pivot->quantity }}</td>
            <td>{{ $product->price * $product->pivot->quantity }} DH</td>
        </tr>
        @endforeach
    </tbody>
</table>
<p><strong>Total:</strong> {{ $commande->total }} DH</p>
@endsection
