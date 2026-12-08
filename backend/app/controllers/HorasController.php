<?php
/**
 * Módulo 5: Seguimiento de horas prácticas (Christian Jesus Tovar Burgos).
 * CRUD de actividades/horas + aprobación/rechazo + avance automático + evaluaciones del tutor.
 */
class HorasController extends Controller
{
    public function index(): void
    {
        Auth::requirePermiso('horas', 'ver');
        $modelo = new RegistroHoras();

        $asignacionId = (int) ($_GET['asignacion_id'] ?? 0);
        $estado = trim($_GET['estado'] ?? '');
        $editId = (int) ($_GET['edit'] ?? 0);
        $editando = $editId > 0 ? $modelo->obtenerPorId($editId) : null;

        $asignaciones = $modelo->listarAsignacionesConAvance();
        $resumenSeleccionado = null;
        if ($asignacionId > 0) {
            foreach ($asignaciones as $a) {
                if ((int) $a['id'] === $asignacionId) {
                    $resumenSeleccionado = $a;
                    break;
                }
            }
        } elseif (!empty($asignaciones)) {
            $resumenSeleccionado = $asignaciones[0];
        }

        $this->render('horas/index', [
            'tituloPagina'        => 'Seguimiento de Horas Prácticas | GPP',
            'subtituloHeader'     => 'Módulo 5: Seguimiento de horas prácticas y evaluaciones',
            'moduloActivo'        => 'horas',
            'asignaciones'        => $asignaciones,
            'resumenSeleccionado' => $resumenSeleccionado,
            'registros'           => $modelo->listarRegistros($asignacionId, $estado),
            'evaluaciones'        => $modelo->listarEvaluaciones($asignacionId),
            'asignacionId'        => $asignacionId,
            'estado'              => $estado,
            'editando'            => $editando,
        ]);
    }

    public function guardar(): void
    {
        Auth::requirePermiso('horas', 'crear');
        if (!$this->isPost()) {
            $this->redirect('/?c=horas&a=index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $datos = [
            'asignacion_id' => (int) ($_POST['asignacion_id'] ?? 0),
            'fecha'         => $_POST['fecha'] ?? date('Y-m-d'),
            'horas'         => (float) ($_POST['horas'] ?? 0),
            'actividad'     => trim($_POST['actividad'] ?? ''),
            'observacion'   => trim($_POST['observacion'] ?? ''),
        ];

        if ($datos['asignacion_id'] <= 0 || $datos['horas'] <= 0 || $datos['horas'] > 24 || $datos['actividad'] === '') {
            Flash::set('error', 'Complete asignación, actividad y un número de horas válido (entre 0.5 y 24).');
            $this->redirect('/?c=horas&a=index');
        }

        $modelo = new RegistroHoras();
        if ($id > 0) {
            $modelo->actualizar($id, $datos);
            $this->registrarBitacora('EDITAR_HORAS', "Registro de horas #{$id} actualizado");
            Flash::set('ok', 'Registro de actividad actualizado correctamente.');
        } else {
            $nuevoId = $modelo->crear($datos);
            $this->registrarBitacora('CREAR_HORAS', "Registro de {$datos['horas']}h (#{$nuevoId}) en asignación #{$datos['asignacion_id']}");
            Flash::set('ok', 'Actividad diaria registrada correctamente (pendiente de aprobación).');
        }

        $this->redirect('/?c=horas&a=index&asignacion_id=' . $datos['asignacion_id']);
    }

    public function cambiarEstado(): void
    {
        Auth::requirePermiso('horas', 'editar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            $estado = $_POST['estado'] ?? '';
            $obs = trim($_POST['observacion'] ?? '');
            if ($id > 0 && in_array($estado, ['aprobado', 'rechazado', 'pendiente'], true)) {
                (new RegistroHoras())->cambiarEstado($id, $estado, $obs);
                $this->registrarBitacora('ESTADO_HORAS', "Registro horas #{$id} -> {$estado}");
                Flash::set('ok', 'Registro de horas marcado como ' . $estado . '.');
            }
        }
        $this->redirect('/?c=horas&a=index');
    }

    public function eliminar(): void
    {
        Auth::requirePermiso('horas', 'eliminar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            (new RegistroHoras())->eliminar($id);
            $this->registrarBitacora('ELIMINAR_HORAS', "Registro horas #{$id} eliminado");
            Flash::set('ok', 'Registro de horas eliminado correctamente.');
        }
        $this->redirect('/?c=horas&a=index');
    }

    public function guardarEvaluacion(): void
    {
        Auth::requirePermiso('horas', 'crear');
        if ($this->isPost()) {
            $asigId = (int) ($_POST['asignacion_id'] ?? 0);
            $nota = (float) ($_POST['calificacion'] ?? -1);
            $obs = trim($_POST['observacion'] ?? '');
            if ($asigId > 0 && $nota >= 0 && $nota <= 10) {
                (new RegistroHoras())->crearEvaluacion($asigId, $nota, $obs);
                $this->registrarBitacora('CREAR_EVALUACION', "Evaluación ({$nota}/10) en asignación #{$asigId}");
                Flash::set('ok', 'Evaluación del tutor registrada correctamente.');
            } else {
                Flash::set('error', 'Seleccione una asignación y una calificación válida entre 0 y 10.');
            }
        }
        $this->redirect('/?c=horas&a=index');
    }

    public function eliminarEvaluacion(): void
    {
        Auth::requirePermiso('horas', 'eliminar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            (new RegistroHoras())->eliminarEvaluacion($id);
            $this->registrarBitacora('ELIMINAR_EVALUACION', "Evaluación #{$id} eliminada");
            Flash::set('ok', 'Evaluación eliminada correctamente.');
        }
        $this->redirect('/?c=horas&a=index');
    }
}
