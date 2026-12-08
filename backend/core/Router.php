<?php
/**
 * Enrutador MVC simple basado en ?c=<controlador>&a=<accion>.
 */
class Router
{
    private array $mapa = [
        'auth'         => 'AuthController',
        'dashboard'    => 'DashboardController',
        'usuarios'     => 'UsuarioController',
        'empresas'     => 'EmpresaController',
        'estudiantes'  => 'EstudianteController',
        'asignaciones' => 'AsignacionController',
        'horas'        => 'HorasController',
        'validaciones' => 'ValidacionController',
        'pendiente'    => 'PendienteController',
    ];

    public function dispatch(): void
    {
        $c = strtolower(trim($_GET['c'] ?? (Auth::check() ? 'dashboard' : 'auth')));
        $a = trim($_GET['a'] ?? ($c === 'auth' ? 'login' : 'index'));

        if (!isset($this->mapa[$c])) {
            http_response_code(404);
            echo '<h1>404 — Módulo no encontrado</h1>';
            return;
        }

        $clase = $this->mapa[$c];
        $archivo = dirname(__DIR__) . '/app/controllers/' . $clase . '.php';
        if (!is_file($archivo)) {
            http_response_code(500);
            echo '<h1>500 — Controlador no disponible</h1>';
            return;
        }

        require_once $archivo;
        $instancia = new $clase();
        if (!method_exists($instancia, $a)) {
            http_response_code(404);
            echo '<h1>404 — Acción no encontrada</h1>';
            return;
        }

        $instancia->$a();
    }
}
