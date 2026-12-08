<?php

declare(strict_types=1);

use Core\Session;

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function app_base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $scriptDir = preg_replace('#/public$#', '', $scriptDir);
    $base = rtrim((string) $scriptDir, '/');
    return $base;
}

function url(string $path = '/'): string
{
    if (str_starts_with($path, 'http') || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:') || str_starts_with($path, '#')) {
        return $path;
    }
    $clean = '/' . ltrim($path, '/');
    return app_base_url() . ($clean === '/' ? '/' : $clean);
}

function asset(string $path): string
{
    return app_base_url() . '/assets/' . ltrim($path, '/');
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(Session::csrfToken()) . '">';
}
