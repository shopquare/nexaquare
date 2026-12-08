<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/constants.php';
require_once CORE_PATH . '/Autoloader.php';
require_once APP_PATH . '/Helpers/functions.php';

use Core\Autoloader;
use Core\Logger;
use Core\Request;
use Core\Response;
use Core\Router;
use Core\Session;

Autoloader::register();

$appConfig = require CONFIG_PATH . '/app.php';
date_default_timezone_set((string) $appConfig['timezone']);

set_exception_handler(static function (Throwable $e) use ($appConfig): void {
    $context = [
        'uri' => $_SERVER['REQUEST_URI'] ?? '',
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ];
    if (!empty($appConfig['debug'])) {
        $context['trace'] = $e->getTraceAsString();
    }
    Logger::error($e->getMessage(), $context);
    $req = new Request();
    if ($req->isApi()) {
        Response::json(false, 'An unexpected server error occurred.', [], [], 500);
        return;
    }
    if (!empty($appConfig['debug'])) {
        http_response_code(500);
        echo '<pre>Error: ' . e($e->getMessage()) . "\n" . e($e->getFile()) . ':' . $e->getLine() . '</pre>';
        return;
    }
    Response::abort(500, 'Something went wrong. Please try again later.');
});

Session::start();

$router = new Router();
(require BASE_PATH . '/routes/web.php')($router);
(require BASE_PATH . '/routes/api.php')($router);

$router->dispatch(new Request());
