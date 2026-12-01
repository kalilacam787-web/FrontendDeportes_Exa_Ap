@extends('layouts.app')

@section('title', 'Goles | Gestión deportiva')
@section('eyebrow', 'MARCADORES')
@section('page_title', 'Goles')
@section('page_subtitle', 'Registra los goles y el jugador que los anotó.')
@section('header_action')
    <a class="btn btn-success" href="#form-gol">Nuevo gol</a>
@endsection

@section('content')
    <section class="card mb-4" id="form-gol">
        <div class="card-body">
            <h2 class="h5 mb-3">Registrar gol</h2>
            <form id="gol-form" class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label" for="gol-jugador">Jugador</label>
                    <select class="form-select" id="gol-jugador" name="id_jugador" required>
                        <option value="">Selecciona un jugador</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="gol-minuto">Minuto</label>
                    <input class="form-control" id="gol-minuto" name="minuto" type="number" min="0" max="120" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="gol-fecha">Fecha</label>
                    <input class="form-control" id="gol-fecha" name="fecha" type="date" required>
                </div>
                <div class="col-12">
                    <button class="btn btn-success" type="submit">Guardar gol</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-body">
            <h2 class="h5 mb-3">Goles registrados</h2>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead><tr><th>Fecha</th><th>Minuto</th><th>Jugador</th><th>Equipo</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody id="goles-table"><tr><td colspan="5">Cargando goles…</td></tr></tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
