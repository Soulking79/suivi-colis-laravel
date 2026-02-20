@extends('layout')

@section('content')

<h4>Liste des Colis</h4>

<table class="table table-striped shadow-sm">
<thead>
<tr>
<th>Numéro</th>
<th>Expéditeur</th>
<th>Destinataire</th>
<th>Statut</th>
</tr>
</thead>

<tbody>
@foreach($colis as $c)
<tr>
<td>{{ $c->numero_suivi }}</td>
<td>{{ $c->expediteur }}</td>
<td>{{ $c->destinataire }}</td>
<td>
<span class="badge bg-success">{{ $c->statut }}</span>
</td>
</tr>
@endforeach
</tbody>

</table>

@endsection