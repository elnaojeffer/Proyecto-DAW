<?php
/**
 * Módulo 1: Usuarios, roles y bitácora (Mathew Alexis Ruiz Veliz).
 */
class UsuarioController extends Controller
{
    public function index(): void
    {
        Auth::requirePermiso('usuarios', 'ver');
        $modelo = new Usuario();
        $q = trim($_GET['q'] ?? '');
        $editId = (int) ($_GET['edit'] ?? 0);
        $editando = $editId > 0 ? $modelo->obtenerPorId($editId) : null;

        $this->render('usuarios/index', [
            'tituloPagina'    => 'Usuarios y Seguridad | GPP',
            'subtituloHeader' => 'Módulo 1: Gestión de usuarios, roles y bitácora',
            'moduloActivo'    => 'usuarios',
            'usuarios'        => $modelo->listar($q),
            'roles'           => $modelo->listarRoles(),
            'bitacora'        => $modelo->listarBitacora(25),
            'q'               => $q,
            'editando'        => $editando,
        ]);
    }

    public function guardar(): void
    {
        Auth::requirePermiso('usuarios', 'crear');
        if (!$this->isPost()) {
            $this->redirect('/?c=usuarios&a=index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $datos = [
            'nombre'   => trim($_POST['nombre'] ?? ''),
            'correo'   => strtolower(trim($_POST['correo'] ?? '')),
            'cedula'   => trim($_POST['cedula'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'rol_id'   => (int) ($_POST['rol_id'] ?? 0),
            'estado'   => $_POST['estado'] ?? 'activo',
        ];

        if ($datos['nombre'] === '' || $datos['correo'] === '' || $datos['rol_id'] <= 0 || ($id === 0 && strlen($datos['password']) < 6)) {
            Flash::set('error', 'Complete todos los campos obligatorios (contraseña mínimo 6 caracteres al crear).');
            $this->redirect('/?c=usuarios&a=index');
        }

        $modelo = new Usuario();
        try {
            if ($id > 0) {
                $modelo->actualizar($id, $datos);
                $this->registrarBitacora('EDITAR_USUARIO', 'Usuario actualizado: ' . $datos['correo']);
                Flash::set('ok', 'Usuario actualizado correctamente.');
            } else {
                $modelo->crear($datos);
                $this->registrarBitacora('CREAR_USUARIO', 'Usuario creado: ' . $datos['correo']);
                Flash::set('ok', 'Usuario registrado correctamente.');
            }
        } catch (PDOException $e) {
            Flash::set('error', 'No se pudo guardar el usuario (verifique que el correo no esté duplicado).');
        }
        $this->redirect('/?c=usuarios&a=index');
    }

    public function eliminar(): void
    {
        Auth::requirePermiso('usuarios', 'eliminar');
        if (!$this->isPost()) {
            $this->redirect('/?c=usuarios&a=index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id === (Auth::user()['id'] ?? 0)) {
            Flash::set('error', 'No puede eliminar su propia cuenta en sesión.');
            $this->redirect('/?c=usuarios&a=index');
        }

        $modelo = new Usuario();
        $modelo->eliminar($id);
        $this->registrarBitacora('ELIMINAR_USUARIO', 'Usuario eliminado ID #' . $id);
        Flash::set('ok', 'Usuario eliminado correctamente.');
        $this->redirect('/?c=usuarios&a=index');
    }
}
