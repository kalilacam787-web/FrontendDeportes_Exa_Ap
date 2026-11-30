@extends('layouts.app')

@section('title', 'Revisiones técnicas | Ruta Motor')
@section('breadcrumb', 'Revisiones técnicas')
@section('eyebrow', 'MANTENIMIENTO Y CONTROL')
@section('page_title', 'Revisiones técnicas')
@section('page_subtitle', 'Registra el estado de cada componente y consulta las revisiones de los coches.')
@section('header_action')
    <a class="button button-primary" href="#nueva-revision"><span>＋</span> Nueva revisión</a>
@endsection

@section('content')
    <section class="metric-grid metric-grid-compact">
        <article class="metric-card metric-card-horizontal"><span class="metric-icon icon-green">✓</span><span><small>REVISIONES REGISTRADAS</small><strong id="revisions-count">0</strong></span></article>
        <article class="metric-card metric-card-horizontal"><span class="metric-icon icon-blue">▰</span><span><small>COCHES CON HISTORIAL</small><strong>0</strong></span></article>
        <article class="metric-card metric-card-horizontal"><span class="metric-icon icon-amber">◷</span><span><small>REQUIEREN ATENCIÓN</small><strong>0</strong></span></article>
    </section>

    <section class="content-card" id="nueva-revision">
        <div class="card-heading"><div><p class="eyebrow">NUEVO REGISTRO</p><h2>Registrar revisión</h2><p>Asocia la revisión a un coche e indica el estado de sus componentes.</p></div><span class="step-badge">01</span></div>
        <form class="form-grid form-grid-two" id="revision-form">
            <label class="field"><span>Código de revisión <b>*</b></span><input name="codigo" type="text" required maxlength="20" placeholder="Código de la revisión"><small>Identificador único de la revisión</small></label>
            <label class="field"><span>Coche <b>*</b></span><select name="coche_id" id="revision-coche" required><option value="">Selecciona un coche</option></select></label>
            <fieldset class="field field-span-2 component-fieldset"><legend>Estado de los componentes</legend><p>Marca las casillas de los componentes en buen estado.</p><div class="component-options">
                <label class="component-option"><input name="aceite" type="checkbox"><span class="component-check">✓</span><span><strong>Aceite</strong><small>Estado del aceite</small></span></label>
                <label class="component-option"><input name="filtro" type="checkbox"><span class="component-check">✓</span><span><strong>Filtro</strong><small>Estado del filtro</small></span></label>
                <label class="component-option"><input name="frenos" type="checkbox"><span class="component-check">✓</span><span><strong>Frenos</strong><small>Estado de los frenos</small></span></label>
            </div></fieldset>
            <div class="form-actions field-span-2"><span><b>*</b> Campos requeridos</span><button class="button button-primary" type="submit">Guardar revisión <span>→</span></button></div>
        </form>
    </section>

    <section class="content-card">
        <div class="card-heading card-heading-row"><div><p class="eyebrow">HISTORIAL TÉCNICO</p><h2>Revisiones registradas <span class="count-pill">0</span></h2></div><label class="search-box"><span>⌕</span><input type="search" placeholder="Buscar código o coche..."></label></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>CÓDIGO</th><th>COCHE</th><th>ACEITE</th><th>FILTRO</th><th>FRENOS</th><th class="align-right">ACCIONES</th></tr></thead>
                <tbody id="revisions-table"><tr><td colspan="6">No hay revisiones registradas.</td></tr></tbody>
            </table>
        </div>
        <div class="table-footer"><span>Datos cargados desde el backend</span></div>
    </section>

    <section class="content-card">
        <div class="card-heading"><div><p class="eyebrow">EDICIÓN</p><h2>Actualizar revisión</h2><p>Modifica los resultados o reasigna el coche asociado.</p></div></div>
        <form class="form-grid form-grid-two">
            <label class="field"><span>Código</span><input type="text" value=""></label>
            <label class="field"><span>Coche</span><select><option value="">Sin selección</option></select></label>
            <fieldset class="field field-span-2 component-fieldset"><legend>Estado de los componentes</legend><div class="component-options">
                <label class="component-option"><input type="checkbox" checked><span class="component-check">✓</span><span><strong>Aceite</strong><small>En buen estado</small></span></label>
                <label class="component-option"><input type="checkbox" checked><span class="component-check">✓</span><span><strong>Filtro</strong><small>En buen estado</small></span></label>
                <label class="component-option"><input type="checkbox" checked><span class="component-check">✓</span><span><strong>Frenos</strong><small>En buen estado</small></span></label>
            </div></fieldset>
            <div class="form-actions field-span-2"><span></span><button class="button button-outline" type="button">Guardar cambios</button></div>
        </form>
    </section>
    <p class="prototype-note">Las revisiones se sincronizan con la API del backend.</p>
@endsection
