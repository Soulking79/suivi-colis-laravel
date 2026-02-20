@extends('layout')

@section('content')

<div class="row">

<div class="col-md-4">
<div class="card card-stat p-3">
<h6>Total Colis</h6>
<h2>{{ $total }}</h2>
</div>
</div>

<div class="col-md-4">
<div class="card card-stat p-3">
<h6>En Transit</h6>
<h2>{{ $transit }}</h2>
</div>
</div>

<div class="col-md-4">
<div class="card card-stat p-3">
<h6>Livrés</h6>
<h2>{{ $livre }}</h2>
</div>
</div>

</div>

@endsection