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
                <tbody id="consultas-table">
                    <tr><td><span class="table-car"><span class="car-thumb car-thumb-blue">🚘</span><span><strong>Mazda 3</strong><small>Grand Touring · Gris</small></span></span></td><td><span class="table-person"><span class="avatar avatar-purple">CM</span><span><strong>Camila Martínez</strong><small>CC 1032456789</small></span></span></td><td><strong class="code-cell">REV-2024-018</strong><small class="table-subline">Registro de ejemplo</small></td><td><span class="component-good">✓</span></td><td><span class="component-good">✓</span></td><td><span class="component-good">✓</span></td><td class="align-right"><a class="text-link" href="#historial">Ver historial →</a></td></tr>
                    <tr><td><span class="table-car"><span class="car-thumb car-thumb-sand">🚙</span><span><strong>Toyota Corolla Cross</strong><small>Híbrido XEI · Blanco</small></span></span></td><td><span class="table-person"><span class="avatar avatar-purple">CM</span><span><strong>Camila Martínez</strong><small>CC 1032456789</small></span></span></td><td><strong class="code-cell">REV-2024-017</strong><small class="table-subline">Registro de ejemplo</small></td><td><span class="component-good">✓</span></td><td><span class="component-warning">!</span></td><td><span class="component-good">✓</span></td><td class="align-right"><a class="text-link" href="#historial">Ver historial →</a></td></tr>
                    <tr><td><span class="table-car"><span class="car-thumb car-thumb-red">🚗</span><span><strong>Chevrolet Onix</strong><small>Premier Turbo · Rojo</small></span></span></td><td><span class="table-person"><span class="avatar avatar-blue">JR</span><span><strong>Juan Rodríguez</strong><small>CC 80123456</small></span></span></td><td><strong class="code-cell">REV-2024-016</strong><small class="table-subline">Registro de ejemplo</small></td><td><span class="component-warning">!</span></td><td><span class="component-good">✓</span></td><td><span class="component-alert">!</span></td><td class="align-right"><a class="text-link" href="#historial">Ver historial →</a></td></tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer"><span>Datos cargados desde el backend</span><span class="legend"><i class="legend-good"></i> En buen estado <i class="legend-warning"></i> Revisar</span></div>
    </section>

    <section class="content-card" id="historial">
        <div class="card-heading card-heading-row"><div><p class="eyebrow">HISTORIAL DEL VEHÍCULO</p><h2>Mazda 3 · KLM 482</h2><p>Camila Martínez · 2 revisiones registradas</p></div><span class="car-thumb car-thumb-blue car-thumb-large">🚘</span></div>
        <div class="timeline">
            <div class="timeline-item"><span class="timeline-dot"></span><div><strong>REV-2024-018 <span class="status-pill status-green"><i></i> Todos en buen estado</span></strong><p>Aceite, filtro y frenos revisados.</p></div></div>
            <div class="timeline-item"><span class="timeline-dot timeline-dot-muted"></span><div><strong>REV-2023-009</strong><p>Aceite y frenos en buen estado · Filtro por revisar.</p></div></div>
        </div>
    </section>
    <p class="prototype-note">Los filtros y resultados se generan desde clientes, coches y revisiones reales.</p>
@endsection
