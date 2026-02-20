@extends('layout')

@section('content')

<h3>Modifier colis</h3>

<form method="POST" action="{{ route('colis.update',$colis->id) }}">
@csrf
@method('PUT')

<select name="statut" class="form-control mb-2">
<option>Enregistré</option>
<option>En transit</option>
<option>Livré</option>
</select>

<button class="btn btn-primary">Mettre à jour</button>

</form>

@endsection