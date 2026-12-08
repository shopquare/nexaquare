<?php

declare(strict_types=1);

namespace Core;

final class Response
{
    public static function sendSecurityHeaders(): void
    {
        if (headers_sent()) {
            return;
        }
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('X-XSS-Protection: 1; mode=block');
    }

    public static function json(bool $success, string $message, mixed $data = [], array $errors = [], int $status = 200): void
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'data' => $data,
            'errors' => $errors,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function redirect(string $url, int $status = 302): void
    {
        self::sendSecurityHeaders();
        http_response_code($status);
        header('Location: ' . $url);
        exit;
    }

    public static function view(string $view, array $data = [], string $layout = 'main', int $status = 200): void
    {
        self::sendSecurityHeaders();
        http_response_code($status);

        $viewFile = VIEWS_PATH . '/' . ltrim($view, '/') . '.php';
        if (!is_file($viewFile)) {
            self::abort(404, 'View not found');
            return;
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if ($layout !== '') {
            $layoutFile = LAYOUTS_PATH . '/' . $layout . '.php';
            if (is_file($layoutFile)) {
                require $layoutFile;
                return;
            }
        }
        echo $content;
    }

    public static function abort(int $code, string $message = ''): void
    {
        self::sendSecurityHeaders();
        http_response_code($code);
        $title = match ($code) {
            403 => '403 Forbidden',
            500 => '500 Internal Server Error',
            default => '404 Page Not Found',
        };
        $msg = $message !== '' ? $message : match ($code) {
            403 => 'You do not have permission to access this resource.',
            500 => 'Something went wrong. Please try again later.',
            default => 'The requested page could not be found.',
        };
        $errorView = VIEWS_PATH . '/errors/error.php';
        if (is_file($errorView)) {
            $errorCode = $code;
            $errorTitle = $title;
            $errorMessage = $msg;
            require $errorView;
            return;
        }
        echo "<h1>{$title}</h1><p>{$msg}</p>";
    }
}
