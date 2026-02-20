@extends('layout')

@section('content')

<div class="card p-4 shadow-sm">
<h4>Suivre un colis</h4>

<form method="POST" action="/suivi/rechercher">
@csrf

<input class="form-control mb-2"
name="numero"
placeholder="Entrez numéro de suivi">

<button class="btn btn-primary">
Rechercher
</button>

</form>
</div>

@endsection