@extends('layouts.app')

@section('title', 'Jugadores | Gestión deportiva')
@section('eyebrow', 'PLANTILLA')
@section('page_title', 'Jugadores')
@section('page_subtitle', 'Asocia cada jugador a un equipo.')
@section('header_action')
    <a class="btn btn-success" href="#form-jugador">Nuevo jugador</a>
@endsection

@section('content')
    <section class="card mb-4" id="form-jugador">
        <div class="card-body">
            <h2 class="h5 mb-3">Registrar jugador</h2>
            <form id="jugador-form" class="row g-3" enctype="multipart/form-data">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="jugador-cedula">Cédula</label>
                    <input class="form-control" id="jugador-cedula" name="cedula" maxlength="20" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="jugador-equipo">Equipo</label>
                    <select class="form-select" id="jugador-equipo" name="equipo_id" required>
                        <option value="">Selecciona un equipo</option>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="jugador-nombre">Nombre</label>
                    <input class="form-control" id="jugador-nombre" name="nombre" maxlength="100" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="jugador-apellido">Apellido</label>
                    <input class="form-control" id="jugador-apellido" name="apellido" maxlength="100" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="jugador-fecha">Fecha de nacimiento</label>
                    <input class="form-control" id="jugador-fecha" name="fecha_nacimiento" type="date" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="jugador-dorsal">Dorsal</label>
                    <input class="form-control" id="jugador-dorsal" name="dorsal" type="number" min="1" max="99" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="jugador-foto">Foto del jugador</label>
                    <input class="form-control" id="jugador-foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp">
                    <div class="form-text">JPG, PNG o WebP; máximo 5 MB.</div>
                </div>
                <div class="col-12 col-md-6 d-flex align-items-center">
                    <div id="jugador-foto-preview" class="player-photo-preview" hidden>
                        <img id="jugador-foto-preview-image" class="player-avatar rounded-circle" alt="Vista previa de la foto del jugador">
                        <span id="jugador-foto-preview-label" class="text-secondary small"></span>
                        <button id="jugador-foto-remove" class="btn btn-sm btn-outline-danger" type="button">Quitar foto</button>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-success" type="submit">Guardar jugador</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-body">
            <h2 class="h5 mb-3">Jugadores registrados</h2>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead><tr><th>Cédula</th><th>Foto</th><th>Jugador</th><th>Equipo</th><th>Dorsal</th><th>Fecha de nacimiento</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody id="jugadores-table"><tr><td colspan="7">Cargando jugadores…</td></tr></tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
