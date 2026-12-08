(function () {
    const STORAGE_KEY = 'gpp_sesion_activa';
    const path = window.location.pathname;
    const enSubcarpeta = /\/(usuarios-seguridad|empresas-convenios|estudiantes-postulaciones|asignacion-tutores|seguimiento-horas|reportes-validacion)\//.test(path);
    const loginUrl = enSubcarpeta ? '../login.html' : 'login.html';

    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) {
        window.location.href = loginUrl;
        return;
    }

    let sesion;
    try {
        sesion = JSON.parse(raw);
    } catch {
        localStorage.removeItem(STORAGE_KEY);
        window.location.href = loginUrl;
        return;
    }

    window.GPP_SESION = sesion;

    window.gppAlerta = function (contenedor, tipo, mensaje) {
        if (!contenedor) return;
        contenedor.innerHTML = '';
        const div = document.createElement('div');
        div.className = 'alerta ' + tipo;
        div.textContent = mensaje;
        contenedor.appendChild(div);
        setTimeout(() => {
            if (div.parentNode === contenedor) div.remove();
        }, 4500);
    };

    document.addEventListener('DOMContentLoaded', () => {
        const header = document.querySelector('header.encabezado');
        if (header) {
            const barra = document.createElement('div');
            barra.className = 'barra-sesion';
            barra.innerHTML =
                '<span>Sesión activa: <strong>' + sesion.nombre + '</strong> (' + sesion.rol + ')</span> ' +
                '<button type="button" id="btn-cerrar-sesion" class="boton chico secundario">Cerrar sesión</button>';
            header.appendChild(barra);

            document.getElementById('btn-cerrar-sesion').addEventListener('click', () => {
                localStorage.removeItem(STORAGE_KEY);
                window.location.href = loginUrl;
            });
        }
    });
})();
