<section class="tarjeta">
    <h2><?= $editando ? 'Editar empresa #' . (int) $editando['id'] : 'Registrar nueva empresa' ?></h2>
    <form method="post" action="/?c=empresas&a=guardar">
        <input type="hidden" name="id" value="<?= (int) ($editando['id'] ?? 0) ?>">
        <div class="grid-2">
            <div>
                <label for="ruc">RUC</label>
                <input type="text" id="ruc" name="ruc" required maxlength="13" value="<?= e($editando['ruc'] ?? '') ?>" placeholder="0991234567001">
            </div>
            <div>
                <label for="nombre">Nombre de la empresa</label>
                <input type="text" id="nombre" name="nombre" required value="<?= e($editando['nombre'] ?? '') ?>" placeholder="Ej: Claro Ecuador">
            </div>
            <div>
                <label for="sector">Sector</label>
                <input type="text" id="sector" name="sector" value="<?= e($editando['sector'] ?? '') ?>" placeholder="Ej: Telecomunicaciones">
            </div>
            <div>
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion" value="<?= e($editando['direccion'] ?? '') ?>" placeholder="Av. Francisco de Orellana">
            </div>
        </div>
        <div class="acciones-inline" style="margin-top: 12px;">
            <button type="submit" class="boton"><?= $editando ? 'Actualizar empresa' : 'Guardar empresa' ?></button>
            <?php if ($editando): ?>
                <a class="boton secundario" href="/?c=empresas&a=index">Cancelar edición</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<section class="tarjeta">
    <h2>Listado de empresas</h2>
    <form class="barra" method="get" action="/">
        <input type="hidden" name="c" value="empresas">
        <input type="hidden" name="a" value="index">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar por RUC, nombre o sector...">
        <button type="submit" class="boton">Buscar</button>
        <?php if ($q !== ''): ?>
            <a class="boton secundario" href="/?c=empresas&a=index">Limpiar</a>
        <?php endif; ?>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>RUC</th>
                    <th>Empresa</th>
                    <th>Sector</th>
                    <th>Dirección</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($empresas as $emp): ?>
                <tr>
                    <td><?= e($emp['ruc']) ?></td>
                    <td><?= e($emp['nombre']) ?></td>
                    <td><?= e($emp['sector'] ?: '—') ?></td>
                    <td><?= e($emp['direccion'] ?: '—') ?></td>
                    <td>
                        <div class="acciones-inline">
                            <a class="boton chico secundario" href="/?c=empresas&a=index&edit=<?= (int) $emp['id'] ?>">Editar</a>
                            <form method="post" action="/?c=empresas&a=eliminar" data-confirm="¿Eliminar la empresa <?= e($emp['nombre']) ?> y sus convenios?">
                                <input type="hidden" name="id" value="<?= (int) $emp['id'] ?>">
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
    <h2>Convenios institucionales</h2>
    <form method="post" action="/?c=empresas&a=guardarConvenio" style="margin-bottom: 16px;">
        <div class="grid-2">
            <div>
                <label for="codigo">Código del convenio</label>
                <input type="text" id="codigo" name="codigo" required placeholder="CONV-2026-04">
            </div>
            <div>
                <label for="empresa_id">Empresa</label>
                <select id="empresa_id" name="empresa_id" required>
                    <?php foreach ($empresas as $emp): ?>
                        <option value="<?= (int) $emp['id'] ?>"><?= e($emp['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="fecha_inicio">Fecha de inicio</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" required>
            </div>
            <div>
                <label for="fecha_fin">Fecha de finalización</label>
                <input type="date" id="fecha_fin" name="fecha_fin" required>
            </div>
        </div>
        <button type="submit" class="boton" style="margin-top: 10px;">Registrar convenio</button>
    </form>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Empresa</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($convenios as $c): ?>
                <tr>
                    <td><?= e($c['codigo']) ?></td>
                    <td><?= e($c['empresa_nombre']) ?></td>
                    <td><?= e($c['fecha_inicio']) ?></td>
                    <td><?= e($c['fecha_fin']) ?></td>
                    <td><span class="etiqueta <?= $c['estado'] === 'vigente' ? 'activo' : 'inactivo' ?>"><?= e($c['estado']) ?></span></td>
                    <td>
                        <form method="post" action="/?c=empresas&a=eliminarConvenio" data-confirm="¿Eliminar convenio <?= e($c['codigo']) ?>?">
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <button type="submit" class="boton chico peligro">Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
