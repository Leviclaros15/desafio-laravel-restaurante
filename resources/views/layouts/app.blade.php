<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Restaurante App') | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f6f7fb; }
        .navbar-brand { font-weight:700; letter-spacing:.3px; }
        .card { border:0; box-shadow:0 2px 10px rgba(0,0,0,.05); }
        .table thead { background:#212529; color:#fff; }
        footer { color:#6c757d; font-size:.9rem; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-cup-hot-fill"></i> {{ config('app.name', 'Restaurante') }}
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('restaurantes.index') }}"><i class="bi bi-shop"></i> Restaurantes</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('categorias.index') }}"><i class="bi bi-tags"></i> Categorías</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('platillos.index') }}"><i class="bi bi-egg-fried"></i> Platillos</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('ingredientes.index') }}"><i class="bi bi-basket"></i> Ingredientes</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center py-3 border-top bg-white">
    <small>&copy; {{ date('Y') }} {{ config('app.name') }} · Desafío Práctico #03 · Laravel MVC</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
