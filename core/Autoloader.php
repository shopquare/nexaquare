<?php

declare(strict_types=1);

namespace Core;

final class Autoloader
{
    public static function register(): void
    {
        spl_autoload_register(static function (string $class): void {
            $prefixes = [
                'Core\\' => CORE_PATH . '/',
                'App\\' => APP_PATH . '/',
                'Modules\\' => MODULES_PATH . '/',
            ];

            foreach ($prefixes as $prefix => $baseDir) {
                if (str_starts_with($class, $prefix)) {
                    $relative = substr($class, strlen($prefix));
                    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
                    if (is_file($file)) {
                        require_once $file;
                    }
                    return;
                }
            }
        });
    }
}
