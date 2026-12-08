<?php

declare(strict_types=1);

return [
    'host' => env_val('DB_HOST', '127.0.0.1'),
    'port' => (int) env_val('DB_PORT', 3306),
    'database' => env_val('DB_NAME', 'nexaquare_db'),
    'username' => env_val('DB_USER', 'root'),
    'password' => env_val('DB_PASS', ''),
    'charset' => env_val('DB_CHARSET', 'utf8mb4'),
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
];
