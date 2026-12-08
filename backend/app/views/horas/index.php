<?php if ($resumenSeleccionado):
    $acumuladas = (float) $resumenSeleccionado['horas_aprobadas'];
    $requeridas = max(1, (int) $resumenSeleccionado['horas_requeridas']);
    $pendientes = max(0, $requeridas - $acumuladas);
    $porcentaje = min(100, round(($acumuladas / $requeridas) * 100, 1));
?>
<section class="tarjeta">
    <h2>Avance de <?= e($resumenSeleccionado['estudiante_nombre']) ?></h2>
    <p><?= e($resumenSeleccionado['empresa_nombre']) ?> · <?= e($resumenSeleccionado['puesto']) ?> · Tutor empresarial: <strong><?= e($resumenSeleccionado['tutor_empresarial']) ?></strong></p>
    <div class="kpi-grid">
        <div class="kpi-card">
            <strong><?= e((string) $acumuladas) ?> h</strong>
            <span>Horas aprobadas</span>
        </div>
        <div class="kpi-card">
            <strong><?= e((string) $pendientes) ?> h</strong>
            <span>Horas pendientes</span>
        </div>
        <div class="kpi-card">
            <strong><?= (int) $requeridas ?> h</strong>
            <span>Horas requeridas</span>
        </div>
        <div class="kpi-card">
            <strong><?= e((string) $porcentaje) ?> %</strong>
            <span>Porcentaje de avance</span>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="tarjeta">
    <h2><?= $editando ? 'Editar actividad #' . (int) $editando['id'] : 'Registrar actividad diaria' ?></h2>
    <form method="post" action="/?c=horas&a=guardar">
        <input type="hidden" name="id" value="<?= (int) ($editando['id'] ?? 0) ?>">
        <div class="grid-2">
            <div>
                <label for="asignacion_id">Estudiante / Práctica asignada</label>
                <select id="asignacion_id" name="asignacion_id" required>
                    <?php foreach ($asignaciones as $a): ?>
                        <option value="<?= (int) $a['id'] ?>" <?= ((int) ($editando['asignacion_id'] ?? $asignacionId) === (int) $a['id']) ? 'selected' : '' ?>>
                            <?= e($a['estudiante_nombre']) ?> — <?= e($a['empresa_nombre']) ?> (<?= e((string) $a['horas_aprobadas']) ?>/<?= (int) $a['horas_requeridas'] ?> h)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="fecha">Fecha</label>
                <input type="date" id="fecha" name="fecha" required value="<?= e($editando['fecha'] ?? date('Y-m-d')) ?>">
            </div>
            <div>
                <label for="horas">Horas trabajadas</label>
                <input type="number" id="horas" name="horas" step="0.5" min="0.5" max="24" required value="<?= e((string) ($editando['horas'] ?? '6')) ?>">
            </div>
            <div>
                <label for="observacion">Observación (opcional)</label>
                <input type="text" id="observacion" name="observacion" value="<?= e($editando['observacion'] ?? '') ?>" placeholder="Comentario del estudiante o tutor">
            </div>
        </div>
        <label for="actividad" style="margin-top: 8px;">Actividad realizada</label>
        <textarea id="actividad" name="actividad" rows="2" required placeholder="Describe las tareas ejecutadas durante la jornada..."><?= e($editando['actividad'] ?? '') ?></textarea>

        <div class="acciones-inline" style="margin-top: 12px;">
            <button type="submit" class="boton"><?= $editando ? 'Actualizar registro' : 'Registrar horas' ?></button>
            <?php if ($editando): ?>
                <a class="boton secundario" href="/?c=horas&a=index">Cancelar edición</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="tarjeta">
    <h2>Registro de horas y aprobación del tutor</h2>
    <form class="barra" method="get" action="/">
        <input type="hidden" name="c" value="horas">
        <input type="hidden" name="a" value="index">
        <select name="asignacion_id">
            <option value="0">Todos los estudiantes asignados</option>
            <?php foreach ($asignaciones as $a): ?>
                <option value="<?= (int) $a['id'] ?>" <?= ($asignacionId === (int) $a['id']) ? 'selected' : '' ?>>
                    <?= e($a['estudiante_nombre']) ?> (<?= e($a['empresa_nombre']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <select name="estado">
            <option value="">Todos los estados</option>
            <option value="pendiente" <?= $estado === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
            <option value="aprobado" <?= $estado === 'aprobado' ? 'selected' : '' ?>>Aprobado</option>
            <option value="rechazado" <?= $estado === 'rechazado' ? 'selected' : '' ?>>Rechazado</option>
        </select>
        <button type="submit" class="boton">Filtrar</button>
        <a class="boton secundario" href="/?c=horas&a=index">Limpiar</a>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Estudiante / Empresa</th>
                    <th>Actividad</th>
                    <th>Horas</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $r): ?>
                <tr>
                    <td><?= e($r['fecha']) ?></td>
                    <td><strong><?= e($r['estudiante_nombre']) ?></strong><br><small><?= e($r['empresa_nombre']) ?></small></td>
                    <td><?= e($r['actividad']) ?><?php if (!empty($r['observacion'])): ?><br><small><em>Obs: <?= e($r['observacion']) ?></em></small><?php endif; ?></td>
                    <td><?= e((string) $r['horas']) ?> h</td>
                    <td><span class="etiqueta <?= $r['estado'] === 'aprobado' ? 'activo' : 'inactivo' ?>"><?= e(ucfirst($r['estado'])) ?></span></td>
                    <td>
                        <div class="acciones-inline">
                            <a class="boton chico secundario" href="/?c=horas&a=index&edit=<?= (int) $r['id'] ?>">Editar</a>
                            <?php if ($r['estado'] !== 'aprobado'): ?>
                            <form method="post" action="/?c=horas&a=cambiarEstado">
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                <input type="hidden" name="estado" value="aprobado">
                                <button type="submit" class="boton chico">Aprobar</button>
                            </form>
                            <?php endif; ?>
                            <?php if ($r['estado'] !== 'rechazado'): ?>
                            <form method="post" action="/?c=horas&a=cambiarEstado">
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                <input type="hidden" name="estado" value="rechazado">
                                <button type="submit" class="boton chico peligro">Rechazar</button>
                            </form>
                            <?php endif; ?>
                            <form method="post" action="/?c=horas&a=eliminar" data-confirm="¿Eliminar este registro de horas?">
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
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
    <h2>Evaluación del tutor</h2>
    <form method="post" action="/?c=horas&a=guardarEvaluacion" style="margin-bottom: 16px;">
        <div class="grid-2">
            <div>
                <label for="eval_asig">Estudiante asignado</label>
                <select id="eval_asig" name="asignacion_id" required>
                    <?php foreach ($asignaciones as $a): ?>
                        <option value="<?= (int) $a['id'] ?>"><?= e($a['estudiante_nombre']) ?> — <?= e($a['empresa_nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="calificacion">Calificación (sobre 10)</label>
                <input type="number" id="calificacion" name="calificacion" step="0.1" min="0" max="10" required placeholder="9.5">
            </div>
        </div>
        <label for="eval_obs" style="margin-top: 8px;">Observación del tutor</label>
        <input type="text" id="eval_obs" name="observacion" placeholder="Comentarios sobre el desempeño técnico y puntualidad...">
        <button type="submit" class="boton" style="margin-top: 10px;">Guardar evaluación</button>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Estudiante</th>
                    <th>Empresa</th>
                    <th>Calificación</th>
                    <th>Observación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($evaluaciones as $ev): ?>
                <tr>
                    <td><?= e($ev['fecha']) ?></td>
                    <td><?= e($ev['estudiante_nombre']) ?></td>
                    <td><?= e($ev['empresa_nombre']) ?></td>
                    <td><strong><?= e((string) $ev['calificacion']) ?> / 10</strong></td>
                    <td><?= e($ev['observacion'] ?: '—') ?></td>
                    <td>
                        <form method="post" action="/?c=horas&a=eliminarEvaluacion" data-confirm="¿Eliminar esta evaluación?">
                            <input type="hidden" name="id" value="<?= (int) $ev['id'] ?>">
                            <button type="submit" class="boton chico peligro">Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
