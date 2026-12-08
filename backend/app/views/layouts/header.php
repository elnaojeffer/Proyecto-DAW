<?php
$usuarioActual = Auth::user();
$activo = $moduloActivo ?? '';
$tituloPagina = $tituloPagina ?? 'GPP — Gestión de Prácticas Preprofesionales';
$subtituloHeader = $subtituloHeader ?? 'Grupo G05 · Arquitectura MVC en PHP y MySQL';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($tituloPagina) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        .usuario-bar {
            margin-top: 6px;
            font-size: 0.85rem;
            opacity: 0.92;
        }
        .usuario-bar a {
            color: #fff;
            text-decoration: underline;
            margin-left: 10px;
        }
        .acciones-inline {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }
        .acciones-inline form {
            margin: 0;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }
        .kpi-card {
            background: #f8fafc;
            border: 1px solid #dbe4ee;
            border-radius: 6px;
            padding: 12px 14px;
        }
        .kpi-card strong {
            display: block;
            font-size: 1.5rem;
            color: #154360;
        }
        .kpi-card span {
            font-size: 0.85rem;
            color: #4b5563;
        }
        @media print {
            .no-print, header.encabezado, nav.menu, footer.pie { display: none !important; }
            body { background: #fff !important; }
            .tarjeta { box-shadow: none !important; border: none !important; }
        }
    </style>
</head>
<body>
    <header class="encabezado">
        <h1>Gestión de Prácticas Preprofesionales (GPP)</h1>
        <p><?= e($subtituloHeader) ?></p>
        <?php if ($usuarioActual): ?>
            <div class="usuario-bar">
                Sesión activa: <strong><?= e($usuarioActual['nombre']) ?></strong> (<?= e($usuarioActual['rol']) ?>)
                <a href="/?c=auth&a=logout">Cerrar sesión</a>
            </div>
        <?php endif; ?>
    </header>

    <?php if ($usuarioActual): ?>
    <nav class="menu">
        <ul>
            <li><a href="/?c=dashboard&a=index" class="<?= $activo === 'dashboard' ? 'activo' : '' ?>">Inicio</a></li>
            <?php if (Auth::can('usuarios', 'ver')): ?>
                <li><a href="/?c=usuarios&a=index" class="<?= $activo === 'usuarios' ? 'activo' : '' ?>">Usuarios</a></li>
            <?php endif; ?>
            <?php if (Auth::can('empresas', 'ver')): ?>
                <li><a href="/?c=empresas&a=index" class="<?= $activo === 'empresas' ? 'activo' : '' ?>">Empresas</a></li>
            <?php endif; ?>
            <?php if (Auth::can('estudiantes', 'ver')): ?>
                <li><a href="/?c=estudiantes&a=index" class="<?= $activo === 'estudiantes' ? 'activo' : '' ?>">Estudiantes</a></li>
            <?php endif; ?>
            <?php if (Auth::can('asignaciones', 'ver')): ?>
                <li><a href="/?c=asignaciones&a=index" class="<?= $activo === 'asignaciones' ? 'activo' : '' ?>">Asignaciones</a></li>
            <?php endif; ?>
            <?php if (Auth::can('horas', 'ver')): ?>
                <li><a href="/?c=horas&a=index" class="<?= $activo === 'horas' ? 'activo' : '' ?>">Horas</a></li>
            <?php endif; ?>
            <?php if (Auth::can('reportes', 'ver')): ?>
                <li><a href="/?c=validaciones&a=index" class="<?= $activo === 'reportes' ? 'activo' : '' ?>">Reportes y Validación</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>

    <main class="contenido">
