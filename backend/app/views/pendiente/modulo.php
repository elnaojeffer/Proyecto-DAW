<section class="tarjeta">
    <h2><?= e($nombreModulo) ?></h2>
    <div class="alerta info">
        Este módulo está asignado a <strong><?= e($responsable) ?></strong> y se encuentra pendiente de integración de su controlador y vistas MVC.
    </div>
    <p>Sus tablas en MySQL (<code><?= e($tablas) ?></code>) ya están creadas y pobladas con datos de demostración para mantener la integridad referencial con el resto del sistema (especialmente con el Módulo 6 de Reportes y Validación).</p>
    <a class="boton secundario" href="/?c=dashboard&a=index">Volver al inicio</a>
</section>
