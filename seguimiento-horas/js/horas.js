(function () {
    const KEY = 'gpp_horas_v1';
    const KEY_EVAL = 'gpp_evaluaciones_v1';
    const HORAS_REQUERIDAS = 240;
    const BASE_PREVIA = 174; // + 6 aprobadas = 180 iniciales

    const SEED = [
        { id: 1, fecha: '2026-11-20', actividad: 'Maquetación de la página de inicio', horas: 6, estado: 'Aprobado' },
        { id: 2, fecha: '2026-11-21', actividad: 'Conexión del formulario de contacto', horas: 8, estado: 'Pendiente' },
        { id: 3, fecha: '2026-11-22', actividad: 'Reunión con el equipo', horas: 4, estado: 'Rechazado' },
    ];

    function cargar() {
        const raw = localStorage.getItem(KEY);
        if (!raw) {
            localStorage.setItem(KEY, JSON.stringify(SEED));
            return [...SEED];
        }
        try { return JSON.parse(raw); } catch { return [...SEED]; }
    }

    function guardar(lista) {
        localStorage.setItem(KEY, JSON.stringify(lista));
    }

    let lista = cargar();
    let editId = null;

    const forms = document.querySelectorAll('main form');
    const formHoras = forms[0];
    const formEval = forms[1];
    const tbody = document.querySelector('table tbody');
    const inFecha = document.getElementById('fecha');
    const inHoras = document.getElementById('horas');
    const inAct = document.getElementById('actividad');
    const btnRegistrar = formHoras.querySelector('button');
    const btnEval = formEval.querySelector('button');
    const inNota = document.getElementById('nota');
    const inObs = document.getElementById('observacion');
    const alertaBox = document.getElementById('alerta-horas');
    const datosKpi = document.querySelectorAll('.avance .dato strong');
    const barraFill = document.querySelector('.barra-avance > div');

    function actualizarAvance() {
        const aprobadas = BASE_PREVIA + lista
            .filter((x) => x.estado === 'Aprobado')
            .reduce((acc, x) => acc + Number(x.horas), 0);
        const pendientes = Math.max(0, HORAS_REQUERIDAS - aprobadas);
        const pct = Math.min(100, Math.round((aprobadas / HORAS_REQUERIDAS) * 100));

        if (datosKpi.length >= 4) {
            datosKpi[0].textContent = String(aprobadas);
            datosKpi[1].textContent = String(pendientes);
            datosKpi[2].textContent = String(HORAS_REQUERIDAS);
            datosKpi[3].textContent = pct + '%';
        }
        if (barraFill) barraFill.style.width = pct + '%';
    }

    function render() {
        tbody.innerHTML = '';
        lista.forEach((r) => {
            const claseEstado = r.estado.toLowerCase();
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + r.fecha + '</td>' +
                '<td>' + r.actividad + '</td>' +
                '<td>' + r.horas + '</td>' +
                '<td><span class="etiqueta ' + claseEstado + '">' + r.estado + '</span></td>' +
                '<td>' +
                    '<button type="button" class="boton chico secundario" data-act="editar" data-id="' + r.id + '">Editar</button> ' +
                    (r.estado !== 'Aprobado' ? '<button type="button" class="boton chico" data-act="aprobar" data-id="' + r.id + '">Aprobar</button> ' : '') +
                    (r.estado !== 'Rechazado' ? '<button type="button" class="boton chico peligro" data-act="rechazar" data-id="' + r.id + '">Rechazar</button> ' : '') +
                    '<button type="button" class="boton chico peligro" data-act="eliminar" data-id="' + r.id + '">Eliminar</button>' +
                '</td>';
            tbody.appendChild(tr);
        });
        actualizarAvance();
    }

    btnRegistrar.addEventListener('click', () => {
        const fecha = inFecha.value || new Date().toISOString().slice(0, 10);
        const horas = Number(inHoras.value);
        const actividad = inAct.value.trim();

        if (!horas || horas < 1 || horas > 12 || !actividad) {
            window.gppAlerta(alertaBox, 'error', 'Ingrese una cantidad de horas válida (1 a 12) y la actividad realizada.');
            return;
        }

        if (editId !== null) {
            lista = lista.map((x) => x.id === editId ? { ...x, fecha, horas, actividad } : x);
            editId = null;
            btnRegistrar.textContent = 'Registrar';
            window.gppAlerta(alertaBox, 'ok', 'Registro de horas actualizado correctamente.');
        } else {
            const nuevoId = lista.length ? Math.max(...lista.map((x) => x.id)) + 1 : 1;
            lista.unshift({ id: nuevoId, fecha, actividad, horas, estado: 'Pendiente' });
            window.gppAlerta(alertaBox, 'ok', 'Actividad registrada (pendiente de aprobación).');
        }

        inHoras.value = '';
        inAct.value = '';
        guardar(lista);
        render();
    });

    tbody.addEventListener('click', (ev) => {
        const btn = ev.target.closest('button[data-act]');
        if (!btn) return;
        const id = Number(btn.dataset.id);
        const act = btn.dataset.act;
        const item = lista.find((x) => x.id === id);
        if (!item) return;

        if (act === 'editar') {
            editId = id;
            inFecha.value = item.fecha;
            inHoras.value = item.horas;
            inAct.value = item.actividad;
            btnRegistrar.textContent = 'Actualizar registro';
            window.gppAlerta(alertaBox, 'info', 'Editando actividad del ' + item.fecha + '.');
        } else if (act === 'aprobar') {
            item.estado = 'Aprobado';
            guardar(lista);
            render();
            window.gppAlerta(alertaBox, 'ok', 'Horas aprobadas y sumadas al avance.');
        } else if (act === 'rechazar') {
            item.estado = 'Rechazado';
            guardar(lista);
            render();
            window.gppAlerta(alertaBox, 'info', 'Registro marcado como rechazado.');
        } else if (act === 'eliminar') {
            if (!confirm('¿Eliminar el registro de horas del ' + item.fecha + '?')) return;
            lista = lista.filter((x) => x.id !== id);
            guardar(lista);
            render();
            window.gppAlerta(alertaBox, 'ok', 'Registro eliminado correctamente.');
        }
    });

    btnEval.addEventListener('click', () => {
        const nota = Number(inNota.value);
        const obs = inObs.value.trim();
        if (inNota.value === '' || nota < 0 || nota > 10) {
            window.gppAlerta(alertaBox, 'error', 'Ingrese una calificación válida entre 0 y 10.');
            return;
        }
        const evals = JSON.parse(localStorage.getItem(KEY_EVAL) || '[]');
        evals.unshift({ fecha: new Date().toISOString().slice(0, 10), nota, observacion: obs });
        localStorage.setItem(KEY_EVAL, JSON.stringify(evals));
        inNota.value = '';
        inObs.value = '';
        window.gppAlerta(alertaBox, 'ok', 'Evaluación del tutor (' + nota + '/10) guardada correctamente.');
    });

    render();
})();
