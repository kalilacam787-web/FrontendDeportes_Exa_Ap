<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#198754">
    <meta name="api-base" content="{{ rtrim(env('API_URL', 'http://127.0.0.1:8002/api'), '/') }}">
    <title>@yield('title', 'Gestión deportiva')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary">
    <nav class="navbar navbar-expand navbar-dark bg-success">
        <div class="container-fluid">
            <a class="navbar-brand fw-semibold" href="{{ route('home') }}">Gestión deportiva</a>
            <div class="navbar-nav flex-row flex-wrap gap-2">
                <a class="nav-link px-2 {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a>
                <a class="nav-link px-2 {{ request()->routeIs('teams') ? 'active' : '' }}" href="{{ route('teams') }}">Equipos</a>
                <a class="nav-link px-2 {{ request()->routeIs('players') ? 'active' : '' }}" href="{{ route('players') }}">Jugadores</a>
                <a class="nav-link px-2 {{ request()->routeIs('goals') ? 'active' : '' }}" href="{{ route('goals') }}">Goles</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <header class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
            <div>
                <p class="text-uppercase text-secondary small fw-semibold mb-1">@yield('eyebrow', 'PANEL DE CONTROL')</p>
                <h1 class="h2 mb-1">@yield('page_title', 'Bienvenido')</h1>
                <p class="text-secondary mb-0">@yield('page_subtitle')</p>
            </div>
            @hasSection('header_action')
                <div>@yield('header_action')</div>
            @endif
        </header>

        @yield('content')

        <footer class="border-top mt-4 pt-3 d-flex justify-content-between text-secondary small">
            <span>Gestión deportiva</span>
            <span>Equipos, jugadores y goles</span>
        </footer>
    </main>
</body>
</html>
