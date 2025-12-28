@extends('layouts.app')
@section('content')
<h1>Modifier Client</h1>
<form action="{{ route('clients.update', $client->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="name" class="form-control" value="{{ $client->name }}" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $client->email }}" required>
    </div>
    <div class="mb-3">
        <label>Téléphone</label>
        <input type="text" name="phone" class="form-control" value="{{ $client->phone }}">
    </div>
    <button class="btn btn-success">Modifier</button>
</form>
@endsection
