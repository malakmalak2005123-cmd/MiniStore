@extends('layouts.app')
@section('content')
<h1>Ajouter Client</h1>
<form action="{{ route('clients.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Téléphone</label>
        <input type="text" name="phone" class="form-control">
    </div>
    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection
