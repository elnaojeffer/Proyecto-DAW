(function () {
    const STORAGE_KEY = 'gpp_sesion_activa';
    const USUARIOS_DEMO = [
        { id: 1, nombre: 'Administrador Sistema', correo: 'admin@practicas.local', password: 'Admin12345', rol: 'Administrador' },
        { id: 2, nombre: 'Jefferson Palma Coloma', correo: 'coordinador@practicas.local', password: 'Admin12345', rol: 'Coordinador' },
    ];

    if (localStorage.getItem(STORAGE_KEY)) {
        window.location.href = 'index.html';
        return;
    }

    const form = document.getElementById('form-login');
    const correoInput = document.getElementById('correo');
    const passInput = document.getElementById('password');
    const btnDemo = document.getElementById('btn-demo');
    const zonaAlerta = document.getElementById('zona-alerta');

    function mostrarAlerta(tipo, texto) {
        zonaAlerta.innerHTML = '';
        const div = document.createElement('div');
        div.className = 'alerta ' + tipo;
        div.textContent = texto;
        zonaAlerta.appendChild(div);
    }

    btnDemo.addEventListener('click', () => {
        correoInput.value = 'admin@practicas.local';
        passInput.value = 'Admin12345';
        mostrarAlerta('info', 'Datos de prueba cargados. Presione Entrar para continuar.');
    });

    form.addEventListener('submit', (ev) => {
        ev.preventDefault();
        const correo = correoInput.value.trim().toLowerCase();
        const pass = passInput.value;

        const user = USUARIOS_DEMO.find((u) => u.correo === correo && u.password === pass);
        if (!user) {
            mostrarAlerta('error', 'Correo o contraseña incorrectos. Use el botón "Usar datos de prueba".');
            return;
        }

        const sesion = {
            id: user.id,
            nombre: user.nombre,
            correo: user.correo,
            rol: user.rol,
            inicio: new Date().toISOString(),
        };
        localStorage.setItem(STORAGE_KEY, JSON.stringify(sesion));
        window.location.href = 'index.html';
    });
})();
