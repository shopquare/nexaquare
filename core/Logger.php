<?php

declare(strict_types=1);

namespace Core;

final class Logger
{
    public static function log(string $level, string $message, array $context = []): void
    {
        if (!is_dir(LOG_PATH)) {
            @mkdir(LOG_PATH, 0755, true);
        }
        $date = date('Y-m-d');
        $time = date('Y-m-d H:i:s');
        $ctx = $context !== [] ? ' ' . json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '';
        $line = "[{$time}] [{$level}] {$message}{$ctx}\n";
        @file_put_contents(LOG_PATH . "/app-{$date}.log", $line, FILE_APPEND | LOCK_EX);
    }

    public static function error(string $message, array $context = []): void
    {
        self::log('ERROR', $message, $context);
    }

    public static function debug(string $message, array $context = []): void
    {
        $debug = filter_var(env_val('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN);
        if ($debug) {
            self::log('DEBUG', $message, $context);
        }
    }

    public static function info(string $message, array $context = []): void
    {
        self::log('INFO', $message, $context);
    }

    public static function security(string $message, array $context = []): void
    {
        self::log('SECURITY', $message, $context);
    }
}
