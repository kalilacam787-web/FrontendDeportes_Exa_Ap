@extends('layouts.app')

@section('title', 'Coches | Ruta Motor')
@section('breadcrumb', 'Coches')
@section('eyebrow', 'INVENTARIO DE VEHÍCULOS')
@section('page_title', 'Coches')
@section('page_subtitle', 'Registra vehículos, asigna su propietario y consulta sus revisiones.')
@section('header_action')
    <a class="button button-primary" href="#nuevo-coche"><span>＋</span> Nuevo coche</a>
@endsection

@section('content')
    <section class="metric-grid metric-grid-compact">
        <article class="metric-card metric-card-horizontal"><span class="metric-icon icon-blue">▰</span><span><small>COCHES REGISTRADOS</small><strong id="coches-count">0</strong></span></article>
        <article class="metric-card metric-card-horizontal"><span class="metric-icon icon-green">✓</span><span><small>CON REVISIÓN</small><strong>64</strong></span></article>
        <article class="metric-card metric-card-horizontal"><span class="metric-icon icon-amber">◷</span><span><small>SIN REVISIÓN</small><strong>22</strong></span></article>
    </section>

    <section class="content-card" id="nuevo-coche">
        <div class="card-heading"><div><p class="eyebrow">NUEVO REGISTRO</p><h2>Registrar coche</h2><p>Añade los datos del vehículo y selecciona su propietario.</p></div><span class="step-badge">01</span></div>
        <form class="form-grid form-grid-three" id="coche-form">
            <label class="field"><span>Marca <b>*</b></span><input name="marca" type="text" required maxlength="50" placeholder="Ej. Mazda"></label>
            <label class="field"><span>Modelo <b>*</b></span><input name="modelo" type="text" required maxlength="50" placeholder="Ej. Mazda 3"></label>
            <label class="field"><span>Color <b>*</b></span><input name="color" type="text" required maxlength="50" placeholder="Ej. Gris"></label>
            <label class="field"><span>Precio <b>*</b></span><span class="input-prefix"><i>$</i><input name="precio" type="number" min="0" required placeholder="0.00"></span></label>
            <label class="field field-span-2"><span>Cliente propietario <b>*</b></span><select name="cliente_id" id="coche-cliente" required><option value="">Selecciona un cliente</option></select></label>
            <label class="field field-span-3"><span>Fotografía del coche</span><span class="upload-box"><span class="upload-icon">↑</span><span><strong>Seleccionar fotografía</strong><small>JPG o PNG · Se guarda en Cloudinary.</small></span><input name="foto" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png"></span></label>
            <div class="form-actions field-span-3"><span><b>*</b> Campos requeridos</span><button class="button button-primary" type="submit">Guardar coche <span>→</span></button></div>
        </form>
    </section>

    <section class="content-card">
        <div class="card-heading card-heading-row"><div><p class="eyebrow">INVENTARIO</p><h2>Vehículos registrados <span class="count-pill">86</span></h2></div><label class="search-box"><span>⌕</span><input type="search" placeholder="Buscar marca o modelo..."></label></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>VEHÍCULO</th><th>COLOR</th><th>PRECIO</th><th>PROPIETARIO</th><th>REVISIÓN</th><th class="align-right">ACCIONES</th></tr></thead>
                <tbody id="coches-table">
                    <tr><td><span class="table-car"><span class="car-thumb car-thumb-blue">🚘</span><span><strong>Mazda 3</strong><small>Grand Touring</small></span></span></td><td>Gris</td><td class="price-cell">$ 92.500.000</td><td>Camila Martínez</td><td><span class="status-pill status-green"><i></i> Al día</span></td><td class="align-right"><button class="icon-button" type="button" aria-label="Ver coche">↗</button><button class="icon-button" type="button" aria-label="Editar coche">✎</button><button class="icon-button icon-button-danger" type="button" aria-label="Eliminar coche">⌫</button></td></tr>
                    <tr><td><span class="table-car"><span class="car-thumb car-thumb-sand">🚙</span><span><strong>Toyota Corolla Cross</strong><small>Híbrido XEI</small></span></span></td><td>Blanco</td><td class="price-cell">$ 128.900.000</td><td>Camila Martínez</td><td><span class="status-pill status-green"><i></i> Al día</span></td><td class="align-right"><button class="icon-button" type="button" aria-label="Ver coche">↗</button><button class="icon-button" type="button" aria-label="Editar coche">✎</button><button class="icon-button icon-button-danger" type="button" aria-label="Eliminar coche">⌫</button></td></tr>
                    <tr><td><span class="table-car"><span class="car-thumb car-thumb-red">🚗</span><span><strong>Chevrolet Onix</strong><small>Premier Turbo</small></span></span></td><td>Rojo</td><td class="price-cell">$ 76.300.000</td><td>Juan Rodríguez</td><td><span class="status-pill status-amber"><i></i> Sin revisión</span></td><td class="align-right"><button class="icon-button" type="button" aria-label="Ver coche">↗</button><button class="icon-button" type="button" aria-label="Editar coche">✎</button><button class="icon-button icon-button-danger" type="button" aria-label="Eliminar coche">⌫</button></td></tr>
                </tbody>
            </table>
        </div>
        <div class="table-footer"><span>Datos cargados desde el backend</span></div>
    </section>

    <section class="detail-grid">
        <article class="content-card">
            <div class="card-heading card-heading-row"><div><p class="eyebrow">FICHA DEL VEHÍCULO</p><h2>Mazda 3 · Grand Touring</h2><p>Propietaria: Camila Martínez · Gris</p></div><span class="car-thumb car-thumb-blue car-thumb-large">🚘</span></div>
            <div class="vehicle-facts"><div><small>PRECIO</small><strong>$ 92.500.000</strong></div><div><small>PROPIETARIA</small><strong>Camila Martínez</strong></div></div>
            <div class="subsection-title"><h3>Historial de revisiones</h3><a href="{{ route('consultations') }}">Ver historial →</a></div>
            <div class="history-row"><span class="history-check">✓</span><span><strong>REV-2024-018</strong><small>Aceite, filtro y frenos en buen estado</small></span><span class="status-pill status-green"><i></i> Completa</span></div>
        </article>
        <article class="content-card">
            <div class="card-heading"><div><p class="eyebrow">EDICIÓN</p><h2>Actualizar coche</h2><p>Datos del vehículo seleccionado.</p></div></div>
            <form class="form-grid form-grid-two">
                <label class="field"><span>Marca</span><input type="text" value="Mazda"></label>
                <label class="field"><span>Modelo</span><input type="text" value="Mazda 3"></label>
                <label class="field"><span>Color</span><input type="text" value="Gris"></label>
                <label class="field"><span>Precio</span><input type="number" value="92500000"></label>
                <label class="field field-span-2"><span>Cliente propietario</span><select><option>Camila Martínez · CC 1032456789</option><option>Juan Rodríguez · CC 80123456</option></select></label>
                <div class="form-actions field-span-2"><span><small>Fotografía actual: vista ilustrativa</small></span><button class="button button-outline" type="button">Guardar cambios</button></div>
            </form>
        </article>
    </section>
    <p class="prototype-note">Las fotografías nuevas se almacenan en Cloudinary desde el backend.</p>
@endsection
