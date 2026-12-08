<?php
/**
 * Mensajes flash almacenados en $_SESSION para patrón PRG (Post-Redirect-Get).
 */
class Flash
{
    public static function set(string $tipo, string $mensaje): void
    {
        $_SESSION['flash'][] = [
            'tipo'    => $tipo, // 'ok', 'error', 'info'
            'mensaje' => $mensaje,
        ];
    }

    public static function consume(): array
    {
        $mensajes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $mensajes;
    }
}
