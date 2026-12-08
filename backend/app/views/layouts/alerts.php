<?php
$alertas = Flash::consume();
foreach ($alertas as $alerta):
    $clase = in_array($alerta['tipo'], ['ok', 'error', 'info'], true) ? $alerta['tipo'] : 'info';
?>
    <div class="alerta <?= e($clase) ?>" role="alert">
        <?= e($alerta['mensaje']) ?>
    </div>
<?php endforeach; ?>
