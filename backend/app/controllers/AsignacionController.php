<?php
/**
 * Módulo 4: Asignación de prácticas y tutores (Fabian Johnny Gomez Beltran).
 * CRUD completo + control de cupos + reasignación/cancelación + carta de asignación.
 */
class AsignacionController extends Controller
{
    public function index(): void
    {
        Auth::requirePermiso('asignaciones', 'ver');
        $modelo = new Asignacion();
        $estModel = new Estudiante();

        $q = trim($_GET['q'] ?? '');
        $estado = trim($_GET['estado'] ?? '');
        $editId = (int) ($_GET['edit'] ?? 0);
        $editando = $editId > 0 ? $modelo->obtenerPorId($editId) : null;

        $this->render('asignaciones/index', [
            'tituloPagina'        => 'Asignación de Prácticas y Tutores | GPP',
            'subtituloHeader'     => 'Módulo 4: Asignación de prácticas y tutores',
            'moduloActivo'        => 'asignaciones',
            'asignaciones'        => $modelo->listar($q, $estado),
            'estudiantes'         => $estModel->listar(),
            'vacantes'            => $modelo->listarVacantesConCupos(),
            'tutoresAcademicos'   => $modelo->listarTutoresPorTipo('academico'),
            'tutoresEmpresariales'=> $modelo->listarTutoresPorTipo('empresarial'),
            'q'                   => $q,
            'estado'              => $estado,
            'editando'            => $editando,
        ]);
    }

    public function guardar(): void
    {
        Auth::requirePermiso('asignaciones', 'crear');
        if (!$this->isPost()) {
            $this->redirect('/?c=asignaciones&a=index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $datos = [
            'estudiante_id'        => (int) ($_POST['estudiante_id'] ?? 0),
            'vacante_id'           => (int) ($_POST['vacante_id'] ?? 0),
            'tutor_academico_id'   => (int) ($_POST['tutor_academico_id'] ?? 0),
            'tutor_empresarial_id' => (int) ($_POST['tutor_empresarial_id'] ?? 0),
            'plan_practicas'       => trim($_POST['plan_practicas'] ?? ''),
            'estado'               => $_POST['estado'] ?? ($id > 0 ? 'reasignada' : 'activa'),
        ];

        if ($datos['estudiante_id'] <= 0 || $datos['vacante_id'] <= 0) {
            Flash::set('error', 'Seleccione el estudiante y la vacante para registrar la asignación.');
            $this->redirect('/?c=asignaciones&a=index');
        }

        $modelo = new Asignacion();
        if (in_array($datos['estado'], ['activa', 'reasignada'], true)
            && !$modelo->tieneCupoDisponible($datos['vacante_id'], $id)) {
            Flash::set('error', 'La vacante seleccionada no tiene cupos disponibles.');
            $this->redirect('/?c=asignaciones&a=index');
        }

        if ($id > 0) {
            $modelo->actualizar($id, $datos);
            $this->registrarBitacora('REASIGNAR_PRACTICA', "Asignación #{$id} actualizada ({$datos['estado']})");
            Flash::set('ok', 'Asignación actualizada / reasignada correctamente.');
        } else {
            $nuevoId = $modelo->crear($datos);
            $this->registrarBitacora('CREAR_ASIGNACION', "Asignación #{$nuevoId} creada para estudiante #{$datos['estudiante_id']}");
            Flash::set('ok', 'Asignación registrada correctamente.');
        }

        $this->redirect('/?c=asignaciones&a=index');
    }

    public function cambiarEstado(): void
    {
        Auth::requirePermiso('asignaciones', 'editar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            $estado = $_POST['estado'] ?? '';
            if ($id > 0 && in_array($estado, ['activa', 'reasignada', 'cancelada', 'finalizada'], true)) {
                (new Asignacion())->cambiarEstado($id, $estado);
                $this->registrarBitacora('ESTADO_ASIGNACION', "Asignación #{$id} -> {$estado}");
                Flash::set('ok', 'Estado de la asignación cambiado a ' . $estado . '.');
            }
        }
        $this->redirect('/?c=asignaciones&a=index');
    }

    public function eliminar(): void
    {
        Auth::requirePermiso('asignaciones', 'eliminar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            (new Asignacion())->eliminar($id);
            $this->registrarBitacora('ELIMINAR_ASIGNACION', "Asignación #{$id} eliminada");
            Flash::set('ok', 'Asignación eliminada correctamente.');
        }
        $this->redirect('/?c=asignaciones&a=index');
    }

    public function carta(): void
    {
        Auth::requirePermiso('asignaciones', 'ver');
        $id = (int) ($_GET['id'] ?? 0);
        $asig = (new Asignacion())->obtenerPorId($id);
        if (!$asig) {
            Flash::set('error', 'Asignación no encontrada.');
            $this->redirect('/?c=asignaciones&a=index');
        }
        $this->registrarBitacora('GENERAR_CARTA', "Carta de asignación #{$id}");
        $this->render('asignaciones/carta', [
            'tituloPagina'    => 'Carta de Asignación #' . $id . ' | GPP',
            'subtituloHeader' => 'Carta Institucional de Asignación de Prácticas',
            'moduloActivo'    => 'asignaciones',
            'asig'            => $asig,
        ]);
    }
}
