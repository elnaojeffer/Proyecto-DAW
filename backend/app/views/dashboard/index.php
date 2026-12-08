<section class="tarjeta">
    <h2>Panel Principal — Sistema GPP</h2>
    <p>Bienvenido, <strong><?= e(Auth::user()['nombre'] ?? '') ?></strong>. Arquitectura <strong>MVC en PHP + MySQL</strong> con control de sesiones (<code>$_SESSION</code>) y alertas de confirmación.</p>

    <div class="kpi-grid">
        <div class="kpi-card">
            <strong><?= (int) ($totales['usuarios'] ?? 0) ?></strong>
            <span>Usuarios registrados (M1)</span>
        </div>
        <div class="kpi-card">
            <strong><?= (int) ($totales['empresas'] ?? 0) ?></strong>
            <span>Empresas aliadas (M2)</span>
        </div>
        <div class="kpi-card">
            <strong><?= (int) ($totales['estudiantes'] ?? 0) ?></strong>
            <span>Estudiantes activos (M3)</span>
        </div>
        <div class="kpi-card">
            <strong><?= (int) ($totales['validaciones'] ?? 0) ?></strong>
            <span>Validaciones registradas (M6)</span>
        </div>
    </div>

    <div class="grid-2">
        <div class="tarjeta">
            <h3>M1 · Usuarios y Seguridad</h3>
            <p>Responsable: Mathew Alexis Ruiz Veliz. CRUD de usuarios, roles, sesiones y bitácora.</p>
            <a class="boton" href="/?c=usuarios&a=index">Abrir módulo</a>
        </div>
        <div class="tarjeta">
            <h3>M2 · Empresas y Convenios</h3>
            <p>Responsable: Angela Mayerly Yagual Pintado. CRUD de empresas y convenios vigentes.</p>
            <a class="boton" href="/?c=empresas&a=index">Abrir módulo</a>
        </div>
        <div class="tarjeta">
            <h3>M3 · Estudiantes y Postulaciones</h3>
            <p>Responsable: Ederson Stward Franco Carvajal. CRUD de estudiantes y postulaciones.</p>
            <a class="boton" href="/?c=estudiantes&a=index">Abrir módulo</a>
        </div>
        <div class="tarjeta">
            <h3>M4 · Asignación de Prácticas y Tutores</h3>
            <p>Responsable: Fabian Johnny Gomez Beltran. CRUD de asignaciones con control de cupos, reasignación y carta.</p>
            <a class="boton" href="/?c=asignaciones&a=index">Abrir módulo</a>
        </div>
        <div class="tarjeta">
            <h3>M5 · Seguimiento de Horas Prácticas</h3>
            <p>Responsable: Christian Jesus Tovar Burgos. Registro de horas, aprobación, avance y evaluaciones del tutor.</p>
            <a class="boton" href="/?c=horas&a=index">Abrir módulo</a>
        </div>
        <div class="tarjeta">
            <h3>M6 · Reportes y Validación Institucional</h3>
            <p>Responsable: <strong>Jefferson Rolando Palma Coloma</strong>. CRUD de validaciones, certificados PDF y reportes Excel.</p>
            <a class="boton" href="/?c=validaciones&a=index">Abrir módulo</a>
        </div>
    </div>
</section>
