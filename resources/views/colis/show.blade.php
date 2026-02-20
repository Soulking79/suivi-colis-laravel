@extends('layout')

@section('content')

<h3>Détails colis</h3>

<p><b>Numéro :</b> {{ $colis->numero_suivi }}</p>
<p><b>Expéditeur :</b> {{ $colis->expediteur }}</p>
<p><b>Destinataire :</b> {{ $colis->destinataire }}</p>
<p><b>Statut :</b> {{ $colis->statut }}</p>

@endsection