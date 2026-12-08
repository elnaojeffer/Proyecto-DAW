<section class="tarjeta">
    <h2><?= $editando ? 'Reasignar / Editar asignación #' . (int) $editando['id'] : 'Nueva asignación de práctica' ?></h2>
    <form method="post" action="/?c=asignaciones&a=guardar">
        <input type="hidden" name="id" value="<?= (int) ($editando['id'] ?? 0) ?>">

        <div class="grid-2">
            <div>
                <label for="estudiante_id">Estudiante</label>
                <select id="estudiante_id" name="estudiante_id" required>
                    <option value="">-- Seleccione estudiante --</option>
                    <?php foreach ($estudiantes as $es): ?>
                        <option value="<?= (int) $es['id'] ?>" <?= ((int) ($editando['estudiante_id'] ?? 0) === (int) $es['id']) ? 'selected' : '' ?>>
                            <?= e($es['nombres']) ?> (<?= e($es['carrera_nombre']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="vacante_id">Empresa y vacante (control de cupos)</label>
                <select id="vacante_id" name="vacante_id" required>
                    <option value="">-- Seleccione vacante --</option>
                    <?php foreach ($vacantes as $v):
                        $libres = max(0, (int) $v['cupos'] - (int) $v['ocupados']);
                    ?>
                        <option value="<?= (int) $v['id'] ?>" <?= ((int) ($editando['vacante_id'] ?? 0) === (int) $v['id']) ? 'selected' : '' ?>>
                            <?= e($v['empresa_nombre']) ?> — <?= e($v['puesto']) ?> (<?= $libres ?>/<?= (int) $v['cupos'] ?> cupos libres)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="tutor_academico_id">Tutor académico</label>
                <select id="tutor_academico_id" name="tutor_academico_id">
                    <option value="0">-- Seleccione tutor académico --</option>
                    <?php foreach ($tutoresAcademicos as $ta): ?>
                        <option value="<?= (int) $ta['id'] ?>" <?= ((int) ($editando['tutor_academico_id'] ?? 0) === (int) $ta['id']) ? 'selected' : '' ?>>
                            <?= e($ta['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="tutor_empresarial_id">Tutor empresarial</label>
                <select id="tutor_empresarial_id" name="tutor_empresarial_id">
                    <option value="0">-- Seleccione tutor empresarial --</option>
                    <?php foreach ($tutoresEmpresariales as $te): ?>
                        <option value="<?= (int) $te['id'] ?>" <?= ((int) ($editando['tutor_empresarial_id'] ?? 0) === (int) $te['id']) ? 'selected' : '' ?>>
                            <?= e($te['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($editando): ?>
            <div>
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="activa" <?= $editando['estado'] === 'activa' ? 'selected' : '' ?>>Activa</option>
                    <option value="reasignada" <?= $editando['estado'] === 'reasignada' ? 'selected' : '' ?>>Reasignada</option>
                    <option value="finalizada" <?= $editando['estado'] === 'finalizada' ? 'selected' : '' ?>>Finalizada</option>
                    <option value="cancelada" <?= $editando['estado'] === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                </select>
            </div>
            <?php endif; ?>
        </div>

        <label for="plan_practicas" style="margin-top: 8px;">Plan de prácticas</label>
        <textarea id="plan_practicas" name="plan_practicas" rows="3" placeholder="Actividades y objetivos acordados para la práctica..."><?= e($editando['plan_practicas'] ?? '') ?></textarea>

        <div class="acciones-inline" style="margin-top: 12px;">
            <button type="submit" class="boton"><?= $editando ? 'Guardar reasignación' : 'Asignar práctica' ?></button>
            <?php if ($editando): ?>
                <a class="boton secundario" href="/?c=asignaciones&a=index">Cancelar edición</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="tarjeta">
    <h2>Asignaciones registradas</h2>
    <form class="barra" method="get" action="/">
        <input type="hidden" name="c" value="asignaciones">
        <input type="hidden" name="a" value="index">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar estudiante, empresa o vacante...">
        <select name="estado">
            <option value="">Todos los estados</option>
            <option value="activa" <?= $estado === 'activa' ? 'selected' : '' ?>>Activa</option>
            <option value="reasignada" <?= $estado === 'reasignada' ? 'selected' : '' ?>>Reasignada</option>
            <option value="finalizada" <?= $estado === 'finalizada' ? 'selected' : '' ?>>Finalizada</option>
            <option value="cancelada" <?= $estado === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
        </select>
        <button type="submit" class="boton">Filtrar</button>
        <a class="boton secundario" href="/?c=asignaciones&a=index">Limpiar</a>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Empresa / Vacante</th>
                    <th>Tutor académico</th>
                    <th>Tutor empresarial</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($asignaciones as $a): ?>
                <tr>
                    <td><strong><?= e($a['estudiante_nombre']) ?></strong><br><small><?= e($a['carrera_nombre']) ?></small></td>
                    <td><?= e($a['empresa_nombre']) ?><br><small><?= e($a['vacante_puesto']) ?></small></td>
                    <td><?= e($a['tutor_academico_nombre']) ?></td>
                    <td><?= e($a['tutor_empresarial_nombre']) ?></td>
                    <td><?= e($a['fecha_asignacion']) ?></td>
                    <td>
                        <span class="etiqueta <?= in_array($a['estado'], ['activa', 'finalizada'], true) ? 'activo' : 'inactivo' ?>">
                            <?= e(ucfirst($a['estado'])) ?>
                        </span>
                    </td>
                    <td>
                        <div class="acciones-inline">
                            <a class="boton chico secundario" href="/?c=asignaciones&a=index&edit=<?= (int) $a['id'] ?>">Reasignar</a>
                            <a class="boton chico" href="/?c=asignaciones&a=carta&id=<?= (int) $a['id'] ?>">Carta</a>
                            <?php if ($a['estado'] !== 'cancelada'): ?>
                            <form method="post" action="/?c=asignaciones&a=cambiarEstado" data-confirm="¿Cancelar la asignación de <?= e($a['estudiante_nombre']) ?>?">
                                <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                <input type="hidden" name="estado" value="cancelada">
                                <button type="submit" class="boton chico peligro">Cancelar</button>
                            </form>
                            <?php endif; ?>
                            <form method="post" action="/?c=asignaciones&a=eliminar" data-confirm="¿Eliminar definitivamente la asignación #<?= (int) $a['id'] ?>?">
                                <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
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
