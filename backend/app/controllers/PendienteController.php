<?php
/**
 * Vistas informativas para los módulos M4 y M5 pendientes de integración por sus responsables.
 */
class PendienteController extends Controller
{
    public function asignaciones(): void
    {
        Auth::requireLogin();
        $this->render('pendiente/modulo', [
            'tituloPagina'    => 'Asignaciones y Tutores | GPP',
            'subtituloHeader' => 'Módulo 4: Asignación de prácticas y tutores',
            'moduloActivo'    => 'asignaciones',
            'nombreModulo'    => 'Módulo 4 — Asignación de prácticas y tutores',
            'responsable'     => 'Fabian Johnny Gomez Beltran',
            'tablas'          => 'tutores, asignaciones',
        ]);
    }

    public function horas(): void
    {
        Auth::requireLogin();
        $this->render('pendiente/modulo', [
            'tituloPagina'    => 'Seguimiento de Horas | GPP',
            'subtituloHeader' => 'Módulo 5: Seguimiento de horas prácticas',
            'moduloActivo'    => 'horas',
            'nombreModulo'    => 'Módulo 5 — Seguimiento de horas prácticas',
            'responsable'     => 'Christian Jesus Tovar Burgos',
            'tablas'          => 'registro_horas, evaluaciones',
        ]);
    }
}
