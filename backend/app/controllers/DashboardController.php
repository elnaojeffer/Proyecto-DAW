<?php
/**
 * Dashboard principal tras iniciar sesión.
 */
class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $pdo = Database::getConnection();

        $totales = [
            'usuarios'     => (int) $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn(),
            'empresas'     => (int) $pdo->query('SELECT COUNT(*) FROM empresas')->fetchColumn(),
            'estudiantes'  => (int) $pdo->query('SELECT COUNT(*) FROM estudiantes')->fetchColumn(),
            'validaciones' => (int) $pdo->query('SELECT COUNT(*) FROM validaciones')->fetchColumn(),
        ];

        $this->render('dashboard/index', [
            'tituloPagina'    => 'Inicio | GPP',
            'subtituloHeader' => 'Panel Principal — Grupo G05',
            'moduloActivo'    => 'dashboard',
            'totales'         => $totales,
        ]);
    }
}
