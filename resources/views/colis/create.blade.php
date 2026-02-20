@extends('layout')

@section('content')

<h3>Enregistrer un colis</h3>

<form method="POST" action="{{ route('colis.store') }}">
@csrf

<input name="expediteur" class="form-control mb-2" placeholder="Expéditeur">
<input name="destinataire" class="form-control mb-2" placeholder="Destinataire">
<input name="telephone" class="form-control mb-2" placeholder="Téléphone">

<textarea name="adresse_depart" class="form-control mb-2" placeholder="Adresse départ"></textarea>
<textarea name="adresse_arrivee" class="form-control mb-2" placeholder="Adresse arrivée"></textarea>

<button class="btn btn-success">Enregistrer</button>

</form>

@endsection