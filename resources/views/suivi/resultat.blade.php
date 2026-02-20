@extends('layout')

@section('content')

<h3>Résultat suivi</h3>

<p><b>Numéro :</b> {{ $colis->numero_suivi }}</p>
<p><b>Statut :</b> {{ $colis->statut }}</p>
<p><b>Expéditeur :</b> {{ $colis->expediteur }}</p>
<p><b>Destinataire :</b> {{ $colis->destinataire }}</p>

@endsection