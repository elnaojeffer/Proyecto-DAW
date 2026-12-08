<section class="tarjeta" style="max-width: 440px; margin: 24px auto;">
    <h2>Iniciar sesión</h2>
    <form method="post" action="/?c=auth&a=autenticar">
        <label for="correo">Correo institucional</label>
        <input type="email" id="correo" name="correo" required placeholder="admin@practicas.local">

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required placeholder="••••••••">

        <button type="submit" class="boton" style="margin-top: 10px; width: 100%;">Ingresar</button>
    </form>

    <div class="alerta info" style="margin-top: 16px;">
        <strong>Cuentas de prueba:</strong><br>
        Admin: <code>admin@practicas.local</code> / <code>Admin12345</code><br>
        Coordinador: <code>coordinador@practicas.local</code> / <code>Admin12345</code>
    </div>
</section>
