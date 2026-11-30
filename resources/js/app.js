import './bootstrap';

const apiBase = document.querySelector('meta[name="api-base"]')?.content
    || 'http://localhost/Backend_Examen/public/api';

window.axios.defaults.baseURL = apiBase;
window.axios.defaults.headers.common.Accept = 'application/json';
const api = window.axios;

const money = (value) => new Intl.NumberFormat('es-CO', {
    style: 'currency',
    currency: 'COP',
    maximumFractionDigits: 0,
}).format(Number(value || 0));

const escapeHtml = (value) => String(value ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

function notify(message, isError = false) {
    let notice = document.querySelector('[data-api-notice]');
    if (!notice) {
        notice = document.createElement('div');
        notice.dataset.apiNotice = '';
        notice.style.cssText = 'position:fixed;right:24px;top:24px;z-index:1000;max-width:420px;padding:14px 18px;border-radius:8px;color:white;';
        document.body.append(notice);
    }
    notice.textContent = message;
    notice.style.background = isError ? '#b42318' : '#16835b';
    clearTimeout(notice._timer);
    notice._timer = setTimeout(() => notice.remove(), 4500);
}

async function request(method, url, data, config = {}) {
    try {
        return (await api.request({ method, url, data, ...config })).data;
    } catch (error) {
        const message = error.response?.data?.message
            || Object.values(error.response?.data?.errors || {}).flat()[0]
            || 'No fue posible conectar con el backend.';
        notify(message, true);
        throw error;
    }
}

async function loadHome() {
    if (!document.querySelector('.hero')) return;
    try {
        const [clientes, coches, revisiones] = await Promise.all([
            request('get', '/clientes'),
            request('get', '/coches'),
            request('get', '/revisiones'),
        ]);
        const values = [clientes.length, coches.length, revisiones.length];
        document.querySelectorAll('.metric-card strong').forEach((element, index) => {
            if (values[index] !== undefined) element.textContent = values[index];
        });
        document.querySelectorAll('.demo-label').forEach((label) => {
            label.innerHTML = '<span></span> Datos en tiempo real';
        });
    } catch (_) {}
}

async function loadClients() {
    const form = document.querySelector('#cliente-form');
    if (!form) return;
    const tableBody = document.querySelector('#clientes-table');
    const count = document.querySelector('#clientes-count');
    let editingId = null;

    async function refresh() {
        const clientes = await request('get', '/clientes');
        if (count) count.textContent = clientes.length;
        tableBody.innerHTML = clientes.map((cliente) => `
            <tr>
                <td><span class="table-person"><span><strong>${escapeHtml(cliente.cedula)}</strong></span></span></td>
                <td>${escapeHtml(cliente.direccion)}</td>
                <td>${escapeHtml(cliente.telefono)}</td>
                <td><span class="count-pill">${cliente.coches_count || 0} coches</span></td>
                <td class="align-right">
                    <button class="icon-button" type="button" data-edit-cliente="${cliente.id}" aria-label="Editar">✎</button>
                    <button class="icon-button icon-button-danger" type="button" data-delete-cliente="${cliente.id}" aria-label="Eliminar">⌫</button>
                </td>
            </tr>`).join('') || '<tr><td colspan="5">No hay clientes registrados.</td></tr>';
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const payload = Object.fromEntries(new FormData(form));
        await request(editingId ? 'put' : 'post', editingId ? `/clientes/${editingId}` : '/clientes', payload);
        notify(editingId ? 'Cliente actualizado.' : 'Cliente creado.');
        form.reset();
        editingId = null;
        form.querySelector('button[type="submit"]').innerHTML = 'Guardar cliente <span>→</span>';
        await refresh();
    });

    tableBody.addEventListener('click', async (event) => {
        const edit = event.target.closest('[data-edit-cliente]');
        const remove = event.target.closest('[data-delete-cliente]');
        if (edit) {
            const cliente = await request('get', `/clientes/${edit.dataset.editCliente}`);
            editingId = cliente.id;
            Object.entries(cliente).forEach(([name, value]) => {
                if (form.elements[name]) form.elements[name].value = value ?? '';
            });
            form.querySelector('button[type="submit"]').innerHTML = 'Guardar cambios <span>→</span>';
            form.scrollIntoView({ behavior: 'smooth' });
        }
        if (remove && confirm('¿Eliminar este cliente?')) {
            await request('delete', `/clientes/${remove.dataset.deleteCliente}`);
            notify('Cliente eliminado.');
            await refresh();
        }
    });
    await refresh();
}

async function loadCars() {
    const form = document.querySelector('#coche-form');
    if (!form) return;
    const tableBody = document.querySelector('#coches-table');
    const count = document.querySelector('#coches-count');
    const select = document.querySelector('#coche-cliente');
    let editingId = null;

    async function refreshClients() {
        const clientes = await request('get', '/clientes');
        select.innerHTML = '<option value="">Selecciona un cliente</option>' + clientes.map((cliente) =>
            `<option value="${cliente.id}">${escapeHtml(cliente.cedula)} · ${escapeHtml(cliente.direccion)}</option>`
        ).join('');
    }

    async function refresh() {
        const coches = await request('get', '/coches');
        if (count) count.textContent = coches.length;
        tableBody.innerHTML = coches.map((coche) => `
            <tr>
                <td><span class="table-car"><span class="car-thumb car-thumb-blue">${coche.foto ? `<img src="${escapeHtml(coche.foto)}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:4px">` : '🚘'}</span><span><strong>${escapeHtml(coche.marca)} ${escapeHtml(coche.modelo)}</strong><small>${escapeHtml(coche.color)}</small></span></span></td>
                <td>${escapeHtml(coche.color)}</td><td class="price-cell">${money(coche.precio)}</td>
                <td>${escapeHtml(coche.cliente?.cedula || 'Sin asignar')}</td>
                <td><span class="count-pill">${coche.revisiones?.length || 0} revisiones</span></td>
                <td class="align-right">
                    <button class="icon-button" type="button" data-edit-coche="${coche.id}" aria-label="Editar">✎</button>
                    <button class="icon-button icon-button-danger" type="button" data-delete-coche="${coche.id}" aria-label="Eliminar">⌫</button>
                </td>
            </tr>`).join('') || '<tr><td colspan="6">No hay coches registrados.</td></tr>';
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const payload = new FormData(form);
        if (editingId) payload.set('_method', 'PUT');
        await request('post', editingId ? `/coches/${editingId}` : '/coches', payload, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        notify(editingId ? 'Coche actualizado.' : 'Coche creado.');
        form.reset();
        editingId = null;
        form.querySelector('button[type="submit"]').innerHTML = 'Guardar coche <span>→</span>';
        await refresh();
    });

    tableBody.addEventListener('click', async (event) => {
        const edit = event.target.closest('[data-edit-coche]');
        const remove = event.target.closest('[data-delete-coche]');
        if (edit) {
            const coche = await request('get', `/coches/${edit.dataset.editCoche}`);
            editingId = coche.id;
            ['marca', 'modelo', 'color', 'precio'].forEach((name) => form.elements[name].value = coche[name] || '');
            select.value = coche.cliente_id || '';
            form.querySelector('button[type="submit"]').innerHTML = 'Guardar cambios <span>→</span>';
            form.scrollIntoView({ behavior: 'smooth' });
        }
        if (remove && confirm('¿Eliminar este coche?')) {
            await request('delete', `/coches/${remove.dataset.deleteCoche}`);
            notify('Coche eliminado.');
            await refresh();
        }
    });
    await refreshClients();
    await refresh();
}

async function loadInspections() {
    const form = document.querySelector('#revision-form');
    if (!form) return;
    const tableBody = document.querySelector('#revisions-table');
    const select = document.querySelector('#revision-coche');
    const count = document.querySelector('#revisions-count');
    let editingId = null;

    async function refreshCars() {
        const coches = await request('get', '/coches');
        select.innerHTML = '<option value="">Selecciona un coche</option>' + coches.map((coche) =>
            `<option value="${coche.id}">${escapeHtml(coche.marca)} ${escapeHtml(coche.modelo)}</option>`
        ).join('');
    }

    async function refresh() {
        const revisions = await request('get', '/revisiones');
        if (count) count.textContent = revisions.length;
        const state = (value) => value
            ? '<span class="status-pill status-green"><i></i> Bueno</span>'
            : '<span class="status-pill status-amber"><i></i> Revisar</span>';
        tableBody.innerHTML = revisions.map((revision) => `
            <tr><td><strong class="code-cell">${escapeHtml(revision.codigo)}</strong></td>
            <td>${escapeHtml(revision.coche?.marca || '')} ${escapeHtml(revision.coche?.modelo || '')}</td>
            <td>${state(revision.aceite)}</td><td>${state(revision.filtro)}</td><td>${state(revision.frenos)}</td>
            <td class="align-right">
                <button class="icon-button" type="button" data-edit-revision="${revision.id}" aria-label="Editar">✎</button>
                <button class="icon-button icon-button-danger" type="button" data-delete-revision="${revision.id}" aria-label="Eliminar">⌫</button>
            </td></tr>`).join('') || '<tr><td colspan="6">No hay revisiones registradas.</td></tr>';
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const payload = {
            codigo: form.elements.codigo.value.trim(),
            coche_id: Number(select.value),
            aceite: form.elements.aceite.checked,
            filtro: form.elements.filtro.checked,
            frenos: form.elements.frenos.checked,
        };
        await request(editingId ? 'put' : 'post', editingId ? `/revisiones/${editingId}` : '/revisiones', payload);
        notify(editingId ? 'Revisión actualizada.' : 'Revisión creada.');
        form.reset();
        ['aceite', 'filtro', 'frenos'].forEach((name) => form.elements[name].checked = false);
        editingId = null;
        form.querySelector('button[type="submit"]').innerHTML = 'Guardar revisión <span>→</span>';
        await refresh();
    });

    tableBody.addEventListener('click', async (event) => {
        const edit = event.target.closest('[data-edit-revision]');
        const remove = event.target.closest('[data-delete-revision]');
        if (edit) {
            const revision = await request('get', `/revisiones/${edit.dataset.editRevision}`);
            editingId = revision.id;
            form.elements.codigo.value = revision.codigo || '';
            select.value = revision.coche_id || '';
            ['aceite', 'filtro', 'frenos'].forEach((name) => form.elements[name].checked = Boolean(revision[name]));
            form.querySelector('button[type="submit"]').innerHTML = 'Guardar cambios <span>→</span>';
            form.scrollIntoView({ behavior: 'smooth' });
        }
        if (remove && confirm('¿Eliminar esta revisión?')) {
            await request('delete', `/revisiones/${remove.dataset.deleteRevision}`);
            notify('Revisión eliminada.');
            await refresh();
        }
    });
    await refreshCars();
    await refresh();
}

async function loadConsultations() {
    const panel = document.querySelector('#consultas-panel');
    if (!panel) return;
    const cocheSelect = document.querySelector('#consulta-coche');
    const clienteSelect = document.querySelector('#consulta-cliente');
    const tableBody = document.querySelector('#consultas-table');

    async function refresh() {
        const [coches, clientes, revisiones] = await Promise.all([
            request('get', '/coches'),
            request('get', '/clientes'),
            request('get', '/revisiones'),
        ]);
        const selectedCoche = cocheSelect.value;
        const selectedCliente = clienteSelect.value;
        cocheSelect.innerHTML = '<option value="">Todos los coches</option>' + coches.map((coche) =>
            `<option value="${coche.id}">${escapeHtml(coche.marca)} ${escapeHtml(coche.modelo)}</option>`
        ).join('');
        clienteSelect.innerHTML = '<option value="">Todos los clientes</option>' + clientes.map((cliente) =>
            `<option value="${cliente.id}">${escapeHtml(cliente.cedula)} · ${escapeHtml(cliente.direccion)}</option>`
        ).join('');
        if (selectedCoche) cocheSelect.value = selectedCoche;
        if (selectedCliente) clienteSelect.value = selectedCliente;

        let filtered = coches;
        const cocheId = Number(cocheSelect.value);
        const clienteId = Number(clienteSelect.value);
        if (cocheId) filtered = filtered.filter((coche) => coche.id === cocheId);
        if (clienteId) filtered = filtered.filter((coche) => coche.cliente_id === clienteId);
        tableBody.innerHTML = filtered.map((coche) => {
            const history = revisiones.filter((revision) => revision.coche_id === coche.id);
            const latest = history.at(-1);
            const mark = (value) => value ? '<span class="component-good">✓</span>' : '<span class="component-alert">!</span>';
            return `<tr><td><strong>${escapeHtml(coche.marca)} ${escapeHtml(coche.modelo)}</strong><small class="table-subline">${escapeHtml(coche.color)}</small></td>
                <td>${escapeHtml(coche.cliente?.cedula || 'Sin asignar')}</td>
                <td>${escapeHtml(latest?.codigo || 'Sin revisiones')}</td>
                <td>${latest ? mark(latest.aceite) : '-'}</td><td>${latest ? mark(latest.filtro) : '-'}</td><td>${latest ? mark(latest.frenos) : '-'}</td>
                <td class="align-right"><span class="count-pill">${history.length} revisiones</span></td></tr>`;
        }).join('') || '<tr><td colspan="7">No hay resultados.</td></tr>';
    }

    panel.querySelector('form').addEventListener('submit', (event) => {
        event.preventDefault();
        refresh();
    });
    await refresh();
}

loadHome();
loadClients();
loadCars();
loadInspections();
loadConsultations();
