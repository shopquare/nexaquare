<?php

declare(strict_types=1);

namespace Core;

use App\Services\SiteService;

abstract class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function view(string $view, array $data = [], string $layout = 'main', int $status = 200): void
    {
        $site = SiteService::sharedData();
        $merged = array_merge($site, [
            'currentPath' => $this->request->path(),
            'baseUrl' => $this->request->basePath(),
            'authUser' => Auth::user(),
            'csrfToken' => Session::csrfToken(),
        ], $data);
        Response::view($view, $merged, $layout, $status);
    }

    protected function json(bool $success, string $message, mixed $data = [], array $errors = [], int $status = 200): void
    {
        Response::json($success, $message, $data, $errors, $status);
    }

    protected function redirect(string $path): void
    {
        $url = str_starts_with($path, 'http') ? $path : ($this->request->basePath() . '/' . ltrim($path, '/'));
        Response::redirect($url);
    }

    protected function verifyCsrf(): bool
    {
        $token = $this->request->header('X-CSRF-TOKEN') ?? $this->request->input('_csrf_token');
        return Session::verifyCsrf(is_string($token) ? $token : null);
    }
}
