<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fa">
    <meta name="api-base" content="{{ rtrim(env('API_URL', 'http://127.0.0.1:8000/api'), '/') }}">
    <title>@yield('title', 'Ruta Motor')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        {{-- Este menú acompaña todas las pantallas y facilita volver al inicio. --}}
        <aside class="sidebar">
            <a class="brand" href="{{ route('home') }}" aria-label="Ruta Motor, inicio">
                <span class="brand-mark">R</span>
                <span class="brand-copy"><strong>ruta motor</strong><small>GESTIÓN AUTOMOTRIZ</small></span>
            </a>

            <p class="nav-caption">MENÚ PRINCIPAL</p>
            <nav class="main-nav" aria-label="Navegación principal">
                <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">
                    <span class="nav-icon">⌂</span><span>Inicio</span>
                </a>
                <a class="nav-link {{ request()->routeIs('clients') ? 'is-active' : '' }}" href="{{ route('clients') }}">
                    <span class="nav-icon">◉</span><span>Clientes</span><span class="nav-arrow">›</span>
                </a>
                <a class="nav-link {{ request()->routeIs('cars') ? 'is-active' : '' }}" href="{{ route('cars') }}">
                    <span class="nav-icon">▰</span><span>Coches</span><span class="nav-arrow">›</span>
                </a>
                <a class="nav-link {{ request()->routeIs('inspections') ? 'is-active' : '' }}" href="{{ route('inspections') }}">
                    <span class="nav-icon">✓</span><span>Revisiones técnicas</span><span class="nav-arrow">›</span>
                </a>
                <a class="nav-link {{ request()->routeIs('consultations') ? 'is-active' : '' }}" href="{{ route('consultations') }}">
                    <span class="nav-icon">▤</span><span>Consultas</span><span class="nav-arrow">›</span>
                </a>
            </nav>

            <div class="sidebar-note">
                <span class="note-icon">✳</span>
                <strong>Tu concesionario, en orden.</strong>
                <p>Administra clientes, vehículos y su historial técnico desde un solo lugar.</p>
            </div>
            <div class="sidebar-footer"><span class="status-dot"></span> Panel de gestión <span>VISTAS</span></div>
        </aside>

        <main class="main-area">
            <header class="topbar">
                <div class="breadcrumbs"><a href="{{ route('home') }}">Ruta Motor</a><span>/</span><span>@yield('breadcrumb', 'Inicio')</span></div>
                <div class="topbar-meta"><span class="topbar-dot"></span> Panel del concesionario</div>
            </header>
            <div class="page-content">
                <div class="page-heading">
                    <div>
                        <p class="eyebrow">@yield('eyebrow', 'PANEL DE CONTROL')</p>
                        <h1>@yield('page_title', 'Bienvenido')</h1>
                        <p class="page-subtitle">@yield('page_subtitle')</p>
                    </div>
                    @hasSection('header_action')
                        <div class="heading-action">@yield('header_action')</div>
                    @endif
                </div>
                @yield('content')
                <footer class="page-footer"><span>RUTA MOTOR</span><span>Gestión de concesionario</span></footer>
            </div>
        </main>
    </div>
</body>
</html>
