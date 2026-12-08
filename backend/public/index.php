<?php
/**
 * Front Controller del Sistema GPP (Grupo G05 - DAW).
 */
declare(strict_types=1);

$isProd = (getenv('APP_ENV') === 'production');
ini_set('display_errors', $isProd ? '0' : '1');
error_reporting(E_ALL);

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => $isHttps,
]);
session_start();

// Helper global de escape HTML contra XSS
function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/core/Flash.php';
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/core/Router.php';

// Autoload simple para Modelos
spl_autoload_register(function (string $clase): void {
    $modelPath = dirname(__DIR__) . '/app/models/' . $clase . '.php';
    if (is_file($modelPath)) {
        require_once $modelPath;
    }
});

$router = new Router();
$router->dispatch();
