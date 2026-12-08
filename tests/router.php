<?php

declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = dirname(__DIR__) . $uri;

if (str_starts_with($uri, '/assets/') && is_file($file)) {
    return false;
}

require dirname(__DIR__) . '/public/index.php';
