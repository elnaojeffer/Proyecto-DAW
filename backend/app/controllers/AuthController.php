<?php
/**
 * Controlador de Autenticación (Login / Logout con $_SESSION y password_verify).
 */
class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('/?c=dashboard&a=index');
        }
        $this->render('auth/login', [
            'tituloPagina'    => 'Iniciar sesión | GPP',
            'subtituloHeader' => 'Acceso al Sistema de Gestión de Prácticas Preprofesionales',
            'moduloActivo'    => '',
        ]);
    }

    public function autenticar(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/?c=auth&a=login');
        }

        $correo = strtolower(trim($_POST['correo'] ?? ''));
        $clave  = $_POST['password'] ?? '';

        if ($correo === '' || $clave === '') {
            Flash::set('error', 'Ingrese su correo institucional y contraseña.');
            $this->redirect('/?c=auth&a=login');
        }

        $modelo = new Usuario();
        $usuario = $modelo->buscarPorCorreo($correo);

        if (!$usuario || $usuario['estado'] !== 'activo') {
            Flash::set('error', 'Credenciales incorrectas o cuenta inactiva.');
            $this->redirect('/?c=auth&a=login');
        }

        $valido = false;
        if (str_starts_with($usuario['password_hash'], 'DEMO_SEED:')) {
            $esperada = substr($usuario['password_hash'], strlen('DEMO_SEED:'));
            if (hash_equals($esperada, $clave)) {
                $nuevoHash = password_hash($clave, PASSWORD_BCRYPT);
                $modelo->actualizarHash((int) $usuario['id'], $nuevoHash);
                $valido = true;
            }
        } else {
            $valido = password_verify($clave, $usuario['password_hash']);
        }

        if (!$valido) {
            Flash::set('error', 'Correo o contraseña incorrectos.');
            $this->redirect('/?c=auth&a=login');
        }

        $permisos = $modelo->obtenerPermisosPorRol((int) $usuario['rol_id']);
        $modelo->registrarAcceso((int) $usuario['id']);
        Auth::login($usuario, $permisos);
        $this->registrarBitacora('LOGIN', 'Inicio de sesión exitoso: ' . $usuario['correo']);

        Flash::set('ok', 'Bienvenido, ' . $usuario['nombre'] . '.');
        $this->redirect('/?c=dashboard&a=index');
    }

    public function logout(): void
    {
        if (Auth::check()) {
            $u = Auth::user();
            $this->registrarBitacora('LOGOUT', 'Cierre de sesión: ' . ($u['correo'] ?? ''));
        }
        Auth::logout();
        session_start();
        Flash::set('info', 'Sesión cerrada correctamente.');
        $this->redirect('/?c=auth&a=login');
    }
}
