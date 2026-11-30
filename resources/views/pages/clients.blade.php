@extends('layouts.app')

@section('title', 'Clientes | Ruta Motor')
@section('breadcrumb', 'Clientes')
@section('eyebrow', 'GESTIÓN DE CLIENTES')
@section('page_title', 'Tus clientes')
@section('page_subtitle', 'Administra sus datos y consulta los vehículos asociados.')
@section('header_action')
    <a class="button button-primary" href="#nuevo-cliente"><span>＋</span> Nuevo cliente</a>
@endsection

@section('content')
    <section class="metric-grid metric-grid-compact">
        <article class="metric-card metric-card-horizontal"><span class="metric-icon icon-violet">◉</span><span><small>CLIENTES REGISTRADOS</small><strong id="clientes-count">0</strong></span></article>
        <article class="metric-card metric-card-horizontal"><span class="metric-icon icon-blue">▰</span><span><small>COCHES ASOCIADOS</small><strong>0</strong></span></article>
        <article class="metric-card metric-card-horizontal"><span class="metric-icon icon-green">↗</span><span><small>ÚLTIMO REGISTRO</small><strong class="metric-date">Sin registros</strong></span></article>
    </section>

    <section class="content-card" id="nuevo-cliente">
        <div class="card-heading"><div><p class="eyebrow">NUEVO REGISTRO</p><h2>Registrar cliente</h2><p>Completa la información de contacto del cliente.</p></div><span class="step-badge">01</span></div>
        <form class="form-grid" id="cliente-form">
            <label class="field"><span>Cédula <b>*</b></span><input name="cedula" type="text" required maxlength="20" placeholder="Número de identificación"><small>Número de identificación</small></label>
            <label class="field field-span-2"><span>Dirección <b>*</b></span><input name="direccion" type="text" required maxlength="150" placeholder="Dirección del cliente"></label>
            <label class="field"><span>Teléfono <b>*</b></span><input name="telefono" type="tel" required maxlength="20" placeholder="Teléfono del cliente"></label>
            <div class="form-actions field-span-2"><span><b>*</b> Campos requeridos</span><button class="button button-primary" type="submit">Guardar cliente <span>→</span></button></div>
        </form>
    </section>

    <section class="content-card">
        <div class="card-heading card-heading-row"><div><p class="eyebrow">DIRECTORIO</p><h2>Clientes registrados <span class="count-pill">0</span></h2></div><label class="search-box"><span>⌕</span><input type="search" placeholder="Buscar por cédula..."></label></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>CLIENTE</th><th>DIRECCIÓN</th><th>TELÉFONO</th><th>COCHES</th><th class="align-right">ACCIONES</th></tr></thead>
                <tbody id="clientes-table"><tr><td colspan="5">No hay clientes registrados.</td></tr></tbody>
            </table>
        </div>
        <div class="table-footer"><span>Datos cargados desde el backend</span></div>
    </section>

    <section class="detail-grid">
        <article class="content-card profile-card">
            <div class="card-heading"><div><p class="eyebrow">FICHA DEL CLIENTE</p><h2>Cliente seleccionado</h2><p>Sin datos seleccionados</p></div><span class="avatar avatar-large avatar-purple">—</span></div>
            <div class="profile-facts"><div><small>TELÉFONO</small><strong>—</strong></div><div><small>DIRECCIÓN</small><strong>—</strong></div></div>
            <div class="subsection-title"><h3>Coches asociados</h3><span class="count-pill">2</span></div>
            <div class="associated-car"><span class="car-emoji">—</span><span><strong>Sin coches asociados</strong><small>Sin datos</small></span></div>
        </article>
        <article class="content-card">
            <div class="card-heading"><div><p class="eyebrow">EDICIÓN</p><h2>Actualizar datos</h2><p>Ficha del cliente seleccionado.</p></div></div>
            <form class="form-grid form-grid-single">
                <label class="field"><span>Cédula</span><input type="text" value=""></label>
                <label class="field"><span>Dirección</span><input type="text" value=""></label>
                <label class="field"><span>Teléfono</span><input type="tel" value=""></label>
                <div class="form-actions"><span></span><button class="button button-outline" type="button">Guardar cambios</button></div>
            </form>
        </article>
    </section>
    <p class="prototype-note">Los registros se sincronizan con la API del backend.</p>
@endsection
