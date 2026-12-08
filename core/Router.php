<?php

declare(strict_types=1);

namespace Core;

final class Router
{
    private array $routes = [];

    public function add(string $method, string $pattern, array $handler, array $middleware = []): void
    {
        $regex = preg_replace('#\{([a-zA-Z0-9_]+)\}#', '(?P<$1>[^/]+)', $pattern);
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'regex' => '#^' . $regex . '$#',
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function get(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    public function put(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('PUT', $pattern, $handler, $middleware);
    }

    public function patch(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('PATCH', $pattern, $handler, $middleware);
    }

    public function delete(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('DELETE', $pattern, $handler, $middleware);
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = $request->path();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }

            $params = array_filter($matches, static fn($k): bool => !is_int($k), ARRAY_FILTER_USE_KEY);

            foreach ($route['middleware'] as $mw) {
                if (!$this->runMiddleware($mw, $request)) {
                    return;
                }
            }

            [$class, $action] = $route['handler'];
            $controller = new $class($request);
            $controller->$action(...array_values($params));
            return;
        }

        if ($request->isApi()) {
            Response::json(false, 'Endpoint not found', [], [], 404);
            return;
        }
        Response::abort(404);
    }

    private function runMiddleware(string $mw, Request $request): bool
    {
        if ($mw === 'auth') {
            if (!Auth::check()) {
                if ($request->isApi()) {
                    Response::json(false, 'Authentication required', [], [], 401);
                } else {
                    Response::redirect($request->basePath() . '/customer-cabinet');
                }
                return false;
            }
            return true;
        }

        if ($mw === 'admin') {
            if (!Auth::check()) {
                Response::redirect($request->basePath() . '/admin/login');
                return false;
            }
            if (!Auth::isAdmin()) {
                Response::abort(403, 'Administrator access required.');
                return false;
            }
            return true;
        }

        if (str_starts_with($mw, 'permission:')) {
            $perm = substr($mw, strlen('permission:'));
            if (!Auth::hasPermission($perm)) {
                if ($request->isApi()) {
                    Response::json(false, 'Forbidden: insufficient permissions', [], [], 403);
                } else {
                    Response::abort(403);
                }
                return false;
            }
            return true;
        }

        if ($mw === 'csrf') {
            $token = $request->header('X-CSRF-TOKEN') ?? $request->input('_csrf_token');
            if (!Session::verifyCsrf(is_string($token) ? $token : null)) {
                if ($request->isApi()) {
                    Response::json(false, 'Invalid or expired security token. Please refresh the page.', [], [], 403);
                } else {
                    Session::flash('error', 'Security token expired. Please try again.');
                    Response::redirect($_SERVER['HTTP_REFERER'] ?? ($request->basePath() . '/'));
                }
                return false;
            }
            return true;
        }

        if (str_starts_with($mw, 'rate_limit:')) {
            $maxPerMin = (int) substr($mw, strlen('rate_limit:'));
            if (!\App\Middleware\RateLimiter::allow($request->ip(), $request->path(), $maxPerMin)) {
                Response::json(false, 'Too many requests. Please wait a minute and try again.', [], [], 429);
                return false;
            }
            return true;
        }

        return true;
    }
}
