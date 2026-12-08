(function () {
    const KEY = 'gpp_asignaciones_v1';
    const SEED = [
        { id: 1, estudiante: 'María López', empresa: 'Banco del Pacífico', vacante: 'Desarrollo web', tutorAcademico: 'Ing. Pedro Sánchez', tutorEmpresarial: 'Lcdo. Jorge Ramírez', plan: 'Desarrollo de módulos web internos', estado: 'Activa' },
        { id: 2, estudiante: 'Carlos Mora', empresa: 'CNEL EP', vacante: 'Soporte técnico', tutorAcademico: 'Ing. Laura Gómez', tutorEmpresarial: 'Ing. Paola Vera', plan: 'Soporte de infraestructura y redes', estado: 'Activa' },
        { id: 3, estudiante: 'Andrea Ruiz', empresa: 'Claro Ecuador', vacante: 'Redes', tutorAcademico: 'Ing. Pedro Sánchez', tutorEmpresarial: 'Ing. Paola Vera', plan: 'Mantenimiento de enlaces', estado: 'Cancelada' },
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

    const form = document.querySelector('main form');
    const tbody = document.querySelector('table tbody');
    const selEst = document.getElementById('estudiante');
    const selEmp = document.getElementById('empresa');
    const selVac = document.getElementById('vacante');
    const selTA = document.getElementById('tutor-academico');
    const selTE = document.getElementById('tutor-empresarial');
    const txtPlan = document.getElementById('plan');
    const btnGuardar = form.querySelector('button');
    const alertaBox = document.getElementById('alerta-asignacion');

    function render() {
        tbody.innerHTML = '';
        lista.forEach((a) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + a.estudiante + '</td>' +
                '<td>' + a.empresa + '</td>' +
                '<td>' + a.vacante + '</td>' +
                '<td>' + a.tutorAcademico + '</td>' +
                '<td>' + a.tutorEmpresarial + '</td>' +
                '<td><span class="etiqueta ' + (a.estado === 'Activa' ? 'activo' : 'inactivo') + '">' + a.estado + '</span></td>' +
                '<td>' +
                    '<button type="button" class="boton chico secundario" data-act="editar" data-id="' + a.id + '">Reasignar</button> ' +
                    (a.estado === 'Activa' ? '<button type="button" class="boton chico peligro" data-act="cancelar" data-id="' + a.id + '">Cancelar</button> ' : '') +
                    '<button type="button" class="boton chico" data-act="carta" data-id="' + a.id + '">Carta</button> ' +
                    '<button type="button" class="boton chico peligro" data-act="eliminar" data-id="' + a.id + '">Eliminar</button>' +
                '</td>';
            tbody.appendChild(tr);
        });
    }

    btnGuardar.addEventListener('click', () => {
        const vacLimpia = selVac.value.replace(/\s*\(.*?\)\s*/g, '').trim();
        if (selVac.value.includes('(0 cupos)') && editId === null) {
            window.gppAlerta(alertaBox, 'error', 'La vacante seleccionada no tiene cupos disponibles.');
            return;
        }

        if (editId !== null) {
            lista = lista.map((item) => item.id === editId ? {
                ...item,
                estudiante: selEst.value,
                empresa: selEmp.value,
                vacante: vacLimpia,
                tutorAcademico: selTA.value,
                tutorEmpresarial: selTE.value,
                plan: txtPlan.value.trim(),
                estado: 'Activa',
            } : item);
            editId = null;
            btnGuardar.textContent = 'Asignar';
            window.gppAlerta(alertaBox, 'ok', 'Asignación reasignada / actualizada correctamente.');
        } else {
            const nuevoId = lista.length ? Math.max(...lista.map((x) => x.id)) + 1 : 1;
            lista.unshift({
                id: nuevoId,
                estudiante: selEst.value,
                empresa: selEmp.value,
                vacante: vacLimpia,
                tutorAcademico: selTA.value,
                tutorEmpresarial: selTE.value,
                plan: txtPlan.value.trim() || 'Plan de prácticas acordado',
                estado: 'Activa',
            });
            window.gppAlerta(alertaBox, 'ok', 'Nueva asignación registrada correctamente.');
        }

        txtPlan.value = '';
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
            selEst.value = item.estudiante;
            selEmp.value = item.empresa;
            selTA.value = item.tutorAcademico;
            selTE.value = item.tutorEmpresarial;
            txtPlan.value = item.plan || '';
            btnGuardar.textContent = 'Guardar reasignación';
            window.gppAlerta(alertaBox, 'info', 'Editando asignación de ' + item.estudiante + '.');
            form.scrollIntoView({ behavior: 'smooth' });
        } else if (act === 'cancelar') {
            if (!confirm('¿Cancelar la asignación de ' + item.estudiante + '?')) return;
            item.estado = 'Cancelada';
            guardar(lista);
            render();
            window.gppAlerta(alertaBox, 'info', 'Asignación cancelada.');
        } else if (act === 'eliminar') {
            if (!confirm('¿Eliminar el registro de ' + item.estudiante + '?')) return;
            lista = lista.filter((x) => x.id !== id);
            guardar(lista);
            render();
            window.gppAlerta(alertaBox, 'ok', 'Asignación eliminada correctamente.');
        } else if (act === 'carta') {
            alert(
                'CARTA DE ASIGNACIÓN — GPP (Grupo G05)\n\n' +
                'Estudiante: ' + item.estudiante + '\n' +
                'Empresa: ' + item.empresa + '\n' +
                'Vacante: ' + item.vacante + '\n' +
                'Tutor académico: ' + item.tutorAcademico + '\n' +
                'Tutor empresarial: ' + item.tutorEmpresarial + '\n' +
                'Estado: ' + item.estado
            );
        }
    });

    render();
})();
