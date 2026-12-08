<section class="tarjeta">
    <h2><?= $editando ? 'Editar estudiante #' . (int) $editando['id'] : 'Registrar nuevo estudiante' ?></h2>
    <form method="post" action="/?c=estudiantes&a=guardar">
        <input type="hidden" name="id" value="<?= (int) ($editando['id'] ?? 0) ?>">
        <div class="grid-2">
            <div>
                <label for="cedula">Cédula</label>
                <input type="text" id="cedula" name="cedula" required maxlength="13" value="<?= e($editando['cedula'] ?? '') ?>" placeholder="0930845221">
            </div>
            <div>
                <label for="nombres">Apellidos y nombres</label>
                <input type="text" id="nombres" name="nombres" required value="<?= e($editando['nombres'] ?? '') ?>">
            </div>
            <div>
                <label for="correo">Correo institucional</label>
                <input type="email" id="correo" name="correo" value="<?= e($editando['correo'] ?? '') ?>">
            </div>
            <div>
                <label for="carrera_id">Carrera</label>
                <select id="carrera_id" name="carrera_id" required>
                    <?php foreach ($carreras as $ca): ?>
                        <option value="<?= (int) $ca['id'] ?>" <?= ((int) ($editando['carrera_id'] ?? 0) === (int) $ca['id']) ? 'selected' : '' ?>>
                            <?= e($ca['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="periodo_id">Periodo académico</label>
                <select id="periodo_id" name="periodo_id" required>
                    <?php foreach ($periodos as $pe): ?>
                        <option value="<?= (int) $pe['id'] ?>" <?= ((int) ($editando['periodo_id'] ?? 0) === (int) $pe['id']) ? 'selected' : '' ?>>
                            <?= e($pe['codigo']) ?>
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
            <button type="submit" class="boton"><?= $editando ? 'Actualizar estudiante' : 'Guardar estudiante' ?></button>
            <?php if ($editando): ?>
                <a class="boton secundario" href="/?c=estudiantes&a=index">Cancelar edición</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="tarjeta">
    <h2>Listado de estudiantes</h2>
    <form class="barra" method="get" action="/">
        <input type="hidden" name="c" value="estudiantes">
        <input type="hidden" name="a" value="index">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar por nombre, cédula o carrera...">
        <button type="submit" class="boton">Buscar</button>
        <?php if ($q !== ''): ?>
            <a class="boton secundario" href="/?c=estudiantes&a=index">Limpiar</a>
        <?php endif; ?>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Estudiante</th>
                    <th>Carrera</th>
                    <th>Periodo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($estudiantes as $es): ?>
                <tr>
                    <td><?= e($es['cedula']) ?></td>
                    <td><?= e($es['nombres']) ?></td>
                    <td><?= e($es['carrera_nombre']) ?></td>
                    <td><?= e($es['periodo_codigo']) ?></td>
                    <td><span class="etiqueta <?= $es['estado'] === 'activo' ? 'activo' : 'inactivo' ?>"><?= e($es['estado']) ?></span></td>
                    <td>
                        <div class="acciones-inline">
                            <a class="boton chico secundario" href="/?c=estudiantes&a=index&edit=<?= (int) $es['id'] ?>">Editar</a>
                            <form method="post" action="/?c=estudiantes&a=eliminar" data-confirm="¿Eliminar al estudiante <?= e($es['nombres']) ?>?">
                                <input type="hidden" name="id" value="<?= (int) $es['id'] ?>">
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
    <h2>Postulaciones a vacantes</h2>
    <form method="post" action="/?c=estudiantes&a=postular" style="margin-bottom: 16px;">
        <div class="grid-2">
            <div>
                <label for="estudiante_id">Estudiante</label>
                <select id="estudiante_id" name="estudiante_id" required>
                    <?php foreach ($estudiantes as $es): ?>
                        <option value="<?= (int) $es['id'] ?>"><?= e($es['nombres']) ?> (<?= e($es['cedula']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="vacante_id">Vacante disponible</label>
                <select id="vacante_id" name="vacante_id" required>
                    <?php foreach ($vacantes as $v): ?>
                        <option value="<?= (int) $v['id'] ?>"><?= e($v['empresa_nombre']) ?> — <?= e($v['puesto']) ?> (<?= (int) $v['cupos'] ?> cupos)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <button type="submit" class="boton" style="margin-top: 10px;">Registrar postulación</button>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Carrera</th>
                    <th>Empresa / Vacante</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($postulaciones as $po): ?>
                <tr>
                    <td><?= e($po['estudiante_nombre']) ?></td>
                    <td><?= e($po['carrera_nombre']) ?></td>
                    <td><?= e($po['empresa_nombre']) ?> — <?= e($po['puesto']) ?></td>
                    <td><?= e($po['fecha']) ?></td>
                    <td><span class="etiqueta <?= $po['estado'] === 'aprobada' ? 'activo' : 'inactivo' ?>"><?= e($po['estado']) ?></span></td>
                    <td>
                        <div class="acciones-inline">
                            <form method="post" action="/?c=estudiantes&a=estadoPostulacion">
                                <input type="hidden" name="id" value="<?= (int) $po['id'] ?>">
                                <input type="hidden" name="estado" value="aprobada">
                                <button type="submit" class="boton chico">Aprobar</button>
                            </form>
                            <form method="post" action="/?c=estudiantes&a=estadoPostulacion">
                                <input type="hidden" name="id" value="<?= (int) $po['id'] ?>">
                                <input type="hidden" name="estado" value="rechazada">
                                <button type="submit" class="boton chico peligro">Rechazar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
