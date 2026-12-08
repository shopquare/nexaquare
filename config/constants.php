<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CORE_PATH', BASE_PATH . '/core');
define('CONFIG_PATH', BASE_PATH . '/config');
define('MODULES_PATH', BASE_PATH . '/modules');
define('RESOURCES_PATH', BASE_PATH . '/resources');
define('VIEWS_PATH', RESOURCES_PATH . '/views');
define('LAYOUTS_PATH', RESOURCES_PATH . '/layouts');
define('COMPONENTS_PATH', RESOURCES_PATH . '/components');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('LOG_PATH', BASE_PATH . '/log');
define('CACHE_PATH', STORAGE_PATH . '/cache');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

if (!function_exists('env_val')) {
    function load_env_file(string $path): void
    {
        if (!is_file($path)) {
            return;
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            $pos = strpos($trimmed, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($trimmed, 0, $pos));
            $val = trim(substr($trimmed, $pos + 1));
            if (preg_match('/^(["\'])(.*)\1$/', $val, $m)) {
                $val = $m[2];
            }
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $val;
                $_SERVER[$key] = $val;
            }
        }
    }

    function env_val(string $key, mixed $default = null): mixed
    {
        return $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
}

load_env_file(BASE_PATH . '/.env');
