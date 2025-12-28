@extends('layouts.app')
@section('content')
<h1>Modifier Produit</h1>
<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
    </div>
    <div class="mb-3">
        <label>Prix</label>
        <input type="number" name="price" class="form-control" value="{{ $product->price }}" step="0.01" required>
    </div>
    <div class="mb-3">
        <label>Quantité</label>
        <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}" required>
    </div>
    <div class="mb-3">
        <label>Catégorie</label>
        <select name="category_id" class="form-control" required>
            @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-success">Modifier</button>
</form>
@endsection
