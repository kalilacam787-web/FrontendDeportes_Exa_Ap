@extends('layouts.app')

@section('title', 'Inicio | Ruta Motor')
@section('breadcrumb', 'Inicio')
@section('eyebrow', 'PANEL DE CONTROL')
@section('page_title', 'Todo en marcha.')
@section('page_subtitle', 'Bienvenido al panel de gestión de tu concesionario.')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <span class="hero-kicker"><span></span> TU CONCESIONARIO, EN UN SOLO LUGAR</span>
            <h2>Cada cliente.<br>Cada coche. <em>En orden.</em></h2>
            <p>Gestiona tu cartera de clientes y mantén al día las revisiones técnicas de cada vehículo.</p>
            <a class="button button-light" href="{{ route('clients') }}">Explorar clientes <span>→</span></a>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="art-orbit orbit-one"></div>
            <div class="art-orbit orbit-two"></div>
            <div class="art-card"><span>REVISIÓN</span><strong>Todo listo</strong><i>✓</i></div>
            <div class="art-car">🚘</div>
            <div class="art-caption"><span class="status-dot"></span> Gestión simplificada</div>
        </div>
        <span class="hero-index">01 <span>/</span> 05</span>
    </section>

    <div class="section-heading">
        <div><p class="eyebrow">VISTA GENERAL</p><h2>Tu actividad</h2></div>
        <span class="demo-label"><span></span> Datos en tiempo real</span>
    </div>
    <section class="metric-grid">
        <article class="metric-card"><span class="metric-icon icon-violet">◉</span><span class="metric-label">CLIENTES</span><strong>128</strong><span class="metric-note">Registros de clientes</span><a href="{{ route('clients') }}">Ver clientes <b>↗</b></a></article>
        <article class="metric-card"><span class="metric-icon icon-blue">▰</span><span class="metric-label">COCHES</span><strong>86</strong><span class="metric-note">Vehículos registrados</span><a href="{{ route('cars') }}">Ver coches <b>↗</b></a></article>
        <article class="metric-card"><span class="metric-icon icon-green">✓</span><span class="metric-label">REVISIONES</span><strong>64</strong><span class="metric-note">Revisiones registradas</span><a href="{{ route('inspections') }}">Ver revisiones <b>↗</b></a></article>
    </section>

    <div class="section-heading section-heading-spaced">
        <div><p class="eyebrow">ACCESO RÁPIDO</p><h2>¿Qué necesitas hacer?</h2></div>
    </div>
    <section class="shortcut-grid">
        <a class="shortcut-card" href="{{ route('clients') }}"><span class="shortcut-icon icon-violet">＋</span><span><strong>Registrar un cliente</strong><small>Datos de contacto y vehículos</small></span><b>→</b></a>
        <a class="shortcut-card" href="{{ route('cars') }}"><span class="shortcut-icon icon-blue">＋</span><span><strong>Registrar un coche</strong><small>Vehículo y cliente propietario</small></span><b>→</b></a>
        <a class="shortcut-card" href="{{ route('inspections') }}"><span class="shortcut-icon icon-green">＋</span><span><strong>Nueva revisión</strong><small>Estado de aceite, filtro y frenos</small></span><b>→</b></a>
        <a class="shortcut-card" href="{{ route('consultations') }}"><span class="shortcut-icon icon-amber">⌕</span><span><strong>Consultar revisiones</strong><small>Vehículos y su historial técnico</small></span><b>→</b></a>
    </section>
    <p class="prototype-note">Las cifras se consultan desde el backend.</p>
@endsection
