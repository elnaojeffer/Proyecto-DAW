<?php
/**
 * Módulo 3: Estudiantes y postulaciones (Ederson Stward Franco Carvajal).
 */
class EstudianteController extends Controller
{
    public function index(): void
    {
        Auth::requirePermiso('estudiantes', 'ver');
        $modelo = new Estudiante();
        $q = trim($_GET['q'] ?? '');
        $editId = (int) ($_GET['edit'] ?? 0);
        $editando = $editId > 0 ? $modelo->obtenerPorId($editId) : null;

        $this->render('estudiantes/index', [
            'tituloPagina'    => 'Estudiantes y Postulaciones | GPP',
            'subtituloHeader' => 'Módulo 3: Gestión de estudiantes y postulaciones',
            'moduloActivo'    => 'estudiantes',
            'estudiantes'     => $modelo->listar($q),
            'carreras'        => $modelo->listarCarreras(),
            'periodos'        => $modelo->listarPeriodos(),
            'vacantes'        => $modelo->listarVacantes(),
            'postulaciones'   => $modelo->listarPostulaciones(),
            'q'               => $q,
            'editando'        => $editando,
        ]);
    }

    public function guardar(): void
    {
        Auth::requirePermiso('estudiantes', 'crear');
        if (!$this->isPost()) {
            $this->redirect('/?c=estudiantes&a=index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $datos = [
            'cedula'     => trim($_POST['cedula'] ?? ''),
            'nombres'    => trim($_POST['nombres'] ?? ''),
            'correo'     => trim($_POST['correo'] ?? ''),
            'carrera_id' => (int) ($_POST['carrera_id'] ?? 0),
            'periodo_id' => (int) ($_POST['periodo_id'] ?? 0),
            'estado'     => $_POST['estado'] ?? 'activo',
        ];

        if ($datos['cedula'] === '' || $datos['nombres'] === '' || $datos['carrera_id'] <= 0 || $datos['periodo_id'] <= 0) {
            Flash::set('error', 'Complete cédula, nombres, carrera y periodo académico.');
            $this->redirect('/?c=estudiantes&a=index');
        }

        $modelo = new Estudiante();
        try {
            if ($id > 0) {
                $modelo->actualizar($id, $datos);
                $this->registrarBitacora('EDITAR_ESTUDIANTE', 'Estudiante actualizado: ' . $datos['nombres']);
                Flash::set('ok', 'Estudiante actualizado correctamente.');
            } else {
                $modelo->crear($datos);
                $this->registrarBitacora('CREAR_ESTUDIANTE', 'Estudiante registrado: ' . $datos['nombres']);
                Flash::set('ok', 'Estudiante registrado correctamente.');
            }
        } catch (PDOException $e) {
            Flash::set('error', 'No se pudo guardar el estudiante (verifique que la cédula no esté duplicada).');
        }
        $this->redirect('/?c=estudiantes&a=index');
    }

    public function eliminar(): void
    {
        Auth::requirePermiso('estudiantes', 'eliminar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            (new Estudiante())->eliminar($id);
            $this->registrarBitacora('ELIMINAR_ESTUDIANTE', 'Estudiante eliminado ID #' . $id);
            Flash::set('ok', 'Estudiante eliminado correctamente.');
        }
        $this->redirect('/?c=estudiantes&a=index');
    }

    public function postular(): void
    {
        Auth::requirePermiso('estudiantes', 'crear');
        if ($this->isPost()) {
            $estId = (int) ($_POST['estudiante_id'] ?? 0);
            $vacId = (int) ($_POST['vacante_id'] ?? 0);
            if ($estId > 0 && $vacId > 0) {
                (new Estudiante())->crearPostulacion($estId, $vacId);
                $this->registrarBitacora('CREAR_POSTULACION', "Postulación estudiante #{$estId} a vacante #{$vacId}");
                Flash::set('ok', 'Postulación registrada correctamente.');
            } else {
                Flash::set('error', 'Seleccione estudiante y vacante.');
            }
        }
        $this->redirect('/?c=estudiantes&a=index');
    }

    public function estadoPostulacion(): void
    {
        Auth::requirePermiso('estudiantes', 'editar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            $estado = $_POST['estado'] ?? '';
            if ($id > 0 && in_array($estado, ['aprobada', 'rechazada', 'pendiente'], true)) {
                (new Estudiante())->cambiarEstadoPostulacion($id, $estado);
                $this->registrarBitacora('ESTADO_POSTULACION', "Postulación #{$id} -> {$estado}");
                Flash::set('ok', 'Estado de postulación actualizado a ' . $estado . '.');
            }
        }
        $this->redirect('/?c=estudiantes&a=index');
    }
}
