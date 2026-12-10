<?php

declare(strict_types=1);

use App\Controllers\ApiController;
use Core\Router;

return static function (Router $router): void {
    // Public Read APIs
    $router->get('/api/services', [ApiController::class, 'servicesList']);
    $router->get('/api/blogs', [ApiController::class, 'blogsList']);
    $router->get('/api/search', [ApiController::class, 'search']);

    // Form & Auth APIs (CSRF + Rate Limiting)
    $router->post('/api/quotes', [ApiController::class, 'submitQuote'], ['csrf', 'rate_limit:10']);
    $router->post('/api/contact', [ApiController::class, 'submitContact'], ['csrf', 'rate_limit:10']);
    $router->post('/api/newsletter', [ApiController::class, 'subscribeNewsletter'], ['csrf', 'rate_limit:15']);
    $router->post('/api/auth/login', [ApiController::class, 'login'], ['csrf', 'rate_limit:10']);
};
