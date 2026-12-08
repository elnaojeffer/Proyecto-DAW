<section class="tarjeta">
    <h2><?= $editando ? 'Editar usuario #' . (int) $editando['id'] : 'Registrar nuevo usuario' ?></h2>
    <form method="post" action="/?c=usuarios&a=guardar">
        <input type="hidden" name="id" value="<?= (int) ($editando['id'] ?? 0) ?>">
        <div class="grid-2">
            <div>
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" required value="<?= e($editando['nombre'] ?? '') ?>">
            </div>
            <div>
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" required value="<?= e($editando['correo'] ?? '') ?>">
            </div>
            <div>
                <label for="cedula">Cédula</label>
                <input type="text" id="cedula" name="cedula" maxlength="13" value="<?= e($editando['cedula'] ?? '') ?>">
            </div>
            <div>
                <label for="password">Contraseña <?= $editando ? '(dejar vacío para mantener)' : '(mín. 6 caracteres)' ?></label>
                <input type="password" id="password" name="password" <?= $editando ? '' : 'required minlength="6"' ?>>
            </div>
            <div>
                <label for="rol_id">Rol</label>
                <select id="rol_id" name="rol_id" required>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= (int) $r['id'] ?>" <?= ((int) ($editando['rol_id'] ?? 0) === (int) $r['id']) ? 'selected' : '' ?>>
                            <?= e($r['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="activo" <?= (($editando['estado'] ?? 'activo') === 'activo') ? 'selected' : '' ?>>Activo</option>
                    <option value="inactivo" <?= (($editando['estado'] ?? '') === 'inactivo') ? 'selected' : '' ?>>Inactivo</option>
                </select>
            </div>
        </div>
        <div class="acciones-inline" style="margin-top: 12px;">
            <button type="submit" class="boton"><?= $editando ? 'Actualizar usuario' : 'Guardar usuario' ?></button>
            <?php if ($editando): ?>
                <a class="boton secundario" href="/?c=usuarios&a=index">Cancelar edición</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="tarjeta">
    <h2>Listado de usuarios</h2>
    <form class="barra" method="get" action="/">
        <input type="hidden" name="c" value="usuarios">
        <input type="hidden" name="a" value="index">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre, correo o cédula...">
        <button type="submit" class="boton">Buscar</button>
        <?php if ($q !== ''): ?>
            <a class="boton secundario" href="/?c=usuarios&a=index">Limpiar</a>
        <?php endif; ?>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Cédula</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Último acceso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= e($u['nombre']) ?></td>
                    <td><?= e($u['correo']) ?></td>
                    <td><?= e($u['cedula'] ?: '—') ?></td>
                    <td><?= e($u['rol_nombre']) ?></td>
                    <td><span class="etiqueta <?= $u['estado'] === 'activo' ? 'activo' : 'inactivo' ?>"><?= e($u['estado']) ?></span></td>
                    <td><?= e($u['ultimo_acceso'] ?: 'Sin acceso') ?></td>
                    <td>
                        <div class="acciones-inline">
                            <a class="boton chico secundario" href="/?c=usuarios&a=index&edit=<?= (int) $u['id'] ?>">Editar</a>
                            <form method="post" action="/?c=usuarios&a=eliminar" data-confirm="¿Eliminar al usuario <?= e($u['nombre']) ?>?">
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button type="submit" class="boton chico peligro">Eliminar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="tarjeta">
    <h2>Bitácora reciente de acciones</h2>
    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Usuario</th>
                    <th>Acción</th>
                    <th>Detalle</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bitacora as $b): ?>
                <tr>
                    <td><?= e($b['fecha']) ?></td>
                    <td><?= e($b['usuario']) ?></td>
                    <td><code><?= e($b['accion']) ?></code></td>
                    <td><?= e($b['detalle']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
