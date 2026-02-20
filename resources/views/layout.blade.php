<!DOCTYPE html>
<html>
<head>
<title>Gestion Colis</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>

<div class="d-flex">

<!-- SIDEBAR -->
<div class="sidebar">
<h4 class="text-white text-center mt-3">Transport</h4>

<a href="/">Dashboard</a>
<a href="/colis">Colis</a>
<a href="/colis/create">Nouveau Colis</a>
<a href="/suivi">Suivi</a>

</div>

<!-- CONTENT -->
<div class="content p-4 w-100">

<nav class="navbar bg-white shadow-sm mb-4">
<span class="fw-bold">Système de Gestion de Colis</span>
</nav>

@yield('content')

</div>

</div>

</body>
</html>