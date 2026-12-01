@extends('layouts.app')

@section('title', 'Equipos | Gestión deportiva')
@section('eyebrow', 'CATÁLOGO')
@section('page_title', 'Equipos')
@section('page_subtitle', 'Registra y administra los equipos.')
@section('header_action')
    <a class="btn btn-success" href="#form-equipo">Nuevo equipo</a>
@endsection

@section('content')
    <section class="card mb-4" id="form-equipo">
        <div class="card-body">
            <h2 class="h5 mb-3">Registrar equipo</h2>
            <form id="equipo-form" class="row g-3">
                <div class="col-12 col-md-8">
                    <label class="form-label" for="equipo-nombre">Nombre</label>
                    <input class="form-control" id="equipo-nombre" name="nombre" maxlength="100" required>
                </div>
                <div class="col-12 col-md-4 d-flex align-items-end">
                    <button class="btn btn-success" type="submit">Guardar equipo</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-body">
            <h2 class="h5 mb-3">Equipos registrados</h2>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead><tr><th>Equipo</th><th>Jugadores</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody id="equipos-table"><tr><td colspan="3">Cargando equipos…</td></tr></tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
