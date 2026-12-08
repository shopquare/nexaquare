<?php

declare(strict_types=1);

namespace Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $instance = null;

    public static function connection(): PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $cfg = require CONFIG_PATH . '/database.php';
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $cfg['host'],
            $cfg['port'],
            $cfg['database'],
            $cfg['charset']
        );

        try {
            self::$instance = new PDO($dsn, $cfg['username'], $cfg['password'], $cfg['options']);
            return self::$instance;
        } catch (PDOException $e) {
            Logger::error('Database connection failed', ['error' => $e->getMessage()]);
            $debug = filter_var(env_val('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN);
            $msg = $debug ? ('Database connection failed: ' . $e->getMessage()) : 'Database service is currently unavailable.';
            throw new \RuntimeException($msg);
        }
    }
}
