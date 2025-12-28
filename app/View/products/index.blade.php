@extends('layouts.app')
@section('content')
<h1>Produits</h1>
<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Ajouter Produit</a>
@if($products->count())
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th><th>Nom</th><th>Prix</th><th>Quantité</th><th>Catégorie</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->price }} DH</td>
            <td>{{ $product->quantity }}</td>
            <td>{{ $product->category->name ?? 'Sans catégorie' }}</td>
            <td>
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>Aucun produit trouvé.</p>
@endif
@endsection
