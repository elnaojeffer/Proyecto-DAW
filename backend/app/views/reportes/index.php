<section class="tarjeta">
    <h2>Indicadores de Validación Institucional</h2>
    <div class="kpi-grid">
        <div class="kpi-card">
            <strong><?= (int) ($indicadores['total'] ?? 0) ?></strong>
            <span>Total validaciones</span>
        </div>
        <div class="kpi-card">
            <strong><?= (int) ($indicadores['aprobadas'] ?? 0) ?></strong>
            <span>Aprobadas</span>
        </div>
        <div class="kpi-card">
            <strong><?= (int) ($indicadores['pendientes'] ?? 0) ?></strong>
            <span>Pendientes</span>
        </div>
        <div class="kpi-card">
            <strong><?= (int) ($indicadores['rechazadas'] ?? 0) ?></strong>
            <span>Rechazadas</span>
        </div>
        <div class="kpi-card">
            <strong><?= e((string) ($indicadores['promedio_nota'] ?? '0.00')) ?> / 10</strong>
            <span>Promedio evaluación</span>
        </div>
    </div>
</section>

<section class="tarjeta">
    <h2><?= $editando ? 'Editar validación #' . (int) $editando['id'] : 'Registrar nueva validación institucional' ?></h2>
    <form method="post" action="/?c=validaciones&a=guardar">
        <input type="hidden" name="id" value="<?= (int) ($editando['id'] ?? 0) ?>">

        <div class="grid-2">
            <div>
                <label for="asignacion_id">Práctica / Estudiante asignado</label>
                <?php if ($editando): ?>
                    <input type="text" readonly value="<?= e($editando['estudiante_nombre'] . ' — ' . $editando['empresa_nombre']) ?>">
                    <input type="hidden" name="asignacion_id" value="<?= (int) $editando['asignacion_id'] ?>">
                <?php else: ?>
                    <select id="asignacion_id" name="asignacion_id" required>
                        <option value="">-- Seleccione asignación --</option>
                        <?php foreach ($asignaciones as $as): ?>
                            <option value="<?= (int) $as['id'] ?>">
                                <?= e($as['estudiante_nombre']) ?> · <?= e($as['empresa_nombre']) ?> (<?= (int) $as['horas_aprobadas'] ?>h · Nota <?= e((string) $as['ultima_nota']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>

            <div>
                <label for="horas_validadas">Horas validadas</label>
                <input type="number" id="horas_validadas" name="horas_validadas" min="0" max="1000" required
                       value="<?= (int) ($editando['horas_validadas'] ?? 240) ?>">
            </div>

            <div>
                <label for="nota_final">Evaluación final (0 a 10)</label>
                <input type="number" id="nota_final" name="nota_final" step="0.01" min="0" max="10" required
                       value="<?= e((string) ($editando['nota_final'] ?? '9.00')) ?>">
            </div>

            <div>
                <label for="estado">Estado de validación</label>
                <select id="estado" name="estado" required>
                    <option value="pendiente" <?= (($editando['estado'] ?? '') === 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
                    <option value="aprobado" <?= (($editando['estado'] ?? '') === 'aprobado') ? 'selected' : '' ?>>Aprobado</option>
                    <option value="rechazado" <?= (($editando['estado'] ?? '') === 'rechazado') ? 'selected' : '' ?>>Rechazado</option>
                </select>
            </div>
        </div>

        <label for="observaciones" style="margin-top: 8px;">Observaciones institucionales</label>
        <textarea id="observaciones" name="observaciones" rows="3" placeholder="Detalle del cumplimiento de horas, evaluación y comentarios..."><?= e($editando['observaciones'] ?? '') ?></textarea>

        <div class="acciones-inline" style="margin-top: 12px;">
            <button type="submit" class="boton"><?= $editando ? 'Actualizar validación' : 'Guardar validación' ?></button>
            <?php if ($editando): ?>
                <a class="boton secundario" href="/?c=validaciones&a=index">Cancelar edición</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="tarjeta">
    <h2>Validaciones y Reportes Institucionales</h2>

    <form class="barra" method="get" action="/">
        <input type="hidden" name="c" value="validaciones">
        <input type="hidden" name="a" value="index">
        <input type="text" name="q" value="<?= e($filtros['q']) ?>" placeholder="Buscar estudiante, cédula o empresa...">

        <select name="estado">
            <option value="">Todos los estados</option>
            <option value="pendiente" <?= $filtros['estado'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
            <option value="aprobado" <?= $filtros['estado'] === 'aprobado' ? 'selected' : '' ?>>Aprobado</option>
            <option value="rechazado" <?= $filtros['estado'] === 'rechazado' ? 'selected' : '' ?>>Rechazado</option>
        </select>

        <select name="carrera_id">
            <option value="">Todas las carreras</option>
            <?php foreach ($carreras as $ca): ?>
                <option value="<?= (int) $ca['id'] ?>" <?= ((string) $filtros['carrera_id'] === (string) $ca['id']) ? 'selected' : '' ?>>
                    <?= e($ca['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="empresa_id">
            <option value="">Todas las empresas</option>
            <?php foreach ($empresas as $emp): ?>
                <option value="<?= (int) $emp['id'] ?>" <?= ((string) $filtros['empresa_id'] === (string) $emp['id']) ? 'selected' : '' ?>>
                    <?= e($emp['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="periodo_id">
            <option value="">Todos los periodos</option>
            <?php foreach ($periodos as $pe): ?>
                <option value="<?= (int) $pe['id'] ?>" <?= ((string) $filtros['periodo_id'] === (string) $pe['id']) ? 'selected' : '' ?>>
                    <?= e($pe['codigo']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="boton">Filtrar</button>
        <a class="boton secundario" href="/?c=validaciones&a=index">Limpiar</a>

        <?php
        $queryExport = http_build_query(array_merge(['c' => 'validaciones', 'a' => 'exportarCsv'], $filtros));
        ?>
        <a class="boton" href="/?<?= e($queryExport) ?>">Exportar Excel (CSV)</a>
        <button type="button" class="boton secundario no-print" onclick="window.print()">Imprimir / PDF</button>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Carrera</th>
                    <th>Periodo</th>
                    <th>Empresa</th>
                    <th>Horas</th>
                    <th>Evaluación</th>
                    <th>Estado</th>
                    <th>Certificado</th>
                    <th class="no-print">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($validaciones)): ?>
                    <tr><td colspan="9">No se encontraron validaciones con los filtros aplicados.</td></tr>
                <?php else: ?>
                    <?php foreach ($validaciones as $v): ?>
                    <tr>
                        <td><strong><?= e($v['estudiante_nombre']) ?></strong><br><small><?= e($v['estudiante_cedula']) ?></small></td>
                        <td><?= e($v['carrera_nombre']) ?></td>
                        <td><?= e($v['periodo_codigo']) ?></td>
                        <td><?= e($v['empresa_nombre']) ?></td>
                        <td><?= (int) $v['horas_validadas'] ?> / <?= (int) $v['horas_requeridas'] ?></td>
                        <td><?= e((string) $v['nota_final']) ?></td>
                        <td>
                            <span class="etiqueta <?= $v['estado'] === 'aprobado' ? 'activo' : 'inactivo' ?>">
                                <?= e(ucfirst($v['estado'])) ?>
                            </span>
                        </td>
                        <td><?= $v['certificado_codigo'] ? '<code>' . e($v['certificado_codigo']) . '</code>' : '—' ?></td>
                        <td class="no-print">
                            <div class="acciones-inline">
                                <a class="boton chico secundario" href="/?c=validaciones&a=index&edit=<?= (int) $v['id'] ?>">Editar</a>
                                <?php if ($v['estado'] === 'aprobado'): ?>
                                    <a class="boton chico" href="/?c=validaciones&a=certificado&id=<?= (int) $v['id'] ?>">Certificado</a>
                                <?php endif; ?>
                                <form method="post" action="/?c=validaciones&a=eliminar" data-confirm="¿Eliminar la validación de <?= e($v['estudiante_nombre']) ?>?">
                                    <input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
                                    <button type="submit" class="boton chico peligro">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
