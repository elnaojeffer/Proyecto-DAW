<?php
/**
 * Controlador base de la arquitectura MVC.
 */
abstract class Controller
{
    protected function render(string $vista, array $datos = [], bool $conLayout = true): void
    {
        extract($datos, EXTR_SKIP);
        $vistaPath = dirname(__DIR__) . '/app/views/' . $vista . '.php';
        if (!is_file($vistaPath)) {
            http_response_code(500);
            echo "Vista no encontrada: " . htmlspecialchars($vista, ENT_QUOTES, 'UTF-8');
            return;
        }

        if ($conLayout) {
            require dirname(__DIR__) . '/app/views/layouts/header.php';
            require dirname(__DIR__) . '/app/views/layouts/alerts.php';
            require $vistaPath;
            require dirname(__DIR__) . '/app/views/layouts/footer.php';
        } else {
            require $vistaPath;
        }
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    protected function registrarBitacora(string $accion, string $detalle): void
    {
        try {
            $pdo = Database::getConnection();
            $u = Auth::user();
            $stmt = $pdo->prepare('INSERT INTO bitacora (usuario_id, accion, detalle) VALUES (?, ?, ?)');
            $stmt->execute([$u['id'] ?? null, $accion, $detalle]);
        } catch (Throwable $e) {
            // No interrumpir flujo principal si falla bitácora
        }
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}
