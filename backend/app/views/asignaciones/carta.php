<section class="tarjeta" style="max-width: 780px; margin: 16px auto; padding: 36px; border: 2px solid #154360;">
    <div style="text-align: center; border-bottom: 2px solid #154360; padding-bottom: 12px; margin-bottom: 20px;">
        <h2 style="margin: 0;">UNIVERSIDAD DE GUAYAQUIL</h2>
        <p style="margin: 4px 0;">Facultad de Ciencias Matemáticas y Físicas — Carrera de Software</p>
        <h3 style="margin: 12px 0 0 0;">CARTA DE ASIGNACIÓN DE PRÁCTICAS PREPROFESIONALES</h3>
    </div>

    <p><strong>Guayaquil, <?= e($asig['fecha_asignacion']) ?></strong></p>
    <p><strong>Señores:</strong> <?= e($asig['empresa_nombre']) ?><br>
       <small><?= e($asig['empresa_direccion'] ?: 'Ciudad') ?></small></p>

    <p style="line-height: 1.7; text-align: justify;">
        Por medio de la presente comunicamos la asignación oficial del/la estudiante
        <strong><?= e($asig['estudiante_nombre']) ?></strong> (C.I. <strong><?= e($asig['estudiante_cedula']) ?></strong>),
        perteneciente a la carrera de <strong><?= e($asig['carrera_nombre']) ?></strong> en el periodo
        <strong><?= e($asig['periodo_codigo']) ?></strong>, para realizar sus prácticas preprofesionales en el puesto de
        <strong><?= e($asig['vacante_puesto']) ?></strong>.
    </p>

    <ul>
        <li><strong>Tutor académico designado:</strong> <?= e($asig['tutor_academico_nombre']) ?></li>
        <li><strong>Tutor empresarial designado:</strong> <?= e($asig['tutor_empresarial_nombre']) ?></li>
        <li><strong>Plan de prácticas:</strong> <?= e($asig['plan_practicas'] ?: 'Según cronograma acordado') ?></li>
        <li><strong>Estado actual:</strong> <?= e(ucfirst($asig['estado'])) ?></li>
    </ul>

    <div class="acciones-inline no-print" style="margin-top: 24px; justify-content: center;">
        <button type="button" class="boton" onclick="window.print()">Imprimir / Guardar PDF</button>
        <a class="boton secundario" href="/?c=asignaciones&a=index">Volver a Asignaciones</a>
    </div>
</section>
