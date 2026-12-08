<?php
/**
 * Conexión PDO Singleton compatible con Docker, XAMPP y Railway.
 */
class Database
{
    private static ?PDO $instance = null;

    private static function loadEnv(): void
    {
        $envFile = dirname(__DIR__) . '/.env';
        if (!is_file($envFile)) {
            return;
        }
        foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }
            [$k, $v] = explode('=', $line, 2);
            $k = trim($k);
            $v = trim($v, " \t\n\r\0\x0B\"'");
            if (getenv($k) === false) {
                putenv("{$k}={$v}");
            }
        }
    }

    public static function getConnection(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        self::loadEnv();

        $host = getenv('DB_HOST') ?: (getenv('MYSQLHOST') ?: '127.0.0.1');
        $port = getenv('DB_PORT') ?: (getenv('MYSQLPORT') ?: '3306');
        $name = getenv('DB_NAME') ?: (getenv('MYSQLDATABASE') ?: 'gpp_daw');
        $user = getenv('DB_USER') ?: (getenv('MYSQLUSER') ?: 'root');
        $pass = getenv('DB_PASS');
        if ($pass === false) {
            $pass = getenv('MYSQLPASSWORD') ?: '';
        }

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        self::$instance = new PDO($dsn, $user, $pass, $options);
        return self::$instance;
    }
}
