<?php
/**
 * Gestión de autenticación, variables de sesión ($_SESSION) y control de permisos.
 */
class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['usuario']['id']);
    }

    public static function user(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public static function login(array $usuario, array $permisos): void
    {
        session_regenerate_id(true);
        $_SESSION['usuario'] = [
            'id'       => (int) $usuario['id'],
            'nombre'   => $usuario['nombre'],
            'correo'   => $usuario['correo'],
            'rol_id'   => (int) $usuario['rol_id'],
            'rol'      => $usuario['rol_nombre'],
            'permisos' => $permisos,
        ];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    public static function can(string $modulo, string $accion = 'ver'): bool
    {
        $u = self::user();
        if (!$u) {
            return false;
        }
        if (($u['rol'] ?? '') === 'Administrador') {
            return true;
        }
        $campo = 'puede_' . $accion;
        return !empty($u['permisos'][$modulo][$campo]);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Flash::set('error', 'Debe iniciar sesión para acceder al sistema.');
            header('Location: /?c=auth&a=login');
            exit;
        }
    }

    public static function requirePermiso(string $modulo, string $accion = 'ver'): void
    {
        self::requireLogin();
        if (!self::can($modulo, $accion)) {
            Flash::set('error', 'No tiene permisos suficientes para realizar esta acción.');
            header('Location: /?c=dashboard&a=index');
            exit;
        }
    }
}
