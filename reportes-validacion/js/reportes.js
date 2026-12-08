(function () {
    const KEY = 'gpp_validaciones_v1';
    const SEED = [
        { id: 1, estudiante: 'María López', carrera: 'Ingeniería en Software', empresa: 'Banco del Pacífico', horas: '240 / 240', evaluacion: '9.2', estado: 'Pendiente', observacion: 'Cumple horas mínimas.' },
        { id: 2, estudiante: 'Carlos Mora', carrera: 'Tecnologías de la Información', empresa: 'CNEL EP', horas: '240 / 240', evaluacion: '8.5', estado: 'Aprobado', observacion: 'Validación institucional completa.' },
        { id: 3, estudiante: 'Andrea Ruiz', carrera: 'Ingeniería en Sistemas', empresa: 'Claro Ecuador', horas: '120 / 240', evaluacion: '6.4', estado: 'Rechazado', observacion: 'Horas incompletas.' },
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

    const tbody = document.querySelector('table tbody');
    const selEst = document.getElementById('estudiante');
    const inCarrera = document.getElementById('carrera');
    const inEmpresa = document.getElementById('empresa');
    const inHoras = document.getElementById('horas');
    const inEval = document.getElementById('evaluacion');
    const txtObs = document.getElementById('observacion');
    const btnAprobar = document.getElementById('btn-aprobar');
    const btnRechazar = document.getElementById('btn-rechazar');
    const btnPdf = document.getElementById('btn-pdf');
    const btnExcel = document.getElementById('btn-excel');
    const btnCert = document.getElementById('btn-certificado');
    const alertaBox = document.getElementById('alerta-reportes');

    function render() {
        tbody.innerHTML = '';
        lista.forEach((v) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><strong>' + v.estudiante + '</strong></td>' +
                '<td>' + v.carrera + '</td>' +
                '<td>' + v.empresa + '</td>' +
                '<td>' + v.horas + '</td>' +
                '<td>' + v.evaluacion + '</td>' +
                '<td><span class="etiqueta ' + (v.estado === 'Aprobado' ? 'activo' : 'inactivo') + '">' + v.estado + '</span></td>' +
                '<td>' +
                    '<button type="button" class="boton chico secundario" data-act="editar" data-id="' + v.id + '">Editar</button> ' +
                    '<button type="button" class="boton chico peligro" data-act="eliminar" data-id="' + v.id + '">Eliminar</button>' +
                '</td>';
            tbody.appendChild(tr);
        });
    }

    function guardarValidacion(estadoDestino) {
        const estudiante = selEst.value;
        const carrera = inCarrera.value.trim() || 'Ingeniería en Software';
        const empresa = inEmpresa.value.trim() || 'Banco del Pacífico';
        const horas = inHoras.value.trim() || '240 / 240';
        const evaluacion = inEval.value.trim() || '9.0';
        const observacion = txtObs.value.trim();

        if (editId !== null) {
            lista = lista.map((x) => x.id === editId ? { ...x, estudiante, carrera, empresa, horas, evaluacion, estado: estadoDestino, observacion } : x);
            editId = null;
            window.gppAlerta(alertaBox, 'ok', 'Validación actualizada a ' + estadoDestino + '.');
        } else {
            const existente = lista.find((x) => x.estudiante === estudiante);
            if (existente) {
                existente.carrera = carrera;
                existente.empresa = empresa;
                existente.horas = horas;
                existente.evaluacion = evaluacion;
                existente.estado = estadoDestino;
                existente.observacion = observacion;
                window.gppAlerta(alertaBox, 'ok', 'Práctica de ' + estudiante + ' marcada como ' + estadoDestino + '.');
            } else {
                const nuevoId = lista.length ? Math.max(...lista.map((x) => x.id)) + 1 : 1;
                lista.unshift({ id: nuevoId, estudiante, carrera, empresa, horas, evaluacion, estado: estadoDestino, observacion });
                window.gppAlerta(alertaBox, 'ok', 'Nueva validación registrada como ' + estadoDestino + '.');
            }
        }

        txtObs.value = '';
        guardar(lista);
        render();
    }

    btnAprobar.addEventListener('click', () => guardarValidacion('Aprobado'));
    btnRechazar.addEventListener('click', () => guardarValidacion('Rechazado'));

    tbody.addEventListener('click', (ev) => {
        const btn = ev.target.closest('button[data-act]');
        if (!btn) return;
        const id = Number(btn.dataset.id);
        const item = lista.find((x) => x.id === id);
        if (!item) return;

        if (btn.dataset.act === 'editar') {
            editId = id;
            selEst.value = item.estudiante;
            inCarrera.value = item.carrera;
            inEmpresa.value = item.empresa;
            inHoras.value = item.horas;
            inEval.value = item.evaluacion;
            txtObs.value = item.observacion || '';
            window.gppAlerta(alertaBox, 'info', 'Editando validación de ' + item.estudiante + '. Presione Aprobar o Rechazar para guardar.');
        } else if (btn.dataset.act === 'eliminar') {
            if (!confirm('¿Eliminar la validación de ' + item.estudiante + '?')) return;
            lista = lista.filter((x) => x.id !== id);
            guardar(lista);
            render();
            window.gppAlerta(alertaBox, 'ok', 'Validación eliminada correctamente.');
        }
    });

    btnPdf.addEventListener('click', () => window.print());

    btnExcel.addEventListener('click', () => {
        const filas = [['Estudiante', 'Carrera', 'Empresa', 'Horas', 'Evaluacion', 'Estado', 'Observaciones']];
        lista.forEach((v) => filas.push([v.estudiante, v.carrera, v.empresa, v.horas, v.evaluacion, v.estado, v.observacion || '']));
        const csv = '\uFEFF' + filas.map((r) => r.map((c) => '"' + String(c).replace(/"/g, '""') + '"').join(';')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'reporte_validaciones_gpp.csv';
        a.click();
        window.gppAlerta(alertaBox, 'ok', 'Reporte exportado en formato Excel (CSV).');
    });

    btnCert.addEventListener('click', () => {
        const aprobada = lista.find((x) => x.estudiante === selEst.value && x.estado === 'Aprobado')
            || lista.find((x) => x.estado === 'Aprobado');
        if (!aprobada) {
            window.gppAlerta(alertaBox, 'error', 'No hay ninguna práctica aprobada para generar certificado.');
            return;
        }
        alert(
            'CERTIFICADO DE PRÁCTICAS PREPROFESIONALES — UG\n\n' +
            'Estudiante: ' + aprobada.estudiante + '\n' +
            'Carrera: ' + aprobada.carrera + '\n' +
            'Empresa: ' + aprobada.empresa + '\n' +
            'Horas validadas: ' + aprobada.horas + '\n' +
            'Evaluación final: ' + aprobada.evaluacion + ' / 10\n' +
            'Código: CERT-GPP-2026-000' + aprobada.id
        );
    });

    render();
})();
