<?php

declare(strict_types=1);

use App\Controllers\CabinetController;
use App\Controllers\PageController;
use App\Controllers\SeoController;
use Core\Router;
use Modules\Admin\Controllers\AdminController;

return static function (Router $router): void {
    // Technical SEO & AI SEO (GEO/AEO) endpoints
    $router->get('/robots.txt', [SeoController::class, 'robots']);
    $router->get('/sitemap.xml', [SeoController::class, 'sitemap']);
    $router->get('/llms.txt', [SeoController::class, 'llmsTxt']);
    $router->get('/llms-full.txt', [SeoController::class, 'llmsFullTxt']);
    $router->get('/ads.txt', [SeoController::class, 'adsTxt']);

    // Public Website Routes (clean URLs + backward-compatible .html aliases)
    $router->get('/', [PageController::class, 'home']);
    $router->get('/index.html', [PageController::class, 'home']);

    $router->get('/products', [PageController::class, 'products']);
    $router->get('/our-digital-products', [PageController::class, 'products']);
    $router->get('/our-digital-products.html', [PageController::class, 'products']);
    $router->get('/products/{slug}', [PageController::class, 'productDetail']);

    $router->get('/services', [PageController::class, 'services']);
    $router->get('/services.html', [PageController::class, 'services']);

    $router->get('/why-us', [PageController::class, 'whyUs']);
    $router->get('/why-us.html', [PageController::class, 'whyUs']);

    $router->get('/customers', [PageController::class, 'customers']);
    $router->get('/our-customers', [PageController::class, 'customers']);
    $router->get('/our-customers.html', [PageController::class, 'customers']);

    $router->get('/about-us', [PageController::class, 'aboutUs']);
    $router->get('/about-us.html', [PageController::class, 'aboutUs']);

    $router->get('/careers', [PageController::class, 'careers']);
    $router->get('/careers.html', [PageController::class, 'careers']);

    $router->get('/blogs', [PageController::class, 'blogs']);
    $router->get('/blogs.html', [PageController::class, 'blogs']);
    $router->get('/blogs/{slug}', [PageController::class, 'blogDetail']);

    $router->get('/contact-us', [PageController::class, 'contactUs']);
    $router->get('/contact-us.html', [PageController::class, 'contactUs']);

    $router->get('/customer-cabinet', [PageController::class, 'customerCabinet']);
    $router->get('/customer-cabinet.html', [PageController::class, 'customerCabinet']);

    // Customer Cabinet Protected Routes
    $router->get('/cabinet/dashboard', [CabinetController::class, 'dashboard'], ['auth']);
    $router->post('/cabinet/logout', [CabinetController::class, 'logout'], ['auth', 'csrf']);

    // Admin Module Routes
    $router->get('/admin/login', [AdminController::class, 'loginForm']);
    $router->post('/admin/login', [AdminController::class, 'loginSubmit'], ['csrf', 'rate_limit:10']);
    $router->post('/admin/logout', [AdminController::class, 'logout'], ['admin', 'csrf']);

    $router->get('/admin', [AdminController::class, 'dashboard'], ['admin', 'permission:dashboard.view']);
    $router->get('/admin/products', [AdminController::class, 'products'], ['admin', 'permission:products.manage']);
    $router->post('/admin/products', [AdminController::class, 'storeProduct'], ['admin', 'permission:products.manage', 'csrf']);
    $router->post('/admin/products/{id}/toggle', [AdminController::class, 'toggleProduct'], ['admin', 'permission:products.manage', 'csrf']);
    $router->post('/admin/products/{id}/delete', [AdminController::class, 'deleteProduct'], ['admin', 'permission:products.manage', 'csrf']);
    $router->get('/admin/services', [AdminController::class, 'services'], ['admin', 'permission:services.manage']);
    $router->post('/admin/services', [AdminController::class, 'storeService'], ['admin', 'permission:services.manage', 'csrf']);
    $router->post('/admin/services/{id}/delete', [AdminController::class, 'deleteService'], ['admin', 'permission:services.manage', 'csrf']);

    $router->get('/admin/blogs', [AdminController::class, 'blogs'], ['admin', 'permission:blogs.manage']);
    $router->post('/admin/blogs', [AdminController::class, 'storeBlog'], ['admin', 'permission:blogs.manage', 'csrf']);
    $router->post('/admin/blogs/{id}/delete', [AdminController::class, 'deleteBlog'], ['admin', 'permission:blogs.manage', 'csrf']);

    $router->get('/admin/leads', [AdminController::class, 'leads'], ['admin', 'permission:leads.manage']);
    $router->post('/admin/quotes/{id}/status', [AdminController::class, 'updateQuoteStatus'], ['admin', 'permission:leads.manage', 'csrf']);
    $router->get('/admin/subscribers/export', [AdminController::class, 'exportSubscribers'], ['admin', 'permission:leads.manage']);
    $router->post('/admin/subscribers/{id}/toggle', [AdminController::class, 'toggleSubscriber'], ['admin', 'permission:leads.manage', 'csrf']);
    $router->post('/admin/subscribers/{id}/delete', [AdminController::class, 'deleteSubscriber'], ['admin', 'permission:leads.manage', 'csrf']);

    $router->get('/admin/settings', [AdminController::class, 'settings'], ['admin', 'permission:settings.manage']);
    $router->post('/admin/settings', [AdminController::class, 'saveSettings'], ['admin', 'permission:settings.manage', 'csrf']);
    $router->post('/admin/modules/{id}/toggle', [AdminController::class, 'toggleModule'], ['admin', 'permission:modules.manage', 'csrf']);

    $router->get('/admin/seo', [AdminController::class, 'seo'], ['admin', 'permission:pages.manage']);
    $router->post('/admin/seo/global', [AdminController::class, 'saveSeoGlobal'], ['admin', 'permission:pages.manage', 'csrf']);
    $router->post('/admin/seo/pages', [AdminController::class, 'saveSeoPages'], ['admin', 'permission:pages.manage', 'csrf']);

    $router->get('/admin/users', [AdminController::class, 'users'], ['admin', 'permission:users.manage']);
};
