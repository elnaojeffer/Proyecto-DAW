<?php
/**
 * Módulo 6: Reportes y validación institucional (Jefferson Rolando Palma Coloma).
 * CRUD completo de validaciones + reportes filtrables + exportación CSV/Excel + certificado imprimible/PDF.
 */
class ValidacionController extends Controller
{
    public function index(): void
    {
        Auth::requirePermiso('reportes', 'ver');
        $modelo = new Validacion();
        $estModel = new Estudiante();
        $empModel = new Empresa();

        $filtros = [
            'q'          => trim($_GET['q'] ?? ''),
            'estado'     => trim($_GET['estado'] ?? ''),
            'carrera_id' => trim($_GET['carrera_id'] ?? ''),
            'empresa_id' => trim($_GET['empresa_id'] ?? ''),
            'periodo_id' => trim($_GET['periodo_id'] ?? ''),
        ];

        $editId = (int) ($_GET['edit'] ?? 0);
        $editando = $editId > 0 ? $modelo->obtenerPorId($editId) : null;

        $this->render('reportes/index', [
            'tituloPagina'    => 'Reportes y Validación Institucional | GPP',
            'subtituloHeader' => 'Módulo 6: Reportes y validación institucional (Jefferson Palma)',
            'moduloActivo'    => 'reportes',
            'validaciones'    => $modelo->listar($filtros),
            'asignaciones'    => $modelo->listarAsignacionesDisponibles(),
            'indicadores'     => $modelo->resumenIndicadores(),
            'carreras'        => $estModel->listarCarreras(),
            'empresas'        => $empModel->listar(),
            'periodos'        => $estModel->listarPeriodos(),
            'filtros'         => $filtros,
            'editando'        => $editando,
        ]);
    }

    public function guardar(): void
    {
        Auth::requirePermiso('reportes', 'crear');
        if (!$this->isPost()) {
            $this->redirect('/?c=validaciones&a=index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $datos = [
            'asignacion_id'   => (int) ($_POST['asignacion_id'] ?? 0),
            'horas_validadas' => (int) ($_POST['horas_validadas'] ?? 0),
            'nota_final'      => (float) ($_POST['nota_final'] ?? 0),
            'estado'          => $_POST['estado'] ?? 'pendiente',
            'observaciones'   => trim($_POST['observaciones'] ?? ''),
        ];

        if (($id === 0 && $datos['asignacion_id'] <= 0)
            || $datos['horas_validadas'] < 0
            || $datos['nota_final'] < 0 || $datos['nota_final'] > 10
            || !in_array($datos['estado'], ['pendiente', 'aprobado', 'rechazado'], true)) {
            Flash::set('error', 'Verifique los datos: asignación válida, horas >= 0 y nota entre 0 y 10.');
            $this->redirect('/?c=validaciones&a=index');
        }

        $modelo = new Validacion();
        $validadorId = Auth::user()['id'] ?? null;

        if ($id > 0) {
            $modelo->actualizar($id, $datos, $validadorId);
            $this->registrarBitacora('EDITAR_VALIDACION', "Validación #{$id} actualizada a {$datos['estado']}");
            Flash::set('ok', 'Validación actualizada correctamente.');
        } else {
            $nuevoId = $modelo->crear($datos, $validadorId);
            $this->registrarBitacora('CREAR_VALIDACION', "Validación #{$nuevoId} registrada ({$datos['estado']})");
            Flash::set('ok', 'Validación institucional registrada correctamente.');
        }

        $this->redirect('/?c=validaciones&a=index');
    }

    public function eliminar(): void
    {
        Auth::requirePermiso('reportes', 'eliminar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            (new Validacion())->eliminar($id);
            $this->registrarBitacora('ELIMINAR_VALIDACION', "Validación #{$id} eliminada");
            Flash::set('ok', 'Registro de validación eliminado correctamente.');
        }
        $this->redirect('/?c=validaciones&a=index');
    }

    public function certificado(): void
    {
        Auth::requirePermiso('reportes', 'ver');
        $id = (int) ($_GET['id'] ?? 0);
        $modelo = new Validacion();
        $cert = $modelo->obtenerOGenerarCertificado($id, Auth::user()['id'] ?? null);

        if (!$cert) {
            Flash::set('error', 'Solo se puede generar certificado para validaciones en estado Aprobado.');
            $this->redirect('/?c=validaciones&a=index');
        }

        $this->registrarBitacora('EMITIR_CERTIFICADO', 'Certificado ' . $cert['certificado_codigo']);
        $this->render('reportes/certificado', [
            'tituloPagina'    => 'Certificado ' . $cert['certificado_codigo'] . ' | GPP',
            'subtituloHeader' => 'Certificado Institucional de Prácticas Preprofesionales',
            'moduloActivo'    => 'reportes',
            'cert'            => $cert,
        ]);
    }

    public function exportarCsv(): void
    {
        Auth::requirePermiso('reportes', 'ver');
        $filtros = [
            'q'          => trim($_GET['q'] ?? ''),
            'estado'     => trim($_GET['estado'] ?? ''),
            'carrera_id' => trim($_GET['carrera_id'] ?? ''),
            'empresa_id' => trim($_GET['empresa_id'] ?? ''),
            'periodo_id' => trim($_GET['periodo_id'] ?? ''),
        ];
        $filas = (new Validacion())->listar($filtros);

        $this->registrarBitacora('EXPORTAR_REPORTE', 'Exportación CSV/Excel de validaciones (' . count($filas) . ' registros)');

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="reporte_validaciones_gpp_' . date('Ymd_His') . '.csv"');
        echo "\xEF\xBB\xBF"; // BOM UTF-8 para Excel

        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Estudiante', 'Cédula', 'Carrera', 'Periodo', 'Empresa', 'Horas', 'Nota', 'Estado', 'Certificado', 'Observaciones'], ';');
        foreach ($filas as $f) {
            fputcsv($out, [
                $f['id'],
                $f['estudiante_nombre'],
                $f['estudiante_cedula'],
                $f['carrera_nombre'],
                $f['periodo_codigo'],
                $f['empresa_nombre'],
                $f['horas_validadas'] . '/' . $f['horas_requeridas'],
                $f['nota_final'],
                strtoupper($f['estado']),
                $f['certificado_codigo'] ?: 'Sin emitir',
                $f['observaciones'] ?: '',
            ], ';');
        }
        fclose($out);
        exit;
    }
}
