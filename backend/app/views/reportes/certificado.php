<section class="tarjeta" style="max-width: 780px; margin: 16px auto; padding: 36px; border: 2px solid #154360;">
    <div style="text-align: center; border-bottom: 2px solid #154360; padding-bottom: 14px; margin-bottom: 22px;">
        <h2 style="margin: 0;">UNIVERSIDAD DE GUAYAQUIL</h2>
        <p style="margin: 4px 0;">Facultad de Ciencias Matemáticas y Físicas — Carrera de Software</p>
        <h3 style="margin: 14px 0 0 0; letter-spacing: 0.5px;">CERTIFICADO DE PRÁCTICAS PREPROFESIONALES</h3>
    </div>

    <p style="font-size: 1.05rem; line-height: 1.7; text-align: justify;">
        La Coordinación de Prácticas Preprofesionales certifica que el/la estudiante
        <strong><?= e($cert['estudiante_nombre']) ?></strong>, portador(a) de la cédula de ciudadanía N.º
        <strong><?= e($cert['estudiante_cedula']) ?></strong>, de la carrera de
        <strong><?= e($cert['carrera_nombre']) ?></strong> (periodo <strong><?= e($cert['periodo_codigo']) ?></strong>),
        ha culminado y aprobado satisfactoriamente sus prácticas preprofesionales en la empresa
        <strong><?= e($cert['empresa_nombre']) ?></strong>, desempeñándose en el área de
        <strong><?= e($cert['vacante_puesto']) ?></strong>.
    </p>

    <div class="kpi-grid" style="margin: 22px 0;">
        <div class="kpi-card">
            <strong><?= (int) $cert['horas_validadas'] ?> horas</strong>
            <span>Horas validadas (mín. <?= (int) $cert['horas_requeridas'] ?>)</span>
        </div>
        <div class="kpi-card">
            <strong><?= e((string) $cert['nota_final']) ?> / 10</strong>
            <span>Calificación final</span>
        </div>
        <div class="kpi-card">
            <strong><?= e($cert['certificado_codigo']) ?></strong>
            <span>Código de verificación</span>
        </div>
    </div>

    <?php if (!empty($cert['observaciones'])): ?>
        <p><strong>Observaciones:</strong> <?= e($cert['observaciones']) ?></p>
    <?php endif; ?>

    <p style="margin-top: 28px;"><strong>Fecha de emisión:</strong> <?= e($cert['certificado_fecha'] ?: date('Y-m-d')) ?></p>

    <div class="acciones-inline no-print" style="margin-top: 24px; justify-content: center;">
        <button type="button" class="boton" onclick="window.print()">Imprimir / Guardar PDF</button>
        <a class="boton secundario" href="/?c=validaciones&a=index">Volver a Validaciones</a>
    </div>
</section>
