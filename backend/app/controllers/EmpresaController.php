<?php
/**
 * Módulo 2: Empresas y convenios (Angela Mayerly Yagual Pintado).
 */
class EmpresaController extends Controller
{
    public function index(): void
    {
        Auth::requirePermiso('empresas', 'ver');
        $modelo = new Empresa();
        $q = trim($_GET['q'] ?? '');
        $editId = (int) ($_GET['edit'] ?? 0);
        $editando = $editId > 0 ? $modelo->obtenerPorId($editId) : null;

        $this->render('empresas/index', [
            'tituloPagina'    => 'Empresas y Convenios | GPP',
            'subtituloHeader' => 'Módulo 2: Gestión de empresas y convenios',
            'moduloActivo'    => 'empresas',
            'empresas'        => $modelo->listar($q),
            'convenios'       => $modelo->listarConvenios(),
            'q'               => $q,
            'editando'        => $editando,
        ]);
    }

    public function guardar(): void
    {
        Auth::requirePermiso('empresas', 'crear');
        if (!$this->isPost()) {
            $this->redirect('/?c=empresas&a=index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $datos = [
            'ruc'       => trim($_POST['ruc'] ?? ''),
            'nombre'    => trim($_POST['nombre'] ?? ''),
            'sector'    => trim($_POST['sector'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
        ];

        if ($datos['ruc'] === '' || $datos['nombre'] === '') {
            Flash::set('error', 'El RUC y el nombre de la empresa son obligatorios.');
            $this->redirect('/?c=empresas&a=index');
        }

        $modelo = new Empresa();
        try {
            if ($id > 0) {
                $modelo->actualizar($id, $datos);
                $this->registrarBitacora('EDITAR_EMPRESA', 'Empresa actualizada: ' . $datos['nombre']);
                Flash::set('ok', 'Empresa actualizada correctamente.');
            } else {
                $modelo->crear($datos);
                $this->registrarBitacora('CREAR_EMPRESA', 'Empresa creada: ' . $datos['nombre']);
                Flash::set('ok', 'Empresa registrada correctamente.');
            }
        } catch (PDOException $e) {
            Flash::set('error', 'No se pudo guardar la empresa (verifique que el RUC no esté duplicado).');
        }
        $this->redirect('/?c=empresas&a=index');
    }

    public function eliminar(): void
    {
        Auth::requirePermiso('empresas', 'eliminar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            (new Empresa())->eliminar($id);
            $this->registrarBitacora('ELIMINAR_EMPRESA', 'Empresa eliminada ID #' . $id);
            Flash::set('ok', 'Empresa eliminada correctamente.');
        }
        $this->redirect('/?c=empresas&a=index');
    }

    public function guardarConvenio(): void
    {
        Auth::requirePermiso('empresas', 'crear');
        if (!$this->isPost()) {
            $this->redirect('/?c=empresas&a=index');
        }

        $datos = [
            'codigo'       => trim($_POST['codigo'] ?? ''),
            'empresa_id'   => (int) ($_POST['empresa_id'] ?? 0),
            'fecha_inicio' => $_POST['fecha_inicio'] ?? '',
            'fecha_fin'    => $_POST['fecha_fin'] ?? '',
            'estado'       => $_POST['estado'] ?? 'vigente',
        ];

        if ($datos['codigo'] === '' || $datos['empresa_id'] <= 0 || $datos['fecha_inicio'] === '' || $datos['fecha_fin'] === '') {
            Flash::set('error', 'Complete todos los campos del convenio.');
            $this->redirect('/?c=empresas&a=index');
        }

        try {
            (new Empresa())->crearConvenio($datos);
            $this->registrarBitacora('CREAR_CONVENIO', 'Convenio registrado: ' . $datos['codigo']);
            Flash::set('ok', 'Convenio registrado correctamente.');
        } catch (PDOException $e) {
            Flash::set('error', 'Error al registrar el convenio (código duplicado).');
        }
        $this->redirect('/?c=empresas&a=index');
    }

    public function eliminarConvenio(): void
    {
        Auth::requirePermiso('empresas', 'eliminar');
        if ($this->isPost()) {
            $id = (int) ($_POST['id'] ?? 0);
            (new Empresa())->eliminarConvenio($id);
            $this->registrarBitacora('ELIMINAR_CONVENIO', 'Convenio eliminado ID #' . $id);
            Flash::set('ok', 'Convenio eliminado.');
        }
        $this->redirect('/?c=empresas&a=index');
    }
}
