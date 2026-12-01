import './bootstrap';

const apiBase = document.querySelector('meta[name="api-base"]')?.content
    || 'http://127.0.0.1:8002/api';

window.axios.defaults.baseURL = apiBase;
window.axios.defaults.headers.common.Accept = 'application/json';
const api = window.axios;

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
        notice.setAttribute('role', 'alert');
        notice.style.cssText = 'position:fixed;right:1rem;top:1rem;z-index:1080;max-width:26rem;';
        document.body.append(notice);
    }

    notice.className = `alert ${isError ? 'alert-danger' : 'alert-success'} shadow`;
    notice.textContent = message;
    clearTimeout(notice._timer);
    notice._timer = setTimeout(() => notice.remove(), 4500);
}

async function request(method, url, data) {
    try {
        return (await api.request({ method, url, data })).data;
    } catch (error) {
        const message = error.response?.data?.message
            || Object.values(error.response?.data?.errors || {}).flat()[0]
            || 'No fue posible conectar con el backend.';
        notify(message, true);
        throw error;
    }
}

function handleFailure(error) {
    console.error(error);
}

function setSubmitLabel(form, label) {
    form.querySelector('button[type="submit"]').textContent = label;
}

async function loadHome() {
    const counters = [
        ['#equipos-count', '/equipos'],
        ['#jugadores-count', '/jugadores'],
        ['#goles-count', '/goles'],
    ];

    await Promise.all(counters.map(async ([selector, endpoint]) => {
        const records = await request('get', endpoint);
        document.querySelector(selector).textContent = records.length;
    }));
}

async function loadTeams() {
    const form = document.querySelector('#equipo-form');
    if (!form) return;

    const table = document.querySelector('#equipos-table');
    let editingId = null;

    async function refresh() {
        const teams = await request('get', '/equipos');
        table.innerHTML = teams.map((team) => `
            <tr>
                <td>${escapeHtml(team.nombre)}</td>
                <td>${team.jugadores_count ?? 0}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary" type="button" data-edit-team="${team.id}">Editar</button>
                    <button class="btn btn-sm btn-outline-danger" type="button" data-delete-team="${team.id}">Eliminar</button>
                </td>
            </tr>`).join('') || '<tr><td colspan="3">No hay equipos registrados.</td></tr>';
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const save = async () => {
            const payload = { nombre: form.elements.nombre.value.trim() };
            await request(editingId ? 'put' : 'post', editingId ? `/equipos/${editingId}` : '/equipos', payload);
            notify(editingId ? 'Equipo actualizado.' : 'Equipo creado.');
            form.reset();
            editingId = null;
            setSubmitLabel(form, 'Guardar equipo');
            await refresh();
        };
        save().catch(handleFailure);
    });

    table.addEventListener('click', (event) => {
        const edit = event.target.closest('[data-edit-team]');
        const remove = event.target.closest('[data-delete-team]');
        const action = async () => {
            if (edit) {
                const team = await request('get', `/equipos/${edit.dataset.editTeam}`);
                editingId = team.id;
                form.elements.nombre.value = team.nombre;
                setSubmitLabel(form, 'Guardar cambios');
                form.scrollIntoView({ behavior: 'smooth' });
            }
            if (remove && confirm('¿Eliminar este equipo?')) {
                await request('delete', `/equipos/${remove.dataset.deleteTeam}`);
                notify('Equipo eliminado.');
                await refresh();
            }
        };
        action().catch(handleFailure);
    });

    refresh().catch(handleFailure);
}

async function loadPlayers() {
    const form = document.querySelector('#jugador-form');
    if (!form) return;

    const table = document.querySelector('#jugadores-table');
    const teamSelect = document.querySelector('#jugador-equipo');
    const photoInput = form.elements.foto;
    const photoPreview = document.querySelector('#jugador-foto-preview');
    const photoPreviewImage = document.querySelector('#jugador-foto-preview-image');
    const photoPreviewLabel = document.querySelector('#jugador-foto-preview-label');
    const photoRemoveButton = document.querySelector('#jugador-foto-remove');
    let editingId = null;
    let currentPhoto = null;
    let previewObjectUrl = null;

    function releasePreview() {
        if (previewObjectUrl) {
            URL.revokeObjectURL(previewObjectUrl);
            previewObjectUrl = null;
        }
    }

    function showPhoto(url, label) {
        photoPreview.hidden = !url;
        photoRemoveButton.hidden = !url;
        if (url) {
            photoPreviewImage.src = url;
            photoPreviewLabel.textContent = label;
        } else {
            photoPreviewImage.removeAttribute('src');
        }
    }

    photoInput.addEventListener('change', () => {
        releasePreview();
        const [file] = photoInput.files;
        if (file) {
            previewObjectUrl = URL.createObjectURL(file);
            showPhoto(previewObjectUrl, `Vista previa: ${file.name}`);
        } else {
            showPhoto(currentPhoto, currentPhoto ? 'Foto actual' : '');
        }
    });

    photoRemoveButton.addEventListener('click', () => {
        const removePhoto = async () => {
            if (photoInput.files.length) {
                photoInput.value = '';
                releasePreview();
                showPhoto(currentPhoto, currentPhoto ? 'Foto actual' : '');
                return;
            }

            if (!editingId || !currentPhoto || !confirm('¿Eliminar la foto actual del jugador?')) return;

            await request('delete', `/jugadores/${editingId}/foto`);
            currentPhoto = null;
            showPhoto(null, '');
            notify('Foto eliminada.');
            await refresh();
        };
        removePhoto().catch(handleFailure);
    });

    async function refreshTeams() {
        const teams = await request('get', '/equipos');
        teamSelect.innerHTML = '<option value="">Selecciona un equipo</option>' + teams.map((team) =>
            `<option value="${team.id}">${escapeHtml(team.nombre)}</option>`
        ).join('');
    }

    async function refresh() {
        const players = await request('get', '/jugadores');
        table.innerHTML = players.map((player) => `
            <tr>
                <td>${escapeHtml(player.cedula)}</td>
                <td>${player.foto
                    ? `<img class="player-avatar rounded-circle" src="${escapeHtml(player.foto)}" alt="Foto de ${escapeHtml(player.nombre)} ${escapeHtml(player.apellido)}" loading="lazy">`
                    : '<span class="text-secondary small">Sin foto</span>'}</td>
                <td>${escapeHtml(player.nombre)} ${escapeHtml(player.apellido)}</td>
                <td>${escapeHtml(player.equipo?.nombre || '')}</td>
                <td>${escapeHtml(player.dorsal)}</td>
                <td>${escapeHtml(String(player.fecha_nacimiento || '').slice(0, 10))}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary" type="button" data-edit-player="${player.id}">Editar</button>
                    <button class="btn btn-sm btn-outline-danger" type="button" data-delete-player="${player.id}">Eliminar</button>
                </td>
            </tr>`).join('') || '<tr><td colspan="7">No hay jugadores registrados.</td></tr>';
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const save = async () => {
            const payload = new FormData(form);
            if (editingId) payload.append('_method', 'PUT');
            await request('post', editingId ? `/jugadores/${editingId}` : '/jugadores', payload);
            notify(editingId ? 'Jugador actualizado.' : 'Jugador creado.');
            form.reset();
            currentPhoto = null;
            releasePreview();
            showPhoto('', '');
            editingId = null;
            setSubmitLabel(form, 'Guardar jugador');
            await refresh();
        };
        save().catch(handleFailure);
    });

    table.addEventListener('click', (event) => {
        const edit = event.target.closest('[data-edit-player]');
        const remove = event.target.closest('[data-delete-player]');
        const action = async () => {
            if (edit) {
                const player = await request('get', `/jugadores/${edit.dataset.editPlayer}`);
                editingId = player.id;
                photoInput.value = '';
                releasePreview();
                currentPhoto = player.foto || null;
                showPhoto(currentPhoto, currentPhoto ? 'Foto actual' : '');
                ['cedula', 'nombre', 'apellido', 'dorsal'].forEach((field) => {
                    form.elements[field].value = player[field] ?? '';
                });
                form.elements.fecha_nacimiento.value = String(player.fecha_nacimiento || '').slice(0, 10);
                teamSelect.value = player.equipo_id;
                setSubmitLabel(form, 'Guardar cambios');
                form.scrollIntoView({ behavior: 'smooth' });
            }
            if (remove && confirm('¿Eliminar este jugador?')) {
                await request('delete', `/jugadores/${remove.dataset.deletePlayer}`);
                notify('Jugador eliminado.');
                await refresh();
            }
        };
        action().catch(handleFailure);
    });

    Promise.all([refreshTeams(), refresh()]).catch(handleFailure);
}

async function loadGoals() {
    const form = document.querySelector('#gol-form');
    if (!form) return;

    const table = document.querySelector('#goles-table');
    const playerSelect = document.querySelector('#gol-jugador');
    let editingId = null;

    async function refreshPlayers() {
        const players = await request('get', '/jugadores');
        playerSelect.innerHTML = '<option value="">Selecciona un jugador</option>' + players.map((player) =>
            `<option value="${player.id}">${escapeHtml(player.nombre)} ${escapeHtml(player.apellido)}</option>`
        ).join('');
    }

    async function refresh() {
        const goals = await request('get', '/goles');
        table.innerHTML = goals.map((goal) => `
            <tr>
                <td>${escapeHtml(String(goal.fecha || '').slice(0, 10))}</td>
                <td>${escapeHtml(goal.minuto)}</td>
                <td>${escapeHtml(goal.jugador?.nombre || '')} ${escapeHtml(goal.jugador?.apellido || '')}</td>
                <td>${escapeHtml(goal.jugador?.equipo?.nombre || '')}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary" type="button" data-edit-goal="${goal.id}">Editar</button>
                    <button class="btn btn-sm btn-outline-danger" type="button" data-delete-goal="${goal.id}">Eliminar</button>
                </td>
            </tr>`).join('') || '<tr><td colspan="5">No hay goles registrados.</td></tr>';
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const save = async () => {
            const payload = {
                minuto: Number(form.elements.minuto.value),
                fecha: form.elements.fecha.value,
                id_jugador: Number(playerSelect.value),
            };
            await request(editingId ? 'put' : 'post', editingId ? `/goles/${editingId}` : '/goles', payload);
            notify(editingId ? 'Gol actualizado.' : 'Gol registrado.');
            form.reset();
            editingId = null;
            setSubmitLabel(form, 'Guardar gol');
            await refresh();
        };
        save().catch(handleFailure);
    });

    table.addEventListener('click', (event) => {
        const edit = event.target.closest('[data-edit-goal]');
        const remove = event.target.closest('[data-delete-goal]');
        const action = async () => {
            if (edit) {
                const goal = await request('get', `/goles/${edit.dataset.editGoal}`);
                editingId = goal.id;
                form.elements.minuto.value = goal.minuto;
                form.elements.fecha.value = String(goal.fecha || '').slice(0, 10);
                playerSelect.value = goal.id_jugador;
                setSubmitLabel(form, 'Guardar cambios');
                form.scrollIntoView({ behavior: 'smooth' });
            }
            if (remove && confirm('¿Eliminar este gol?')) {
                await request('delete', `/goles/${remove.dataset.deleteGoal}`);
                notify('Gol eliminado.');
                await refresh();
            }
        };
        action().catch(handleFailure);
    });

    Promise.all([refreshPlayers(), refresh()]).catch(handleFailure);
}

if (document.querySelector('#equipos-count')) loadHome().catch(handleFailure);
loadTeams();
loadPlayers();
loadGoals();
