@extends('layouts.app')

@section('title', 'Inicio | Gestión deportiva')
@section('eyebrow', 'PANEL PRINCIPAL')
@section('page_title', 'Gestión de fútbol')
@section('page_subtitle', 'Administra equipos, jugadores y goles desde un solo lugar.')

@section('content')
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <section class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Equipos</h2>
                    <p class="display-6 mb-3" id="equipos-count">—</p>
                    <a class="btn btn-outline-success" href="{{ route('teams') }}">Ver equipos</a>
                </div>
            </section>
        </div>
        <div class="col-12 col-md-4">
            <section class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Jugadores</h2>
                    <p class="display-6 mb-3" id="jugadores-count">—</p>
                    <a class="btn btn-outline-success" href="{{ route('players') }}">Ver jugadores</a>
                </div>
            </section>
        </div>
        <div class="col-12 col-md-4">
            <section class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Goles</h2>
                    <p class="display-6 mb-3" id="goles-count">—</p>
                    <a class="btn btn-outline-success" href="{{ route('goals') }}">Ver goles</a>
                </div>
            </section>
        </div>
    </div>
@endsection
