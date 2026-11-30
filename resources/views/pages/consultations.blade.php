@extends('layouts.app')

@section('title', 'Consultas | Ruta Motor')
@section('breadcrumb', 'Consultas')
@section('eyebrow', 'CONSULTA DE VEHÍCULOS')
@section('page_title', 'Coches y revisiones')
@section('page_subtitle', 'Consulta cada vehículo junto a su propietario y estado técnico.')

@section('content')
    <section class="content-card query-panel" id="consultas-panel">
        <div class="card-heading"><div><p class="eyebrow">BUSCAR VEHÍCULO</p><h2>Consulta de revisiones</h2><p>Selecciona un coche para revisar su información y su historial técnico.</p></div><span class="query-icon">⌕</span></div>
        <form class="query-form">
            <label class="field"><span>Coche</span><select id="consulta-coche"><option value="">Todos los coches</option></select></label>
            <label class="field"><span>Cliente propietario</span><select id="consulta-cliente"><option value="">Todos los clientes</option></select></label>
            <button class="button button-primary" type="submit">Consultar <span>→</span></button>
        </form>
    </section>

    <div class="section-heading">
        <div><p class="eyebrow">RESULTADOS</p><h2>Vehículos y su revisión técnica</h2></div>
        <span class="demo-label"><span></span> Datos en tiempo real</span>
    </div>
    <section class="content-card">
        <div class="table-wrap">
            <table class="consultation-table">
                <thead><tr><th>COCHE</th><th>PROPIETARIO</th><th>ÚLTIMA REVISIÓN</th><th>ACEITE</th><th>FILTRO</th><th>FRENOS</th><th class="align-right">HISTORIAL</th></tr></thead>
                <tbody id="consultas-table"><tr><td colspan="7">No hay resultados.</td></tr></tbody>
            </table>
        </div>
        <div class="table-footer"><span>Datos cargados desde el backend</span><span class="legend"><i class="legend-good"></i> En buen estado <i class="legend-warning"></i> Revisar</span></div>
    </section>

    <section class="content-card" id="historial">
        <div class="card-heading card-heading-row"><div><p class="eyebrow">HISTORIAL DEL VEHÍCULO</p><h2>Vehículo seleccionado</h2><p>Sin revisiones registradas</p></div><span class="car-thumb car-thumb-blue car-thumb-large">🚘</span></div>
        <div class="timeline">
            <div class="timeline-item"><span class="timeline-dot timeline-dot-muted"></span><div><strong>Sin historial</strong><p>No hay revisiones disponibles.</p></div></div>
        </div>
    </section>
    <p class="prototype-note">Los filtros y resultados se generan desde clientes, coches y revisiones reales.</p>
@endsection
